<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class installment_model extends CI_Model
{
    public function get_by_loan($loan_id)
    {
        $this->db->where('loan_id', $loan_id);
        $this->db->order_by('month', 'ASC');
        return $this->db->get('installments')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('installments', $data);
    }

    public function update($installment_id, $data)
    {
        $this->db->where('installment_id', $installment_id);
        return $this->db->update('installments', $data);
    }

    public function generate_schedule($loan_id)
    {
        $this->db->trans_start();

        $this->load->model('loan_model');
        $loan = $this->loan_model->get_by_id;

        $raw_amount = $loan->amount / $loan->month;
        $base_amount = floor($raw_amount / 1000) * 1000;

        $total_generate = 0;

        for ($i = 0; $i <= $loan->month; $i++) {
            if ($i == $loan->month) {
                $amount = $loan->amount - $total_generate;
            } else {
                $amount = $base_amount;
                $total_generate += $amount;
            }

            $data = [
                'loan_id' => $loan_id,
                'month' => $i,
                'due_date' => date('Y-m-d', strtotime("+$i month")),
                'base_amount' => $amount,
                'penalty_amount' => 0,
                'total_amount' => $amount,
                'status' => 'unpaid',
                'created_at' => date('Y-m-d')
            ];
            $this->insert($data);
        }

        $this->db->trans_complete();

    }

    public function apply_penalty($loan_id)
    {
        $installments = $this->get_by_loan($loan_id);
        $today = date('Y-m-d');

        foreach ($installments as $item) {
            if ($item->status == 'unpaid' && $today > $item->due_date && $item->penalty_amount == 0) {
                $penalty = $item->base_amount * 0.05;

                $this->update($item->installment_id, [
                    'penalty_amount' => $penalty,
                    'total_amount' => $item->base_amount + $penalty
                ]);
            }
        }
    }
}