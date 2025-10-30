<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // if($this->session->userdata('nama')){
        //     redirect('beranda');
        // }

        $this->dbfarikamobil = $this->db;
        $this->dbfarika = $this->load->database('farika', TRUE);
        $this->dbfarikatax = $this->load->database('farika-tax', TRUE);
    }

	public function index()
	{
		$this->load->view('template/auth-head');
		$this->load->view('auth/index');
		$this->load->view('template/auth-head');
	}


    public function proses_login()
    {
        if($this->input->is_ajax_request())
        {
            $userName = $this->input->post('txUsername');
            $password = $this->input->post('txPassword');

            $q = $this->db->get_where('USER_M', array(
                'UPPER(NAMAUSER)' => strtoupper($userName),
                'UPPER(PASS)' => strtoupper($password)
            ));

            if($q->num_rows() > 0){
                
                $dataUser = $q->row();
                $jabatan = $dataUser->JABATAN;

                if($jabatan == "SECURITY"){

                    $data = array(
                        'nama' => $dataUser->NAMAUSER,
                        'jabatan' => $dataUser->JABATAN,
                        'lokasi' => $dataUser->LOKASI,
                    );

                    $this->session->set_userdata($data);

                    $output = array(
                        'status' => true,
                        'redirect' => base_url('beranda'),
                    );

                }else{
                    $data = array(
                        'nama' => $dataUser->NAMAUSER,
                        'jabatan' => $dataUser->JABATAN,
                        'lokasi' => $dataUser->LOKASI,
                    );

                    $this->session->set_userdata($data);

                    $output = array(
                        'status' => true,
                        'redirect' => base_url('beranda'),
                    );
                }
                // else{

                //     $output = array(
                //         'status' => false,
                //         'redirect' => 'Pengguna hanya untuk jabatan security',
                //     );

                // }

            }else{

                $output = array(
                    'status' => false,
                    'message' => 'Pengguna tidak ditemukan',
                );

            }

            // $output = array(
            //     'username' => $userName,
            //     'password' => $password
            // );

            echo json_encode($output);

        }else{
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}