<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Approval extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->ion_auth->logged_in() || !$this->ion_auth->in_group('manager')) {
            redirect('auth/login');
        }

        $this->load->model('loan_model');
        $this->load->model('installment_model');
    }

    public function index()
    {
        $data['surveyed_loans'] = $this->loan_model->get_by_status('surveyed');
        $this->load->view('manager/manager_view', $data);
    }

    public function edit($loan_id, $status)
    {
        $this->loan_model->update($loan_id, ['status' => $status]);
        if ($status == 'approved') {
            $this->installment_model->generate_schedule($loan_id);
            $this->session->set_flashdata('success', 'Pinjaman disetujui & jadwal cicilan dibuat!');
        } else {
            $this->session->set_flashdata('success', 'Pinjaman berhasil di tolak!');
        }

        redirect('approval');
    }
}