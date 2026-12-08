<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Credit_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get PhotoCAD settings with application/config/photocad.php as the
     * single authoritative source for api_key and base_url.
     */
    public function get_photocad_settings()
    {
        $this->config->load('photocad', TRUE);
        $row = $this->db->get_where('photocad_settings', ['id' => 1])->row();

        $configKey = trim((string)$this->config->item('photocad_api_key', 'photocad'));
        $configUrl = rtrim(trim((string)$this->config->item('photocad_base_url', 'photocad')), '/');
        $configSandbox = (bool)$this->config->item('photocad_sandbox_mode', 'photocad');
        $configSample = (string)$this->config->item('photocad_sandbox_sample', 'photocad') ?: 'car';

        if (!$row) {
            return (object)[
                'id' => 1,
                'api_key' => $configKey,
                'base_url' => $configUrl ?: 'https://photocad.ai/api/v1',
                'is_enabled' => 1,
                'sandbox_mode' => $configSandbox ? 1 : 0,
                'sandbox_sample' => $configSample,
                'default_signup_credits' => 0,
                'auto_approve_purchases' => 1,
                'max_file_size_mb' => 4.0,
            ];
        }

        // Always prefer the single-location config file for API key & Base URL
        if ($configKey !== '') {
            $row->api_key = $configKey;
        }
        if ($configUrl !== '') {
            $row->base_url = $configUrl;
        }
        if ($configSandbox) {
            $row->sandbox_mode = 1;
            $row->sandbox_sample = $configSample;
        }
        return $row;
    }

    /**
     * Fetch the real PhotoCAD Master Account credit pool vs already-allocated user credits.
     * Ensures admins and users can never grant/receive fake credits beyond real API balance.
     */
    public function get_real_credit_pool()
    {
        $CI = &get_instance();
        $CI->load->library('Photocad_client');
        $res = $CI->photocad_client->get_account();

        if (empty($res['ok']) || !is_array($res['data'])) {
            return [
                'ok' => false,
                'code' => 'api_unreachable',
                'message' => $res['error_message'] ?? 'Unable to verify real PhotoCAD Master credit balance.',
                'master_remaining' => 0,
                'paid_credits' => 0,
                'free_remaining' => 0,
                'users_allocated' => 0,
                'available_to_allocate' => 0,
            ];
        }

        $acc = $res['data'];
        $paidCredits = (int)($acc['credits']['total'] ?? 0);
        $freeRem = (int)($acc['free_conversions']['remaining'] ?? 0);
        $masterRemaining = $paidCredits + $freeRem;

        $row = $this->db->select('COALESCE(SUM(credits), 0) as total')
            ->where('role', 0)
            ->get('users')
            ->row();
        $usersAllocated = $row ? (int)$row->total : 0;
        $availableToAllocate = max(0, $masterRemaining - $usersAllocated);

        return [
            'ok' => true,
            'master_remaining' => $masterRemaining,
            'paid_credits' => $paidCredits,
            'free_remaining' => $freeRem,
            'users_allocated' => $usersAllocated,
            'available_to_allocate' => $availableToAllocate,
            'plan' => (string)($acc['plan'] ?? 'free'),
        ];
    }

    /**
     * Atomically grant credits to a user and log ledger entry.
     * Enforces real PhotoCAD Master Account balance for all non-refund allocations.
     */
    public function grant_credits($user_id, $amount, $source, $description, $reference_id = null, $created_by = null, $type = 'credit')
    {
        $user_id = (int)$user_id;
        $amount = (int)$amount;
        if ($user_id <= 0 || $amount <= 0) {
            return ['ok' => false, 'message' => 'Invalid user or credit amount.'];
        }

        if ($type !== 'refund') {
            $pool = $this->get_real_credit_pool();
            if (!$pool['ok']) {
                return ['ok' => false, 'code' => 'api_error', 'message' => $pool['message']];
            }
            if ($pool['master_remaining'] <= 0 || $pool['available_to_allocate'] <= 0) {
                return [
                    'ok' => false,
                    'code' => 'credit_finished',
                    'message' => 'Credit is finished! Real PhotoCAD Master Account has 0 unallocated credits remaining (Master: ' . $pool['master_remaining'] . ', Users hold: ' . $pool['users_allocated'] . '). Please top up your PhotoCAD account.',
                ];
            }
            if ($amount > $pool['available_to_allocate']) {
                return [
                    'ok' => false,
                    'code' => 'insufficient_master_credits',
                    'message' => 'Not enough real PhotoCAD credits! Only ' . $pool['available_to_allocate'] . ' unallocated credit(s) left (Master: ' . $pool['master_remaining'] . ', Users hold: ' . $pool['users_allocated'] . ').',
                ];
            }
        }

        $this->db->trans_begin();

        $user = $this->db->query('SELECT id, credits FROM users WHERE id = ? FOR UPDATE', [$user_id])->row();
        if (!$user) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'User not found.'];
        }

        $new_balance = (int)$user->credits + $amount;
        $this->db->where('id', $user_id)->update('users', ['credits' => $new_balance]);

        $this->db->insert('credit_transactions', [
            'user_id' => $user_id,
            'type' => $type,
            'amount' => $amount,
            'balance_after' => $new_balance,
            'source' => $source,
            'reference_id' => $reference_id,
            'description' => substr((string)$description, 0, 255),
            'created_by' => $created_by,
        ]);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Database error while updating credits.'];
        }

        $this->db->trans_commit();
        return ['ok' => true, 'balance_after' => $new_balance];
    }

    /**
     * Atomically deduct credits from a user (used by Admin adjustments).
     */
    public function deduct_credits($user_id, $amount, $source, $description, $reference_id = null, $created_by = null)
    {
        $user_id = (int)$user_id;
        $amount = (int)$amount;
        if ($user_id <= 0 || $amount <= 0) {
            return ['ok' => false, 'message' => 'Invalid user or credit amount.'];
        }

        $this->db->trans_begin();

        $user = $this->db->query('SELECT id, credits FROM users WHERE id = ? FOR UPDATE', [$user_id])->row();
        if (!$user) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'User not found.'];
        }

        if ((int)$user->credits < $amount) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Insufficient credits. User only has ' . (int)$user->credits . ' credit(s).'];
        }

        $new_balance = (int)$user->credits - $amount;
        $this->db->where('id', $user_id)->update('users', ['credits' => $new_balance]);

        $this->db->insert('credit_transactions', [
            'user_id' => $user_id,
            'type' => 'debit',
            'amount' => $amount,
            'balance_after' => $new_balance,
            'source' => $source,
            'reference_id' => $reference_id,
            'description' => substr((string)$description, 0, 255),
            'created_by' => $created_by,
        ]);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Database error while deducting credits.'];
        }

        $this->db->trans_commit();
        return ['ok' => true, 'balance_after' => $new_balance];
    }

    /**
     * Atomically reserve (deduct) 1 credit before starting a PhotoCAD conversion.
     */
    public function reserve_conversion_credit($user_id, $description = 'PhotoCAD conversion')
    {
        $user_id = (int)$user_id;
        $this->db->trans_begin();

        $user = $this->db->query('SELECT id, credits, status FROM users WHERE id = ? FOR UPDATE', [$user_id])->row();
        if (!$user) {
            $this->db->trans_rollback();
            return ['ok' => false, 'code' => 'user_not_found', 'message' => 'User not found.'];
        }
        if ((int)$user->status !== 1) {
            $this->db->trans_rollback();
            return ['ok' => false, 'code' => 'account_inactive', 'message' => 'Your account is deactivated.'];
        }
        if ((int)$user->credits < 1) {
            $this->db->trans_rollback();
            return ['ok' => false, 'code' => 'insufficient_credits', 'message' => 'You have 0 credits remaining. Please purchase or request a credit plan to continue.'];
        }

        $new_balance = (int)$user->credits - 1;
        $this->db->where('id', $user_id)->update('users', ['credits' => $new_balance]);

        $this->db->insert('credit_transactions', [
            'user_id' => $user_id,
            'type' => 'debit',
            'amount' => 1,
            'balance_after' => $new_balance,
            'source' => 'photocad_convert',
            'reference_id' => null,
            'description' => substr((string)$description, 0, 255),
            'created_by' => $user_id,
        ]);
        $tx_id = $this->db->insert_id();

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return ['ok' => false, 'code' => 'db_error', 'message' => 'Failed to reserve conversion credit.'];
        }

        $this->db->trans_commit();
        return ['ok' => true, 'balance_after' => $new_balance, 'transaction_id' => $tx_id];
    }

    /**
     * Atomically refund a conversion's credit once (safe against concurrent polls).
     */
    public function refund_conversion_credit($conversion_id, $error_code = null, $error_message = null, $raw_json = null)
    {
        $conversion_id = (int)$conversion_id;
        $this->db->trans_begin();

        $conv = $this->db->query('SELECT * FROM photocad_conversions WHERE id = ? FOR UPDATE', [$conversion_id])->row();
        if (!$conv) {
            $this->db->trans_rollback();
            return ['ok' => false, 'refunded' => false];
        }

        $update_conv = [
            'status' => 'failed',
            'completed_at' => date('Y-m-d H:i:s'),
        ];
        if ($error_code !== null) {
            $update_conv['error_code'] = substr((string)$error_code, 0, 80);
        }
        if ($error_message !== null) {
            $update_conv['error_message'] = (string)$error_message;
        }
        if ($raw_json !== null) {
            $update_conv['photocad_response_json'] = $raw_json;
        }

        $refund_amount = (int)$conv->credits_charged;
        $did_refund = false;
        $new_balance = null;

        if ((int)$conv->credit_refunded === 0 && $refund_amount > 0) {
            $user = $this->db->query('SELECT id, credits FROM users WHERE id = ? FOR UPDATE', [(int)$conv->user_id])->row();
            if ($user) {
                $new_balance = (int)$user->credits + $refund_amount;
                $this->db->where('id', (int)$user->id)->update('users', ['credits' => $new_balance]);
                $this->db->insert('credit_transactions', [
                    'user_id' => (int)$user->id,
                    'type' => 'refund',
                    'amount' => $refund_amount,
                    'balance_after' => $new_balance,
                    'source' => 'photocad_refund',
                    'reference_id' => $conversion_id,
                    'description' => 'Automatic credit refund for failed conversion #' . $conversion_id,
                    'created_by' => null,
                ]);
                $update_conv['credit_refunded'] = 1;
                $did_refund = true;
            }
        }

        $this->db->where('id', $conversion_id)->update('photocad_conversions', $update_conv);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return ['ok' => false, 'refunded' => false];
        }

        $this->db->trans_commit();
        return ['ok' => true, 'refunded' => $did_refund, 'balance_after' => $new_balance];
    }

    /**
     * Grant default signup bonus credits if configured > 0.
     */
    public function grant_signup_credits($user_id)
    {
        $settings = $this->get_photocad_settings();
        $bonus = (int)$settings->default_signup_credits;
        if ($bonus <= 0) {
            return ['ok' => true, 'balance_after' => 0];
        }
        return $this->grant_credits(
            $user_id,
            $bonus,
            'signup_bonus',
            'Welcome free PhotoCAD starter credits',
            null,
            null,
            'credit'
        );
    }

    /**
     * Approve a pending credit purchase and credit the user atomically.
     * Validates real PhotoCAD Master Account pool before granting credits.
     */
    public function approve_purchase($purchase_id, $admin_id = null, $note = null)
    {
        $purchase_id = (int)$purchase_id;
        $this->db->trans_begin();

        $purchase = $this->db->query('SELECT * FROM credit_purchases WHERE id = ? FOR UPDATE', [$purchase_id])->row();
        if (!$purchase) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Purchase record not found.'];
        }
        if ($purchase->status === 'approved') {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Purchase is already approved.'];
        }

        $pool = $this->get_real_credit_pool();
        if (!$pool['ok']) {
            $this->db->trans_rollback();
            return ['ok' => false, 'code' => 'api_error', 'message' => $pool['message']];
        }
        if ($pool['master_remaining'] <= 0 || $pool['available_to_allocate'] <= 0) {
            $this->db->trans_rollback();
            return [
                'ok' => false,
                'code' => 'credit_finished',
                'message' => 'Credit is finished! Real PhotoCAD Master Account has 0 unallocated credits remaining. Please top up your PhotoCAD account first.',
            ];
        }
        if ((int)$purchase->credits_granted > $pool['available_to_allocate']) {
            $this->db->trans_rollback();
            return [
                'ok' => false,
                'code' => 'insufficient_master_credits',
                'message' => 'Not enough real PhotoCAD credits! This plan requires ' . (int)$purchase->credits_granted . ' credit(s), but only ' . $pool['available_to_allocate'] . ' real credit(s) remain unallocated.',
            ];
        }

        $user = $this->db->query('SELECT id, credits FROM users WHERE id = ? FOR UPDATE', [(int)$purchase->user_id])->row();
        if (!$user) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'User not found.'];
        }

        $new_balance = (int)$user->credits + (int)$purchase->credits_granted;
        $this->db->where('id', (int)$user->id)->update('users', ['credits' => $new_balance]);

        $this->db->where('id', $purchase_id)->update('credit_purchases', [
            'status' => 'approved',
            'admin_note' => $note !== null ? substr((string)$note, 0, 255) : $purchase->admin_note,
        ]);

        $this->db->insert('credit_transactions', [
            'user_id' => (int)$user->id,
            'type' => 'credit',
            'amount' => (int)$purchase->credits_granted,
            'balance_after' => $new_balance,
            'source' => 'plan_purchase',
            'reference_id' => $purchase_id,
            'description' => 'Plan activated: ' . $purchase->plan_name . ' (+' . (int)$purchase->credits_granted . ' credits)',
            'created_by' => $admin_id,
        ]);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Database error while approving purchase.'];
        }

        $this->db->trans_commit();
        return ['ok' => true, 'balance_after' => $new_balance];
    }
}
