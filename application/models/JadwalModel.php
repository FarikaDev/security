<?php
defined('BASEPATH') or exit('No direct script access allowed');

    class JadwalModel extends CI_Model
    {

        function __construct()
        {

            parent::__construct();
            $this->db = $this->db;
            $this->db1 = $this->load->database('farika', TRUE);
            $this->db2 = $this->load->database('farika-tax', TRUE);

        }

        public function fetchJadwal()
        {
            $q = $this->db1->get_where('JADWAL', array(
                'TANGGAL' => 'NOW',
                'STATUS' => 'Y',
                'CABANG' => 'PABRIK BARU'
            ));
            if($q->num_rows() > 0){
                return $q->result();
            }
        }

        public function getDetailById($param)
        {
            $id = str_replace('-','/', $param);
            $q = $this->db1->where('KODEJADWAL', $id);
            $q = $this->db1->where('QTYKELUAR < QTY');
            $q = $this->db1->get('DETAILJADWAL');
            if($q->num_rows() > 0){
                return $q->result();
            }
        }

        public function getCariKendaraan($param)
        {
            $search = strtoupper($param);
            $q = "SELECT FIRST 20 NOPOLISI, MERK FROM MASTERKENDARAAN WHERE (UPPER(NOPOLISI) LIKE '%$search%' OR UPPER(MERK) LIKE '%$search%')";
            $query = $this->db1->query($q);
            if($query->num_rows() > 0){
                return $query->result();
            }
        }

        public function getCount($param)
        {
            $id = base64_decode($param);
            $q = $this->db1->get_where('JADWAL', ['KODEJADWAL' => $id]);
            return $q->num_rows();
        }

        public function getCountDetail($param)
        {
            $id = str_replace('-','/', $param);
            $q = $this->db1->get_where('DETAILJADWAL', ['KODEJADWAL' => $id]);
            return $q->num_rows();
        }

        public function updateJamKeluar($param)
        {
            $id = base64_decode($param);
            if($this->db1->update('JADWAL', array(
                'JAMKELUARCP' => 'NOW',
                'OPERATORJAMKELUAR' => $this->session->userdata('nama')
            ), ['KODEJADWAL' => $id])){
                return TRUE;
            }else{
                return FALSE;
            }
        }

        public function updateJamMasuk($param)
        {
            $id = base64_decode($param);
            if($this->db1->update('JADWAL', array(
                'JAMMASUKCP' => 'NOW',
                'OPERATORJAMMASUK' => $this->session->userdata('nama')
            ), ['KODEJADWAL' => $id])){
                return TRUE;
            }else{
                return FALSE;
            }
        }

        public function getJadwalById($param)
        {
            $id = base64_decode($param);
            $q = $this->db1->get_where('JADWAL', ['KODEJADWAL' => $id]);
            if($q->num_rows() > 0)
            {
                return $q->row();
            }
        }

    }