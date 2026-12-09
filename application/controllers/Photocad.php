<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Photocad extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('is_admin_logged_in')) {
            $this->session->set_flashdata('error', 'Please login to access PhotoCAD management.');
            redirect('login');
        }

        $this->load->model('Credit_model');
        $this->load->library('Photocad_client');
    }

    public function index()
    {
        redirect('photocad/conversions');
    }

    /**
     * Dedicated Admin PhotoCAD Convert Workbench
     */
    public function convert()
    {
        $data['title'] = 'Convert to CAD';
        $data['settings'] = $this->Credit_model->get_photocad_settings();
        $data['account_res'] = $this->photocad_client->get_account();
        $data['users'] = $this->db->select('id, name, email, credits')
            ->where('role', 0)
            ->order_by('id', 'DESC')
            ->get('users')->result();

        $this->load->view('header_view', $data);
        $this->load->view('photocad_convert', $data);
        $this->load->view('footer_view');
    }

    /**
     * Admin AJAX: Start PhotoCAD Conversion
     */
    public function ajax_convert()
    {
        header('Content-Type: application/json; charset=utf-8');
        if ($this->input->method(TRUE) !== 'POST') {
            echo json_encode(['status' => false, 'message' => 'POST method required']);
            exit;
        }

        $settings = $this->Credit_model->get_photocad_settings();
        $adminId = (int)$this->session->userdata('admin_id');
        $targetUserId = (int)$this->input->post('user_id');
        if ($targetUserId <= 0) {
            $targetUserId = $adminId;
        }

        $detailed = $this->input->post('detailed') === '1' || $this->input->post('detailed') === 'true';
        $removeBg = $this->input->post('remove_background') === '1' || $this->input->post('remove_background') === 'true';
        $pdfPage = $this->input->post('page') ? (int)$this->input->post('page') : null;
        $sampleChoice = trim((string)$this->input->post('sample', TRUE));
        $useSandbox = in_array($sampleChoice, ['car', 'building', 'dog'], true) || (int)$settings->sandbox_mode === 1;
        $sampleToUse = in_array($sampleChoice, ['car', 'building', 'dog'], true)
            ? $sampleChoice
            : ($useSandbox ? ($settings->sandbox_sample ?: 'car') : null);

        $hasFile = isset($_FILES['image_file']) && isset($_FILES['image_file']['error']) && (int)$_FILES['image_file']['error'] !== UPLOAD_ERR_NO_FILE;
        if (!$useSandbox && !$hasFile) {
            echo json_encode(['status' => false, 'message' => 'Please select an image file or choose a Sandbox sample.']);
            exit;
        }

        $savedRelPath = null;
        $savedAbsPath = null;
        $originalName = $sampleToUse ? ('sample-' . $sampleToUse . '.png') : 'upload';
        $mimeType = 'image/png';

        if ($hasFile) {
            $errCode = (int)$_FILES['image_file']['error'];
            if ($errCode !== UPLOAD_ERR_OK) {
                echo json_encode(['status' => false, 'message' => 'File upload error code: ' . $errCode]);
                exit;
            }
            $maxMb = (float)$settings->max_file_size_mb > 0 ? (float)$settings->max_file_size_mb : 4.0;
            $fileSize = (int)$_FILES['image_file']['size'];
            $tmpPath = $_FILES['image_file']['tmp_name'];
            $originalName = basename((string)$_FILES['image_file']['name']);
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'tiff', 'tif', 'gif', 'heic', 'heif', 'svg', 'pdf'];

            if ($fileSize <= 0 || $fileSize > (int)($maxMb * 1024 * 1024)) {
                echo json_encode(['status' => false, 'message' => 'File size must be under ' . $maxMb . ' MB.']);
                exit;
            }
            if (!in_array($ext, $allowedExts, true)) {
                echo json_encode(['status' => false, 'message' => 'Unsupported file format (.' . $ext . ').']);
                exit;
            }

            $detectedMime = function_exists('mime_content_type') ? @mime_content_type($tmpPath) : '';
            $mimeType = !empty($detectedMime) ? $detectedMime : ($_FILES['image_file']['type'] ?: 'application/octet-stream');

            $inputDir = FCPATH . 'uploads/photocad/inputs/';
            if (!is_dir($inputDir)) @mkdir($inputDir, 0755, true);
            $storedName = 'adm' . $adminId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $savedRelPath = 'uploads/photocad/inputs/' . $storedName;
            $savedAbsPath = FCPATH . $savedRelPath;

            if (!@move_uploaded_file($tmpPath, $savedAbsPath)) {
                echo json_encode(['status' => false, 'message' => 'Could not save uploaded image.']);
                exit;
            }
        }

        $idempotencyKey = $this->photocad_client->generate_uuid();
        $convId = $this->General_model->insert('photocad_conversions', [
            'user_id' => $targetUserId,
            'photocad_job_id' => null,
            'idempotency_key' => $idempotencyKey,
            'title' => pathinfo($originalName, PATHINFO_FILENAME) ?: 'Admin Conversion',
            'original_filename' => $originalName,
            'input_image_path' => $savedRelPath,
            'detailed' => $detailed ? 1 : 0,
            'remove_background' => $removeBg ? 1 : 0,
            'pdf_page' => $pdfPage,
            'is_sandbox' => $sampleToUse ? 1 : 0,
            'sandbox_sample' => $sampleToUse,
            'status' => 'processing',
            'credits_charged' => 0,
            'credit_refunded' => 0,
        ]);

        if (!$convId) {
            echo json_encode(['status' => false, 'message' => 'Failed to create conversion record.']);
            exit;
        }

        $apiRes = $this->photocad_client->start_conversion([
            'idempotency_key' => $idempotencyKey,
            'file_path' => $savedAbsPath,
            'mime_type' => $mimeType,
            'file_name' => $originalName,
            'detailed' => $detailed,
            'remove_background' => $removeBg,
            'pdf_page' => $pdfPage,
            'sample' => $sampleToUse,
        ]);

        if (!$apiRes['ok']) {
            $this->db->where('id', $convId)->update('photocad_conversions', [
                'status' => 'failed',
                'error_code' => $apiRes['error_code'],
                'error_message' => $apiRes['error_message'],
                'photocad_response_json' => $apiRes['raw'],
                'completed_at' => date('Y-m-d H:i:s'),
            ]);
            echo json_encode([
                'status' => false,
                'message' => $apiRes['error_message'] ?: 'PhotoCAD API rejected the conversion.',
                'conversion_id' => (int)$convId,
            ]);
            exit;
        }

        $jobId = isset($apiRes['data']['id']) ? (string)$apiRes['data']['id'] : null;
        $this->db->where('id', $convId)->update('photocad_conversions', [
            'photocad_job_id' => $jobId,
            'photocad_response_json' => $apiRes['raw'],
        ]);

        echo json_encode([
            'status' => true,
            'message' => 'Conversion started',
            'conversion_id' => (int)$convId,
            'photocad_job_id' => $jobId,
            'input_image_url' => $savedRelPath ? base_url($savedRelPath) : null,
        ]);
        exit;
    }

    /**
     * Admin AJAX: Poll PhotoCAD Conversion Status
     */
    public function ajax_status($id = 0)
    {
        header('Content-Type: application/json; charset=utf-8');
        $id = (int)$id;
        $conv = $this->General_model->getOne('photocad_conversions', ['id' => $id]);
        if (!$conv) {
            echo json_encode(['status' => false, 'message' => 'Conversion not found']);
            exit;
        }

        if ($conv->status === 'processing' && !empty($conv->photocad_job_id)) {
            $res = $this->photocad_client->get_conversion_status($conv->photocad_job_id);
            if ($res['ok'] && is_array($res['data'])) {
                $job = $res['data'];
                $remoteStatus = isset($job['status']) ? $job['status'] : 'processing';

                if ($remoteStatus === 'complete') {
                    $update = [
                        'status' => 'complete',
                        'title' => !empty($job['title']) ? substr((string)$job['title'], 0, 255) : $conv->title,
                        'width_mm' => isset($job['width_mm']) ? (float)$job['width_mm'] : null,
                        'height_mm' => isset($job['height_mm']) ? (float)$job['height_mm'] : null,
                        'photocad_response_json' => $res['raw'],
                        'completed_at' => date('Y-m-d H:i:s'),
                    ];

                    $dlPrev = $this->photocad_client->download_file($conv->photocad_job_id, 'preview');
                    if ($dlPrev['ok'] && !empty($dlPrev['body'])) {
                        $ext = 'png';
                        if (!empty($dlPrev['content_type']) && strpos($dlPrev['content_type'], 'webp') !== false) $ext = 'webp';
                        elseif (!empty($dlPrev['content_type']) && strpos($dlPrev['content_type'], 'jpeg') !== false) $ext = 'jpg';
                        $outDir = FCPATH . 'uploads/photocad/outputs/' . $id . '/';
                        if (!is_dir($outDir)) @mkdir($outDir, 0755, true);
                        $relPrev = 'uploads/photocad/outputs/' . $id . '/preview.' . $ext;
                        if (@file_put_contents(FCPATH . $relPrev, $dlPrev['body']) !== false) {
                            $update['preview_image_path'] = $relPrev;
                        }
                    }

                    $this->db->where('id', $id)->update('photocad_conversions', $update);
                } elseif ($remoteStatus === 'failed') {
                    $errObj = isset($job['error']) && is_array($job['error']) ? $job['error'] : [];
                    $errCode = isset($errObj['code']) ? $errObj['code'] : 'conversion_failed';
                    $errMsg = isset($errObj['detail']) ? $errObj['detail'] : (isset($errObj['message']) ? $errObj['message'] : 'Conversion failed.');
                    $this->Credit_model->refund_conversion_credit($id, $errCode, $errMsg, $res['raw']);
                }
            }
        }

        $fresh = $this->General_model->getOne('photocad_conversions', ['id' => $id]);
        echo json_encode([
            'status' => true,
            'conversion' => [
                'id' => (int)$fresh->id,
                'title' => $fresh->title,
                'status' => $fresh->status,
                'width_mm' => $fresh->width_mm !== null ? (float)$fresh->width_mm : null,
                'height_mm' => $fresh->height_mm !== null ? (float)$fresh->height_mm : null,
                'input_image_url' => !empty($fresh->input_image_path) ? base_url($fresh->input_image_path) : null,
                'preview_url' => !empty($fresh->preview_image_path) ? base_url($fresh->preview_image_path) : null,
                'error_message' => $fresh->error_message,
            ],
        ]);
        exit;
    }

    /**
     * Single-location PhotoCAD API Settings & Live Account Check
     */
    public function settings()
    {
        if ($this->input->method(TRUE) === 'POST') {
            $apiKey = trim((string)$this->input->post('api_key', TRUE));
            $isEnabled = $this->input->post('is_enabled') ? 1 : 0;
            $sandboxMode = $this->input->post('sandbox_mode') ? 1 : 0;
            $sandboxSample = trim((string)$this->input->post('sandbox_sample', TRUE));
            $defaultSignupCredits = max(0, (int)$this->input->post('default_signup_credits'));
            $autoApprove = $this->input->post('auto_approve_purchases') ? 1 : 0;
            $maxMb = (float)$this->input->post('max_file_size_mb');
            if ($maxMb <= 0 || $maxMb > 10) {
                $maxMb = 4.0;
            }
            if (!in_array($sandboxSample, ['car', 'building', 'dog'], true)) {
                $sandboxSample = 'car';
            }

            if ($apiKey === '') {
                $this->session->set_flashdata('error', 'PhotoCAD API Key cannot be empty.');
                redirect('photocad/settings');
            }

            // Base URL is locked and cannot be changed from the admin form
            $this->config->load('photocad', TRUE);
            $existing = $this->db->get_where('photocad_settings', ['id' => 1])->row();
            $configUrl = rtrim(trim((string)$this->config->item('photocad_base_url', 'photocad')), '/');
            $lockedBaseUrl = $configUrl !== ''
                ? $configUrl
                : (!empty($existing->base_url) ? rtrim(trim((string)$existing->base_url), '/') : 'https://photocad.ai/api/v1');

            $payload = [
                'api_key' => $apiKey,
                'base_url' => $lockedBaseUrl,
                'is_enabled' => $isEnabled,
                'sandbox_mode' => $sandboxMode,
                'sandbox_sample' => $sandboxSample,
                'default_signup_credits' => $defaultSignupCredits,
                'auto_approve_purchases' => $autoApprove,
                'max_file_size_mb' => $maxMb,
            ];

            if ($existing) {
                $this->db->where('id', 1)->update('photocad_settings', $payload);
            } else {
                $payload['id'] = 1;
                $this->db->insert('photocad_settings', $payload);
            }

            $this->session->set_flashdata('success', 'PhotoCAD API settings updated successfully!');
            redirect('photocad/settings');
        }

        $data['title'] = 'PhotoCAD Settings';
        $data['settings'] = $this->Credit_model->get_photocad_settings();
        $data['account_res'] = $this->photocad_client->get_account();

        $usersTotal = (int)$this->db->where('role', 0)->count_all_results('users');
        $usersWithCredits = (int)$this->db->where(['role' => 0, 'credits >' => 0])->count_all_results('users');
        $usersHoldingRow = $this->db->select('COALESCE(SUM(credits), 0) AS total')
            ->where('role', 0)
            ->get('users')->row();
        $usersHolding = $usersHoldingRow ? (int)$usersHoldingRow->total : 0;

        $txSummary = $this->db->query("
            SELECT
                COALESCE(SUM(CASE WHEN type = 'credit' THEN amount ELSE 0 END), 0) AS total_issued,
                COALESCE(SUM(CASE WHEN type = 'credit' AND source = 'signup_bonus' THEN amount ELSE 0 END), 0) AS signup_issued,
                COALESCE(SUM(CASE WHEN type = 'credit' AND source = 'plan_purchase' THEN amount ELSE 0 END), 0) AS plan_issued,
                COALESCE(SUM(CASE WHEN type = 'credit' AND source NOT IN ('signup_bonus', 'plan_purchase') THEN amount ELSE 0 END), 0) AS admin_issued,
                COALESCE(SUM(CASE WHEN type = 'debit' AND source = 'photocad_convert' THEN amount ELSE 0 END), 0) AS conversion_spent,
                COALESCE(SUM(CASE WHEN type = 'debit' AND source != 'photocad_convert' THEN amount ELSE 0 END), 0) AS admin_deducted,
                COALESCE(SUM(CASE WHEN type = 'refund' THEN amount ELSE 0 END), 0) AS total_refunded
            FROM credit_transactions
        ")->row();

        $activePlansCount = (int)$this->db->where('status', 1)->count_all_results('credit_plans');
        $totalPlansCount = (int)$this->db->count_all('credit_plans');

        $purchSummary = $this->db->query("
            SELECT
                COALESCE(SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END), 0) AS approved_cnt,
                COALESCE(SUM(CASE WHEN status = 'approved' THEN credits_granted ELSE 0 END), 0) AS approved_credits,
                COALESCE(SUM(CASE WHEN status = 'approved' THEN amount_paid ELSE 0 END), 0) AS approved_revenue,
                COALESCE(SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END), 0) AS pending_cnt,
                COALESCE(SUM(CASE WHEN status = 'pending' THEN credits_granted ELSE 0 END), 0) AS pending_credits,
                COALESCE(SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END), 0) AS rejected_cnt
            FROM credit_purchases
        ")->row();

        $convSummary = $this->db->query("
            SELECT
                COUNT(*) AS total_jobs,
                COALESCE(SUM(CASE WHEN status = 'complete' THEN 1 ELSE 0 END), 0) AS complete_jobs,
                COALESCE(SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END), 0) AS processing_jobs,
                COALESCE(SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END), 0) AS failed_jobs,
                COALESCE(SUM(credits_charged), 0) AS total_charged,
                COALESCE(SUM(CASE WHEN credit_refunded = 1 THEN credits_charged ELSE 0 END), 0) AS refunded_credits
            FROM photocad_conversions
        ")->row();

        $conversionSpent = $txSummary ? (int)$txSummary->conversion_spent : 0;
        $totalRefunded = $txSummary ? (int)$txSummary->total_refunded : 0;

        $data['credit_summary'] = [
            'users_total' => $usersTotal,
            'users_with_credits' => $usersWithCredits,
            'users_holding' => $usersHolding,
            'total_issued' => $txSummary ? (int)$txSummary->total_issued : 0,
            'signup_issued' => $txSummary ? (int)$txSummary->signup_issued : 0,
            'plan_issued' => $txSummary ? (int)$txSummary->plan_issued : 0,
            'admin_issued' => $txSummary ? (int)$txSummary->admin_issued : 0,
            'conversion_spent' => $conversionSpent,
            'admin_deducted' => $txSummary ? (int)$txSummary->admin_deducted : 0,
            'total_refunded' => $totalRefunded,
            'net_consumed' => max(0, $conversionSpent - $totalRefunded),
            'active_plans' => $activePlansCount,
            'total_plans' => $totalPlansCount,
            'approved_purchases' => $purchSummary ? (int)$purchSummary->approved_cnt : 0,
            'approved_credits' => $purchSummary ? (int)$purchSummary->approved_credits : 0,
            'approved_revenue' => $purchSummary ? (float)$purchSummary->approved_revenue : 0.0,
            'pending_purchases' => $purchSummary ? (int)$purchSummary->pending_cnt : 0,
            'pending_credits' => $purchSummary ? (int)$purchSummary->pending_credits : 0,
            'rejected_purchases' => $purchSummary ? (int)$purchSummary->rejected_cnt : 0,
            'total_jobs' => $convSummary ? (int)$convSummary->total_jobs : 0,
            'complete_jobs' => $convSummary ? (int)$convSummary->complete_jobs : 0,
            'processing_jobs' => $convSummary ? (int)$convSummary->processing_jobs : 0,
            'failed_jobs' => $convSummary ? (int)$convSummary->failed_jobs : 0,
        ];

        $usersPage = max(1, (int)$this->input->get('users_page'));
        $usersPerPage = 6;
        $usersTotalPages = ($usersTotal > 0) ? (int)ceil($usersTotal / $usersPerPage) : 1;
        if ($usersPage > $usersTotalPages) $usersPage = $usersTotalPages;
        $usersOffset = ($usersPage - 1) * $usersPerPage;

        $data['top_credit_users'] = $this->db
            ->select('id, name, email, credits, status')
            ->where('role', 0)
            ->order_by('credits', 'DESC')
            ->order_by('id', 'DESC')
            ->limit($usersPerPage, $usersOffset)
            ->get('users')
            ->result();
        $data['users_current_page'] = $usersPage;
        $data['users_total_pages'] = $usersTotalPages;
        $data['users_total_rows'] = $usersTotal;
        $data['users_per_page'] = $usersPerPage;

        $this->load->view('header_view', $data);
        $this->load->view('photocad_settings', $data);
        $this->load->view('footer_view');
    }

    /**
     * Credit Plans Management
     */
    public function plans()
    {
        $page = max(1, (int)$this->input->get('page'));
        $perPage = 10;
        $totalRows = (int)$this->db->count_all('credit_plans');
        $activePlansCount = (int)$this->db->where('status', 1)->count_all_results('credit_plans');
        $totalPages = ($totalRows > 0) ? (int)ceil($totalRows / $perPage) : 1;
        if ($page > $totalPages) $page = $totalPages;
        $offset = ($page - 1) * $perPage;

        $data['title'] = 'Credit Plans';
        $data['plans'] = $this->db
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->limit($perPage, $offset)
            ->get('credit_plans')
            ->result();
        $data['total_plans_count'] = $totalRows;
        $data['active_plans_count'] = $activePlansCount;
        $data['current_page'] = $page;
        $data['per_page'] = $perPage;
        $data['total_rows'] = $totalRows;
        $data['total_pages'] = $totalPages;

        $this->load->view('header_view', $data);
        $this->load->view('photocad_plans', $data);
        $this->load->view('footer_view');
    }

    public function save_plan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('photocad/plans');
        }

        $id = (int)$this->input->post('plan_id');
        $name = trim((string)$this->input->post('name', TRUE));
        $tagline = trim((string)$this->input->post('tagline', TRUE));
        $planType = $this->input->post('plan_type') === 'subscription' ? 'subscription' : 'payg';
        $billingCycle = in_array($this->input->post('billing_cycle'), ['one_time', 'monthly', 'yearly'], true)
            ? $this->input->post('billing_cycle')
            : 'one_time';
        $credits = max(1, (int)$this->input->post('credits'));
        $price = max(0, (float)$this->input->post('price'));
        $currency = trim((string)$this->input->post('currency', TRUE)) ?: 'INR';
        $validityDays = $this->input->post('validity_days') !== '' ? max(1, (int)$this->input->post('validity_days')) : null;
        $featuresRaw = trim((string)$this->input->post('features_text', TRUE));
        $isPopular = $this->input->post('is_popular') ? 1 : 0;
        $sortOrder = (int)$this->input->post('sort_order');
        $status = (int)$this->input->post('status') === 1 ? 1 : 0;

        if ($name === '') {
            $this->session->set_flashdata('error', 'Plan name is required.');
            redirect('photocad/plans');
        }

        $featuresArr = [];
        foreach (preg_split('/\r\n|\r|\n/', $featuresRaw) as $line) {
            $line = trim($line);
            if ($line !== '') {
                $featuresArr[] = $line;
            }
        }

        $slug = url_title($name, 'dash', TRUE) ?: ('plan-' . time());
        $baseSlug = $slug;
        $counter = 1;
        while (true) {
            $this->db->where('slug', $slug);
            if ($id > 0) $this->db->where('id !=', $id);
            if ($this->db->count_all_results('credit_plans') === 0) break;
            $slug = $baseSlug . '-' . $counter++;
        }

        $data = [
            'name' => $name,
            'slug' => $slug,
            'tagline' => $tagline,
            'plan_type' => $planType,
            'billing_cycle' => $billingCycle,
            'credits' => $credits,
            'price' => $price,
            'currency' => $currency,
            'validity_days' => $validityDays,
            'features' => json_encode($featuresArr, JSON_UNESCAPED_UNICODE),
            'is_popular' => $isPopular,
            'sort_order' => $sortOrder,
            'status' => $status,
        ];

        if ($id > 0) {
            $this->General_model->update('credit_plans', ['id' => $id], $data);
            $this->session->set_flashdata('success', 'Credit plan "' . html_escape($name) . '" updated!');
        } else {
            $this->General_model->insert('credit_plans', $data);
            $this->session->set_flashdata('success', 'Credit plan "' . html_escape($name) . '" created!');
        }

        redirect('photocad/plans');
    }

    public function status_plan($id = 0)
    {
        $id = (int)$id;
        $plan = $this->General_model->getOne('credit_plans', ['id' => $id]);
        if ($plan) {
            $newStatus = ((int)$plan->status === 1) ? 0 : 1;
            $this->General_model->update('credit_plans', ['id' => $id], ['status' => $newStatus]);
            $this->session->set_flashdata('success', 'Plan status updated.');
        }
        redirect('photocad/plans');
    }

    public function delete_plan($id = 0)
    {
        $id = (int)$id;
        $plan = $this->General_model->getOne('credit_plans', ['id' => $id]);
        if ($plan) {
            $this->General_model->delete('credit_plans', ['id' => $id]);
            $this->session->set_flashdata('success', 'Credit plan deleted.');
        }
        redirect('photocad/plans');
    }

    /**
     * Plan Purchases & Requests
     */
    public function purchases()
    {
        $statusFilter = $this->input->get('status', TRUE);
        $search = trim((string)$this->input->get('search', TRUE));
        $page = max(1, (int)$this->input->get('page'));
        $perPage = 15;

        $this->db->start_cache();
        $this->db->from('credit_purchases cp');
        $this->db->join('users u', 'u.id = cp.user_id', 'inner');
        if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
            $this->db->where('cp.status', $statusFilter);
        }
        if ($search !== '') {
            $this->db->group_start();
            $this->db->like('u.name', $search);
            $this->db->or_like('u.email', $search);
            $this->db->or_like('cp.plan_name', $search);
            $this->db->or_like('cp.payment_ref', $search);
            $this->db->group_end();
        }
        $this->db->stop_cache();

        $totalRows = (int)$this->db->count_all_results();
        $totalPages = ($totalRows > 0) ? (int)ceil($totalRows / $perPage) : 1;
        if ($page > $totalPages) $page = $totalPages;
        $offset = ($page - 1) * $perPage;

        $this->db->select('cp.*, u.name as user_name, u.email as user_email');
        $this->db->order_by('cp.id', 'DESC');
        $this->db->limit($perPage, $offset);
        $purchases = $this->db->get()->result();
        $this->db->flush_cache();

        $data['title'] = 'Plan Purchases';
        $data['purchases'] = $purchases;
        $data['selected_status'] = $statusFilter;
        $data['search'] = $search;
        $data['current_page'] = $page;
        $data['per_page'] = $perPage;
        $data['total_rows'] = $totalRows;
        $data['total_pages'] = $totalPages;
        $data['stat_total'] = (int)$this->db->count_all('credit_purchases');
        $data['stat_approved'] = (int)$this->db->where('status', 'approved')->count_all_results('credit_purchases');
        $data['stat_pending'] = (int)$this->db->where('status', 'pending')->count_all_results('credit_purchases');
        $revRow = $this->db->select('COALESCE(SUM(amount_paid), 0) as rev')->where('status', 'approved')->get('credit_purchases')->row();
        $data['stat_revenue'] = $revRow ? (float)$revRow->rev : 0.0;

        $this->load->view('header_view', $data);
        $this->load->view('photocad_purchases', $data);
        $this->load->view('footer_view');
    }

    public function approve_purchase($id = 0)
    {
        $adminId = (int)$this->session->userdata('admin_id');
        $res = $this->Credit_model->approve_purchase((int)$id, $adminId, 'Approved by admin');
        if ($res['ok']) {
            $this->session->set_flashdata('success', 'Purchase approved and credits added to user.');
        } else {
            $this->session->set_flashdata('error', $res['message']);
        }
        redirect('photocad/purchases');
    }

    public function reject_purchase($id = 0)
    {
        $id = (int)$id;
        $purchase = $this->General_model->getOne('credit_purchases', ['id' => $id]);
        if ($purchase && $purchase->status === 'pending') {
            $this->General_model->update('credit_purchases', ['id' => $id], [
                'status' => 'rejected',
                'admin_note' => 'Rejected by admin',
            ]);
            $this->session->set_flashdata('success', 'Purchase request rejected.');
        }
        redirect('photocad/purchases');
    }

    /**
     * All Users' PhotoCAD Conversion History
     */
    public function conversions()
    {
        $statusFilter = $this->input->get('status', TRUE);
        $userIdFilter = (int)$this->input->get('user_id');
        $search = trim((string)$this->input->get('search', TRUE));
        $page = max(1, (int)$this->input->get('page'));
        $perPage = 12;

        $this->db->start_cache();
        $this->db->from('photocad_conversions pc');
        $this->db->join('users u', 'u.id = pc.user_id', 'inner');
        if (in_array($statusFilter, ['processing', 'complete', 'failed'], true)) {
            $this->db->where('pc.status', $statusFilter);
        }
        if ($userIdFilter > 0) {
            $this->db->where('pc.user_id', $userIdFilter);
        }
        if ($search !== '') {
            $this->db->group_start();
            $this->db->like('u.name', $search);
            $this->db->or_like('u.email', $search);
            $this->db->or_like('pc.title', $search);
            $this->db->or_like('pc.original_filename', $search);
            $this->db->or_like('pc.photocad_job_id', $search);
            $this->db->group_end();
        }
        $this->db->stop_cache();

        $totalRows = (int)$this->db->count_all_results();
        $totalPages = ($totalRows > 0) ? (int)ceil($totalRows / $perPage) : 1;
        if ($page > $totalPages) $page = $totalPages;
        $offset = ($page - 1) * $perPage;

        $this->db->select('pc.*, u.name as user_name, u.email as user_email');
        $this->db->order_by('pc.id', 'DESC');
        $this->db->limit($perPage, $offset);
        $conversions = $this->db->get()->result();
        $this->db->flush_cache();

        $data['title'] = 'PhotoCAD Conversions';
        $data['conversions'] = $conversions;
        $data['selected_status'] = $statusFilter;
        $data['selected_user_id'] = $userIdFilter;
        $data['search'] = $search;
        $data['current_page'] = $page;
        $data['per_page'] = $perPage;
        $data['total_rows'] = $totalRows;
        $data['total_pages'] = $totalPages;
        $data['stat_total'] = (int)$this->db->count_all('photocad_conversions');
        $data['stat_complete'] = (int)$this->db->where('status', 'complete')->count_all_results('photocad_conversions');
        $data['stat_processing'] = (int)$this->db->where('status', 'processing')->count_all_results('photocad_conversions');
        $data['stat_failed'] = (int)$this->db->where('status', 'failed')->count_all_results('photocad_conversions');

        $this->load->view('header_view', $data);
        $this->load->view('photocad_conversions', $data);
        $this->load->view('footer_view');
    }

    public function conversion_detail($id = 0)
    {
        $id = (int)$id;
        $conv = $this->db->select('pc.*, u.name as user_name, u.email as user_email, u.credits as user_credits')
            ->from('photocad_conversions pc')
            ->join('users u', 'u.id = pc.user_id', 'inner')
            ->where('pc.id', $id)
            ->get()
            ->row();

        if (!$conv) {
            $this->session->set_flashdata('error', 'Conversion record not found.');
            redirect('photocad/conversions');
        }

        $data['title'] = 'Conversion #' . $conv->id;
        $data['conv'] = $conv;
        $data['cached_files'] = json_decode((string)$conv->cached_files_json, true) ?: [];

        $this->load->view('header_view', $data);
        $this->load->view('photocad_conversion_detail', $data);
        $this->load->view('footer_view');
    }

    /**
     * Admin Download of any conversion output file
     */
    public function download($id = 0, $format = 'svg')
    {
        $id = (int)$id;
        $format = strtolower(trim((string)$format));
        $extMap = [
            'svg' => ['ext' => 'svg', 'mime' => 'image/svg+xml'],
            'dxf' => ['ext' => 'dxf', 'mime' => 'application/dxf'],
            'dwg' => ['ext' => 'dwg', 'mime' => 'application/acad'],
            'pdf' => ['ext' => 'pdf', 'mime' => 'application/pdf'],
            'geometry' => ['ext' => 'json', 'mime' => 'application/json'],
            'preview' => ['ext' => 'png', 'mime' => 'image/png'],
        ];

        $conv = $this->General_model->getOne('photocad_conversions', ['id' => $id]);
        if (!$conv || !isset($extMap[$format]) || $conv->status !== 'complete') {
            $this->session->set_flashdata('error', 'File unavailable for download.');
            redirect('photocad/conversions');
        }

        $queryParams = [];
        if ($this->input->get('longest')) $queryParams['longest'] = (float)$this->input->get('longest');
        if ($this->input->get('units')) $queryParams['units'] = trim((string)$this->input->get('units', TRUE));
        if ($this->input->get('dxf_version') && $format === 'dxf') $queryParams['dxf_version'] = trim((string)$this->input->get('dxf_version', TRUE));

        $cached = json_decode((string)$conv->cached_files_json, true);
        $localRel = ($format === 'preview') ? $conv->preview_image_path : (is_array($cached) && isset($cached[$format]) ? $cached[$format] : null);
        $safeBase = preg_replace('/[^a-zA-Z0-9_-]+/', '-', (string)($conv->title ?: 'drawing')) ?: 'drawing';
        $filename = $safeBase . '.' . $extMap[$format]['ext'];

        if (empty($queryParams) && !empty($localRel) && is_file(FCPATH . $localRel)) {
            $body = file_get_contents(FCPATH . $localRel);
            header('Content-Type: ' . $extMap[$format]['mime']);
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Content-Length: ' . strlen($body));
            echo $body;
            exit;
        }

        if (empty($conv->photocad_job_id)) {
            $this->session->set_flashdata('error', 'PhotoCAD Job ID is missing.');
            redirect('photocad/conversion/' . $id);
        }

        $dl = $this->photocad_client->download_file($conv->photocad_job_id, $format, $queryParams);
        if (!$dl['ok']) {
            $this->session->set_flashdata('error', $dl['error_message'] ?: 'Download failed.');
            redirect('photocad/conversion/' . $id);
        }

        if (empty($queryParams)) {
            $outDir = FCPATH . 'uploads/photocad/outputs/' . $id . '/';
            if (!is_dir($outDir)) @mkdir($outDir, 0755, true);
            $relPath = 'uploads/photocad/outputs/' . $id . '/' . $format . '.' . $extMap[$format]['ext'];
            @file_put_contents(FCPATH . $relPath, $dl['body']);
            if ($format === 'preview') {
                $this->db->where('id', $id)->update('photocad_conversions', ['preview_image_path' => $relPath]);
            } else {
                if (!is_array($cached)) $cached = [];
                $cached[$format] = $relPath;
                $this->db->where('id', $id)->update('photocad_conversions', ['cached_files_json' => json_encode($cached, JSON_UNESCAPED_SLASHES)]);
            }
        }

        header('Content-Type: ' . ($dl['content_type'] ?: $extMap[$format]['mime']));
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($dl['body']));
        echo $dl['body'];
        exit;
    }

    public function delete_conversion($id = 0)
    {
        $id = (int)$id;
        $conv = $this->General_model->getOne('photocad_conversions', ['id' => $id]);
        if ($conv) {
            if (!empty($conv->photocad_job_id) && $conv->status !== 'processing') {
                $this->photocad_client->delete_conversion($conv->photocad_job_id);
            }
            if (!empty($conv->input_image_path) && is_file(FCPATH . $conv->input_image_path)) {
                @unlink(FCPATH . $conv->input_image_path);
            }
            $outDir = FCPATH . 'uploads/photocad/outputs/' . $id . '/';
            if (is_dir($outDir)) {
                foreach ((glob($outDir . '*') ?: []) as $f) {
                    if (is_file($f)) @unlink($f);
                }
                @rmdir($outDir);
            }
            $this->General_model->delete('photocad_conversions', ['id' => $id]);
            $this->session->set_flashdata('success', 'Conversion deleted.');
        }
        redirect('photocad/conversions');
    }
}
