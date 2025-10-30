<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CheckUnit extends CI_Controller {

    function __construct()
    {

        parent::__construct();
        if(!$this->session->userdata('nama')){
            redirect('beranda');
        }
        // $this->load->model('MemoModel', 'model');
        $this->farika = $this->load->database('farika', TRUE);
        $this->farika2 = $this->load->database('farika-tax', TRUE);

    }

    public function index()
    {

        $data['page'] = 'Data Check List Unit';

        $this->load->view('template/top');
        $this->load->view('template/head');
        $this->load->view('template/nav', $data);
        $this->load->view('unit/index');
        $this->load->view('template/foot');
    }

    public function list_mobil(){

        if ($this->input->is_ajax_request())
        {
            $dataUnit = $this->db->select('NOMOBIL')->get('KENDARAAN')->result();
            
            echo json_encode($dataUnit);
        }
        else
        {
            echo 'No direct script access allowed';
            exit();
        }
    }
    public function list_lokasi(){

        if ($this->input->is_ajax_request())
        {
            $dataLokasi = $this->db->select('NAMALOKASI')->get('MSLOKASI')->result();
            
            echo json_encode($dataLokasi);
        }
        else
        {
            echo 'No direct script access allowed';
            exit();
        }
    }

    public function tipeMerek_list()
    {
        if($this->input->is_ajax_request())
        {
            $dataId = $this->input->get('dataMobilCode');
            $dataResult = $this->db->select('TIPE, MEREK')->where('NOMOBIL', $dataId)->get('KENDARAAN')->result();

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

    public function simpan_unit()
    {
        if($this->input->is_ajax_request())
        {
            $tanggal = date('m-d-Y H:i:s');
            $nomobil_list = $this->input->post('nomobil_list');
            $tipe_list = $this->input->post('tipe_list');
            $merek_list = $this->input->post('merek_list');
            $sn_unit = $this->input->post('sn_unit');
            $sn_engine = $this->input->post('sn_engine');
            $lokasi_list = $this->input->post('lokasi_list');
            $hours_meter = $this->input->post('hours_meter');

            $dataMaster = array(
                'TANGGALPEMERIKSAAN' => $tanggal,
                'NOPOL' => $nomobil_list,
                'JENISKENDARAAN' => $tipe_list,
                'MEREK' => $merek_list,
                'SN_UNIT' => $sn_unit,
                'SN_ENGINE' => $sn_engine,
                'HOURSMETER' => $hours_meter,
                'LOKASI' => $lokasi_list,
            );
            
            $result = $this->db->insert('MSPEMERIKSAAN', $dataMaster);

            if($result){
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

    public function get_all_record()
    {
        if($this->input->is_ajax_request())
        {

            $output = '';
            // $txSearch = $this->input->post('txSearch');
            $dateAwal = date('m/d/Y', strtotime($this->input->post('dateAwal')));
            $dateAkhir = date('m/d/Y', strtotime($this->input->post('dateAwal') . "+1 days"));
            // $stats = $this->input->post('stats');

            // if($stats == "SEMUA"){
            //     $stats = "";
            // }

            $q = "SELECT * FROM MSPEMERIKSAAN M WHERE M.TANGGALPEMERIKSAAN BETWEEN '$dateAwal' AND '$dateAkhir'";

            $query = $this->db->query($q);

            $output .= 
            '
            <table id="datatableSKB" class="table table-hover table-bordered dt-responsive align-middle table-nowrap w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width:20px;">NO</th>
                        <th class="text-center" style="width:50px;">TANGGAL</th>
                        <th class="text-center" style="width:100px;">NOMOBIL</th>
                        <th class="text-center" style="width:150px;">JENIS KENDARAAN</th>
                        <th class="text-center" style="width:50px;">CHECK LIST UNIT</th>
                    </tr>
                </thead>
                <tbody>
                        ';


            if($query->num_rows() > 0){


                $no = 1;

                foreach($query->result() as $row){
                    
                    $output .= 
                    '
                    <tr>
                        <td hidden>' . $row->ID . '</td>
                        <td class="text-center fw-bold text-muted">' . $no . '</td>
                        <td class="text-center fw-bold text-muted">'. date('d M, Y', strtotime($row->TANGGALPEMERIKSAAN)) . '</td>
                        <td class="fw-bold text-muted">'. $row->NOPOL . '</td>
                        <td class="text-center fw-bold text-muted">'. $row->JENISKENDARAAN . '</td>
                        <td class="text-center">
                            <a class="btn btn-outline-secondary btn-sm checkBtn" data-id = "'. $row->ID . '" title="Check List">
                                <i class="fas fas fa-check-square"></i>
                            </a>
                        </td>
                    </tr>
                    ';

                    $no++;
                    // $output .= 
                    // '
                    // <div class="col-xl-4 col-md-12 col-sm-12">
                    //     <div class="card shadow" style="min-width:390px;min-height:217px">
                    //         <div class="card-body">
                    //             <p class="mb-0 text-muted"><span class="fw-bold me-2">NOMOR PENERIMAAN : </span><span class="text-primary fw-bold">' . $row->NOPENERIMAAN . '</span></p>
                    //             <p class="mb-0 text-muted"><span class="fw-bold me-2">NOMOR PENGANTAR : </span>' . $noANTARPINDAH . '</span></p>
                    //             <p class="mb-0 text-muted"><span class="fw-bold me-2">TANGGAL : </span>' . $tglPengantar . '</p>
                    //             <p class="mb-0 text-muted"><span class="fw-bold me-2">NAMA PENERIMA : </span>' . $row->NAMAPENERIMA . '</p>
                    //             <p class="mb-0 text-muted"><span class="fw-bold me-2">JUMLAH BARANG : </span>' . $countProduk . ' <span class="badge bg-primary rounded-pill">BARANG</span></p>
                    //             <p class="mb-0 text-muted"><span class="fw-bold me-2">LOKASI ASAL : </span>' . $row->LOKASIASAL . '</p>
                    //             <p class="mb-0 text-muted"><span class="fw-bold me-2">LOKASI PINDAH : </span>' . $row->LOKASIPINDAH . '</p>
                    //             <br>
                    //             <p class="text-end mb-0">
                    //                 <button data-no="'.$row->NOPENERIMAAN.'" class="btn btn-success waves-effect waves-light btn-sm detailProduk" data-no="">BARANG <i class="bx bxs-receipt"></i></button>
                    //             </p>
                    //         </div>
                    //     </div>
                    // </div>
                    //     ';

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
    public function update_check()
    {
        if ($this->input->is_ajax_request()) {

            $id = $this->input->post('id');
            $jenisForm = $this->input->post('jenisForm');
            if($jenisForm = "LOADER"){
                $I1 = $this->input->post('I1');
                $I2 = $this->input->post('I2');
                $I3 = $this->input->post('I3');
                $I4 = $this->input->post('I4');
                $I5 = $this->input->post('I5');
                $I6 = $this->input->post('I6');
                $I7 = $this->input->post('I7');
                $I8 = $this->input->post('I8');
                $I9 = $this->input->post('I9');
                $I10 = $this->input->post('I10');
                $I11 = $this->input->post('I11');
                $I12 = $this->input->post('I12');
                $I13 = $this->input->post('I13');
                $I14 = $this->input->post('I14');
                $I15 = $this->input->post('I15');
                $I16 = $this->input->post('I16');
                $I17 = $this->input->post('I17');
                $I18 = $this->input->post('I18');
                $I19 = $this->input->post('I19');
                $I20 = $this->input->post('I20');
                $I21 = $this->input->post('I21');
                $I22 = $this->input->post('I22');
                $I23 = $this->input->post('I23');
                $I24 = $this->input->post('I24');
                $I25 = $this->input->post('I25');
                $I26 = $this->input->post('I26');
                $I27 = $this->input->post('I27');
                $I28 = $this->input->post('I28');
                $I29 = $this->input->post('I29');
                $I30 = $this->input->post('I30');
                $I31 = $this->input->post('I31');
                $I32 = $this->input->post('I32');
                $I33 = $this->input->post('I33');
                $I34 = $this->input->post('I34');


                $q = $this->db->get_where('MSPEMERIKSAAN', ['ID' => $id]);

                if($q->num_rows() > 0){
                    $checkCountDetailPemeriksaan = $this->db->get_where('DETAILPEMERIKSAAN', ['ID' => $id])->num_rows();

                    if($checkCountDetailPemeriksaan > 0){
                        $this->db->delete('DETAILPEMERIKSAAN', ['ID' => $id]);
                    }
                    
                    $dataCheck = array(
                        'ID' => $id,
                        'I1' => $I1,
                        'I2' => $I2,
                        'I3' => $I3,
                        'I4' => $I4,
                        'I5' => $I5,
                        'I6' => $I6,
                        'I7' => $I7,
                        'I8' => $I8,
                        'I9' => $I9,
                        'I10' => $I10,
                        'I11' => $I11,
                        'I12' => $I12,
                        'I13' => $I13,
                        'I14' => $I14,
                        'I15' => $I15,
                        'I16' => $I16,
                        'I17' => $I17,
                        'I18' => $I18,
                        'I19' => $I19,
                        'I20' => $I20,
                        'I21' => $I21,
                        'I22' => $I22,
                        'I23' => $I23,
                        'I24' => $I24,
                        'I25' => $I25,
                        'I26' => $I26,
                        'I27' => $I27,
                        'I28' => $I28,
                        'I29' => $I29,
                        'I30' => $I30,
                        'I31' => $I31,
                        'I32' => $I32,
                        'I33' => $I33,
                        'I34' => $I34,
                    );

                    $result = $this->db->insert('DETAILPEMERIKSAAN', $dataCheck);

                    if($result){
                        $output = array(
                            'success' => true,
                            'message' => 'DATA BERHASIL DI UPDATE'
                        );
                    }else{
                        $output = array(
                            'error' => false,
                            'message' => 'DATA GAGAL DI UPDATE'
                        );
                    }
                }   
            }else if($jenisForm = "OPERASIONAL"){
                $I1 = $this->input->post('I1');
                $I2 = $this->input->post('I2');
                $I3 = $this->input->post('I3');
                $I4 = $this->input->post('I4');
                $I5 = $this->input->post('I5');
                $I6 = $this->input->post('I6');
                $I7 = $this->input->post('I7');
                $I8 = $this->input->post('I8');
                $I9 = $this->input->post('I9');
                $I10 = $this->input->post('I10');
                $I11 = $this->input->post('I11');
                $I12 = $this->input->post('I12');
                $I13 = $this->input->post('I13');
                $I14 = $this->input->post('I14');
                $I15 = $this->input->post('I15');
                $I16 = $this->input->post('I16');
                $I17 = $this->input->post('I17');
                $I18 = $this->input->post('I18');
                $I19 = $this->input->post('I19');
                $I20 = $this->input->post('I20');
                $I21 = $this->input->post('I21');
                $I22 = $this->input->post('I22');
                $I23 = $this->input->post('I23');
                $I24 = $this->input->post('I24');
                $I25 = $this->input->post('I25');
                $I26 = $this->input->post('I26');
                $I27 = $this->input->post('I27');
                $I28 = $this->input->post('I28');
                $I29 = $this->input->post('I29');
                $I30 = $this->input->post('I30');
                $I31 = $this->input->post('I31');
                $I32 = $this->input->post('I32');
                $I33 = $this->input->post('I33');
                $I34 = $this->input->post('I34');
                $I35 = $this->input->post('I35');
                $I36 = $this->input->post('I36');
                $I37 = $this->input->post('I37');
                $I38 = $this->input->post('I38');
                $I39 = $this->input->post('I39');
                $I40 = $this->input->post('I40');


                $q = $this->db->get_where('MSPEMERIKSAAN', ['ID' => $id]);

                if($q->num_rows() > 0){
                    $checkCountDetailPemeriksaan = $this->db->get_where('DETAILPEMERIKSAAN', ['ID' => $id])->num_rows();

                    if($checkCountDetailPemeriksaan > 0){
                        $this->db->delete('DETAILPEMERIKSAAN', ['ID' => $id]);
                    }
                    
                    $dataCheck = array(
                        'ID' => $id,
                        'I1' => $I1,
                        'I2' => $I2,
                        'I3' => $I3,
                        'I4' => $I4,
                        'I5' => $I5,
                        'I6' => $I6,
                        'I7' => $I7,
                        'I8' => $I8,
                        'I9' => $I9,
                        'I10' => $I10,
                        'I11' => $I11,
                        'I12' => $I12,
                        'I13' => $I13,
                        'I14' => $I14,
                        'I15' => $I15,
                        'I16' => $I16,
                        'I17' => $I17,
                        'I18' => $I18,
                        'I19' => $I19,
                        'I20' => $I20,
                        'I21' => $I21,
                        'I22' => $I22,
                        'I23' => $I23,
                        'I24' => $I24,
                        'I25' => $I25,
                        'I26' => $I26,
                        'I27' => $I27,
                        'I28' => $I28,
                        'I29' => $I29,
                        'I30' => $I30,
                        'I31' => $I31,
                        'I32' => $I32,
                        'I33' => $I33,
                        'I34' => $I34,
                        'I35' => $I35,
                        'I36' => $I36,
                        'I37' => $I37,
                        'I38' => $I38,
                        'I39' => $I39,
                        'I40' => $I40,
                    );

                    $result = $this->db->insert('DETAILPEMERIKSAAN', $dataCheck);

                    if($result){
                        $output = array(
                            'success' => true,
                            'message' => 'DATA BERHASIL DI UPDATE'
                        );
                    }else{
                        $output = array(
                            'error' => false,
                            'message' => 'DATA GAGAL DI UPDATE'
                        );
                    }
                }   
            }
            
        }else {
            $output = array(
                'error' => true,
                'message' => 'Something went wrong'
            );
        }
        echo json_encode($output);
    }

    public function get_dataCheck()
    {
        if($this->input->is_ajax_request())
        {
            $id = $this->input->get('id');

            $countData = $this->db->get_where('DETAILPEMERIKSAAN', ['ID' => $id])->num_rows();

            if($countData > 0){
                $dataResult['master'] = $this->db->get_where('MSPEMERIKSAAN', ['ID' => $id])->row();
                $dataResult['detail'] = $this->db->get_where('DETAILPEMERIKSAAN', ['ID' => $id])->row();
            }else{
                $dataCheck = array(
                    'ID' => $id
                );
                $this->db->insert('DETAILPEMERIKSAAN', $dataCheck);
                $dataResult['master'] = $this->db->get_where('MSPEMERIKSAAN', ['ID' => $id])->row();
                $dataResult['detail'] = $this->db->get_where('DETAILPEMERIKSAAN', ['ID' => $id])->row();
            }
            echo json_encode($dataResult);
        }else{
            $output = array(
                'error' => true,
                'message' => 'Something went wrong'
            );
        }
    }
    public function update_ttd_check()
    {
        if($this->input->is_ajax_request())
        {

            $idcheck = $this->input->post('idcheck');
            $dataId = $this->input->post('dataId');
            $dataSign = $this->input->post('dataSign');

            if($dataId == "PEMBUAT"){

                $check = $this->db->select('TTDPEMBUAT')->where(['ID' => $idcheck])->get('MSPEMERIKSAAN')->row();

                if($check->TTDPEMBUAT == NULL){

                    if($this->db->update('MSPEMERIKSAAN', ['TTDPEMBUAT' => $dataSign], ['ID' => $idcheck])){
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
                    
                    if($this->db->update('MSPEMERIKSAAN', ['TTDPEMBUAT' => $dataSign], ['ID' => $idcheck])){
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

                
            }else if ($dataId == "SUPIR"){
                
                $check = $this->db->select('TTDSUPIR')->where(['ID' => $idcheck])->get('MSPEMERIKSAAN')->row();

                if($check->TTDSUPIR == NULL){

                    if($this->db->update('MSPEMERIKSAAN', ['TTDSUPIR' => $dataSign], ['ID' => $idcheck])){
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
                    
                    if($this->db->update('MSPEMERIKSAAN', ['TTDSUPIR' => $dataSign], ['ID' => $idcheck])){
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

            }else if ($dataId == "MEKANIK"){
                
                $check = $this->db->select('TTDMEKANIK')->where(['ID' => $idcheck])->get('MSPEMERIKSAAN')->row();

                if($check->TTDMEKANIK == NULL){

                    if($this->db->update('MSPEMERIKSAAN', ['TTDMEKANIK' => $dataSign], ['ID' => $idcheck])){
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
                    
                    if($this->db->update('MSPEMERIKSAAN', ['TTDMEKANIK' => $dataSign], ['ID' => $idcheck])){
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

            }else if ($dataId == "ATASAN"){
                
                $check = $this->db->select('TTDATASAN')->where(['ID' => $idcheck])->get('MSPEMERIKSAAN')->row();

                if($check->TTDATASAN == NULL){

                    if($this->db->update('MSPEMERIKSAAN', ['TTDATASAN' => $dataSign], ['ID' => $idcheck])){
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
                    
                    if($this->db->update('MSPEMERIKSAAN', ['TTDATASAN' => $dataSign], ['ID' => $idcheck])){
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

            echo json_encode($output);

        }else{
            echo 'No direct script access allowed';
        }
    }

    public function simpan_ket()
    {
        if ($this->input->is_ajax_request()) {

            $id = $this->input->post('id');
            $Keterangan = $this->input->post('txtKet');


            $q = $this->db->get_where('MSPEMERIKSAAN', ['ID' => $id]);

            if($q->num_rows() > 0){
                
                $dataCheck = array(
                    'ID' => $id,
                    'KETERANGAN' => $Keterangan,
                );

                $result = $this->db->update('MSPEMERIKSAAN', ['KETERANGAN' => $Keterangan], ['ID' => $id]);

                if($result){
                    $output = array(
                        'success' => true,
                        'message' => 'KETERANGAN BERHASIL DISIMPAN'
                    );
                }else{
                    $output = array(
                        'error' => false,
                        'message' => 'KETERANGAN GAGAL DISIMPAN'
                    );
                }
            }   
        }else {
            $output = array(
                'error' => true,
                'message' => 'Something went wrong'
            );
        }
        echo json_encode($output);
    }
}