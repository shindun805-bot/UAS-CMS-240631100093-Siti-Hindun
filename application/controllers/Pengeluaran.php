<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pengeluaran_model');
        $this->load->library('form_validation');
    }

    public function beranda() {
        $data['jumlah'] = count($this->Pengeluaran_model->get_all());
        $data['total']  = $this->Pengeluaran_model->total();
        $this->load->view('pengeluaran/beranda', $data);
    }

    public function index() {
        $data['pengeluaran'] = $this->Pengeluaran_model->get_all();
        $data['total'] = $this->Pengeluaran_model->total();
        $this->load->view('pengeluaran/index', $data);
    }

    public function rekap() {
        $data['rekap'] = $this->Pengeluaran_model->rekap_kategori();
        $data['total'] = $this->Pengeluaran_model->total();
        $this->load->view('pengeluaran/rekap', $data);
    }

    private function _rules() {
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'required|trim');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|numeric|greater_than[0]');
        $this->form_validation->set_message('required', '{field} wajib diisi.');
        $this->form_validation->set_message('numeric', '{field} harus berupa angka.');
        $this->form_validation->set_message('greater_than', '{field} harus lebih dari 0.');
    }

    private function _data() {
        return [
            'tanggal'    => $this->input->post('tanggal', TRUE),
            'kategori'   => $this->input->post('kategori', TRUE),
            'keterangan' => $this->input->post('keterangan', TRUE),
            'jumlah'     => $this->input->post('jumlah', TRUE),
        ];
    }

    public function tambah() {
        $this->_rules();
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('pengeluaran/form');
        } else {
            $this->Pengeluaran_model->insert($this->_data());
            $this->session->set_flashdata('pesan', 'Data berhasil ditambahkan.');
            redirect('pengeluaran');
        }
    }

    public function edit($id) {
        $row = $this->Pengeluaran_model->get_by_id($id);
        if (!$row) { show_404(); }

        $this->_rules();
        if ($this->form_validation->run() == FALSE) {
            $data['row'] = $row;
            $this->load->view('pengeluaran/form', $data);
        } else {
            $this->Pengeluaran_model->update($id, $this->_data());
            $this->session->set_flashdata('pesan', 'Data berhasil diubah.');
            redirect('pengeluaran');
        }
    }

    public function hapus($id) {
        $this->Pengeluaran_model->delete($id);
        $this->session->set_flashdata('pesan', 'Data berhasil dihapus.');
        redirect('pengeluaran');
    }
}