<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api extends CI_Controller
{
    protected $auth_user = null;

    public function __construct()
    {
        parent::__construct();

        // Allow CORS
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Authorization, Content-Type, X-Requested-With');
        header('Access-Control-Expose-Headers: Content-Disposition');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
        header('Content-Type: application/json; charset=utf-8');

        // Handle preflight requests
        if ($this->input->method(TRUE) === 'OPTIONS') {
            http_response_code(200);
            exit;
        }

        $this->load->library('JWT', null, 'jwt');
        $this->load->model('Credit_model');
    }

    /**
     * Send standard JSON response
     */
    protected function json_response($status = true, $message = '', $data = null, $http_code = 200)
    {
        http_response_code($http_code);
        $response = [
            'status' => (bool)$status,
            'message' => $message,
            'data' => $data
        ];
        echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Parse input from either application/json or x-www-form-urlencoded / GET
     */
    protected function get_request_data()
    {
        $raw = file_get_contents('php://input');
        $json = json_decode($raw, true);
        if (is_array($json)) {
            return $json;
        }
        return array_merge($this->input->get(), $this->input->post());
    }

    /**
     * Verify JWT authentication
     */
    protected function authenticate($required_role = null)
    {
        $token = $this->jwt->get_bearer_token();
        if (empty($token)) {
            $this->json_response(false, 'Authorization token is required (Bearer token)', null, 401);
        }

        $payload = $this->jwt->verify_token($token);
        if (!$payload || empty($payload->user_id)) {
            $this->json_response(false, 'Invalid or expired JWT token', null, 401);
        }

        $user = $this->General_model->getOne('users', ['id' => $payload->user_id]);
        if (!$user) {
            $this->json_response(false, 'User not found', null, 401);
        }

        if ((int)$user->status !== 1) {
            $this->json_response(false, 'Your account is deactivated. Please contact support.', null, 403);
        }

        if ($required_role !== null && (int)$user->role !== (int)$required_role) {
            $this->json_response(false, 'Forbidden: Insufficient privileges', null, 403);
        }

        $this->auth_user = $user;
        return $user;
    }

    // =========================================================================
    // AUTHENTICATION APIs
    // =========================================================================

    /**
     * User / Admin Login
     * POST /api/login
     */
    public function login()
    {
        $req = $this->get_request_data();
        $email = isset($req['email']) ? strtolower(trim($req['email'])) : '';
        $password = isset($req['password']) ? trim($req['password']) : '';

        if (empty($email) || empty($password)) {
            $this->json_response(false, 'Email and password are required', null, 400);
        }

        $user = $this->db->where('LOWER(email)', $email)->get('users')->row();
        if (!$user) {
            $this->json_response(false, 'Invalid email or password', null, 401);
        }

        // Verify password
        $valid = false;
        if (password_verify($password, $user->password)) {
            $valid = true;
        } elseif (md5($password) === $user->password) {
            $valid = true;
        } elseif ($password === $user->password) {
            $valid = true;
        }

        if (!$valid) {
            $this->json_response(false, 'Invalid email or password', null, 401);
        }

        if ((int)$user->status !== 1) {
            $this->json_response(false, 'Your account is inactive. Please contact administrator.', null, 403);
        }

        // Generate JWT token (30 days expiry)
        $token_payload = [
            'user_id' => (int)$user->id,
            'email' => $user->email,
            'role' => (int)$user->role
        ];
        $token = $this->jwt->generate_token($token_payload, 2592000);

        $userData = [
            'id' => (int)$user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'profile_image' => !empty($user->profile_image) ? base_url($user->profile_image) : null,
            'role' => (int)$user->role,
            'role_label' => ((int)$user->role === 1) ? 'Admin' : 'User',
            'status' => (int)$user->status,
            'credits' => isset($user->credits) ? (int)$user->credits : 0,
            'created_at' => $user->created_at
        ];

        $this->json_response(true, 'Login successful', [
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $userData
        ]);
    }

    /**
     * User Registration
     * POST /api/register
     */
    public function register()
    {
        $req = $this->get_request_data();
        $name = isset($req['name']) ? trim($req['name']) : '';
        $email = isset($req['email']) ? strtolower(trim($req['email'])) : '';
        $password = isset($req['password']) ? trim($req['password']) : '';
        $phone = isset($req['phone']) && trim($req['phone']) !== '' ? trim($req['phone']) : null;
        $address = isset($req['address']) && trim($req['address']) !== '' ? trim($req['address']) : null;

        if (empty($name) || empty($email) || empty($password)) {
            $this->json_response(false, 'Name, email and password are required', null, 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json_response(false, 'Please provide a valid email address', null, 400);
        }

        if (strlen($password) < 6) {
            $this->json_response(false, 'Password must be at least 6 characters long', null, 400);
        }

        $existing = $this->db->where('LOWER(email)', $email)->get('users')->row();
        if ($existing) {
            $this->json_response(false, 'Email is already registered', null, 409);
        }

        $data = [
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'phone' => $phone,
            'address' => $address,
            'profile_image' => null,
            'role' => 0, // Default User
            'status' => 1 // Active
        ];

        $userId = $this->General_model->insert('users', $data);
        if (!$userId) {
            $this->json_response(false, 'Failed to create user account', null, 500);
        }

        $signupBonus = $this->Credit_model->grant_signup_credits($userId);
        $startingCredits = isset($signupBonus['balance_after']) ? (int)$signupBonus['balance_after'] : 0;

        $token_payload = [
            'user_id' => (int)$userId,
            'email' => $email,
            'role' => 0
        ];
        $token = $this->jwt->generate_token($token_payload, 2592000);

        $userData = [
            'id' => (int)$userId,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'profile_image' => null,
            'role' => 0,
            'role_label' => 'User',
            'status' => 1,
            'credits' => $startingCredits,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->json_response(true, 'Registration successful', [
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $userData
        ], 201);
    }

    /**
     * Get Current Profile (JWT Protected)
     * GET /api/get_profile
     */
    public function get_profile()
    {
        $user = $this->authenticate();

        $userData = [
            'id' => (int)$user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'profile_image' => !empty($user->profile_image) ? base_url($user->profile_image) : null,
            'role' => (int)$user->role,
            'role_label' => ((int)$user->role === 1) ? 'Admin' : 'User',
            'status' => (int)$user->status,
            'credits' => isset($user->credits) ? (int)$user->credits : 0,
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at
        ];

        $this->json_response(true, 'Profile retrieved successfully', $userData);
    }

    // =========================================================================
    // CATEGORY APIs
    // =========================================================================

    /**
     * Get Categories List (Indexed & Paginated)
     * GET/POST /api/get_category_list
     */
    public function get_category_list()
    {
        $req = $this->get_request_data();
        $page = isset($req['page']) ? max(1, (int)$req['page']) : 1;
        $limit = isset($req['limit']) ? min(100, max(1, (int)$req['limit'])) : 20;
        $offset = ($page - 1) * $limit;
        $search = isset($req['search']) ? trim($req['search']) : '';
        $status = isset($req['status']) ? (int)$req['status'] : 1; // Default active only

        $this->db->start_cache();
        $this->db->from('categories');
        if ($status !== -1) {
            $this->db->where('status', $status);
        }
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('name', $search);
            $this->db->or_like('description', $search);
            $this->db->group_end();
        }
        $this->db->stop_cache();

        $total = $this->db->count_all_results();

        $this->db->select('id, name, slug, image, description, status, created_at, updated_at');
        $this->db->order_by('id', 'DESC');
        $this->db->limit($limit, $offset);
        $categories = $this->db->get()->result_array();
        $this->db->flush_cache();

        // Format image URLs and subcategory counts
        foreach ($categories as &$cat) {
            $cat['id'] = (int)$cat['id'];
            $cat['status'] = (int)$cat['status'];
            $cat['image_url'] = !empty($cat['image']) ? base_url($cat['image']) : null;
            // Count active subcategories
            $subCount = $this->db->where(['category_id' => $cat['id'], 'status' => 1])->count_all_results('subcategories');
            $cat['subcategories_count'] = (int)$subCount;
        }

        $this->json_response(true, 'Category list fetched successfully', [
            'total' => (int)$total,
            'page' => (int)$page,
            'limit' => (int)$limit,
            'total_pages' => ceil($total / $limit),
            'categories' => $categories
        ]);
    }

    /**
     * Get Category Detail with its Subcategories
     * GET/POST /api/get_category_detail
     */
    public function get_category_detail()
    {
        $req = $this->get_request_data();
        $id = isset($req['id']) ? (int)$req['id'] : 0;
        $slug = isset($req['slug']) ? trim($req['slug']) : '';

        if ($id <= 0 && empty($slug)) {
            $this->json_response(false, 'Category id or slug is required', null, 400);
        }

        $where = [];
        if ($id > 0) {
            $where['id'] = $id;
        } else {
            $where['slug'] = $slug;
        }

        $category = $this->General_model->getOne('categories', $where);
        if (!$category) {
            $this->json_response(false, 'Category not found', null, 404);
        }

        $categoryData = (array)$category;
        $categoryData['id'] = (int)$categoryData['id'];
        $categoryData['status'] = (int)$categoryData['status'];
        $categoryData['image_url'] = !empty($categoryData['image']) ? base_url($categoryData['image']) : null;

        // Fetch active subcategories for this category
        $subcategories = $this->General_model->getData('subcategories', 'id, category_id, name, slug, image, description, status, created_at', [
            'category_id' => $categoryData['id'],
            'status' => 1
        ]);

        foreach ($subcategories as &$sub) {
            $sub['id'] = (int)$sub['id'];
            $sub['category_id'] = (int)$sub['category_id'];
            $sub['status'] = (int)$sub['status'];
            $sub['image_url'] = !empty($sub['image']) ? base_url($sub['image']) : null;
        }

        $categoryData['subcategories'] = $subcategories;

        $this->json_response(true, 'Category detail fetched successfully', $categoryData);
    }

    // =========================================================================
    // SUBCATEGORY APIs
    // =========================================================================

    /**
     * Get Subcategory List (Indexed & Paginated)
     * GET/POST /api/get_subcategory_list
     */
    public function get_subcategory_list()
    {
        $req = $this->get_request_data();
        $page = isset($req['page']) ? max(1, (int)$req['page']) : 1;
        $limit = isset($req['limit']) ? min(100, max(1, (int)$req['limit'])) : 20;
        $offset = ($page - 1) * $limit;
        $category_id = isset($req['category_id']) ? (int)$req['category_id'] : 0;
        $search = isset($req['search']) ? trim($req['search']) : '';
        $status = isset($req['status']) ? (int)$req['status'] : 1;

        $this->db->start_cache();
        $this->db->from('subcategories s');
        $this->db->join('categories c', 'c.id = s.category_id', 'inner');
        if ($status !== -1) {
            $this->db->where('s.status', $status);
        }
        if ($category_id > 0) {
            $this->db->where('s.category_id', $category_id);
        }
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('s.name', $search);
            $this->db->or_like('c.name', $search);
            $this->db->or_like('s.description', $search);
            $this->db->group_end();
        }
        $this->db->stop_cache();

        $total = $this->db->count_all_results();

        $this->db->select('s.id, s.category_id, c.name as category_name, c.slug as category_slug, s.name, s.slug, s.image, s.description, s.status, s.created_at, s.updated_at');
        $this->db->order_by('s.id', 'DESC');
        $this->db->limit($limit, $offset);
        $subcategories = $this->db->get()->result_array();
        $this->db->flush_cache();

        foreach ($subcategories as &$sub) {
            $sub['id'] = (int)$sub['id'];
            $sub['category_id'] = (int)$sub['category_id'];
            $sub['status'] = (int)$sub['status'];
            $sub['image_url'] = !empty($sub['image']) ? base_url($sub['image']) : null;
        }

        $this->json_response(true, 'Subcategory list fetched successfully', [
            'total' => (int)$total,
            'page' => (int)$page,
            'limit' => (int)$limit,
            'total_pages' => ceil($total / $limit),
            'subcategories' => $subcategories
        ]);
    }

    /**
     * Get Subcategory Detail
     * GET/POST /api/get_subcategory_detail
     */
    public function get_subcategory_detail()
    {
        $req = $this->get_request_data();
        $id = isset($req['id']) ? (int)$req['id'] : 0;
        $slug = isset($req['slug']) ? trim($req['slug']) : '';

        if ($id <= 0 && empty($slug)) {
            $this->json_response(false, 'Subcategory id or slug is required', null, 400);
        }

        $this->db->select('s.*, c.name as category_name, c.slug as category_slug');
        $this->db->from('subcategories s');
        $this->db->join('categories c', 'c.id = s.category_id', 'inner');

        if ($id > 0) {
            $this->db->where('s.id', $id);
        } else {
            $this->db->where('s.slug', $slug);
        }

        $sub = $this->db->get()->row_array();
        if (!$sub) {
            $this->json_response(false, 'Subcategory not found', null, 404);
        }

        $sub['id'] = (int)$sub['id'];
        $sub['category_id'] = (int)$sub['category_id'];
        $sub['status'] = (int)$sub['status'];
        $sub['image_url'] = !empty($sub['image']) ? base_url($sub['image']) : null;

        $this->json_response(true, 'Subcategory detail fetched successfully', $sub);
    }

    /**
     * Get Subcategories by Category ID or Slug
     * GET/POST /api/get_subcategory_by_category
     */
    public function get_subcategory_by_category()
    {
        $req = $this->get_request_data();
        $category_id = isset($req['category_id']) ? (int)$req['category_id'] : 0;
        $category_slug = isset($req['category_slug']) ? trim($req['category_slug']) : '';

        if ($category_id <= 0 && empty($category_slug)) {
            $this->json_response(false, 'category_id or category_slug is required', null, 400);
        }

        // If slug provided, get category ID
        if ($category_id <= 0 && !empty($category_slug)) {
            $category = $this->General_model->getOne('categories', ['slug' => $category_slug]);
            if (!$category) {
                $this->json_response(false, 'Category not found', null, 404);
            }
            $category_id = (int)$category->id;
            $category_name = $category->name;
        } else {
            $category = $this->General_model->getOne('categories', ['id' => $category_id]);
            if (!$category) {
                $this->json_response(false, 'Category not found', null, 404);
            }
            $category_name = $category->name;
        }

        $subcategories = $this->General_model->getData('subcategories', 'id, category_id, name, slug, image, description, status, created_at', [
            'category_id' => $category_id,
            'status' => 1
        ]);

        foreach ($subcategories as &$sub) {
            $sub['id'] = (int)$sub['id'];
            $sub['category_id'] = (int)$sub['category_id'];
            $sub['status'] = (int)$sub['status'];
            $sub['image_url'] = !empty($sub['image']) ? base_url($sub['image']) : null;
        }

        $this->json_response(true, 'Subcategories fetched successfully', [
            'category_id' => $category_id,
            'category_name' => $category_name,
            'total' => count($subcategories),
            'subcategories' => $subcategories
        ]);
    }

    // =========================================================================
    // PRODUCT APIs
    // =========================================================================

    /**
     * Get Product List
     * GET /api/get_product_list
     */
    public function get_product_list()
    {
        $req = $this->get_request_data();
        $page = isset($req['page']) ? max(1, (int)$req['page']) : 1;
        $per_page = isset($req['per_page']) ? max(1, min(100, (int)$req['per_page'])) : 10;
        $offset = ($page - 1) * $per_page;

        $category_id = isset($req['category_id']) ? (int)$req['category_id'] : 0;
        $subcategory_id = isset($req['subcategory_id']) ? (int)$req['subcategory_id'] : 0;
        $category_slug = isset($req['category_slug']) ? trim($req['category_slug']) : '';
        $subcategory_slug = isset($req['subcategory_slug']) ? trim($req['subcategory_slug']) : '';
        $file_type_id = isset($req['file_type_id']) ? (int)$req['file_type_id'] : 0;
        $search = isset($req['search']) ? trim($req['search']) : '';

        if ($category_id <= 0 && !empty($category_slug)) {
            $catObj = $this->General_model->getOne('categories', ['slug' => $category_slug]);
            if ($catObj) {
                $category_id = (int)$catObj->id;
            }
        }
        if ($subcategory_id <= 0 && !empty($subcategory_slug)) {
            $subObj = $this->General_model->getOne('subcategories', ['slug' => $subcategory_slug]);
            if ($subObj) {
                $subcategory_id = (int)$subObj->id;
            }
        }

        // Total count
        $this->db->from('products p');
        $this->db->where('p.status', 1);
        if ($category_id > 0) {
            $this->db->where('p.category_id', $category_id);
        }
        if ($subcategory_id > 0) {
            $this->db->where('p.subcategory_id', $subcategory_id);
        }
        if ($file_type_id > 0) {
            $this->db->where('p.id IN (SELECT product_id FROM product_files WHERE file_type_id = ' . $file_type_id . ')');
        }
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('p.name', $search);
            $this->db->or_like('p.description', $search);
            $this->db->group_end();
        }
        $total_rows = $this->db->count_all_results();

        // Data query
        $this->db->select('p.id, p.category_id, p.subcategory_id, p.name, p.slug, p.description, p.image, p.status, p.created_at, c.name as category_name, c.slug as category_slug, s.name as subcategory_name, s.slug as subcategory_slug');
        $this->db->from('products p');
        $this->db->join('categories c', 'c.id = p.category_id', 'left');
        $this->db->join('subcategories s', 's.id = p.subcategory_id', 'left');
        $this->db->where('p.status', 1);

        if ($category_id > 0) {
            $this->db->where('p.category_id', $category_id);
        }
        if ($subcategory_id > 0) {
            $this->db->where('p.subcategory_id', $subcategory_id);
        }
        if ($file_type_id > 0) {
            $this->db->where('p.id IN (SELECT product_id FROM product_files WHERE file_type_id = ' . $file_type_id . ')');
        }
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('p.name', $search);
            $this->db->or_like('p.description', $search);
            $this->db->group_end();
        }

        $this->db->order_by('p.id', 'DESC');
        $this->db->limit($per_page, $offset);
        $products = $this->db->get()->result_array();

        // Attach file types
        foreach ($products as &$prod) {
            $prod['id'] = (int)$prod['id'];
            $prod['category_id'] = (int)$prod['category_id'];
            $prod['subcategory_id'] = (int)$prod['subcategory_id'];
            $prod['status'] = (int)$prod['status'];
            $prod['image_url'] = !empty($prod['image']) ? base_url($prod['image']) : null;

            $this->db->select('pf.id, pf.file_type_id, pf.file_name, pf.file_size, ft.name as file_type_name, ft.extension');
            $this->db->from('product_files pf');
            $this->db->join('file_types ft', 'ft.id = pf.file_type_id', 'inner');
            $this->db->where('pf.product_id', $prod['id']);
            $prod['available_file_types'] = $this->db->get()->result_array();
        }

        $this->json_response(true, 'Products fetched successfully', [
            'total' => $total_rows,
            'page' => $page,
            'per_page' => $per_page,
            'total_pages' => ($total_rows > 0) ? (int)ceil($total_rows / $per_page) : 1,
            'products' => $products
        ]);
    }

    /**
     * Get Product Detail
     * GET /api/get_product_detail
     */
    public function get_product_detail()
    {
        $req = $this->get_request_data();
        $product_id = isset($req['product_id']) ? (int)$req['product_id'] : 0;
        $product_slug = isset($req['product_slug']) ? trim($req['product_slug']) : '';

        if ($product_id <= 0 && empty($product_slug)) {
            $this->json_response(false, 'product_id or product_slug is required', null, 400);
        }

        $this->db->select('p.*, c.name as category_name, c.slug as category_slug, s.name as subcategory_name, s.slug as subcategory_slug');
        $this->db->from('products p');
        $this->db->join('categories c', 'c.id = p.category_id', 'left');
        $this->db->join('subcategories s', 's.id = p.subcategory_id', 'left');

        if ($product_id > 0) {
            $this->db->where('p.id', $product_id);
        } else {
            $this->db->where('p.slug', $product_slug);
        }
        $product = $this->db->get()->row_array();

        if (!$product) {
            $this->json_response(false, 'Product not found', null, 404);
        }

        $product['id'] = (int)$product['id'];
        $product['category_id'] = (int)$product['category_id'];
        $product['subcategory_id'] = (int)$product['subcategory_id'];
        $product['status'] = (int)$product['status'];
        $product['image_url'] = !empty($product['image']) ? base_url($product['image']) : null;

        // Fetch attached files with download URLs
        $this->db->select('pf.id, pf.file_type_id, pf.file_path, pf.file_name, pf.file_size, pf.created_at, ft.name as file_type_name, ft.extension');
        $this->db->from('product_files pf');
        $this->db->join('file_types ft', 'ft.id = pf.file_type_id', 'inner');
        $this->db->where('pf.product_id', $product['id']);
        $files = $this->db->get()->result_array();

        foreach ($files as &$f) {
            $f['id'] = (int)$f['id'];
            $f['file_type_id'] = (int)$f['file_type_id'];
            $f['file_size'] = (int)$f['file_size'];
            $f['download_url'] = base_url($f['file_path']);
        }
        $product['files'] = $files;

        $this->json_response(true, 'Product detail fetched successfully', $product);
    }

    /**
     * Get Active File Types List
     * GET/POST /api/get_file_type_list
     */
    public function get_file_type_list()
    {
        $file_types = $this->General_model->getData('file_types', 'id, name, extension, mime_type, status', [
            'status' => 1
        ]);

        foreach ($file_types as &$ft) {
            $ft['id'] = (int)$ft['id'];
            $ft['status'] = (int)$ft['status'];
        }

        $this->json_response(true, 'File types fetched successfully', [
            'total' => count($file_types),
            'file_types' => $file_types
        ]);
    }

    // =========================================================================
    // PHOTOCAD & CREDIT SYSTEM APIs
    // =========================================================================

    private function format_plan_row($plan)
    {
        $features = json_decode((string)$plan['features'], true);
        return [
            'id' => (int)$plan['id'],
            'name' => $plan['name'],
            'slug' => $plan['slug'],
            'tagline' => $plan['tagline'],
            'plan_type' => $plan['plan_type'],
            'billing_cycle' => $plan['billing_cycle'],
            'credits' => (int)$plan['credits'],
            'price' => (float)$plan['price'],
            'currency' => $plan['currency'],
            'validity_days' => $plan['validity_days'] !== null ? (int)$plan['validity_days'] : null,
            'features' => is_array($features) ? $features : [],
            'is_popular' => (bool)$plan['is_popular'],
            'sort_order' => (int)$plan['sort_order'],
        ];
    }

    private function format_conversion_row($conv)
    {
        $c = (array)$conv;
        $cached = json_decode((string)$c['cached_files_json'], true);
        return [
            'id' => (int)$c['id'],
            'user_id' => (int)$c['user_id'],
            'photocad_job_id' => $c['photocad_job_id'],
            'title' => $c['title'] ?: ($c['original_filename'] ?: 'PhotoCAD Conversion #' . $c['id']),
            'original_filename' => $c['original_filename'],
            'input_image_url' => !empty($c['input_image_path']) ? base_url($c['input_image_path']) : null,
            'preview_url' => !empty($c['preview_image_path']) ? base_url($c['preview_image_path']) : null,
            'detailed' => (bool)$c['detailed'],
            'remove_background' => (bool)$c['remove_background'],
            'pdf_page' => $c['pdf_page'] !== null ? (int)$c['pdf_page'] : null,
            'is_sandbox' => (bool)$c['is_sandbox'],
            'sandbox_sample' => $c['sandbox_sample'],
            'status' => $c['status'],
            'width_mm' => $c['width_mm'] !== null ? (float)$c['width_mm'] : null,
            'height_mm' => $c['height_mm'] !== null ? (float)$c['height_mm'] : null,
            'credits_charged' => (int)$c['credits_charged'],
            'credit_refunded' => (bool)$c['credit_refunded'],
            'cached_formats' => is_array($cached) ? array_keys($cached) : [],
            'error_code' => $c['error_code'],
            'error_message' => $c['error_message'],
            'created_at' => $c['created_at'],
            'completed_at' => $c['completed_at'],
        ];
    }

    /**
     * Public PhotoCAD Plans & Safe Config
     * GET /api/get_credit_plans
     */
    public function get_credit_plans()
    {
        $settings = $this->Credit_model->get_photocad_settings();
        $rows = $this->db->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('credit_plans')
            ->result_array();

        $plans = array_map([$this, 'format_plan_row'], $rows);

        $this->json_response(true, 'Credit plans fetched successfully', [
            'plans' => $plans,
            'config' => [
                'is_enabled' => (bool)$settings->is_enabled,
                'sandbox_mode' => (bool)$settings->sandbox_mode,
                'sandbox_sample' => $settings->sandbox_sample,
                'default_signup_credits' => (int)$settings->default_signup_credits,
                'auto_approve_purchases' => (bool)$settings->auto_approve_purchases,
                'max_file_size_mb' => (float)$settings->max_file_size_mb,
            ],
        ]);
    }

    /**
     * User PhotoCAD Dashboard (JWT Protected)
     * GET /api/photocad_dashboard
     */
    public function photocad_dashboard()
    {
        $user = $this->authenticate();
        $settings = $this->Credit_model->get_photocad_settings();

        $totalConv = (int)$this->db->where('user_id', $user->id)->count_all_results('photocad_conversions');
        $completeConv = (int)$this->db->where(['user_id' => $user->id, 'status' => 'complete'])->count_all_results('photocad_conversions');
        $processingConv = (int)$this->db->where(['user_id' => $user->id, 'status' => 'processing'])->count_all_results('photocad_conversions');
        $failedConv = (int)$this->db->where(['user_id' => $user->id, 'status' => 'failed'])->count_all_results('photocad_conversions');

        $spentRow = $this->db->select('COALESCE(SUM(amount), 0) as total')
            ->where(['user_id' => $user->id, 'type' => 'debit', 'source' => 'photocad_convert'])
            ->get('credit_transactions')->row();
        $refundRow = $this->db->select('COALESCE(SUM(amount), 0) as total')
            ->where(['user_id' => $user->id, 'type' => 'refund'])
            ->get('credit_transactions')->row();

        $purchases = $this->db->where('user_id', $user->id)
            ->order_by('id', 'DESC')
            ->limit(25)
            ->get('credit_purchases')
            ->result_array();

        foreach ($purchases as &$p) {
            $p['id'] = (int)$p['id'];
            $p['plan_id'] = $p['plan_id'] !== null ? (int)$p['plan_id'] : null;
            $p['credits_granted'] = (int)$p['credits_granted'];
            $p['amount_paid'] = (float)$p['amount_paid'];
        }

        $latestPlan = null;
        foreach ($purchases as $p) {
            if ($p['status'] === 'approved') {
                $latestPlan = $p;
                break;
            }
        }
        // A credit-pack plan stays active only while the user still has credits left
        $activePlan = ((int)$user->credits > 0) ? $latestPlan : null;

        $transactions = $this->db->where('user_id', $user->id)
            ->order_by('id', 'DESC')
            ->limit(40)
            ->get('credit_transactions')
            ->result_array();

        foreach ($transactions as &$tx) {
            $tx['id'] = (int)$tx['id'];
            $tx['amount'] = (int)$tx['amount'];
            $tx['balance_after'] = (int)$tx['balance_after'];
        }

        $planRows = $this->db->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('credit_plans')
            ->result_array();
        $plans = array_map([$this, 'format_plan_row'], $planRows);

        $this->json_response(true, 'Dashboard fetched successfully', [
            'user' => [
                'id' => (int)$user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'credits' => (int)$user->credits,
                'created_at' => $user->created_at,
            ],
            'stats' => [
                'credits_remaining' => (int)$user->credits,
                'total_conversions' => $totalConv,
                'completed_conversions' => $completeConv,
                'processing_conversions' => $processingConv,
                'failed_conversions' => $failedConv,
                'total_credits_spent' => $spentRow ? (int)$spentRow->total : 0,
                'total_credits_refunded' => $refundRow ? (int)$refundRow->total : 0,
            ],
            'active_plan' => $activePlan,
            'latest_plan' => $latestPlan,
            'purchases' => $purchases,
            'transactions' => $transactions,
            'plans' => $plans,
            'config' => [
                'is_enabled' => (bool)$settings->is_enabled,
                'sandbox_mode' => (bool)$settings->sandbox_mode,
                'auto_approve_purchases' => (bool)$settings->auto_approve_purchases,
                'max_file_size_mb' => (float)$settings->max_file_size_mb,
            ],
        ]);
    }

    /**
     * Purchase / Request a Credit Plan (JWT Protected)
     * POST /api/photocad_purchase_plan
     */
    public function photocad_purchase_plan()
    {
        $user = $this->authenticate();
        if ($this->input->method(TRUE) !== 'POST') {
            $this->json_response(false, 'POST method required', null, 405);
        }

        $req = $this->get_request_data();
        $plan_id = isset($req['plan_id']) ? (int)$req['plan_id'] : 0;
        $payment_ref = isset($req['payment_ref']) ? trim((string)$req['payment_ref']) : null;

        if ($plan_id <= 0) {
            $this->json_response(false, 'plan_id is required', null, 400);
        }

        $plan = $this->General_model->getOne('credit_plans', ['id' => $plan_id, 'status' => 1]);
        if (!$plan) {
            $this->json_response(false, 'Selected credit plan not found or inactive', null, 404);
        }

        $settings = $this->Credit_model->get_photocad_settings();
        $autoApprove = (int)$settings->auto_approve_purchases === 1;

        if ($autoApprove) {
            $pool = $this->Credit_model->get_real_credit_pool();
            if (!$pool['ok']) {
                $this->json_response(false, 'Unable to verify platform PhotoCAD credits right now. Please try again later.', ['code' => 'api_error'], 503);
            }
            if ($pool['master_remaining'] <= 0 || $pool['available_to_allocate'] < (int)$plan->credits) {
                $this->json_response(false, 'Credit is finished! Platform PhotoCAD credits are currently exhausted. Please contact support to recharge.', [
                    'code' => 'credit_finished',
                    'available_credits' => (int)$pool['available_to_allocate'],
                ], 402);
            }
        }

        $expiresAt = null;
        if (!empty($plan->validity_days) && (int)$plan->validity_days > 0) {
            $expiresAt = date('Y-m-d H:i:s', strtotime('+' . (int)$plan->validity_days . ' days'));
        }

        $purchaseData = [
            'user_id' => (int)$user->id,
            'plan_id' => (int)$plan->id,
            'plan_name' => $plan->name,
            'credits_granted' => (int)$plan->credits,
            'amount_paid' => (float)$plan->price,
            'currency' => $plan->currency,
            'payment_method' => $autoApprove ? 'instant_checkout' : 'order_request',
            'payment_ref' => $payment_ref ?: ('AX-' . strtoupper(substr(md5(uniqid('', true)), 0, 10))),
            'status' => 'pending',
            'admin_note' => $autoApprove ? 'Auto-approved plan activation' : 'Awaiting admin approval',
            'expires_at' => $expiresAt,
        ];

        $purchaseId = $this->General_model->insert('credit_purchases', $purchaseData);
        if (!$purchaseId) {
            $this->json_response(false, 'Could not create plan purchase record', null, 500);
        }

        $newBalance = (int)$user->credits;
        $status = 'pending';
        $msg = 'Plan request submitted! An administrator will activate your credits shortly.';

        if ($autoApprove) {
            $approved = $this->Credit_model->approve_purchase($purchaseId, null, 'Auto-approved plan activation');
            if ($approved['ok']) {
                $newBalance = (int)$approved['balance_after'];
                $status = 'approved';
                $msg = $plan->name . ' activated! +' . (int)$plan->credits . ' credits added to your account.';
            }
        }

        $this->json_response(true, $msg, [
            'purchase_id' => (int)$purchaseId,
            'status' => $status,
            'credits_granted' => (int)$plan->credits,
            'credits_remaining' => $newBalance,
        ], 201);
    }

    /**
     * Start PhotoCAD Conversion (JWT Protected)
     * POST /api/photocad_convert
     */
    public function photocad_convert()
    {
        $user = $this->authenticate();
        if ($this->input->method(TRUE) !== 'POST') {
            $this->json_response(false, 'POST method required', null, 405);
        }

        $this->load->library('Photocad_client');
        $settings = $this->photocad_client->get_settings();

        if ((int)$settings->is_enabled !== 1) {
            $this->json_response(false, 'PhotoCAD conversion service is currently paused for maintenance. Please try again later.', null, 503);
        }

        $req = $this->get_request_data();
        $detailedRaw = $this->input->post('detailed');
        if ($detailedRaw === null && isset($req['detailed'])) {
            $detailedRaw = $req['detailed'];
        }
        $detailed = ($detailedRaw === null) ? true : filter_var($detailedRaw, FILTER_VALIDATE_BOOLEAN);

        $removeBgRaw = $this->input->post('remove_background');
        if ($removeBgRaw === null && isset($req['remove_background'])) {
            $removeBgRaw = $req['remove_background'];
        }
        $removeBg = ($removeBgRaw === null) ? false : filter_var($removeBgRaw, FILTER_VALIDATE_BOOLEAN);

        $pdfPage = $this->input->post('page') ? (int)$this->input->post('page') : (isset($req['page']) ? (int)$req['page'] : null);
        $requestedSample = $this->input->post('sample') ?: (isset($req['sample']) ? trim((string)$req['sample']) : '');
        $sandboxMode = (int)$settings->sandbox_mode === 1;

        $sampleToUse = null;
        if ($sandboxMode) {
            $allowedSamples = ['car', 'building', 'dog'];
            if (in_array($requestedSample, $allowedSamples, true)) {
                $sampleToUse = $requestedSample;
            } elseif (in_array($settings->sandbox_sample, $allowedSamples, true)) {
                $sampleToUse = $settings->sandbox_sample;
            } else {
                $sampleToUse = 'car';
            }
        }

        // Validate uploaded image file (required in live mode; optional preview if uploaded in sandbox)
        $hasFile = isset($_FILES['image_file']) && isset($_FILES['image_file']['error']) && (int)$_FILES['image_file']['error'] !== UPLOAD_ERR_NO_FILE;
        if (!$sandboxMode && !$hasFile) {
            $this->json_response(false, 'Please select an image file to convert.', null, 400);
        }

        $savedRelPath = null;
        $savedAbsPath = null;
        $originalName = $sampleToUse ? ('sample-' . $sampleToUse . '.png') : 'upload';
        $mimeType = 'image/png';

        if ($hasFile) {
            $errCode = (int)$_FILES['image_file']['error'];
            if ($errCode !== UPLOAD_ERR_OK) {
                $this->json_response(false, 'File upload failed (error code ' . $errCode . ').', null, 400);
            }

            $maxMb = (float)$settings->max_file_size_mb > 0 ? (float)$settings->max_file_size_mb : 4.0;
            $maxBytes = (int)($maxMb * 1024 * 1024);
            $fileSize = (int)$_FILES['image_file']['size'];
            $tmpPath = $_FILES['image_file']['tmp_name'];
            $originalName = basename((string)$_FILES['image_file']['name']);
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'tiff', 'tif', 'gif', 'heic', 'heif', 'svg', 'pdf'];

            if ($fileSize <= 0 || $fileSize > $maxBytes) {
                $this->json_response(false, 'File size must be greater than 0 and under ' . $maxMb . ' MB.', null, 413);
            }
            if (!in_array($ext, $allowedExts, true)) {
                $this->json_response(false, 'Unsupported file format (.' . $ext . '). Supported: JPG, PNG, WebP, AVIF, TIFF, GIF, HEIC, SVG, PDF.', null, 422);
            }
            if (!is_uploaded_file($tmpPath)) {
                $this->json_response(false, 'Invalid uploaded file.', null, 400);
            }

            $detectedMime = function_exists('mime_content_type') ? @mime_content_type($tmpPath) : '';
            $mimeType = !empty($detectedMime) ? $detectedMime : (!empty($_FILES['image_file']['type']) ? $_FILES['image_file']['type'] : 'application/octet-stream');

            $inputDir = FCPATH . 'uploads/photocad/inputs/';
            if (!is_dir($inputDir)) {
                @mkdir($inputDir, 0755, true);
            }
            $storedName = 'u' . (int)$user->id . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $savedRelPath = 'uploads/photocad/inputs/' . $storedName;
            $savedAbsPath = FCPATH . $savedRelPath;

            if (!@move_uploaded_file($tmpPath, $savedAbsPath)) {
                $this->json_response(false, 'Failed to save uploaded image on server.', null, 500);
            }
        }

        // Reserve 1 credit atomically before calling PhotoCAD
        $reserve = $this->Credit_model->reserve_conversion_credit(
            $user->id,
            'PhotoCAD conversion: ' . $originalName
        );

        if (!$reserve['ok']) {
            if ($savedAbsPath && file_exists($savedAbsPath)) {
                @unlink($savedAbsPath);
            }
            $code = ($reserve['code'] === 'insufficient_credits') ? 402 : 400;
            $this->json_response(false, $reserve['message'], [
                'code' => $reserve['code'],
                'credits_remaining' => (int)$user->credits,
            ], $code);
        }

        $idempotencyKey = $this->photocad_client->generate_uuid();
        $convId = $this->General_model->insert('photocad_conversions', [
            'user_id' => (int)$user->id,
            'photocad_job_id' => null,
            'idempotency_key' => $idempotencyKey,
            'title' => pathinfo($originalName, PATHINFO_FILENAME) ?: 'PhotoCAD Drawing',
            'original_filename' => $originalName,
            'input_image_path' => $savedRelPath,
            'detailed' => $detailed ? 1 : 0,
            'remove_background' => $removeBg ? 1 : 0,
            'pdf_page' => $pdfPage,
            'is_sandbox' => $sampleToUse ? 1 : 0,
            'sandbox_sample' => $sampleToUse,
            'status' => 'processing',
            'credits_charged' => 1,
            'credit_refunded' => 0,
        ]);

        if (!$convId) {
            $this->Credit_model->grant_credits($user->id, 1, 'photocad_refund', 'Refund: failed to create conversion record', null, null, 'refund');
            $this->json_response(false, 'Could not initialize conversion record.', null, 500);
        }

        // Link debit ledger entry to conversion id
        if (!empty($reserve['transaction_id'])) {
            $this->db->where('id', (int)$reserve['transaction_id'])->update('credit_transactions', ['reference_id' => $convId]);
        }

        // Call PhotoCAD API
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
            $refund = $this->Credit_model->refund_conversion_credit(
                $convId,
                $apiRes['error_code'],
                $apiRes['error_message'],
                $apiRes['raw']
            );
            $userMsg = $this->friendly_photocad_error($apiRes);
            $this->json_response(false, $userMsg, [
                'conversion_id' => (int)$convId,
                'error_code' => $apiRes['error_code'],
                'credit_refunded' => !empty($refund['refunded']),
                'credits_remaining' => isset($refund['balance_after']) && $refund['balance_after'] !== null
                    ? (int)$refund['balance_after']
                    : (int)$reserve['balance_after'],
            ], ($apiRes['http_code'] >= 400 && $apiRes['http_code'] < 600) ? $apiRes['http_code'] : 502);
        }

        $jobData = $apiRes['data'];
        $jobId = isset($jobData['id']) ? (string)$jobData['id'] : null;

        $this->db->where('id', $convId)->update('photocad_conversions', [
            'photocad_job_id' => $jobId,
            'photocad_response_json' => $apiRes['raw'],
        ]);

        $convRow = $this->General_model->getOne('photocad_conversions', ['id' => $convId]);

        $this->json_response(true, 'Conversion started', [
            'conversion' => $this->format_conversion_row($convRow),
            'credits_remaining' => (int)$reserve['balance_after'],
        ], 202);
    }

    private function friendly_photocad_error($apiRes)
    {
        $code = isset($apiRes['error_code']) ? (string)$apiRes['error_code'] : '';
        $http = isset($apiRes['http_code']) ? (int)$apiRes['http_code'] : 0;
        // Hide upstream billing internals from end-users while keeping details in DB for admin
        if ($http === 401 || $http === 402 || $http === 403 || in_array($code, ['unauthorized', 'out_of_credits', 'account_suspended', 'monthly_ceiling_reached'], true)) {
            return 'Conversion service is temporarily unavailable. Your credit has been refunded—please contact support.';
        }
        return !empty($apiRes['error_message']) ? $apiRes['error_message'] : 'Conversion request failed. Your credit has been refunded.';
    }

    /**
     * Poll PhotoCAD Conversion Status (JWT Protected)
     * GET /api/photocad_status?conversion_id=...
     */
    public function photocad_status()
    {
        $user = $this->authenticate();
        $req = $this->get_request_data();
        $convId = isset($req['conversion_id']) ? (int)$req['conversion_id'] : 0;

        if ($convId <= 0) {
            $this->json_response(false, 'conversion_id is required', null, 400);
        }

        $conv = $this->General_model->getOne('photocad_conversions', ['id' => $convId]);
        if (!$conv || ((int)$conv->user_id !== (int)$user->id && (int)$user->role !== 1)) {
            $this->json_response(false, 'Conversion not found', null, 404);
        }

        if ($conv->status === 'processing' && !empty($conv->photocad_job_id)) {
            $this->load->library('Photocad_client');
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

                    // Download & cache preview image locally
                    $previewRel = $this->cache_photocad_file($conv->id, $conv->photocad_job_id, 'preview');
                    if ($previewRel) {
                        $update['preview_image_path'] = $previewRel;
                    }

                    $this->db->where('id', $conv->id)->update('photocad_conversions', $update);
                } elseif ($remoteStatus === 'failed') {
                    $errObj = isset($job['error']) && is_array($job['error']) ? $job['error'] : [];
                    $errCode = isset($errObj['code']) ? $errObj['code'] : 'conversion_failed';
                    $errMsg = isset($errObj['detail']) ? $errObj['detail']
                        : (isset($errObj['message']) ? $errObj['message']
                            : (isset($errObj['title']) ? $errObj['title'] : 'Conversion failed (credit refunded).'));

                    $this->Credit_model->refund_conversion_credit($conv->id, $errCode, $errMsg, $res['raw']);
                }
            }
        }

        $freshConv = $this->General_model->getOne('photocad_conversions', ['id' => $convId]);
        $freshUser = $this->General_model->getOne('users', ['id' => (int)$conv->user_id]);

        $this->json_response(true, 'Conversion status fetched', [
            'conversion' => $this->format_conversion_row($freshConv),
            'credits_remaining' => $freshUser ? (int)$freshUser->credits : (int)$user->credits,
        ]);
    }

    /**
     * Download & cache a PhotoCAD file into uploads/photocad/outputs/{convId}/
     */
    private function cache_photocad_file($convId, $jobId, $format, $queryParams = [])
    {
        $extMap = [
            'svg' => 'svg',
            'dxf' => 'dxf',
            'dwg' => 'dwg',
            'pdf' => 'pdf',
            'geometry' => 'json',
            'preview' => 'png',
        ];
        if (!isset($extMap[$format])) {
            return null;
        }

        $dl = $this->photocad_client->download_file($jobId, $format, $queryParams);
        if (!$dl['ok'] || empty($dl['body'])) {
            return null;
        }

        $ext = $extMap[$format];
        if ($format === 'preview' && !empty($dl['content_type'])) {
            if (strpos($dl['content_type'], 'webp') !== false) $ext = 'webp';
            elseif (strpos($dl['content_type'], 'jpeg') !== false) $ext = 'jpg';
            elseif (strpos($dl['content_type'], 'svg') !== false) $ext = 'svg';
        }

        $outDir = FCPATH . 'uploads/photocad/outputs/' . (int)$convId . '/';
        if (!is_dir($outDir)) {
            @mkdir($outDir, 0755, true);
        }
        $relPath = 'uploads/photocad/outputs/' . (int)$convId . '/' . $format . '.' . $ext;
        if (@file_put_contents(FCPATH . $relPath, $dl['body']) === false) {
            return null;
        }

        // Record cached default formats on conversion row (except preview which has its own column)
        if ($format !== 'preview' && empty($queryParams)) {
            $conv = $this->General_model->getOne('photocad_conversions', ['id' => (int)$convId]);
            $cached = $conv ? json_decode((string)$conv->cached_files_json, true) : [];
            if (!is_array($cached)) {
                $cached = [];
            }
            $cached[$format] = $relPath;
            $this->db->where('id', (int)$convId)->update('photocad_conversions', [
                'cached_files_json' => json_encode($cached, JSON_UNESCAPED_SLASHES),
            ]);
        }

        return $relPath;
    }

    /**
     * Paginated User PhotoCAD Conversion History (JWT Protected)
     * GET /api/photocad_history
     */
    public function photocad_history()
    {
        $user = $this->authenticate();
        $req = $this->get_request_data();
        $page = isset($req['page']) ? max(1, (int)$req['page']) : 1;
        $perPage = isset($req['per_page']) ? min(50, max(1, (int)$req['per_page'])) : 12;
        $offset = ($page - 1) * $perPage;
        $status = isset($req['status']) ? trim((string)$req['status']) : '';
        $search = isset($req['search']) ? trim((string)$req['search']) : '';

        $this->db->start_cache();
        $this->db->from('photocad_conversions');
        $this->db->where('user_id', (int)$user->id);
        if (in_array($status, ['processing', 'complete', 'failed'], true)) {
            $this->db->where('status', $status);
        }
        if ($search !== '') {
            $this->db->group_start();
            $this->db->like('title', $search);
            $this->db->or_like('original_filename', $search);
            $this->db->group_end();
        }
        $this->db->stop_cache();

        $total = (int)$this->db->count_all_results();
        $this->db->order_by('id', 'DESC');
        $this->db->limit($perPage, $offset);
        $rows = $this->db->get()->result_array();
        $this->db->flush_cache();

        $conversions = array_map([$this, 'format_conversion_row'], $rows);

        $this->json_response(true, 'Conversion history fetched', [
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => ($total > 0) ? (int)ceil($total / $perPage) : 1,
            'conversions' => $conversions,
        ]);
    }

    /**
     * Download Conversion Output File (JWT Protected)
     * GET /api/photocad_download?conversion_id=...&format=svg|dxf|dwg|pdf|geometry|preview
     */
    public function photocad_download()
    {
        $user = $this->authenticate();
        $req = $this->get_request_data();
        $convId = isset($req['conversion_id']) ? (int)$req['conversion_id'] : 0;
        $format = isset($req['format']) ? strtolower(trim((string)$req['format'])) : 'svg';

        $extMap = [
            'svg' => ['ext' => 'svg', 'mime' => 'image/svg+xml'],
            'dxf' => ['ext' => 'dxf', 'mime' => 'application/dxf'],
            'dwg' => ['ext' => 'dwg', 'mime' => 'application/acad'],
            'pdf' => ['ext' => 'pdf', 'mime' => 'application/pdf'],
            'geometry' => ['ext' => 'json', 'mime' => 'application/json'],
            'preview' => ['ext' => 'png', 'mime' => 'image/png'],
        ];

        if ($convId <= 0 || !isset($extMap[$format])) {
            $this->json_response(false, 'Valid conversion_id and format (svg, dxf, dwg, pdf, geometry, preview) are required.', null, 400);
        }

        $conv = $this->General_model->getOne('photocad_conversions', ['id' => $convId]);
        if (!$conv || ((int)$conv->user_id !== (int)$user->id && (int)$user->role !== 1)) {
            $this->json_response(false, 'Conversion not found', null, 404);
        }

        if ($conv->status !== 'complete') {
            $this->json_response(false, 'Conversion is not complete yet.', null, 409);
        }

        // Validate optional PhotoCAD sizing & export query parameters
        $queryParams = [];
        $sizingCount = 0;
        if (!empty($req['longest'])) {
            $queryParams['longest'] = (float)$req['longest'];
            $sizingCount++;
        }
        if (!empty($req['max_width']) || !empty($req['max_height'])) {
            if (!empty($req['max_width'])) $queryParams['max_width'] = (float)$req['max_width'];
            if (!empty($req['max_height'])) $queryParams['max_height'] = (float)$req['max_height'];
            $sizingCount++;
        }
        if (!empty($req['scale_factor'])) {
            $queryParams['scale_factor'] = (float)$req['scale_factor'];
            $sizingCount++;
        }
        if ($sizingCount > 1) {
            $this->json_response(false, 'Use only ONE sizing method: longest, max_width/max_height, or scale_factor.', null, 422);
        }

        if (!empty($req['units'])) {
            $allowedUnits = ['mm', 'cm', 'm', 'km', 'in', 'ft', 'yd', 'mi'];
            $u = strtolower(trim((string)$req['units']));
            if (!in_array($u, $allowedUnits, true)) {
                $this->json_response(false, 'Invalid units parameter.', null, 422);
            }
            $queryParams['units'] = $u;
        }
        if (isset($req['margin']) && $req['margin'] !== '') {
            $queryParams['margin'] = (float)$req['margin'];
        }
        if (isset($req['stroke']) && $req['stroke'] !== '' && in_array($format, ['svg', 'pdf'], true)) {
            $stroke = (float)$req['stroke'];
            if ($stroke < 0.01 || $stroke > 5) {
                $this->json_response(false, 'stroke must be between 0.01 and 5.', null, 422);
            }
            $queryParams['stroke'] = $stroke;
        }
        if (!empty($req['dxf_version']) && $format === 'dxf') {
            $dv = strtolower(trim((string)$req['dxf_version']));
            if (!in_array($dv, ['r2000', 'r12'], true)) {
                $this->json_response(false, 'dxf_version must be r2000 or r12.', null, 422);
            }
            $queryParams['dxf_version'] = $dv;
        }
        if (!empty($req['name_prefix'])) {
            $queryParams['name_prefix'] = trim((string)$req['name_prefix']);
        }

        $safeBase = preg_replace('/[^a-zA-Z0-9_-]+/', '-', (string)($conv->title ?: 'drawing'));
        $safeBase = trim($safeBase, '-') ?: 'drawing';
        $downloadName = $safeBase . '.' . $extMap[$format]['ext'];

        // Serve from local cache when using default parameters
        if (empty($queryParams)) {
            $cached = json_decode((string)$conv->cached_files_json, true);
            $localRel = ($format === 'preview') ? $conv->preview_image_path : (is_array($cached) && isset($cached[$format]) ? $cached[$format] : null);

            if (!empty($localRel) && is_file(FCPATH . $localRel)) {
                $body = file_get_contents(FCPATH . $localRel);
                header('Content-Type: ' . $extMap[$format]['mime']);
                header('Content-Disposition: attachment; filename="' . $downloadName . '"');
                header('Content-Length: ' . strlen($body));
                echo $body;
                exit;
            }
        }

        if (empty($conv->photocad_job_id)) {
            $this->json_response(false, 'Remote conversion job ID is missing.', null, 404);
        }

        $this->load->library('Photocad_client');
        $dl = $this->photocad_client->download_file($conv->photocad_job_id, $format, $queryParams);
        if (!$dl['ok']) {
            $this->json_response(false, $dl['error_message'] ?: 'Failed to download file.', null, ($dl['http_code'] >= 400 ? $dl['http_code'] : 502));
        }

        // Cache default-parameter downloads locally for instant future access
        if (empty($queryParams) && !empty($dl['body'])) {
            $outDir = FCPATH . 'uploads/photocad/outputs/' . (int)$conv->id . '/';
            if (!is_dir($outDir)) {
                @mkdir($outDir, 0755, true);
            }
            $relPath = 'uploads/photocad/outputs/' . (int)$conv->id . '/' . $format . '.' . $extMap[$format]['ext'];
            if (@file_put_contents(FCPATH . $relPath, $dl['body']) !== false) {
                if ($format === 'preview') {
                    $this->db->where('id', $conv->id)->update('photocad_conversions', ['preview_image_path' => $relPath]);
                } else {
                    $cached = json_decode((string)$conv->cached_files_json, true);
                    if (!is_array($cached)) $cached = [];
                    $cached[$format] = $relPath;
                    $this->db->where('id', $conv->id)->update('photocad_conversions', [
                        'cached_files_json' => json_encode($cached, JSON_UNESCAPED_SLASHES),
                    ]);
                }
            }
        }

        $mime = !empty($dl['content_type']) ? $dl['content_type'] : $extMap[$format]['mime'];
        header('Content-Type: ' . $mime);
        header('Content-Disposition: attachment; filename="' . $downloadName . '"');
        header('Content-Length: ' . strlen($dl['body']));
        echo $dl['body'];
        exit;
    }

    /**
     * Delete a User Conversion & Cached Files (JWT Protected)
     * POST/DELETE /api/photocad_delete
     */
    public function photocad_delete()
    {
        $user = $this->authenticate();
        $req = $this->get_request_data();
        $convId = isset($req['conversion_id']) ? (int)$req['conversion_id'] : 0;

        if ($convId <= 0) {
            $this->json_response(false, 'conversion_id is required', null, 400);
        }

        $conv = $this->General_model->getOne('photocad_conversions', ['id' => $convId]);
        if (!$conv || ((int)$conv->user_id !== (int)$user->id && (int)$user->role !== 1)) {
            $this->json_response(false, 'Conversion not found', null, 404);
        }

        if ($conv->status === 'processing') {
            $this->json_response(false, 'Cannot delete a conversion while it is still processing.', null, 409);
        }

        if (!empty($conv->photocad_job_id)) {
            $this->load->library('Photocad_client');
            $this->photocad_client->delete_conversion($conv->photocad_job_id);
        }

        // Remove local files
        if (!empty($conv->input_image_path) && is_file(FCPATH . $conv->input_image_path)) {
            @unlink(FCPATH . $conv->input_image_path);
        }
        $outDir = FCPATH . 'uploads/photocad/outputs/' . (int)$conv->id . '/';
        if (is_dir($outDir)) {
            $files = glob($outDir . '*');
            if (is_array($files)) {
                foreach ($files as $f) {
                    if (is_file($f)) @unlink($f);
                }
            }
            @rmdir($outDir);
        }

        $this->General_model->delete('photocad_conversions', ['id' => $conv->id]);

        $this->json_response(true, 'Conversion deleted successfully', ['id' => (int)$conv->id]);
    }
}
