<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Surveyor extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in() || !$this->ion_auth->in_group('surveyor')) {
            redirect('auth/login');
        }

        $this->load->model('loan_model');
    }

    public function index()
    {
        $data['pending_loans'] = $this->loan_model->get_by_status('pending');
        $this->load->view('surveyor/surveyor_view', $data);
    }

    public function edit($loan_id, $status)
    {
        
        $this->loan_model->update($loan_id, ['status' => $status]);
        if ($status == 'surveyed') {
            $this->session->set_flashdata('success', 'Peminjaman berhasil di survey');
        } elseif ($status == 'rejected') {
            $this->session->set_flashdata('success', 'Peminjaman berhasil di tolak');
        } else {
            $this->session->set_flashdata('error', 'gagal mengeksekusi perintah!');
        }
        redirect('surveyor');
    }
}