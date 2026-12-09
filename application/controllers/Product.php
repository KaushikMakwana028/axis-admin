<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('is_admin_logged_in')) {
            $this->session->set_flashdata('error', 'Please login to access products.');
            redirect('login');
        }
    }

    /**
     * Create clean unique slug from name
     */
    private function create_slug($text, $id = 0)
    {
        $slug = url_title($text, 'dash', TRUE);
        if (empty($slug)) {
            $slug = 'product-' . time();
        }

        $original = $slug;
        $counter = 1;
        while (true) {
            $this->db->where('slug', $slug);
            if ($id > 0) {
                $this->db->where('id !=', $id);
            }
            $exists = $this->db->count_all_results('products');
            if ($exists === 0) {
                break;
            }
            $slug = $original . '-' . $counter;
            $counter++;
        }
        return $slug;
    }

    /**
     * Product List with Search, Filters & Custom Pagination
     */
    public function index()
    {
        $data['title'] = 'Products';
        $search = $this->input->get('search', TRUE);
        $category_id = $this->input->get('category_id', TRUE);
        $file_type_id = $this->input->get('file_type_id', TRUE);

        $page = (int)$this->input->get('page');
        if ($page < 1) {
            $page = 1;
        }
        $per_page = 10;

        // Total count query
        $this->db->from('products p');
        $this->db->join('categories c', 'c.id = p.category_id', 'left');
        $this->db->join('subcategories s', 's.id = p.subcategory_id', 'left');

        if (!empty($category_id)) {
            $this->db->where('p.category_id', (int)$category_id);
        }

        if (!empty($file_type_id)) {
            $this->db->where('p.id IN (SELECT product_id FROM product_files WHERE file_type_id = ' . (int)$file_type_id . ')');
        }

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('p.name', $search);
            $this->db->or_like('p.description', $search);
            $this->db->or_like('c.name', $search);
            $this->db->or_like('s.name', $search);
            $this->db->group_end();
        }

        $total_rows = $this->db->count_all_results();
        $total_pages = ($total_rows > 0) ? (int)ceil($total_rows / $per_page) : 1;
        if ($page > $total_pages && $total_pages > 0) {
            $page = $total_pages;
        }
        $offset = ($page - 1) * $per_page;

        // Data query
        $this->db->select('p.*, c.name as category_name, s.name as subcategory_name');
        $this->db->from('products p');
        $this->db->join('categories c', 'c.id = p.category_id', 'left');
        $this->db->join('subcategories s', 's.id = p.subcategory_id', 'left');

        if (!empty($category_id)) {
            $this->db->where('p.category_id', (int)$category_id);
        }

        if (!empty($file_type_id)) {
            $this->db->where('p.id IN (SELECT product_id FROM product_files WHERE file_type_id = ' . (int)$file_type_id . ')');
        }

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('p.name', $search);
            $this->db->or_like('p.description', $search);
            $this->db->or_like('c.name', $search);
            $this->db->or_like('s.name', $search);
            $this->db->group_end();
        }

        $this->db->order_by('p.id', 'DESC');
        $this->db->limit($per_page, $offset);
        $products = $this->db->get()->result();

        // Batch-fetch attached file types for all listed products (avoids N+1 queries)
        if (!empty($products)) {
            $prodIds = array_map(function ($p) { return (int)$p->id; }, $products);
            $allFiles = $this->db->select('pf.*, ft.name as file_type_name, ft.extension')
                ->from('product_files pf')
                ->join('file_types ft', 'ft.id = pf.file_type_id', 'inner')
                ->where_in('pf.product_id', $prodIds)
                ->order_by('pf.id', 'ASC')
                ->get()->result();
            $filesByProd = [];
            foreach ($allFiles as $af) {
                $filesByProd[(int)$af->product_id][] = $af;
            }
            foreach ($products as $prod) {
                $prod->files = isset($filesByProd[(int)$prod->id]) ? $filesByProd[(int)$prod->id] : [];
            }
        }

        $data['products'] = $products;
        $data['categories'] = $this->General_model->getAll('categories', ['status' => 1]);
        $data['subcategories'] = $this->General_model->getAll('subcategories', ['status' => 1]);
        $data['file_types'] = $this->General_model->getAll('file_types', ['status' => 1]);

        $data['search'] = $search;
        $data['selected_category'] = $category_id;
        $data['selected_file_type'] = $file_type_id;
        $data['current_page'] = $page;
        $data['per_page'] = $per_page;
        $data['total_rows'] = $total_rows;
        $data['total_pages'] = $total_pages;

        $this->load->view('header_view', $data);
        $this->load->view('product_view', $data);
        $this->load->view('footer_view');
    }

    /**
     * Dedicated Add Product Page
     */
    public function add()
    {
        $data['title'] = 'Add Product';
        $data['categories'] = $this->General_model->getAll('categories', ['status' => 1]);
        $data['file_types'] = $this->General_model->getAll('file_types', ['status' => 1]);

        $this->load->view('header_view', $data);
        $this->load->view('product_add', $data);
        $this->load->view('footer_view');
    }

    /**
     * Dedicated Edit Product Page
     */
    public function edit($id = 0)
    {
        $id = (int)$id;
        $product = $this->General_model->getOne('products', ['id' => $id]);

        if (!$product) {
            $this->session->set_flashdata('error', 'Product not found.');
            redirect('product');
        }

        $data['title'] = 'Edit Product';
        $data['product'] = $product;
        $data['categories'] = $this->General_model->getAll('categories', ['status' => 1]);

        $data['subcategories'] = [];
        if (!empty($product->category_id)) {
            $data['subcategories'] = $this->General_model->getAll('subcategories', [
                'category_id' => (int)$product->category_id,
                'status' => 1
            ]);
        }

        // Fetch attached files
        $this->db->select('pf.*, ft.name as file_type_name, ft.extension');
        $this->db->from('product_files pf');
        $this->db->join('file_types ft', 'ft.id = pf.file_type_id', 'inner');
        $this->db->where('pf.product_id', $id);
        $this->db->order_by('pf.id', 'ASC');
        $data['product_files'] = $this->db->get()->result();

        $data['file_types'] = $this->General_model->getAll('file_types', ['status' => 1]);

        $this->load->view('header_view', $data);
        $this->load->view('product_edit', $data);
        $this->load->view('footer_view');
    }

    /**
     * Dedicated Product Detail Page
     */
    public function detail($id = 0)
    {
        $id = (int)$id;
        $this->db->select('p.*, c.name as category_name, s.name as subcategory_name');
        $this->db->from('products p');
        $this->db->join('categories c', 'c.id = p.category_id', 'left');
        $this->db->join('subcategories s', 's.id = p.subcategory_id', 'left');
        $this->db->where('p.id', $id);
        $product = $this->db->get()->row();

        if (!$product) {
            $this->session->set_flashdata('error', 'Product not found.');
            redirect('product');
        }

        $data['title'] = $product->name;
        $data['product'] = $product;

        // Fetch full attached file totals (independent of pagination)
        $filesMeta = $this->db->select('COUNT(pf.id) AS total_files, COALESCE(SUM(pf.file_size), 0) AS total_size')
            ->from('product_files pf')
            ->join('file_types ft', 'ft.id = pf.file_type_id', 'inner')
            ->where('pf.product_id', $id)
            ->get()->row();

        $filesTotalRows = $filesMeta ? (int)$filesMeta->total_files : 0;
        $filesTotalSize = $filesMeta ? (int)$filesMeta->total_size : 0;
        $filesPerPage = 6;
        $filesPage = max(1, (int)$this->input->get('files_page'));
        $filesTotalPages = ($filesTotalRows > 0) ? (int)ceil($filesTotalRows / $filesPerPage) : 1;
        if ($filesPage > $filesTotalPages) $filesPage = $filesTotalPages;
        $filesOffset = ($filesPage - 1) * $filesPerPage;

        // Fetch paginated attached downloadable files
        $this->db->select('pf.*, ft.name as file_type_name, ft.extension, ft.mime_type');
        $this->db->from('product_files pf');
        $this->db->join('file_types ft', 'ft.id = pf.file_type_id', 'inner');
        $this->db->where('pf.product_id', $id);
        $this->db->order_by('pf.id', 'ASC');
        $this->db->limit($filesPerPage, $filesOffset);
        $data['product_files'] = $this->db->get()->result();
        $data['files_current_page'] = $filesPage;
        $data['files_total_pages'] = $filesTotalPages;
        $data['files_total_rows'] = $filesTotalRows;
        $data['files_per_page'] = $filesPerPage;
        $data['total_files_size'] = $filesTotalSize;

        $this->load->view('header_view', $data);
        $this->load->view('product_detail', $data);
        $this->load->view('footer_view');
    }

    /**
     * Alias for detail
     */
    public function view($id = 0)
    {
        $this->detail($id);
    }

    /**
     * Detect AJAX / JSON request from admin add/edit upload forms
     */
    private function is_json_request()
    {
        if ($this->input->is_ajax_request()) {
            return true;
        }
        $accept = (string)$this->input->get_request_header('Accept', TRUE);
        return strpos($accept, 'application/json') !== false;
    }

    /**
     * Send JSON response for admin AJAX save
     */
    private function send_save_json($payload)
    {
        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        return;
    }

    /**
     * Human-readable PHP upload error message
     */
    private function upload_error_message($code, $file_name = 'File')
    {
        switch ((int)$code) {
            case UPLOAD_ERR_INI_SIZE:
                return "'{$file_name}' exceeds server upload_max_filesize (" . ini_get('upload_max_filesize') . ").";
            case UPLOAD_ERR_FORM_SIZE:
                return "'{$file_name}' exceeds maximum form size.";
            case UPLOAD_ERR_PARTIAL:
                return "'{$file_name}' was only partially uploaded. Please re-select the file.";
            case UPLOAD_ERR_NO_FILE:
                return "No file was uploaded.";
            case UPLOAD_ERR_NO_TMP_DIR:
                return "Server temporary folder is missing.";
            case UPLOAD_ERR_CANT_WRITE:
                return "Server failed to write '{$file_name}' to disk.";
            case UPLOAD_ERR_EXTENSION:
                return "Upload of '{$file_name}' was stopped by a server extension.";
            default:
                return "Unknown upload error for '{$file_name}' (code {$code}).";
        }
    }

    /**
     * Save Product (Add & Edit Form Submissions)
     * Validates all form fields, preview image, and all digital files BEFORE writing to DB.
     */
    public function save()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('product');
        }

        $is_ajax = $this->is_json_request();

        // Catch PHP post_max_size overflow where $_POST and $_FILES arrive empty
        $content_length = isset($_SERVER['CONTENT_LENGTH']) ? (int)$_SERVER['CONTENT_LENGTH'] : 0;
        if (empty($_POST) && empty($_FILES) && $content_length > 0) {
            $msg = 'Total upload size exceeds server post_max_size limit (' . ini_get('post_max_size') . '). Please upload smaller files or fewer files at once.';
            if ($is_ajax) {
                return $this->send_save_json([
                    'status' => false,
                    'message' => $msg,
                    'field_errors' => [],
                    'image_error' => '',
                    'file_errors' => []
                ]);
            }
            $this->session->set_flashdata('error', $msg);
            redirect('product');
        }

        $id = (int)$this->input->post('product_id');
        $fallback_redirect = ($id > 0) ? ('product/edit/' . $id) : 'product/add';

        // Verify product exists when editing
        $existing_product = null;
        if ($id > 0) {
            $existing_product = $this->General_model->getOne('products', ['id' => $id]);
            if (!$existing_product) {
                $msg = 'Product not found.';
                if ($is_ajax) {
                    return $this->send_save_json([
                        'status' => false,
                        'message' => $msg,
                        'field_errors' => [$msg],
                        'image_error' => '',
                        'file_errors' => []
                    ]);
                }
                $this->session->set_flashdata('error', $msg);
                redirect('product');
            }
        }

        $this->form_validation->set_rules('name', 'Product Name', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('category_id', 'Category', 'trim|numeric');
        $this->form_validation->set_rules('subcategory_id', 'Subcategory', 'trim|numeric');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[0,1]');

        $field_errors = [];
        $image_error = '';
        $file_errors = [];

        if ($this->form_validation->run() !== TRUE) {
            $raw_errors = validation_errors('', "\n");
            foreach (explode("\n", trim($raw_errors)) as $line) {
                $line = trim($line);
                if ($line !== '') {
                    $field_errors[] = $line;
                }
            }
        }

        // 1. Pre-validate Product Preview Image (if selected)
        $has_new_image = false;
        if (isset($_FILES['image']) && isset($_FILES['image']['error']) && (int)$_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $img_err = (int)$_FILES['image']['error'];
            $img_name = isset($_FILES['image']['name']) ? $_FILES['image']['name'] : 'Image';
            if ($img_err !== UPLOAD_ERR_OK) {
                $image_error = $this->upload_error_message($img_err, $img_name);
            } else {
                $img_size = isset($_FILES['image']['size']) ? (int)$_FILES['image']['size'] : 0;
                $img_tmp = isset($_FILES['image']['tmp_name']) ? $_FILES['image']['tmp_name'] : '';
                $img_ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
                $allowed_img_exts = ['gif', 'jpg', 'jpeg', 'png', 'webp'];

                if ($img_size <= 0) {
                    $image_error = "Image '{$img_name}' is empty (0 bytes).";
                } elseif ($img_size > 10 * 1024 * 1024) {
                    $image_error = "Image '{$img_name}' exceeds the 10 MB limit.";
                } elseif (!in_array($img_ext, $allowed_img_exts, true)) {
                    $image_error = "Image '{$img_name}' has invalid extension (.{$img_ext}). Allowed: PNG, JPG, JPEG, WEBP, GIF.";
                } elseif (empty($img_tmp) || !is_uploaded_file($img_tmp) || @getimagesize($img_tmp) === false) {
                    $image_error = "Image '{$img_name}' is not a valid image file.";
                } else {
                    $has_new_image = true;
                }
            }
        }

        // 2. Pre-validate ALL Digital File Rows BEFORE any upload or DB change
        $file_types_post = $this->input->post('file_types');
        if (!is_array($file_types_post)) {
            $file_types_post = [];
        }

        $files_names = (isset($_FILES['files']['name']) && is_array($_FILES['files']['name'])) ? $_FILES['files']['name'] : [];
        $files_errors_arr = (isset($_FILES['files']['error']) && is_array($_FILES['files']['error'])) ? $_FILES['files']['error'] : [];
        $files_sizes_arr = (isset($_FILES['files']['size']) && is_array($_FILES['files']['size'])) ? $_FILES['files']['size'] : [];
        $files_tmps_arr = (isset($_FILES['files']['tmp_name']) && is_array($_FILES['files']['tmp_name'])) ? $_FILES['files']['tmp_name'] : [];
        $files_types_arr = (isset($_FILES['files']['type']) && is_array($_FILES['files']['type'])) ? $_FILES['files']['type'] : [];

        $row_count = max(count($file_types_post), count($files_names));
        $valid_file_rows = [];

        for ($i = 0; $i < $row_count; $i++) {
            $file_type_id = isset($file_types_post[$i]) ? (int)$file_types_post[$i] : 0;
            $original_name = isset($files_names[$i]) ? trim((string)$files_names[$i]) : '';
            $err_code = isset($files_errors_arr[$i]) ? (int)$files_errors_arr[$i] : UPLOAD_ERR_NO_FILE;
            $file_size = isset($files_sizes_arr[$i]) ? (int)$files_sizes_arr[$i] : 0;
            $tmp_name = isset($files_tmps_arr[$i]) ? (string)$files_tmps_arr[$i] : '';
            $mime_type = isset($files_types_arr[$i]) ? (string)$files_types_arr[$i] : '';

            $has_file_attempt = ($err_code !== UPLOAD_ERR_NO_FILE) || ($original_name !== '');

            // Completely empty row (no type & no file)
            if ($file_type_id <= 0 && !$has_file_attempt) {
                continue;
            }

            if ($file_type_id > 0 && !$has_file_attempt) {
                $file_errors[] = [
                    'row_index' => $i,
                    'file_number' => $i + 1,
                    'file_name' => '',
                    'error' => 'Please choose a digital file for this row or remove the row.'
                ];
                continue;
            }

            if ($has_file_attempt && $err_code !== UPLOAD_ERR_OK) {
                $file_errors[] = [
                    'row_index' => $i,
                    'file_number' => $i + 1,
                    'file_name' => $original_name,
                    'error' => $this->upload_error_message($err_code, $original_name ?: ('File #' . ($i + 1)))
                ];
                continue;
            }

            if ($file_type_id <= 0) {
                $ext_only = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
                $matched_ft = $ext_only !== ''
                    ? $this->General_model->getOne('file_types', ['extension' => '.' . $ext_only, 'status' => 1])
                    : null;
                $err_msg = $matched_ft
                    ? "Please select File Type '.{$ext_only}' ({$matched_ft->name}) for '{$original_name}'."
                    : "Unsupported format (." . ($ext_only ?: 'unknown') . "): '{$original_name}' is not in your active File Types.";
                $file_errors[] = [
                    'row_index' => $i,
                    'file_number' => $i + 1,
                    'file_name' => $original_name,
                    'error' => $err_msg
                ];
                continue;
            }

            $ft = $this->General_model->getOne('file_types', ['id' => $file_type_id]);
            if (!$ft) {
                $file_errors[] = [
                    'row_index' => $i,
                    'file_number' => $i + 1,
                    'file_name' => $original_name,
                    'error' => "Selected File Type for '{$original_name}' was not found."
                ];
                continue;
            }

            if ($file_size <= 0) {
                $file_errors[] = [
                    'row_index' => $i,
                    'file_number' => $i + 1,
                    'file_name' => $original_name,
                    'error' => "File '{$original_name}' is empty (0 bytes)."
                ];
                continue;
            }

            if ($file_size > 100 * 1024 * 1024) {
                $file_errors[] = [
                    'row_index' => $i,
                    'file_number' => $i + 1,
                    'file_name' => $original_name,
                    'error' => "File '{$original_name}' exceeds the 100 MB limit."
                ];
                continue;
            }

            if (empty($tmp_name) || !is_uploaded_file($tmp_name)) {
                $file_errors[] = [
                    'row_index' => $i,
                    'file_number' => $i + 1,
                    'file_name' => $original_name,
                    'error' => "Uploaded temporary file for '{$original_name}' could not be verified."
                ];
                continue;
            }

            $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
            $expected_ext = strtolower(ltrim($ft->extension, '.'));

            if ($file_ext === '' || $file_ext !== $expected_ext) {
                $got_label = $file_ext !== '' ? '.' . $file_ext : 'no extension';
                $file_errors[] = [
                    'row_index' => $i,
                    'file_number' => $i + 1,
                    'file_name' => $original_name,
                    'error' => "Extension mismatch: selected .{$expected_ext} ({$ft->name}), but uploaded '{$original_name}' ({$got_label})."
                ];
                continue;
            }

            $valid_file_rows[] = [
                'row_index' => $i,
                'file_type_id' => $file_type_id,
                'original_name' => $original_name,
                'file_ext' => $file_ext,
                'file_size' => $file_size,
                'tmp_name' => $tmp_name,
                'mime_type' => $mime_type
            ];
        }

        // Stop before touching DB or moving any files if ANY validation failed
        if (!empty($field_errors) || $image_error !== '' || !empty($file_errors)) {
            $summary_parts = [];
            foreach ($field_errors as $fe) {
                $summary_parts[] = html_escape($fe);
            }
            if ($image_error !== '') {
                $summary_parts[] = 'Preview Image: ' . html_escape($image_error);
            }
            foreach ($file_errors as $fe) {
                $summary_parts[] = 'File #' . $fe['file_number'] . ': ' . html_escape($fe['error']);
            }
            $summary_html = implode('<br>', $summary_parts);

            if ($is_ajax) {
                return $this->send_save_json([
                    'status' => false,
                    'message' => 'Please fix the highlighted errors before saving.',
                    'field_errors' => $field_errors,
                    'image_error' => $image_error,
                    'file_errors' => $file_errors
                ]);
            }

            $this->session->set_flashdata('error', $summary_html);
            redirect($fallback_redirect);
        }

        // 3. All validations passed — prepare upload directories & move files safely
        $img_dir = FCPATH . 'uploads/products/images/';
        $file_dir = FCPATH . 'uploads/products/files/';
        if (!is_dir($img_dir)) {
            @mkdir($img_dir, 0755, true);
        }
        if (!is_dir($file_dir)) {
            @mkdir($file_dir, 0755, true);
        }

        $newly_moved_disk_paths = [];
        $old_image_to_delete = '';

        $name = $this->input->post('name', TRUE);
        $slug = $this->create_slug($name, $id);
        $category_id = $this->input->post('category_id') ? (int)$this->input->post('category_id') : NULL;
        $subcategory_id = $this->input->post('subcategory_id') ? (int)$this->input->post('subcategory_id') : NULL;
        $description = $this->input->post('description', FALSE);
        $status = (int)$this->input->post('status');

        $product_data = [
            'name' => $name,
            'slug' => $slug,
            'category_id' => $category_id,
            'subcategory_id' => $subcategory_id,
            'description' => $description,
            'status' => $status
        ];

        // Move new thumbnail image if present
        if ($has_new_image) {
            $img_config = [
                'upload_path' => './uploads/products/images/',
                'allowed_types' => 'gif|jpg|jpeg|png|webp',
                'max_size' => 10240, // 10MB
                'file_name' => 'prod_' . time() . '_' . uniqid()
            ];

            $this->load->library('upload', $img_config, 'img_upload');
            if ($this->img_upload->do_upload('image')) {
                $uploadData = $this->img_upload->data();
                $rel_img_path = 'uploads/products/images/' . $uploadData['file_name'];
                $product_data['image'] = $rel_img_path;
                $newly_moved_disk_paths[] = FCPATH . $rel_img_path;

                if ($existing_product && !empty($existing_product->image)) {
                    $old_image_to_delete = FCPATH . $existing_product->image;
                }
            } else {
                $err_txt = $this->img_upload->display_errors('', '');
                if ($is_ajax) {
                    return $this->send_save_json([
                        'status' => false,
                        'message' => 'Image upload failed.',
                        'field_errors' => [],
                        'image_error' => $err_txt,
                        'file_errors' => []
                    ]);
                }
                $this->session->set_flashdata('error', 'Image Upload Error: ' . $err_txt);
                redirect($fallback_redirect);
            }
        }

        // Move all validated digital files before opening DB transaction
        $prepared_files = [];
        $move_file_errors = [];
        $this->load->library('upload');

        foreach ($valid_file_rows as $vrow) {
            $i = $vrow['row_index'];
            $_FILES['file_item'] = [
                'name' => $vrow['original_name'],
                'type' => $vrow['mime_type'],
                'tmp_name' => $vrow['tmp_name'],
                'error' => UPLOAD_ERR_OK,
                'size' => $vrow['file_size']
            ];

            $file_config = [
                'upload_path' => './uploads/products/files/',
                'allowed_types' => '*',
                'max_size' => 102400, // 100MB
                'file_name' => 'file_' . ($id > 0 ? $id : 'new') . '_' . time() . '_' . uniqid() . '.' . $vrow['file_ext']
            ];

            $this->upload->initialize($file_config);
            if ($this->upload->do_upload('file_item')) {
                $uploadInfo = $this->upload->data();
                $rel_file_path = 'uploads/products/files/' . $uploadInfo['file_name'];
                $newly_moved_disk_paths[] = FCPATH . $rel_file_path;
                $prepared_files[] = [
                    'file_type_id' => $vrow['file_type_id'],
                    'file_path' => $rel_file_path,
                    'file_name' => $vrow['original_name'],
                    'file_size' => (int)round($uploadInfo['file_size'] * 1024)
                ];
            } else {
                $move_file_errors[] = [
                    'row_index' => $i,
                    'file_number' => $i + 1,
                    'file_name' => $vrow['original_name'],
                    'error' => "Failed uploading '{$vrow['original_name']}': " . $this->upload->display_errors('', '')
                ];
            }
        }

        // If any file move failed, clean up newly moved files and abort without DB changes
        if (!empty($move_file_errors)) {
            foreach ($newly_moved_disk_paths as $path) {
                if (file_exists($path)) {
                    @unlink($path);
                }
            }
            if ($is_ajax) {
                return $this->send_save_json([
                    'status' => false,
                    'message' => 'One or more files could not be saved.',
                    'field_errors' => [],
                    'image_error' => '',
                    'file_errors' => $move_file_errors
                ]);
            }
            $msgs = array_map(function ($fe) {
                return 'File #' . $fe['file_number'] . ': ' . html_escape($fe['error']);
            }, $move_file_errors);
            $this->session->set_flashdata('error', implode('<br>', $msgs));
            redirect($fallback_redirect);
        }

        // 4. Persist everything atomically inside a DB transaction
        $paths_to_delete_after_commit = [];
        $this->db->trans_begin();

        if ($id > 0) {
            $this->General_model->update('products', ['id' => $id], $product_data);
            $product_id = $id;
            $action_msg = 'Product updated successfully!';
        } else {
            $product_id = $this->General_model->insert('products', $product_data);
            $action_msg = 'Product added successfully!';
        }

        // Insert new product_files records
        foreach ($prepared_files as $pf) {
            $this->General_model->insert('product_files', [
                'product_id' => $product_id,
                'file_type_id' => $pf['file_type_id'],
                'file_path' => $pf['file_path'],
                'file_name' => $pf['file_name'],
                'file_size' => $pf['file_size']
            ]);
        }

        // Delete checked existing files (on edit)
        $delete_files = $this->input->post('delete_files');
        if ($id > 0 && !empty($delete_files) && is_array($delete_files)) {
            foreach ($delete_files as $del_file_id) {
                $del_file = $this->General_model->getOne('product_files', [
                    'id' => (int)$del_file_id,
                    'product_id' => $product_id
                ]);
                if ($del_file) {
                    if (!empty($del_file->file_path)) {
                        $paths_to_delete_after_commit[] = FCPATH . $del_file->file_path;
                    }
                    $this->General_model->delete('product_files', ['id' => $del_file->id]);
                }
            }
        }

        if ($this->db->trans_status() === FALSE || empty($product_id)) {
            $this->db->trans_rollback();
            foreach ($newly_moved_disk_paths as $path) {
                if (file_exists($path)) {
                    @unlink($path);
                }
            }
            $db_err = 'Database error occurred while saving product. No changes were saved.';
            if ($is_ajax) {
                return $this->send_save_json([
                    'status' => false,
                    'message' => $db_err,
                    'field_errors' => [$db_err],
                    'image_error' => '',
                    'file_errors' => []
                ]);
            }
            $this->session->set_flashdata('error', $db_err);
            redirect($fallback_redirect);
        }

        $this->db->trans_commit();

        // Remove old replaced image and deleted files only AFTER commit succeeds
        if ($old_image_to_delete !== '' && file_exists($old_image_to_delete)) {
            @unlink($old_image_to_delete);
        }
        foreach ($paths_to_delete_after_commit as $del_path) {
            if (file_exists($del_path)) {
                @unlink($del_path);
            }
        }

        $this->session->set_flashdata('success', $action_msg);

        if ($is_ajax) {
            return $this->send_save_json([
                'status' => true,
                'message' => $action_msg,
                'redirect_url' => base_url('product')
            ]);
        }

        redirect('product');
    }

    /**
     * Get Product Details via AJAX (for Edit and View Modals)
     */
    public function get_detail($id)
    {
        $id = (int)$id;
        $this->db->select('p.*, c.name as category_name, s.name as subcategory_name');
        $this->db->from('products p');
        $this->db->join('categories c', 'c.id = p.category_id', 'left');
        $this->db->join('subcategories s', 's.id = p.subcategory_id', 'left');
        $this->db->where('p.id', $id);
        $product = $this->db->get()->row();

        if ($product) {
            $this->db->select('pf.*, ft.name as file_type_name, ft.extension');
            $this->db->from('product_files pf');
            $this->db->join('file_types ft', 'ft.id = pf.file_type_id', 'inner');
            $this->db->where('pf.product_id', $id);
            $product->files = $this->db->get()->result();

            echo json_encode(['status' => true, 'product' => $product]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Product not found']);
        }
        exit;
    }

    /**
     * Get subcategories by category ID via AJAX
     */
    public function get_subcategories($category_id)
    {
        $category_id = (int)$category_id;
        $subcategories = $this->General_model->getAll('subcategories', ['category_id' => $category_id, 'status' => 1]);
        echo json_encode(['status' => true, 'subcategories' => $subcategories]);
        exit;
    }

    /**
     * Delete Product
     */
    public function delete($id)
    {
        $id = (int)$id;
        $product = $this->General_model->getOne('products', ['id' => $id]);
        if ($product) {
            // Delete product image
            if (!empty($product->image) && file_exists(FCPATH . $product->image)) {
                @unlink(FCPATH . $product->image);
            }

            // Delete all attached files from disk
            $files = $this->General_model->getAll('product_files', ['product_id' => $id]);
            foreach ($files as $f) {
                if (!empty($f->file_path) && file_exists(FCPATH . $f->file_path)) {
                    @unlink(FCPATH . $f->file_path);
                }
            }

            $this->General_model->delete('products', ['id' => $id]);
            $this->session->set_flashdata('success', 'Product and its files deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Product not found.');
        }
        redirect('product');
    }

    /**
     * Toggle Product Status
     */
    public function status($id)
    {
        $id = (int)$id;
        $product = $this->General_model->getOne('products', ['id' => $id]);
        $new_status = null;
        if ($product) {
            $new_status = ((int)$product->status === 1) ? 0 : 1;
            $this->General_model->update('products', ['id' => $id], ['status' => $new_status]);
            if ($this->input->is_ajax_request()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'status' => true,
                    'new_status' => $new_status,
                    'message' => 'Status updated for "' . $product->name . '".',
                ]);
                exit;
            }
            $this->session->set_flashdata('success', 'Status updated for "' . html_escape($product->name) . '".');
        } elseif ($this->input->is_ajax_request()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['status' => false, 'message' => 'Product not found.']);
            exit;
        }
        redirect('product');
    }
}
