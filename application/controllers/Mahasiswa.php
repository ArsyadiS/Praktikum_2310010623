<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->helper('url');
    }

    public function index()
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->getData();
        $this->load->view('mahasiswa_view', $data);
    }

    public function tambah()
    {
        $data['prodi'] = $this->Mahasiswa_model->getProdi();
        $this->load->view('mahasiswa_tambah', $data);
    }

    public function tambah_aksi()
    {
        $NIM = $this->input->post('NIM');
        $nama_mhs = $this->input->post('nama_mhs');
        $id_prodi = $this->input->post('id_prodi');

        $data = array(
            'NIM' => $NIM,
            'nama_mhs' => $nama_mhs,
            'id_prodi' => $id_prodi
        );

        $this->Mahasiswa_model->insertData($data);
        redirect('mahasiswa');
    }

    public function edit($id)
    {
        $data['prodi'] = $this->Mahasiswa_model->getProdi();
        $data['mahasiswa'] = $this->Mahasiswa_model->getDataById($id);
        $this->load->view('mahasiswa_edit', $data);
    }


    public function update()
    {
        $id = $this->input->post('id_mahasiswa');
        $NIM = $this->input->post('NIM');
        $nama_mhs = $this->input->post('nama_mhs');
        $id_prodi = $this->input->post('id_prodi');

        $data = array(
            'NIM' => $NIM,
            'nama_mhs' => $nama_mhs,
            'id_prodi' => $id_prodi
        );

        $this->Mahasiswa_model->updateData($id, $data);
        redirect('mahasiswa');
    }

    public function hapus($id)
    {
        $this->Mahasiswa_model->deleteData($id);
        redirect('mahasiswa');
    }

    public function cetak()
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->getData();
        $this->load->view('mahasiswa_print', $data);
    }
}
