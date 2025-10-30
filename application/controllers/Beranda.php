<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beranda extends CI_Controller {

	function __construct()
    {

        parent::__construct();

		if(!$this->session->userdata('nama')){
            redirect('auth');
        }
		$this->farika = $this->load->database('farika', TRUE);
		$this->farika2 = $this->load->database('farika-tax', TRUE);

    }

    public function index()
	{

		$data['page'] = 'Beranda';

		$q = $this->farika->select_sum('QTY')->select_sum('QTYKEMBALI')->get('DETAILJADWALSPB');
		if($q->num_rows() > 0){
			$data['totalKeluar'] = $q->row()->QTY;
			$data['totalKembali'] = $q->row()->QTYKEMBALI;
		}


		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('beranda/index');
		$this->load->view('template/foot');
	}

}