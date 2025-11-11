<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {

    public function getData()
    {
        $this->db->select('mahasiswa.*, prodi.nama_prodi');
        $this->db->from('mahasiswa');
        $this->db->join('prodi', 'mahasiswa.id_prodi = prodi.id_prodi', 'left');
        return $this->db->get()->result();
    }

    public function insertData($data)
    {
        $this->db->insert('mahasiswa', $data);
    }

    public function getDataById($id)
    {
        return $this->db->get_where('mahasiswa', array('id_mahasiswa' => $id))->row();
    }

    public function updateData($id, $data)
    {
        $this->db->where('id_mahasiswa', $id);
        $this->db->update('mahasiswa', $data);
    }

    public function deleteData($id)
    {
        $this->db->where('id_mahasiswa', $id);
        $this->db->delete('mahasiswa');
    }

    public function getProdi()
    {
        return $this->db->get('prodi')->result();
    }
}
