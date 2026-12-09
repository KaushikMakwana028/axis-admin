<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('is_admin_logged_in')) {
            $this->session->set_flashdata('error', 'Please login to access users.');
            redirect('login');
        }
    }

    /**
     * Registered Users List with Search, Status Filter & Pagination
     */
    public function index()
    {
        $data['title'] = 'Users';
        $search = $this->input->get('search', TRUE);
        $status_filter = $this->input->get('status', TRUE);

        $page = (int)$this->input->get('page');
        if ($page < 1) {
            $page = 1;
        }
        $per_page = 10;

        // Total count query (registered customer users, role = 0)
        $this->db->from('users u');
        $this->db->where('u.role', 0);

        if ($status_filter !== null && $status_filter !== '') {
            $this->db->where('u.status', (int)$status_filter);
        }

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('u.name', $search);
            $this->db->or_like('u.email', $search);
            $this->db->or_like('u.phone', $search);
            $this->db->group_end();
        }

        $total_rows = $this->db->count_all_results();
        $total_pages = ($total_rows > 0) ? (int)ceil($total_rows / $per_page) : 1;
        if ($page > $total_pages && $total_pages > 0) {
            $page = $total_pages;
        }
        $offset = ($page - 1) * $per_page;

        // Data query
        $this->db->select('u.*');
        $this->db->from('users u');
        $this->db->where('u.role', 0);

        if ($status_filter !== null && $status_filter !== '') {
            $this->db->where('u.status', (int)$status_filter);
        }

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('u.name', $search);
            $this->db->or_like('u.email', $search);
            $this->db->or_like('u.phone', $search);
            $this->db->group_end();
        }

        $this->db->order_by('u.id', 'DESC');
        $this->db->limit($per_page, $offset);
        $data['users'] = $this->db->get()->result();

        $data['search'] = $search;
        $data['selected_status'] = $status_filter;
        $data['current_page'] = $page;
        $data['per_page'] = $per_page;
        $data['total_rows'] = $total_rows;
        $data['total_pages'] = $total_pages;

        $this->load->view('header_view', $data);
        $this->load->view('user_list', $data);
        $this->load->view('footer_view');
    }

    /**
     * Separate User Detail Page
     */
    public function detail($id = 0)
    {
        $id = (int)$id;
        $user = $this->General_model->getOne('users', ['id' => $id]);

        if (!$user) {
            $this->session->set_flashdata('error', 'User not found.');
            redirect('user');
        }

        $data['title'] = $user->name;
        $data['user'] = $user;

        $this->load->model('Credit_model');
        $data['plans'] = $this->db->where('status', 1)->order_by('sort_order', 'ASC')->get('credit_plans')->result();

        // Full user totals for KPI cards (independent of pagination)
        $convTotalRows = (int)$this->db->where('user_id', $id)->count_all_results('photocad_conversions');
        $txTotalRows = (int)$this->db->where('user_id', $id)->count_all_results('credit_transactions');
        $purchTotalRows = (int)$this->db->where('user_id', $id)->count_all_results('credit_purchases');

        $spentRow = $this->db->query("
            SELECT
                COALESCE(SUM(CASE WHEN type = 'debit' AND source = 'photocad_convert' THEN amount ELSE 0 END), 0) AS spent,
                COALESCE(SUM(CASE WHEN type = 'refund' THEN amount ELSE 0 END), 0) AS refunded
            FROM credit_transactions
            WHERE user_id = ?
        ", [$id])->row();
        $netSpent = $spentRow ? max(0, (int)$spentRow->spent - (int)$spentRow->refunded) : 0;

        // Paginated PhotoCAD Conversion History
        $convPerPage = 5;
        $convPage = max(1, (int)$this->input->get('conv_page'));
        $convTotalPages = ($convTotalRows > 0) ? (int)ceil($convTotalRows / $convPerPage) : 1;
        if ($convPage > $convTotalPages) $convPage = $convTotalPages;
        $convOffset = ($convPage - 1) * $convPerPage;

        $data['conversions'] = $this->db
            ->where('user_id', $id)
            ->order_by('id', 'DESC')
            ->limit($convPerPage, $convOffset)
            ->get('photocad_conversions')
            ->result();
        $data['conv_current_page'] = $convPage;
        $data['conv_total_pages'] = $convTotalPages;
        $data['conv_total_rows'] = $convTotalRows;
        $data['conv_per_page'] = $convPerPage;

        // Paginated Credit Transaction Ledger
        $txPerPage = 5;
        $txPage = max(1, (int)$this->input->get('tx_page'));
        $txTotalPages = ($txTotalRows > 0) ? (int)ceil($txTotalRows / $txPerPage) : 1;
        if ($txPage > $txTotalPages) $txPage = $txTotalPages;
        $txOffset = ($txPage - 1) * $txPerPage;

        $data['transactions'] = $this->db
            ->where('user_id', $id)
            ->order_by('id', 'DESC')
            ->limit($txPerPage, $txOffset)
            ->get('credit_transactions')
            ->result();
        $data['tx_current_page'] = $txPage;
        $data['tx_total_pages'] = $txTotalPages;
        $data['tx_total_rows'] = $txTotalRows;
        $data['tx_per_page'] = $txPerPage;

        $data['total_conversions_count'] = $convTotalRows;
        $data['total_purchases_count'] = $purchTotalRows;
        $data['net_credits_spent'] = $netSpent;

        $this->load->view('header_view', $data);
        $this->load->view('user_detail', $data);
        $this->load->view('footer_view');
    }

    /**
     * AJAX: Non-blocking fetch for real PhotoCAD credit pool
     */
    public function ajax_credit_pool()
    {
        header('Content-Type: application/json; charset=utf-8');
        $this->load->model('Credit_model');
        $pool = $this->Credit_model->get_real_credit_pool();
        echo json_encode($pool);
        exit;
    }

    /**
     * Admin: Adjust User Credits or Assign Credit Plan
     */
    public function adjust_credits($id = 0)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('user/detail/' . (int)$id);
        }

        $id = (int)$id;
        $user = $this->General_model->getOne('users', ['id' => $id]);
        if (!$user || (int)$user->role === 1) {
            $this->session->set_flashdata('error', 'User not found or cannot adjust admin credits.');
            redirect('user');
        }

        $this->load->model('Credit_model');
        $adminId = (int)$this->session->userdata('admin_id');
        $action = $this->input->post('credit_action', TRUE);
        $amount = (int)$this->input->post('amount');
        $planId = (int)$this->input->post('plan_id');
        $note = trim((string)$this->input->post('note', TRUE));

        if ($action === 'assign_plan' && $planId > 0) {
            $plan = $this->General_model->getOne('credit_plans', ['id' => $planId]);
            if (!$plan) {
                $this->session->set_flashdata('error', 'Selected plan not found.');
                redirect('user/detail/' . $id);
            }

            $pool = $this->Credit_model->get_real_credit_pool();
            if (!$pool['ok']) {
                $this->session->set_flashdata('error', $pool['message']);
                redirect('user/detail/' . $id);
            }
            if ($pool['master_remaining'] <= 0 || $pool['available_to_allocate'] <= 0) {
                $this->session->set_flashdata('error', 'Credit is finished! Real PhotoCAD Master Account has 0 unallocated credits remaining. Please top up your PhotoCAD account.');
                redirect('user/detail/' . $id);
            }
            if ((int)$plan->credits > $pool['available_to_allocate']) {
                $this->session->set_flashdata('error', 'Not enough real PhotoCAD credits! "' . html_escape($plan->name) . '" requires ' . (int)$plan->credits . ' credits, but only ' . $pool['available_to_allocate'] . ' real unallocated credit(s) remain.');
                redirect('user/detail/' . $id);
            }

            $expiresAt = !empty($plan->validity_days)
                ? date('Y-m-d H:i:s', strtotime('+' . (int)$plan->validity_days . ' days'))
                : null;
            $purchaseId = $this->General_model->insert('credit_purchases', [
                'user_id' => $id,
                'plan_id' => (int)$plan->id,
                'plan_name' => $plan->name,
                'credits_granted' => (int)$plan->credits,
                'amount_paid' => (float)$plan->price,
                'currency' => $plan->currency,
                'payment_method' => 'manual_admin',
                'payment_ref' => 'ADM-' . strtoupper(substr(md5(uniqid('', true)), 0, 8)),
                'status' => 'pending',
                'admin_note' => $note ?: 'Assigned by administrator',
                'expires_at' => $expiresAt,
            ]);
            $res = $this->Credit_model->approve_purchase($purchaseId, $adminId, $note ?: 'Assigned by administrator');
            if ($res['ok']) {
                $this->session->set_flashdata('success', 'Assigned "' . html_escape($plan->name) . '" (+' . (int)$plan->credits . ' credits) to user.');
            } else {
                $this->session->set_flashdata('error', $res['message']);
            }
            redirect('user/detail/' . $id);
        }

        if ($amount <= 0) {
            $this->session->set_flashdata('error', 'Credit amount must be greater than 0.');
            redirect('user/detail/' . $id);
        }

        if ($action === 'deduct') {
            $res = $this->Credit_model->deduct_credits($id, $amount, 'admin_adjustment', $note ?: 'Manual deduction by admin', null, $adminId);
        } else {
            $res = $this->Credit_model->grant_credits($id, $amount, 'admin_adjustment', $note ?: 'Manual credit allocation by admin', null, $adminId, 'credit');
        }

        if ($res['ok']) {
            $this->session->set_flashdata('success', 'User credits updated! New balance: ' . (int)$res['balance_after'] . ' credits.');
        } else {
            $this->session->set_flashdata('error', $res['message']);
        }
        redirect('user/detail/' . $id);
    }

    /**
     * Alias for detail
     */
    public function view($id = 0)
    {
        $this->detail($id);
    }

    /**
     * Toggle User Active / Inactive Status
     */
    public function status($id = 0)
    {
        $id = (int)$id;
        $user = $this->General_model->getOne('users', ['id' => $id]);
        $current_admin_id = (int)$this->session->userdata('admin_id');

        if (!$user) {
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['status' => false, 'message' => 'User not found.']);
                exit;
            }
            $this->session->set_flashdata('error', 'User not found.');
            redirect('user');
        }

        if ((int)$user->role === 1 || (int)$user->id === $current_admin_id) {
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['status' => false, 'message' => 'Administrator account status cannot be modified.']);
                exit;
            }
            $this->session->set_flashdata('error', 'Administrator account status cannot be modified from here.');
            redirect('user');
        }

        $new_status = ((int)$user->status === 1) ? 0 : 1;
        $this->General_model->update('users', ['id' => $id], ['status' => $new_status]);
        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'status' => true,
                'new_status' => $new_status,
                'message' => 'Status updated for "' . $user->name . '".',
            ]);
            exit;
        }
        $this->session->set_flashdata('success', 'Status updated for "' . html_escape($user->name) . '".');

        $ref = $this->input->get('redirect', TRUE);
        if ($ref === 'detail') {
            redirect('user/detail/' . $id);
        }
        redirect('user');
    }

    /**
     * Delete Registered User
     */
    public function delete($id = 0)
    {
        $id = (int)$id;
        $user = $this->General_model->getOne('users', ['id' => $id]);
        $current_admin_id = (int)$this->session->userdata('admin_id');

        if (!$user) {
            $this->session->set_flashdata('error', 'User not found.');
            redirect('user');
        }

        if ((int)$user->role === 1 || (int)$user->id === $current_admin_id) {
            $this->session->set_flashdata('error', 'Administrator accounts cannot be deleted.');
            redirect('user');
        }

        if (!empty($user->profile_image) && file_exists(FCPATH . $user->profile_image)) {
            @unlink(FCPATH . $user->profile_image);
        }

        $this->General_model->delete('users', ['id' => $id]);
        $this->session->set_flashdata('success', 'User "' . html_escape($user->name) . '" deleted successfully!');
        redirect('user');
    }
}
