<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('is_login')) {
        redirect('auth');
        }

        if ($this->session->userdata('role') != 'admin') {
        redirect('auth');
        }

        $this->load->model('pemesanan_model');
    }

    public function index()
    {
        $this->dashboard();
    }

    public function dashboard()
    {
        $data['title'] = 'dashboard admin';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/dashboard');
        $this->load->view('templates/footer');
    }

    public function kendaraan()
    {
        $data['title'] = 'data mobil';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/mobil/index');
        $this->load->view('templates/footer');
    }

    public function supir()
    {
        $data['title'] = 'data supir';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/supir/index');
        $this->load->view('templates/footer');
    }

   public function pemesanan()
    {
        $data['title'] = 'data pemesanan';

        $data['pemesanan'] = $this->pemesanan_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/pemesanan/index', $data);
        $this->load->view('templates/footer');
    }

    public function pembayaran()
    {
        $data['title'] = 'data pembayaran';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/pembayaran/index');
        $this->load->view('templates/footer');
    }

    public function laporan()
    {
        $data['title'] = 'laporan';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin');
        $this->load->view('templates/topbar');
        $this->load->view('admin/laporan/index');
        $this->load->view('templates/footer');
    }
}