<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('is_admin_logged_in')) {
            $this->session->set_flashdata('error', 'Please login to access the admin dashboard.');
            redirect('login');
        }
    }

    /**
     * Helper to format bytes into readable units
     */
    private function format_bytes($bytes, $precision = 1)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max((float)$bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    public function index()
    {
        $data['title'] = 'Dashboard';

        // Catalog statistics
        $data['total_categories'] = (int)$this->General_model->getCount('categories');
        $data['active_categories'] = (int)$this->General_model->getCount('categories', ['status' => 1]);
        $data['total_subcategories'] = (int)$this->General_model->getCount('subcategories');
        $data['active_subcategories'] = (int)$this->General_model->getCount('subcategories', ['status' => 1]);
        $data['total_file_types'] = (int)$this->General_model->getCount('file_types');
        $data['active_file_types'] = (int)$this->General_model->getCount('file_types', ['status' => 1]);
        $data['total_products'] = (int)$this->General_model->getCount('products');
        $data['active_products'] = (int)$this->General_model->getCount('products', ['status' => 1]);
        $data['inactive_products'] = max(0, $data['total_products'] - $data['active_products']);

        // Storage & Digital files statistics
        $storage_query = $this->db->select('COUNT(id) as total_files, COALESCE(SUM(file_size), 0) as total_bytes')
            ->get('product_files')
            ->row();
        $total_files = $storage_query ? (int)$storage_query->total_files : 0;
        $total_bytes = $storage_query ? (float)$storage_query->total_bytes : 0;
        $data['total_files'] = $total_files;
        $data['total_storage_formatted'] = $this->format_bytes($total_bytes);
        $data['total_storage_bytes'] = $total_bytes;

        // Chart Data 1: Products per Category
        $cat_chart_query = $this->db->query("
            SELECT c.name, COUNT(p.id) as product_count
            FROM categories c
            LEFT JOIN products p ON p.category_id = c.id
            GROUP BY c.id
            ORDER BY product_count DESC, c.name ASC
            LIMIT 7
        ")->result();
        $cat_labels = [];
        $cat_counts = [];
        foreach ($cat_chart_query as $row) {
            $cat_labels[] = $row->name;
            $cat_counts[] = (int)$row->product_count;
        }
        $data['cat_labels'] = $cat_labels;
        $data['cat_counts'] = $cat_counts;

        // Chart Data 2: File Formats Distribution
        $format_chart_query = $this->db->query("
            SELECT ft.name, ft.extension, COUNT(pf.id) as file_count
            FROM file_types ft
            LEFT JOIN product_files pf ON pf.file_type_id = ft.id
            GROUP BY ft.id
            ORDER BY file_count DESC, ft.name ASC
        ")->result();
        $format_labels = [];
        $format_counts = [];
        $format_extensions = [];
        foreach ($format_chart_query as $row) {
            $format_labels[] = strtoupper(ltrim($row->extension, '.')) . ' (' . $row->name . ')';
            $format_extensions[] = strtoupper(ltrim($row->extension, '.'));
            $format_counts[] = (int)$row->file_count;
        }
        $data['format_labels'] = $format_labels;
        $data['format_extensions'] = $format_extensions;
        $data['format_counts'] = $format_counts;
        $data['top_formats'] = $format_chart_query;

        // Recent Products with joined categories and attached formats
        $this->db->select('p.*, c.name as category_name, s.name as subcategory_name');
        $this->db->from('products p');
        $this->db->join('categories c', 'c.id = p.category_id', 'left');
        $this->db->join('subcategories s', 's.id = p.subcategory_id', 'left');
        $this->db->order_by('p.id', 'DESC');
        $this->db->limit(5);
        $recent_products = $this->db->get()->result();

        if (!empty($recent_products)) {
            $prodIds = array_map(function ($p) { return (int)$p->id; }, $recent_products);
            $allFiles = $this->db->select('pf.product_id, pf.id, pf.file_name, pf.file_size, ft.extension, ft.name as format_name')
                ->from('product_files pf')
                ->join('file_types ft', 'ft.id = pf.file_type_id', 'left')
                ->where_in('pf.product_id', $prodIds)
                ->get()->result();
            $filesByProd = [];
            foreach ($allFiles as $af) {
                $filesByProd[(int)$af->product_id][] = $af;
            }
            foreach ($recent_products as $prod) {
                $prod->files = isset($filesByProd[(int)$prod->id]) ? $filesByProd[(int)$prod->id] : [];
            }
        }
        $data['recent_products'] = $recent_products;

        // Recent categories with product count
        $data['recent_categories'] = $this->db->query("
            SELECT c.*, (SELECT COUNT(id) FROM products WHERE category_id = c.id) as product_count
            FROM categories c
            ORDER BY c.id DESC
            LIMIT 5
        ")->result();

        // Recent subcategories with parent category
        $this->db->select('s.*, c.name as category_name');
        $this->db->from('subcategories s');
        $this->db->join('categories c', 'c.id = s.category_id', 'inner');
        $this->db->order_by('s.id', 'DESC');
        $this->db->limit(5);
        $data['recent_subcategories'] = $this->db->get()->result();

        // PhotoCAD & Credits Statistics (non-blocking: use cached account or load via AJAX)
        $this->load->model('Credit_model');
        $data['photocad_settings'] = $this->Credit_model->get_photocad_settings();
        $cachedAcc = $this->session->userdata('pc_account_cache');
        $data['photocad_account'] = (is_array($cachedAcc) && isset($cachedAcc['ts']) && (time() - (int)$cachedAcc['ts']) < 120)
            ? $cachedAcc['res']
            : null;

        $userCreditsRow = $this->db->select('COALESCE(SUM(credits), 0) as credits_left')
            ->where('role', 0)
            ->get('users')->row();
        $allocatedRow = $this->db->select('COALESCE(SUM(amount), 0) as total_allocated')
            ->where('type', 'credit')
            ->get('credit_transactions')->row();
        $spentRow = $this->db->select('COALESCE(SUM(amount), 0) as total_spent')
            ->where(['type' => 'debit', 'source' => 'photocad_convert'])
            ->get('credit_transactions')->row();
        $refundedRow = $this->db->select('COALESCE(SUM(amount), 0) as total_refunded')
            ->where('type', 'refund')
            ->get('credit_transactions')->row();

        $creditsAllocated = $allocatedRow ? (int)$allocatedRow->total_allocated : 0;
        $creditsSpent = $spentRow ? (int)$spentRow->total_spent : 0;
        $creditsRefunded = $refundedRow ? (int)$refundedRow->total_refunded : 0;
        $creditsLeft = $userCreditsRow ? (int)$userCreditsRow->credits_left : 0;
        $creditsNetUsed = max(0, $creditsSpent - $creditsRefunded);

        $data['pc_credits_allocated'] = $creditsAllocated;
        $data['pc_credits_used'] = $creditsNetUsed;
        $data['pc_credits_left'] = $creditsLeft;
        $data['pc_credits_refunded'] = $creditsRefunded;

        $data['pc_total_conversions'] = (int)$this->db->count_all('photocad_conversions');
        $data['pc_complete_conversions'] = (int)$this->db->where('status', 'complete')->count_all_results('photocad_conversions');
        $data['pc_processing_conversions'] = (int)$this->db->where('status', 'processing')->count_all_results('photocad_conversions');
        $data['pc_failed_conversions'] = (int)$this->db->where('status', 'failed')->count_all_results('photocad_conversions');
        $data['pc_pending_purchases'] = (int)$this->db->where('status', 'pending')->count_all_results('credit_purchases');

        $data['total_users'] = (int)$this->db->where('role', 0)->count_all_results('users');
        $data['active_users'] = (int)$this->db->where(['role' => 0, 'status' => 1])->count_all_results('users');

        $data['recent_conversions'] = $this->db->select('pc.*, u.name as user_name')
            ->from('photocad_conversions pc')
            ->join('users u', 'u.id = pc.user_id', 'left')
            ->order_by('pc.id', 'DESC')
            ->limit(5)
            ->get()->result();

        $this->load->view('header_view', $data);
        $this->load->view('dashboard_view', $data);
        $this->load->view('footer_view');
    }

    /**
     * AJAX: Real-time PhotoCAD Master Account Credit Fetch
     */
    public function photocad_account()
    {
        header('Content-Type: application/json; charset=utf-8');
        $forceRefresh = $this->input->get('refresh') === '1';
        $cachedAcc = $this->session->userdata('pc_account_cache');
        if (!$forceRefresh && is_array($cachedAcc) && isset($cachedAcc['ts']) && (time() - (int)$cachedAcc['ts']) < 60 && !empty($cachedAcc['payload'])) {
            echo json_encode($cachedAcc['payload']);
            exit;
        }

        $this->load->model('Credit_model');
        $this->load->library('Photocad_client');

        $settings = $this->Credit_model->get_photocad_settings();
        $res = $this->photocad_client->get_account();

        if (!empty($res['ok']) && is_array($res['data'])) {
            $acc = $res['data'];
            $paidLeft = (int)($acc['credits']['total'] ?? 0);
            $freeLeft = (int)($acc['free_conversions']['remaining'] ?? 0);
            $used = (int)($acc['ceiling']['used'] ?? 0);
            $left = $paidLeft + $freeLeft;
            $total = $left + $used;

            $payload = [
                'status' => true,
                'data' => [
                    'left' => $left,
                    'total' => $total,
                    'used' => $used,
                    'paid_credits' => $paidLeft,
                    'subscription_credits' => (int)($acc['credits']['subscription'] ?? 0),
                    'api_credits' => (int)($acc['credits']['api'] ?? 0),
                    'free_remaining' => $freeLeft,
                    'free_granted' => (int)($acc['free_conversions']['granted'] ?? 0),
                    'ceiling_limit' => $acc['ceiling']['limit'] ?? null,
                    'plan' => ucfirst((string)($acc['plan'] ?? 'free')),
                    'key_prefix' => substr((string)$settings->api_key, 0, 14) . '...',
                ],
            ];
            $this->session->set_userdata('pc_account_cache', [
                'ts' => time(),
                'res' => $res,
                'payload' => $payload,
            ]);
            echo json_encode($payload);
            exit;
        }

        echo json_encode([
            'status' => false,
            'message' => $res['error_message'] ?? 'Unable to fetch PhotoCAD account balance.',
        ]);
        exit;
    }
}
