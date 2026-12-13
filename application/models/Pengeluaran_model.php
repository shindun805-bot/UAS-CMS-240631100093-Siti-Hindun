<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran_model extends CI_Model {

    public function get_all() {
        return $this->db->order_by('tanggal', 'DESC')->get('pengeluaran')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('pengeluaran', ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('pengeluaran', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('pengeluaran', $data);
    }

    public function delete($id) {
        return $this->db->delete('pengeluaran', ['id' => $id]);
    }

    public function total() {
        $total = $this->db->select_sum('jumlah')->get('pengeluaran')->row()->jumlah;
        return $total ? $total : 0;
    }

    public function rekap_kategori() {
        return $this->db
            ->select('kategori, COUNT(*) AS jumlah_transaksi, SUM(jumlah) AS total')
            ->group_by('kategori')
            ->order_by('total', 'DESC')
            ->get('pengeluaran')
            ->result();
    }
}