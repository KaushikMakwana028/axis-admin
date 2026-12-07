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

        $this->load->view('header_view', $data);
        $this->load->view('user_detail', $data);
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
     * Toggle User Active / Inactive Status
     */
    public function status($id = 0)
    {
        $id = (int)$id;
        $user = $this->General_model->getOne('users', ['id' => $id]);
        $current_admin_id = (int)$this->session->userdata('admin_id');

        if (!$user) {
            $this->session->set_flashdata('error', 'User not found.');
            redirect('user');
        }

        if ((int)$user->role === 1 || (int)$user->id === $current_admin_id) {
            $this->session->set_flashdata('error', 'Administrator account status cannot be modified from here.');
            redirect('user');
        }

        $new_status = ((int)$user->status === 1) ? 0 : 1;
        $this->General_model->update('users', ['id' => $id], ['status' => $new_status]);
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
