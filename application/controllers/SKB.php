<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SKB extends CI_Controller {

    function __construct()
    {

        parent::__construct();
        if(!$this->session->userdata('nama')){
            redirect('beranda');
        }
        $this->load->model('PbModel', 'model');
        $this->farika = $this->load->database('farika', TRUE);
        $this->farika2 = $this->load->database('farika-tax', TRUE);
        // $this->bap = $this->load->database('bap', TRUE);

    }

    public function index()
    {

        $data['page'] = 'SKB';

        $this->load->view('template/top');
        $this->load->view('template/head');
        $this->load->view('template/nav', $data);
        $this->load->view('skb/index');
        $this->load->view('template/foot');
    }
    public function laporan()
    {
        $data['page'] = 'Laporan SKB';

        $this->load->view('template/top');
        $this->load->view('template/head');
        $this->load->view('template/nav', $data);
        $this->load->view('skb/laporan');
        $this->load->view('template/foot');
    }

    public function list_nik(){

        if ($this->input->is_ajax_request())
        {
            // $dataNik = $this->farika->select('NIK')->get('MASTERKARYAWAN')->result();
            $dataNik = $this->farika->select('NIK')->where('AKTIF', 'Y')->get('MASTERKARYAWAN')->result();
            
            echo json_encode($dataNik);
        }
        else
        {
            echo 'No direct script access allowed';
            exit();
        }
    }
    public function nama_list()
    {
        if($this->input->is_ajax_request())
        {
            $dataId = $this->input->get('dataNikCode');
            $dataResult = $this->farika->select('NAMA')->where('NIK', $dataId)->get('MASTERKARYAWAN')->result();

            if ($dataResult){

                $output = array(
                    'success' => true,
                    'data' => $dataResult
                );
            }else{

                $output = array(
                    'error' => true,
                    'message' => 'Something went wrong'
                );
            }

            echo json_encode($output);
        }
        else
        {
            echo 'No direct script access allowed';
            exit();
        }
    }
    public function nama_list2()
    {
        if($this->input->is_ajax_request())
        {
            $noPengantar = $this->input->get('noPengantar');
            // $dataResult = $this->farika->select('NIKOPERAT, NIKSUPIR, NIKPENERIMA')->where('NIK', $dataId)->get('NOPENGA')->result();
            $qNAMA = "SELECT P.NOPENGANTAR, (SELECT NAMA FROM MASTERKARYAWAN M WHERE M.NIK = P.NIKOPERAT) AS OPERAT, (SELECT NAMA FROM MASTERKARYAWAN M WHERE M.NIK = P.NIKSUPIR) AS SUPIR, (SELECT NAMA FROM MASTERKARYAWAN M WHERE M.NIK = P.NIKPENERIMA) AS PENERIMA FROM PENGANTARBARANG P WHERE P.NOPENGANTAR = '$noPengantar'";
            $dataResult = $this->db->query($qNAMA)->row();
            

            if ($dataResult){

                $output = array(
                    'success' => true,
                    'data' => $dataResult
                );
            }else{

                $output = array(
                    'error' => true,
                    'message' => 'Something went wrong'
                );
            }

            echo json_encode($output);
        }
        else
        {
            echo 'No direct script access allowed';
            exit();
        }
    }
    public function get_lokasi()
    {
        if($this->input->is_ajax_request())
        {

            $q = "SELECT NAMALOKASI FROM MSLOKASI ORDER BY NAMALOKASI";
            $query = $this->db->query($q);
            if($query->num_rows() > 0){
                echo json_encode($query->result());
            }
        }else{
            exit('No direct script access allowed');
        }
    }
    public function list_SKB()
    {
        if($this->input->is_ajax_request())
        {

            $output = '';
            $txSearch = $this->input->post('txSearch');
            $stats = $this->input->post('stats');
            $loc = $this->input->post('loc');

            if($stats == "SEMUA"){
                $stats = "";
            }
            if($loc == "SEMUA"){
                $loc = "";
            }

            $q = "SELECT FIRST 30 P.*, (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BARANG') AS STATS_BARANG, (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BON') AS STATS_BON, (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'SKB') AS STATS_SKB FROM PENGANTARBARANG P WHERE P.STATUS LIKE '%$stats%' AND P.NOPENGANTAR LIKE '%$txSearch%' AND LOKASITUJUAN LIKE '%$loc%' ORDER BY P.TANGGAL DESC;";

            $query = $this->farika->query($q);

            // echo json_encode($query->num_rows());

            // $output .= 
            // '
            // <table id="datatableSKB" class="table table-hover table-bordered dt-responsive align-middle table-nowrap w-100">
            //     <thead class="table-light">
            //         <tr>
            //             <th class="text-center" style="width:20px;">NO</th>
            //             <th class="text-center" style="width:50px;">TANGGAL</th>
            //             <th style="width:100px;">NOMOR PENGANTARAN</th>
            //             <th style="width:150px;">LOKASI ASAL DAN TUJUAN</th>
            //             <th class="text-center" style="width:50px;">JUMLAH BARANG</th>
            //             <th class="text-center" style="width:50px;">FOTO DAN TTD</th>
            //         </tr>
            //     </thead>
            //     <tbody>
            //             ';

            if($query->num_rows() > 0){


                $no = 1;

                foreach($query->result() as $row){

                    // status penerimaan
                    $labelTerima = '<span class="badge bg-warning rounded-pill">PENDING</span>';
                    if($row->STATUS == "DITERIMA"){
                        $labelTerima = '<span class="badge bg-success rounded-pill">DITERIMA</span>';
                    }

                    //lokasi asal dan tujuan
                    $locAsal = '<span class="badge round-pills font-size-12 bg-primary">' . $row->LOKASI . '</span>';
                    $locTujuan = '<span class="badge round-pills font-size-12 bg-primary">' . $row->LOKASITUJUAN . '</span>';
                    // $noPenawaran = '<a href="' . base_url('direktur/penawaran_preview/') . $token . '" class="fw-bold text-primary" target="_blank">' . $row->no_penawaran . '</a>';
                    $noPengantar = '<a href="javascript:void(0)" class="fw-bold text-primary" target="_blank">' . $row->NOPENGANTAR . '</a>';

                    // count barang
                    $countProduk = $this->farika->get_where('PENGANTARBARANGDTL', ['NOPENGANTAR' => $row->NOPENGANTAR])->num_rows();

                    $btnFoto = '<a href="javascript:void(0)" class="btn btn-outline-primary btn-sm me-1 fotoSPB" data-no="'.$row->NOPENGANTAR.'" data-id="'.$row->STATUS.'"><i class="bx bxs-camera-plus"></i></a>';
                    $btnTTD = '<a href="javascript:void(0)" class="btn btn-sm me-1 ttdSPB" data-no="'.$row->NOPENGANTAR.'"><i class="bx bxs-pen"></i></a>';

                    $tglPengantar = date('d M, Y', strtotime($row->TANGGAL));

                    //Cek Status Foto Barang
                    $labelBarang = '<span class="badge bg-secondary rounded-pill">BARANG</span>';
                    // $qBarang = "SELECT NOSKB FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = '$row->NOPENGANTAR' AND T.JENIS = 'BARANG'";
                    // $qBarang = $this->farika->query($q)->num_rows();
                    if($row->STATS_BARANG > 0){
                        $labelBarang = '<span class="badge bg-success rounded-pill">BARANG</span>';
                    }

                    //Cek Status Foto Bon
                    $labelBon = '<span class="badge bg-secondary rounded-pill">BON</span>';
                    // $qBon = "SELECT NOSKB FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = '$row->NOPENGANTAR' AND T.JENIS = 'BON'";
                    // $qBon = $this->farika->query($q)->num_rows();
                    if($row->STATS_BON > 0){
                        $labelBon = '<span class="badge bg-success rounded-pill">BON</span>';
                    }

                    //Cek Status Foto SKB
                    $labelSKB = '<span class="badge bg-secondary rounded-pill">SKB</span>';
                    // $qSKB = "SELECT NOSKB FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = '$row->NOPENGANTAR' AND T.JENIS = 'SKB'";
                    // $qSKB = $this->farika->query($q)->num_rows();
                    if($row->STATS_SKB > 0){
                        $labelSKB = '<span class="badge bg-success rounded-pill">SKB</span>';
                    }
                    
                    // $output .= 
                    // '
                    // <tr>
                    //     <td class="text-center fw-bold text-muted">' . $no . '</td>
                    //     <td class="text-center fw-bold text-muted">'. $tglPengantar . '</td>
                    //     <td>' . $noPengantar . '<p class="text-muted mb-0 font-size-14">' . $labelTerima . '</p></td>
                    //     <td class="fw-bold text-muted">' . $locAsal . ' <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAAXNSR0IArs4c6QAAAJ9JREFUSEvtkVEOQDAQRKdHcxQnwUlwE0dxE4y0CVHd2mpC0v1V83bfGGQekzkfBSAa/qSiBsAIYBbXB1QlLwCG7d8uBqJRRABnAlBLkBQAIdRUhSCpAFcDL6G2y4QATkVMl3zT2l5O798EeK94SxF7YOmPFN2pOapjydzcG86AlAsYys2DowVEhWsv6K0Wafn9u+aCqGD3qABEXf9XtAJQWRsZmDDZ0AAAAABJRU5ErkJggg=="/>' . $locTujuan . '</td>
                    //     <td class="text-center fw-bold text-muted"><a href="javascript:void(0)" data-no="'.$row->NOPENGANTAR.'" class="fw-bold text-primary detailProduk">' . $countProduk . '<p class="text-muted mb-0 font-size-12"><span class="badge bg-primary font-size-10 rounded-pill">BARANG<span></p></a></td>
                    //     <td class="text-center">' . $btnFoto . ' ' . $btnTTD . '</td>
                    // </tr>
                    // ';

                    // $no++;
                    $output .= 
                    '
                    <div class="col-xl-4 col-md-12 col-sm-12">
                        <div class="card shadow" style="min-width:390px;min-height:217px">
                            <div class="card-body">
                                <p class="mb-0 text-muted"><span class="fw-bold me-2">NOMOR SKB : </span><span class="text-primary fw-bold">' . $row->NOPENGANTAR . '</span></p>
                                <p class="mb-0 text-muted"><span class="fw-bold me-2">TANGGAL PENGANTAR : </span>' . $tglPengantar . '</p>
                                <p class="mb-0 text-muted"><span class="fw-bold me-2">JUMLAH BARANG : </span>' . $countProduk . ' <span class="badge bg-primary rounded-pill">BARANG</span></p>
                                <p class="mb-0 text-muted"><span class="fw-bold me-2">LOKASI ASAL : </span>' . $row->LOKASI . '</p>
                                <p class="mb-0 text-muted"><span class="fw-bold me-2">LOKASI TUJUAN : </span>' . $row->LOKASITUJUAN . '</p>
                                <p class="mb-2 text-muted"><span class="fw-bold me-2">STATUS PENERIMAAN : ' . $labelTerima . '</p>
                                <p class="mb-2 text-muted"><span class="fw-bold me-2">STATUS UPLOAD : ' . $labelBarang . ' ' . $labelBon . ' ' . $labelSKB . '</p>
                                <br>
                                <p class="text-end mb-0">
                                    <button data-no="'.$row->NOPENGANTAR.'" class="btn btn-success waves-effect waves-light btn-sm detailProduk" data-no="">BARANG <i class="bx bxs-receipt"></i></button>
                                    <button class="btn waves-effect waves-light btn-sm fotoSPB" style="background-color: #03A8B0;color:white" data-no="'.$row->NOPENGANTAR.'" data-terima="'.$row->STATUS.'">FOTO <i class="bx bxs-camera"></i></button>
                                    <a href="' . base_url('SKB/SKB_previews/') . str_replace('/','-',$row->NOPENGANTAR) . '" class="btn btn-sm" style="background-color: #FF5733;color:white">TTD <i class="bx bxs-lock"></i></a>
                                </p>
                            </div>
                        </div>
                    </div>
                    ';

                }

                // $output .= 
                // '
                // </tbody></table>
                // ';

                echo $output;

            }else{
                echo '<p class="text-center">Data tidak ditemukan</p>';
            }


        }else{
            exit('No direct script access allowed');
        }
    }
    public function data_laporan()
    {
        if($this->input->is_ajax_request())
        {

            $output = '';
            $tgl_awal = date('m/d/Y', strtotime($this->input->post('tgl_awal')));
            $tgl_akhir = date('m/d/Y', strtotime($this->input->post('tgl_akhir')));
            $lokasi = $this->input->post('lokasi');
            $kelengkapan = $this->input->post('kelengkapan');
            // $qLokasi = ""
            if($lokasi == "SEMUA"){
                $lokasi = "";
            }


            // $q = "SELECT FIRST 30 P.*, (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BARANG') AS STATS_BARANG, (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BON') AS STATS_BON, (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'SKB') AS STATS_SKB FROM PENGANTARBARANG P WHERE P.STATUS LIKE '%$stats%' AND P.NOPENGANTAR LIKE '%$txSearch%' AND LOKASITUJUAN LIKE '%$loc%' ORDER BY P.TANGGAL DESC;";
            $q = "SELECT P.TANGGAL, P.NOPENGANTAR, P.LOKASI, P.LOKASITUJUAN, 
            (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BARANG') AS BARANG,
            (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BON') AS BON,
            (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'SKB') AS SKB, P.OPERATORKU
            FROM PENGANTARBARANG P
            WHERE P.TANGGAL BETWEEN '$tgl_awal' AND '$tgl_akhir' AND P.LOKASITUJUAN LIKE '%$lokasi%'";

            $query = $this->farika->query($q);

            // echo json_encode($query->num_rows());

            $output .= 
            '
            <table id="datatableSKB" class="table table-hover table-bordered dt-responsive align-middle table-nowrap w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">NO</th>
                        <th class="text-center">TANGGAL</th>
                        <th >NOMOR PENGANTARAN</th>
                        <th class="text-center" style="width:150px;">LOKASI ASAL</th>
                        <th class="text-center" style="width:50px;">LOKASI TUJUAN</th>
                        <th class="text-center" style="width:50px;">OPERATOR</th>
                        <th class="text-center" style="width:50px;">BARANG</th>
                        <th class="text-center" style="width:50px;">BON</th>
                        <th class="text-center" style="width:50px;">SKB</th>
                    </tr>
                </thead>
                <tbody>
                        ';

            if($query->num_rows() > 0){


                $no = 1;

                foreach($query->result() as $row){
                    $tglPengantar = date('d M, Y', strtotime($row->TANGGAL));

                    if($kelengkapan == "SEMUA"){
                        $output .= 
                        '
                        <tr>
                            <td class="text-center fw-bold text-muted">' . $no . '</td>
                            <td class="text-center fw-bold text-muted">'. $tglPengantar . '</td>
                            <td class="fw-bold text-muted">' . $row->NOPENGANTAR . '</td>
                            <td class="fw-bold text-muted">' . $row->LOKASI . '</td>
                            <td class="fw-bold text-muted">' . $row->LOKASITUJUAN . '</td>
                            <td class="fw-bold text-muted">' . $row->OPERATORKU . '</td>
                        ';
                        if($row->BARANG > 0){
                            $output .=
                            '
                                <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-success"><i class="bx bx-check-circle font-size-16 align-middle"></i></button></td>
                            ';
                        }else{
                            $output .=
                            '
                                <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-danger"><i class="bx bx-x-circle font-size-16 align-middle"></i></button></td>
                            ';
                        }
                        if($row->BON > 0){
                            $output .=
                            '
                                <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-success"><i class="bx bx-check-circle font-size-16 align-middle"></i></button></td>
                            ';
                        }else{
                            $output .=
                            '
                                <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-danger"><i class="bx bx-x-circle font-size-16 align-middle"></i></button></td>
                            ';
                        }
                        if($row->SKB > 0){
                            $output .=
                            '
                                <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-success"><i class="bx bx-check-circle font-size-16 align-middle"></i></button></td>
                            ';
                        }else{
                            $output .=
                            '
                                <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-danger"><i class="bx bx-x-circle font-size-16 align-middle"></i></button></td>
                            ';
                        }
                        $output .=
                        '
                            </tr>
                        ';

                        $no++;
                    }else if($kelengkapan == "BELUM LENGKAP"){
                        if($row->BARANG == "0" || $row->BON == "0" || $row->SKB == "0"){
                            $output .= 
                            '
                            <tr>
                                <td class="text-center fw-bold text-muted">' . $no . '</td>
                                <td class="text-center fw-bold text-muted">'. $tglPengantar . '</td>
                                <td class="fw-bold text-muted">' . $row->NOPENGANTAR . '</td>
                                <td class="fw-bold text-muted">' . $row->LOKASI . '</td>
                                <td class="fw-bold text-muted">' . $row->LOKASITUJUAN . '</td>
                                <td class="fw-bold text-muted">' . $row->OPERATORKU . '</td>
                            ';
                            if($row->BARANG > 0){
                                $output .=
                                '
                                    <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-success"><i class="bx bx-check-circle font-size-16 align-middle"></i></button></td>
                                ';
                            }else{
                                $output .=
                                '
                                    <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-danger"><i class="bx bx-x-circle font-size-16 align-middle"></i></button></td>
                                ';
                            }
                            if($row->BON > 0){
                                $output .=
                                '
                                    <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-success"><i class="bx bx-check-circle font-size-16 align-middle"></i></button></td>
                                ';
                            }else{
                                $output .=
                                '
                                    <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-danger"><i class="bx bx-x-circle font-size-16 align-middle"></i></button></td>
                                ';
                            }
                            if($row->SKB > 0){
                                $output .=
                                '
                                    <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-success"><i class="bx bx-check-circle font-size-16 align-middle"></i></button></td>
                                ';
                            }else{
                                $output .=
                                '
                                    <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-danger"><i class="bx bx-x-circle font-size-16 align-middle"></i></button></td>
                                ';
                            }
                            $output .=
                            '
                                </tr>
                            ';

                            $no++;
                        }
                    }else if($kelengkapan == "LENGKAP"){
                        if($row->BARANG != "0" && $row->BON != "0" && $row->SKB != "0"){
                            $output .= 
                            '
                            <tr>
                                <td class="text-center fw-bold text-muted">' . $no . '</td>
                                <td class="text-center fw-bold text-muted">' . $tglPengantar . '</td>
                                <td class="fw-bold text-muted">' . $row->NOPENGANTAR . '</td>
                                <td class="fw-bold text-muted">' . $row->LOKASI . '</td>
                                <td class="fw-bold text-muted">' . $row->LOKASITUJUAN . '</td>
                                <td class="fw-bold text-muted">' . $row->OPERATORKU . '</td>
                            ';
                            if($row->BARANG > 0){
                                $output .=
                                '
                                    <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-success"><i class="bx bx-check-circle font-size-16 align-middle"></i></button></td>
                                ';
                            }else{
                                $output .=
                                '
                                    <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-danger"><i class="bx bx-x-circle font-size-16 align-middle"></i></button></td>
                                ';
                            }
                            if($row->BON > 0){
                                $output .=
                                '
                                    <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-success"><i class="bx bx-check-circle font-size-16 align-middle"></i></button></td>
                                ';
                            }else{
                                $output .=
                                '
                                    <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-danger"><i class="bx bx-x-circle font-size-16 align-middle"></i></button></td>
                                ';
                            }
                            if($row->SKB > 0){
                                $output .=
                                '
                                    <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-success"><i class="bx bx-check-circle font-size-16 align-middle"></i></button></td>
                                ';
                            }else{
                                $output .=
                                '
                                    <td class="text-center fw-bold text-muted"><button class="btn btn-sm btn-danger"><i class="bx bx-x-circle font-size-16 align-middle"></i></button></td>
                                ';
                            }
                            $output .=
                            '
                                </tr>
                            ';

                            $no++;
                        }
                    }
                }

                $output .= 
                '
                </tbody></table>
                ';

                echo $output;

            }else{
                echo '<p class="text-center">Data tidak ditemukan</p>';
            }


        }else{
            exit('No direct script access allowed');
        }
    }

    public function get_detail_barang()
    {
        if($this->input->is_ajax_request())
        {
            $noPen = $this->input->get('noPen');
            $q = "SELECT KODEBARANG, NAMABARANG, QTY, HARGASATUAN, TOTALHARGA
                    FROM PENGANTARBARANGDTL
                    WHERE NOPENGANTAR = '$noPen'";
            // $q1 = "SELECT MK.NAMALOKASI FROM MASTERLOKASI MK WHERE (UPPER(MK.KODELOKASI) LIKE '%$lokasiBp%'";
            $query = $this->farika->query($q);
                $dataDetail = array();
                foreach($query->result() as $row){
                    $dataDetail[] = array(
                        'KODEBARANG' => $row->KODEBARANG,
                        'NAMABARANG' => $row->NAMABARANG,
                        'QTY' => $row->QTY,
                        'HARGASATUAN' => number_format($row->HARGASATUAN),
                        'TOTALHARGA' => number_format($row->TOTALHARGA),
                    );
                }
                $data['tes'] = $dataDetail;
            echo json_encode($data);

        }else{
            echo 'No direct script access allowed';
            exit();
        }
    }

    public function fotoSKB()
    {
        if($this->input->is_ajax_request())
        {
            $noPen = $this->input->get('noPen');
            $lokasiUser = $this->input->get('lokasiUser');
            $q = "";
            if($lokasiUser == 'KANTOR'){
                $q = "SELECT ID, NOSKB, FOTO, JENIS, TANGGALUPLOAD
                    FROM TBLBUKTIKELUARBARANG
                    WHERE NOSKB = '$noPen'";
            }else{
                $q = "SELECT ID, NOSKB, FOTO, JENIS, TANGGALUPLOAD
                    FROM TBLBUKTIKELUARBARANG
                    WHERE NOSKB = '$noPen' AND JENIS IN ('BARANG','SKB')";
            }
            // $q1 = "SELECT MK.NAMALOKASI FROM MASTERLOKASI MK WHERE (UPPER(MK.KODELOKASI) LIKE '%$lokasiBp%'";
            $query = $this->farika->query($q);
            $dataDetail = array();
            
            foreach($query->result() as $row){
                $time = "";
                if($row->TANGGALUPLOAD != null){        
                    $time = date('d M, Y H:i', strtotime($row->TANGGALUPLOAD));
                }
                $dataDetail[] = array(
                    'ID' => $row->ID,
                    'NOSKB' => $row->NOSKB,
                    'FOTO' => $row->FOTO,
                    'JENIS' => $row->JENIS,
                    'TANGGALUPLOAD' => $time
                );
            }
            $data['tes'] = $dataDetail;
            echo json_encode($data);

        }else{
            echo 'No direct script access allowed';
            exit();
        }
    }

    public function simpan_foto()
    {
        if($this->input->is_ajax_request())
        {
            // $tgl_input = date('Y-m-d H:i:s');
            $noPen = $this->input->post('noPen');
            $bukti_ACC = $this->input->post('bukti_ACC');
            // $bukti_PHP = $this->input->post('bukti_PHP');
            $jenis = $this->input->post('jenis');
            // $jenis = "FOTO";
            $total = 0;
            $denda = 0;
            $libur2 = 0;
            $countTempDeadline = $this->farika->get_where('TEMP_DEADLINE', ['NOBUKTI' => $noPen . '-UPLOAD']);
            $countFotoBARANG = $this->farika->get_where('TBLBUKTIKELUARBARANG', ['NOSKB' => $noPen, 'JENIS' => 'BARANG']);
            $countFotoBON = $this->farika->get_where('TBLBUKTIKELUARBARANG', ['NOSKB' => $noPen, 'JENIS' => 'BON']);
            $countFotoSKB = $this->farika->get_where('TBLBUKTIKELUARBARANG', ['NOSKB' => $noPen, 'JENIS' => 'SKB']);
            $getDATAPENGANTAR = $this->farika->get_where('PENGANTARBARANG', ['NOPENGANTAR' => $noPen])->row();

            if($getDATAPENGANTAR->STATUSUPLOAD != 1){

                // $getDATAPENGANTAR = $this->farika->get_where('PENGANTARBARANG', ['NOPENGANTAR' => $noPen])->row();
                $getDATAPENERIMA = $this->farika->get_where('MASTERKARYAWAN', ['NIK' => $getDATAPENGANTAR->NIKPENERIMA])->row();
                $dateAwal = date('Y-m-d', strtotime($getDATAPENGANTAR->TGLINPUTPENERIMAANBARANG));
                $dateAkhir = date('Y-m-d');

                $pecah1 = explode("-", $dateAwal);
                $date1 = $pecah1[2];
                $month1 = $pecah1[1];
                $year1 = $pecah1[0];
            
                // memecah string tanggal akhir untuk mendapatkan
                // tanggal, bulan, tahun
                $pecah2 = explode("-", $dateAkhir);
                $date2 = $pecah2[2];
                $month2 = $pecah2[1];
                $year2 =  $pecah2[0];

                $jd1 = GregorianToJD($month1, $date1, $year1);
                $jd2 = GregorianToJD($month2, $date2, $year2);
            
                $selisih = $jd2 - $jd1;

                $harikerja = array();
                
                for($i=1; $i<=$selisih; $i++){
                    // menentukan tanggal pada hari ke-i dari tanggal awal
                    $tanggal = mktime(0, 0, 0, $month1, $date1+$i, $year1);
                    $tglstr = date("Y-m-d", $tanggal);
             
                    // menghitung jumlah tanggal pada hari ke-i
                    // yang merupakan hari minggu
                    if ((date("N", $tanggal) == 7)){
                       $libur2++;
                    }
                }
                $jumlah_kerja = $selisih - $libur2 - 2;

                if($jumlah_kerja > 0){
                    $denda = (2500*$jumlah_kerja)/2;
                    if($jenis == "BARANG"){
                        if($countFotoBON->num_rows() > 0 && $countFotoSKB->num_rows() > 0){
                            $data_Temp = array(
                                'NIKOPERAT' => $getDATAPENGANTAR->NIKOPERAT,
                                'NAMAOPERAT' => $getDATAPENGANTAR->OPERAT,
                                'TANGGALINPUT' => date('Y-m-d', strtotime($getDATAPENGANTAR->TGLINPUTPENERIMAANBARANG)),
                                'JENIS' => 'UPLOAD BUKTI SKB',
                                'TANGGALKUMPUL' => 'NOW',
                                'NOBUKTI' => $noPen . '-UPLOAD',
                                'HARIKERJA' => $jumlah_kerja,
                                'DENDA' => $denda
                            );
                            $data_Temp2 = array(
                                'NIKOPERAT' => $getDATAPENGANTAR->NIKPENERIMA,
                                'NAMAOPERAT' => $getDATAPENERIMA->NAMA,
                                'TANGGALINPUT' => date('Y-m-d', strtotime($getDATAPENGANTAR->TGLINPUTPENERIMAANBARANG)),
                                'JENIS' => 'UPLOAD BUKTI SKB',
                                'TANGGALKUMPUL' => 'NOW',
                                'NOBUKTI' => $noPen . '-UPLOAD',
                                'HARIKERJA' => $jumlah_kerja,
                                'DENDA' => $denda
                            );
                            $this->farika->insert('TEMP_DEADLINE', $data_Temp);
                            $this->farika->insert('TEMP_DEADLINE', $data_Temp2);
                        }
                    }else if($jenis == "BON"){
                        if($countFotoBARANG->num_rows() > 0 && $countFotoSKB->num_rows() > 0){
                            $data_Temp = array(
                                'NIKOPERAT' => $getDATAPENGANTAR->NIKOPERAT,
                                'NAMAOPERAT' => $getDATAPENGANTAR->OPERAT,
                                'TANGGALINPUT' => date('Y-m-d', strtotime($getDATAPENGANTAR->TGLINPUTPENERIMAANBARANG)),
                                'JENIS' => 'UPLOAD BUKTI SKB',
                                'TANGGALKUMPUL' => 'NOW',
                                'NOBUKTI' => $noPen . '-UPLOAD',
                                'HARIKERJA' => $jumlah_kerja,
                                'DENDA' => $denda
                            );
                            $data_Temp2 = array(
                                'NIKOPERAT' => $getDATAPENGANTAR->NIKPENERIMA,
                                'NAMAOPERAT' => $getDATAPENERIMA->NAMA,
                                'TANGGALINPUT' => date('Y-m-d', strtotime($getDATAPENGANTAR->TGLINPUTPENERIMAANBARANG)),
                                'JENIS' => 'UPLOAD BUKTI SKB',
                                'TANGGALKUMPUL' => 'NOW',
                                'NOBUKTI' => $noPen . '-UPLOAD',
                                'HARIKERJA' => $jumlah_kerja,
                                'DENDA' => $denda
                            );
                            $this->farika->insert('TEMP_DEADLINE', $data_Temp);
                            $this->farika->insert('TEMP_DEADLINE', $data_Temp2);
                        }
                    }else if($jenis == "SKB"){
                        if($countFotoBARANG->num_rows() > 0 && $countFotoBON->num_rows() > 0){
                            $data_Temp = array(
                                'NIKOPERAT' => $getDATAPENGANTAR->NIKOPERAT,
                                'NAMAOPERAT' => $getDATAPENGANTAR->OPERAT,
                                'TANGGALINPUT' => date('Y-m-d', strtotime($getDATAPENGANTAR->TGLINPUTPENERIMAANBARANG)),
                                'JENIS' => 'UPLOAD BUKTI SKB',
                                'TANGGALKUMPUL' => 'NOW',
                                'NOBUKTI' => $noPen . '-UPLOAD',
                                'HARIKERJA' => $jumlah_kerja,
                                'DENDA' => $denda
                            );
                            $data_Temp2 = array(
                                'NIKOPERAT' => $getDATAPENGANTAR->NIKPENERIMA,
                                'NAMAOPERAT' => $getDATAPENERIMA->NAMA,
                                'TANGGALINPUT' => date('Y-m-d', strtotime($getDATAPENGANTAR->TGLINPUTPENERIMAANBARANG)),
                                'JENIS' => 'UPLOAD BUKTI SKB',
                                'TANGGALKUMPUL' => 'NOW',
                                'NOBUKTI' => $noPen . '-UPLOAD',
                                'HARIKERJA' => $jumlah_kerja,
                                'DENDA' => $denda
                            );
                            $this->farika->insert('TEMP_DEADLINE', $data_Temp);
                            $this->farika->insert('TEMP_DEADLINE', $data_Temp2);
                        }
                    }
                }
            }
            if($getDATAPENGANTAR->STATUSUPLOAD != 1){
                if($jenis == "BARANG"){
                    if($countFotoBON->num_rows() > 0 && $countFotoSKB->num_rows() > 0){
                        $dataUpdate = array(
                            'STATUSUPLOAD' => 1,
                        );
                        $this->farika->update('PENGANTARBARANG', $dataUpdate, ['NOPENGANTAR' => $noPen]);
                    }
                }else if($jenis == "BON"){
                    if($countFotoBARANG->num_rows() > 0 && $countFotoSKB->num_rows() > 0){
                        $dataUpdate = array(
                            'STATUSUPLOAD' => 1,
                        );
                        $this->farika->update('PENGANTARBARANG', $dataUpdate, ['NOPENGANTAR' => $noPen]);
                    }
                }else if($jenis == "SKB"){
                    if($countFotoBARANG->num_rows() > 0 && $countFotoBON->num_rows() > 0){
                        $dataUpdate = array(
                            'STATUSUPLOAD' => 1,
                        );
                        $this->farika->update('PENGANTARBARANG', $dataUpdate, ['NOPENGANTAR' => $noPen]);
                    }
                }
            }


            //SAVE DATA PENYERAHAN
            $data_serah = array(
                'JENIS' => $jenis,
                'FOTO' => $bukti_ACC,
                'NOSKB' => $noPen
            );
            
            $result_ACC = $this->farika->insert('TBLBUKTIKELUARBARANG', $data_serah);
            if($result_ACC){
                $output = array(
                    'status' => true,
                    'message' => 'DATA BERHASIL TERSIMPAN'
                );
            }else{
                $output = array(
                    'status' => false,
                    'message' => 'DATA GAGAL TERSIMPAN'
                );
            }
            echo json_encode($output);
        }else{
            echo 'No direct script access allowed';
        }
    }

    public function hapus_foto()
    {
        if($this->input->is_ajax_request())
        {

            $no = $this->input->post('noPen');
            $id = $this->input->post('id');

            $countBuktiKeluar= $this->farika->get_where('TBLBUKTIKELUARBARANG', ['NOSKB' => $no, 'ID' => $id]);

            if($countBuktiKeluar->num_rows() > 0){

                if($this->farika->delete('TBLBUKTIKELUARBARANG', ['NOSKB' => $no, 'ID' => $id])){
                    $output = array(
                        'status' => true,
                        'message' => 'DATA BERHASIL DIHAPUS'
                    );
                }else{
                    $output = array(
                        'status' => false,
                        'message' => 'DATA GAGAL DIHAPUS'
                    );
                }
                echo json_encode($output);
            }
        }else{
            echo 'No direct script access allowed';
        }
    }
    public function SKB_previews($param)
    {
        if(!$param){
            redirect('SKB');
        }else{
            $id = str_replace('-','/',$param);
            $q = $this->farika->get_where('PENGANTARBARANG', ['NOPENGANTAR' => $id]);
            // $countDetail = $this->model->getCountDetail($id);

            if ($q->num_rows() > 0) {

                $data['page'] = 'PREVIEW PENYERAHAN';
                $data['id'] = $id;
                $data['detail'] = $this->farika->get_where('PENGANTARBARANGDTL', ['NOPENGANTAR' => $id])->result();
                $data['master'] = $this->farika->get_where('PENGANTARBARANG', ['NOPENGANTAR' => $id])->row();
                // $data['ttd_penerima'] = $this->farika->get_where('TBLBUKTIKELUARBARANG', ['NOSKB' => $id, 'JENIS' => 'TTD_PENERIMA'])->row();

                //Cek apakah ada data ttd penerima
                $data['ttd_penerima'] = $this->farika->select('STATUSPENERIMA')->where(['NOPENGANTAR' => $id])->get('PENGANTARBARANG')->row();
                $data['ttd_pembawa'] = $this->farika->select('STATUSSUPIR')->where(['NOPENGANTAR' => $id])->get('PENGANTARBARANG')->row();
                $data['ttd_pemeriksa'] = $this->farika->select('STATUSPEMERIKSA')->where(['NOPENGANTAR' => $id])->get('PENGANTARBARANG')->row();
                $data['ttd_operator'] = $this->farika->select('STATUSOPERAT')->where(['NOPENGANTAR' => $id])->get('PENGANTARBARANG')->row();
                

                $qNIK = "SELECT P.NOPENGANTAR, (SELECT NAMA FROM MASTERKARYAWAN M WHERE M.NIK = P.NIKOPERAT) AS OPERAT, (SELECT NAMA FROM MASTERKARYAWAN M WHERE M.NIK = P.NIKSUPIR) AS SUPIR, (SELECT NAMA FROM MASTERKARYAWAN M WHERE M.NIK = P.NIKPENERIMA) AS PENERIMA, P.NAMAPEMERIKSA FROM PENGANTARBARANG P WHERE P.NOPENGANTAR = '$id'";
                $data['dataNama'] = $this->farika->query($qNIK)->row();
                // $data['nikPenerima'] = $this->farika->select('NAMA')->where(['NIK' => $nikTERIMA])->get('MASTERKARYAWAN')->row();

                $this->load->view('template/top');
                $this->load->view('SKB/preview', $data);
                $this->load->view('template/foot');

            }
        }
    }
    public function update_ttd()
    {
        if($this->input->is_ajax_request())
        {

            $noBukti = $this->input->post('noBukti');
            $dataId = $this->input->post('dataId');
            $dataSign = $this->input->post('dataSign');

            // $check = $this->farika->select('TTDPENERIMA')->where(['NOPENGANTAR' => $noBukti])->get('PENGANTARBARANG')->row();
            $checkData = $this->farika->get_where('PENGANTARBARANG', ['NOPENGANTAR' => $noBukti]);

            if($checkData->num_rows() > 0){

                if($dataId == "PENERIMA"){

                    $check = $this->farika->select('TTDPENERIMA')->where(['NOPENGANTAR' => $noBukti])->get('PENGANTARBARANG')->row();
    
                    if($check->TTDPENERIMA == NULL){
    
                        if($this->farika->update('PENGANTARBARANG', ['TTDPENERIMA' => $dataSign], ['NOPENGANTAR' => $noBukti])){
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }else{
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }
                        
                    }else{
                        
                        if($this->farika->update('PENGANTARBARANG', ['TTDPENERIMA' => $dataSign], ['NOPENGANTAR' => $noBukti])){
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }else{
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }
    
                    }
    
                    
                }else if($dataId == "PEMBAWA"){
                    
                    $check = $this->farika->select('TTDPEMBAWA')->where(['NOPENGANTAR' => $noBukti])->get('PENGANTARBARANG')->row();
    
                    if($check->TTDPEMBAWA == NULL){
    
                        if($this->farika->update('PENGANTARBARANG', ['TTDPEMBAWA' => $dataSign], ['NOPENGANTAR' => $noBukti])){
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }else{
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }
                        
                    }else{
                        
                        if($this->farika->update('PENGANTARBARANG', ['TTDPEMBAWA' => $dataSign], ['NOPENGANTAR' => $noBukti])){
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }else{
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }
    
                    }
    
                }else if($dataId == "PEMERIKSA"){
                    
                    $check = $this->farika->select('TTDPEMERIKSA')->where(['NOPENGANTAR' => $noBukti])->get('PENGANTARBARANG')->row();
    
                    if($check->TTDPEMERIKSA == NULL){
    
                        if($this->farika->update('PENGANTARBARANG', ['TTDPEMERIKSA' => $dataSign], ['NOPENGANTAR' => $noBukti])){
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }else{
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }
                        
                    }else{
                        
                        if($this->farika->update('PENGANTARBARANG', ['TTDPEMERIKSA' => $dataSign], ['NOPENGANTAR' => $noBukti])){
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }else{
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }
    
                    }
    
                }else if($dataId == "OPERATOR"){
                    
                    $check = $this->farika->select('TTDOPERATOR')->where(['NOPENGANTAR' => $noBukti])->get('PENGANTARBARANG')->row();
    
                    if($check->TTDHORMAT == NULL){
    
                        if($this->farika->update('PENGANTARBARANG', ['TTDOPERATOR' => $dataSign], ['NOPENGANTAR' => $noBukti])){
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }else{
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }
                        
                    }else{
                        
                        if($this->farika->update('PENGANTARBARANG', ['TTDOPERATOR' => $dataSign], ['NOPENGANTAR' => $noBukti])){
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }else{
                            $output = array(
                                'status' => true,
                                'message' => 'Data berhasil tersimpan'
                            );
                        }
                    }
                }
            }
            echo json_encode($output);
        }else{
            echo 'No direct script access allowed';
        }
    }
    public function otorisasi_skb()
    {
        if($this->input->is_ajax_request())
        {
            $nik = $this->input->post('nik');
            $pass = $this->input->post('pass');
            $dataId = $this->input->post('id');
            $noBukti = $this->input->post('noBukti');

            // $checkData = $this->farika->get_where('MASTERKARYAWAN', ['NIK' => $nik]);
            // $checkData = $this->farika->get_where('MASTERKARYAWAN', array(
            //     'UPPER(NIK)' => strtoupper($nik),
            //     'PASSWORD' => $pass,
            // ));
            
            $checkData= $this->farika->get_where('MASTERKARYAWAN', ['UPPER(NIK)' => strtoupper($nik), 'PASSWORD' => $pass]);
            // echo $checkData;
            if($checkData->num_rows() > 0){
                // echo 'No direct script access allowed 222';
                if($dataId == "PENERIMA"){
                    
                    $checkOto = $this->farika->get_where('PENGANTARBARANG', ['NOPENGANTAR' => $noBukti]);

                    if($checkOto->num_rows() > 0){

                        if($this->farika->update('PENGANTARBARANG', ['STATUSPENERIMA' => 1], ['NOPENGANTAR' => $noBukti])){

                            $output = array(
                                'status' => true,
                                'message' => 'OTORISASI BERHASIL'
                            );
                        }else{

                            $output = array(
                                'status' => false,
                                'message' => 'OTORISASI GAGAL'
                            );
                        }
                    }
                    
                }else if($dataId == "PEMBAWA"){
                    
                    $checkOto = $this->farika->get_where('PENGANTARBARANG', ['NOPENGANTAR' => $noBukti]);

                    if($checkOto->num_rows() > 0){

                        if($this->farika->update('PENGANTARBARANG', ['STATUSSUPIR' => 1], ['NOPENGANTAR' => $noBukti])){

                            $output = array(
                                'status' => true,
                                'message' => 'OTORISASI BERHASIL'
                            );
                        }else{

                            $output = array(
                                'status' => false,
                                'message' => 'OTORISASI GAGAL'
                            );
                        }
                    }
    
                }else if($dataId == "PEMERIKSA"){
                    
                    $checkOto = $this->farika->get_where('PENGANTARBARANG', ['NOPENGANTAR' => $noBukti]);

                    if($checkOto->num_rows() > 0){

                        if($this->farika->update('PENGANTARBARANG', ['STATUSPEMERIKSA' => 1], ['NOPENGANTAR' => $noBukti])){

                            $output = array(
                                'status' => true,
                                'message' => 'OTORISASI BERHASIL'
                            );
                        }else{

                            $output = array(
                                'status' => false,
                                'message' => 'OTORISASI GAGAL'
                            );
                        }
                    }
    
                }else if($dataId == "OPERATOR"){
                    
                    $checkOto = $this->farika->get_where('PENGANTARBARANG', ['NOPENGANTAR' => $noBukti]);

                    if($checkOto->num_rows() > 0){
                        
                        if($this->farika->update('PENGANTARBARANG', ['STATUSOPERAT' => 1], ['NOPENGANTAR' => $noBukti])){
                            $output = array(
                                'status' => true,
                                'message' => 'OTORISASI BERHASIL'
                            );
                        }else{

                            $output = array(
                                'status' => false,
                                'message' => 'OTORISASI GAGAL'
                            );
                        }
                    }
                }
            }else{
                // echo 'ASDASDN';
                $output = array(
                    'status' => false,
                    'message' => 'PASSWORD ANDA SALAH'
                );
            }
            echo json_encode($output);
        }
        else
        {
            echo 'No direct script access allowed';
        }
    }
    public function otorisasi_skb2()
    {
        if($this->input->is_ajax_request())
        {
            $pass = $this->input->post('pass');
            $noBukti = $this->input->post('noBukti');
            $loc = $this->input->post('loc');

            $checkData= $this->db->get_where('USER_M', ['NAMAUSER' => $this->session->userdata('nama')]);
            
            if($checkData->num_rows() > 0){
                
                $data = $checkData->row();
                $password = $data->PASS;

                if($pass == $password){

                    if($this->farika->update('PENGANTARBARANG', ['STATUSPEMERIKSA' => 1, 'NAMAPEMERIKSA' => $this->session->userdata('nama')], ['NOPENGANTAR' => $noBukti])){
                        $output = array(
                            'status' => true,
                            'message' => 'OTORISASI BERHASIL'
                        );
                    }

                }else{
                    $output = array(
                        'status' => false,
                        'message' => 'PASSWORD ANDA SALAH'
                    );
                }
                
            }else{
                // echo 'ASDASDN';
                $output = array(
                    'status' => false,
                    'message' => 'ADA KESALAHAN'
                );
            }
            echo json_encode($output);
        }
        else
        {
            echo 'No direct script access allowed';
        }
    }
    // public function prepare_laporan()
    // {
    //     if ($this->input->is_ajax_request()){

    //         $output = array(
    //             'status' => true,
    //             'url' => base_url('marketing/spjb_previews/')
    //         );

    //         $tgl_awal = date('m/d/Y', strtotime($this->input->post('tgl_awal')));
    //         $tgl_akhir = date('m/d/Y', strtotime($this->input->post('tgl_akhir')));
    //         $lokasi = $this->input->post('lokasi');
    //         $kelengkapan = $this->input->post('kelengkapan');
    //         // $qLokasi = ""
    //         if($lokasi == "SEMUA"){
    //             $lokasi = "";
    //         }


    //         // $q = "SELECT FIRST 30 P.*, (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BARANG') AS STATS_BARANG, (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BON') AS STATS_BON, (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'SKB') AS STATS_SKB FROM PENGANTARBARANG P WHERE P.STATUS LIKE '%$stats%' AND P.NOPENGANTAR LIKE '%$txSearch%' AND LOKASITUJUAN LIKE '%$loc%' ORDER BY P.TANGGAL DESC;";
    //         $q = "SELECT P.TANGGAL, P.NOPENGANTAR, P.LOKASI, P.LOKASITUJUAN, 
    //         (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BARANG') AS BARANG,
    //         (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BON') AS BON,
    //         (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'SKB') AS SKB
    //         FROM PENGANTARBARANG P
    //         WHERE P.TANGGAL BETWEEN '$tgl_awal' AND '$tgl_akhir' AND P.LOKASITUJUAN LIKE '%$lokasi%'";

    //         $query = $this->farika->query($q);

    //         if ($query->num_rows() > 0){

    //             $kodeSPJB = $masterSPJB->row()->kode_spjb;

    //             $checkDataPrint = $this->db->get_where('prepare_print', ['kode' => $kodeSPJB]);

    //             if ($checkDataPrint->num_rows() > 0){

    //                 // $getURI = $this->db->get_where('prepare_penawaran', ['contract_id' => $dataId])->row();
    //                 $getToken = $checkDataPrint->row()->token;

    //                 $output = array(
    //                     'status' => true,
    //                     'url' => base_url('marketing/spjb_previews/' . $getToken)
    //                 );

                    
    //             }else{
    //                 $genToken = random_string('alnum', 18);

    //                 $data = array(
    //                     'kode' => $kodeSPJB,
    //                     'token' => $genToken,
    //                     'tanggal' => date('Y-m-d'),
    //                     'tipe' => 'spjb',
    //                     'pembuat' => $this->session->userdata('personcode')
    //                 );

    //                 if($this->db->insert('prepare_print', $data)){
    //                     $output = array(
    //                         'status' => true,
    //                         'url' => base_url('marketing/spjb_previews/' . $genToken)
    //                     );
    //                 }
    //             }

    //         }else{

    //             $output = array(
    //                 'status' => false,
    //                 'message' => 'Data tidak ditemukan',
    //                 'url' => base_url('marketing/spjb')
    //             );
    //         }

    //         echo json_encode($output);

    //     }else{
    //         echo 'No direct script access allowed';
    //     }
    // }
    public function prepare_laporan()
    {

        // if ($this->input->is_ajax_request()) {

            $tgl_awal = date('m/d/Y', strtotime($this->input->post('tgl_awal')));
            $tgl_akhir = date('m/d/Y', strtotime($this->input->post('tgl_akhir')));
            $lokasi = $this->input->post('lokasi');
            $kelengkapan = $this->input->post('kelengkapan');
            // $qLokasi = ""
            $loc = $this->input->post('lokasi');
            if($lokasi == "SEMUA"){
                $lokasi = "";
            }


            // $q = "SELECT FIRST 30 P.*, (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BARANG') AS STATS_BARANG, (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BON') AS STATS_BON, (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'SKB') AS STATS_SKB FROM PENGANTARBARANG P WHERE P.STATUS LIKE '%$stats%' AND P.NOPENGANTAR LIKE '%$txSearch%' AND LOKASITUJUAN LIKE '%$loc%' ORDER BY P.TANGGAL DESC;";
            $q = "SELECT P.TANGGAL, P.NOPENGANTAR, P.LOKASI, P.LOKASITUJUAN, 
            (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BARANG') AS BARANG,
            (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'BON') AS BON,
            (SELECT COUNT(*) FROM TBLBUKTIKELUARBARANG T WHERE T.NOSKB = P.NOPENGANTAR AND T.JENIS = 'SKB') AS SKB,
            (SELECT LIST(DISTINCT PD.NOPO, ', ') 
            FROM PENGANTARBARANGDTL PD
            WHERE PD.NOPENGANTAR = P.NOPENGANTAR) AS NOPO 
            FROM PENGANTARBARANG P
            WHERE P.TANGGAL BETWEEN '$tgl_awal' AND '$tgl_akhir' AND P.LOKASITUJUAN LIKE '%$lokasi%' ORDER BY TANGGAL ASC";

            $query = $this->farika->query($q);


            // title
            $data['title'] = "Laporan SKB";
            $data['master_skb'] = $this->farika->query($q)->result();
            $data['tanggal_awal'] = $tgl_awal;
            $data['tanggal_akhir'] = $tgl_akhir;
            $data['lokasi'] = $loc;
            $data['kelengkapan'] = $kelengkapan;

            $this->load->view('template/top');
            $this->load->view('SKB/preview_laporan', $data);
            $this->load->view('template/foot');

        // }else{

        //     redirect('SKB');

        // }

        
    }
    function export(){
        // if(!empty($tes_id) AND !empty($grup_id) AND !empty($waktu)){
            $this->load->library('excel');
            $tgl_awal = $this->input->post('tgl_awal');
            $tgl_akhir = $this->input->post('tgl_akhir');
            $lokasi = $this->input->post('lokasi');
            if($lokasi == "SEMUA"){
                $lokasi = "";
            }

            $q = "SELECT P.TANGGAL, P.NOPENGANTAR, P.LOKASI, P.LOKASITUJUAN, 
            (SELECT IIF(COUNT(*) = 0, 'TIDAK ADA', 'ADA') FROM TBLBUKTIKELUARBARANG T 
            WHERE T.NOSKB = P.NOPENGANTAR 
            AND T.JENIS = 'BARANG') AS BARANG,
            (SELECT IIF(COUNT(*) = 0, 'TIDAK ADA', 'ADA')
            FROM TBLBUKTIKELUARBARANG T 
            WHERE T.NOSKB = P.NOPENGANTAR 
            AND T.JENIS = 'BON') AS BON,
            (SELECT IIF(COUNT(*) = 0, 'TIDAK ADA', 'ADA')
            FROM TBLBUKTIKELUARBARANG T 
            WHERE T.NOSKB = P.NOPENGANTAR 
            AND T.JENIS = 'SKB') AS SKB,
            (SELECT LIST(DISTINCT PD.NOPO, ', ') 
            FROM PENGANTARBARANGDTL PD
            WHERE PD.NOPENGANTAR = P.NOPENGANTAR) AS NOPO 
            FROM PENGANTARBARANG P
            WHERE P.TANGGAL BETWEEN '$tgl_awal' AND '$tgl_akhir' 
            AND P.LOKASITUJUAN LIKE '%$lokasi%'
            ORDER BY TANGGAL ASC";

            $query = $this->farika->query($q);
            $inputFileName = './public/form/form-excel-skb.xls';
            $excel = PHPExcel_IOFactory::load($inputFileName);
            $worksheet = $excel->getSheet(0);

            if($query->num_rows()>0){
                $query = $query->result();
                $row = 2;
                foreach ($query as $temp) {
                    $worksheet->setCellValueByColumnAndRow(0, $row, date('d M, Y', strtotime($temp->TANGGAL)));
                    $worksheet->setCellValueByColumnAndRow(1, $row, $temp->NOPENGANTAR);
                    $worksheet->setCellValueByColumnAndRow(2, $row, $temp->LOKASI);
                    $worksheet->setCellValueByColumnAndRow(3, $row, $temp->LOKASITUJUAN);
                    $worksheet->setCellValueByColumnAndRow(4, $row, $temp->BARANG);
                    $worksheet->setCellValueByColumnAndRow(5, $row, $temp->BON);
                    $worksheet->setCellValueByColumnAndRow(6, $row, $temp->SKB);
                    $worksheet->setCellValueByColumnAndRow(7, $row, $temp->NOPO);
                    $row++;
                }
                
            }
            $filename='Laporan Upload SKB - '.date('d M, Y h:i').'.xls';
            // $filename='Laporan Upload SKB - '.date('Y-m-d H:i').'.xls'; //save our workbook as this file name
            header('Content-Type: application/vnd.ms-excel'); //mime type
            header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
            header('Cache-Control: max-age=0'); //no cache
                 
            //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
            //if you want to save it as .XLSX Excel 2007 format
            $objWriter = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
            //force user to download the Excel file without writing it to server's HD
            $objWriter->save('php://output');
        // }
    }
}