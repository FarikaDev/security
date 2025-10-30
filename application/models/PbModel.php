<?php
defined('BASEPATH') or exit('No direct script access allowed');

    class PbModel extends CI_Model
    {

        function __construct()
        {

            parent::__construct();
            $this->db = $this->db;
            $this->db1 = $this->load->database('farika', TRUE);
            $this->db2 = $this->load->database('farika-tax', TRUE);

        }

        public function fetchBarangKembali($param)
        {
            $q = "SELECT DISTINCT 
            DJ.KODEJADWAL, 
            DJ.NOSPB, 
            DJ.NAMABARANG, 
                (SELECT FIRST 1 DJS.WAKTU FROM DETAILJADWALSPB DJS WHERE DJS.KODEJADWAL = DJ.KODEJADWAL 
                AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG AND DJS.QTY > 0), 
                (SELECT FIRST 1 DJS.NOPOLISI FROM DETAILJADWALSPB DJS WHERE DJS.KODEJADWAL = DJ.KODEJADWAL 
                AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG AND DJS.QTY > 0), 
                (SELECT FIRST 1 DJS.OPERATOR FROM DETAILJADWALSPB DJS WHERE DJS.KODEJADWAL = DJ.KODEJADWAL 
                AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG AND DJS.QTY > 0), 
                (SELECT SUM(DJS.QTY) FROM DETAILJADWAL DJS WHERE 
                DJS.KODEJADWAL = DJ.KODEJADWAL AND DJS.NAMABARANG = DJ.NAMABARANG) AS QTYAWAL, 
                (SELECT SUM(DJS.QTY-DJS.QTYKEMBALI) FROM DETAILJADWALSPB DJS 
                WHERE DJS.KODEJADWAL = DJ.KODEJADWAL AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG) AS QTYSISA, 
                (SELECT SUM(DJS.QTYKEMBALI) FROM DETAILJADWALSPB DJS 
                WHERE DJS.KODEJADWAL = DJ.KODEJADWAL AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG) AS QTYKEMBALI 
            FROM DETAILJADWALSPB DJ 
            WHERE (SELECT SUM(DJS.QTY-DJS.QTYKEMBALI) FROM DETAILJADWALSPB DJS 
            WHERE DJS.KODEJADWAL = DJ.KODEJADWAL AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG) > 0 AND (UPPER(NOSPB) LIKE '%$param%' OR UPPER(KODEJADWAL) LIKE '%$param%' OR UPPER(NAMABARANG) LIKE '%$param%') ORDER BY DJ.WAKTU DESC;";
            $query = $this->db1->query($q);

            if($query->num_rows() > 0){
                return $query->result();
            }

        }
        public function fetchLaporanBarangKembali($param)
        {

            // $q = $this->db1->get_where("DETAILJADWALSPB", "QTYKEMBALI < QTYKELUAR AND (UPPER(KODEJADWAL) LIKE '%$param%')");
            // if($q->num_rows() > 0){
            //     return $q->result();
            // }
            // $q = "SELECT * FROM DETAILJADWALSPB WHERE STATUS = 'KELUAR' AND (UPPER(NOSPB) LIKE '%$param%' OR UPPER(KODEJADWAL) LIKE '%$param%' OR UPPER(NAMABARANG) LIKE '%$param%')";
            // $q = "SELECT DISTINCT 
            // DJ.KODEJADWAL, 
            // DJ.NOSPB, 
            // DJ.NAMABARANG, 
            // DJ.QTY 
            // FROM DETAILJADWALSPB DJ 
            // WHERE (SELECT SUM(DJS.QTY-DJS.QTYKEMBALI) FROM DETAILJADWALSPB DJS 
            // WHERE DJS.KODEJADWAL = DJ.KODEJADWAL AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG) > 0 AND (UPPER(NOSPB) LIKE '%$param%' OR UPPER(KODEJADWAL) LIKE '%$param%' OR UPPER(NAMABARANG) LIKE '%$param%');";
            $q = "SELECT DISTINCT 
            DJ.KODEJADWAL, 
            DJ.NOSPB, 
            DJ.NAMABARANG, 
                (SELECT FIRST 1 DJS.WAKTU FROM DETAILJADWALSPB DJS WHERE DJS.KODEJADWAL = DJ.KODEJADWAL 
                AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG AND DJS.QTY > 0), 
                (SELECT FIRST 1 DJS.NOPOLISI FROM DETAILJADWALSPB DJS WHERE DJS.KODEJADWAL = DJ.KODEJADWAL 
                AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG AND DJS.QTY > 0), 
                (SELECT FIRST 1 DJS.OPERATOR FROM DETAILJADWALSPB DJS WHERE DJS.KODEJADWAL = DJ.KODEJADWAL 
                AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG AND DJS.QTY > 0), 
                (SELECT SUM(DJS.QTY) FROM DETAILJADWAL DJS WHERE 
                DJS.KODEJADWAL = DJ.KODEJADWAL AND DJS.NAMABARANG = DJ.NAMABARANG) AS QTYAWAL, 
                (SELECT SUM(DJS.QTY-DJS.QTYKEMBALI) FROM DETAILJADWALSPB DJS 
                WHERE DJS.KODEJADWAL = DJ.KODEJADWAL AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG) AS QTYSISA, 
                (SELECT SUM(DJS.QTYKEMBALI) FROM DETAILJADWALSPB DJS 
                WHERE DJS.KODEJADWAL = DJ.KODEJADWAL AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG) AS QTYKEMBALI 
            FROM DETAILJADWALSPB DJ 
            WHERE (SELECT SUM(DJS.QTY-DJS.QTYKEMBALI) FROM DETAILJADWALSPB DJS 
            WHERE DJS.KODEJADWAL = DJ.KODEJADWAL AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG) > 0 AND (UPPER(NOSPB) LIKE '%$param%' OR UPPER(KODEJADWAL) LIKE '%$param%' OR UPPER(NAMABARANG) LIKE '%$param%') ORDER BY DJ.WAKTU DESC;";
            $query = $this->db1->query($q);

            if($query->num_rows() > 0){
                return $query->result();
            }

        }
        public function fetchBarangKembaliMemo($param)
        {
            $search = strtoupper($param);
            $q = "SELECT TDM.ID_DTLMEMO, TDM.TANGGAL, TDM.NOMORMEMO, TDM.NAMABARANG, TDM.QTYKELUAR, (TDM.QTYKELUAR - TDM.QTYKEMBALI) AS QTYSISA, TDM.QTYKEMBALI, TDM.FOTO
                FROM TBLDTLMEMO TDM, TBLMEMO TM
                WHERE TM.NOMORMEMO = TDM.NOMORMEMO 
                AND (TDM.QTYKELUAR - TDM.QTYKEMBALI) > 0
                AND UPPER(TDM.NOMORMEMO) LIKE '%$search%'
                AND TM.STATUS_KEMBALI = 1
                ORDER BY TANGGAL DESC";
            $query = $this->db1->query($q);

            if($query->num_rows() > 0){
                return $query->result();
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


    }

