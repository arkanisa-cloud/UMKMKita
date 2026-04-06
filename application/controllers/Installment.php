<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Installment extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->ion_auth->logged_in() || !$this->ion_auth->in_group('member')) {
            redirect('auth/login');
        }
        $this->load->model('Installment_model');
    }

    public function index($loan_id)
    {
        $this->Installment_model->apply_penalty($loan_id);

        $data['installments'] = $this->Installment_model->get_by_loan($loan_id);
        $data['loan_id'] = $loan_id;

        $this->load->view('installment/installment_view', $data);
    }

    public function edit($installment_id, $loan_id)
    {
        $this->Installment_model->update($installment_id, ['status' => 'paid']);
        $this->session->set_flashdata('success', 'Pembayaran cicilan berhasil!');
        redirect('installment/index' . $loan_id);
    }



}