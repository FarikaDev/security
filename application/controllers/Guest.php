<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guest extends CI_Controller {

    function __construct()
    {
        parent::__construct();
        if(!$this->session->userdata('nama')){
            redirect('beranda');
        }
        // $this->load->model('PbModel', 'model');
        $this->tamu = $this->load->database('memo', TRUE);
        $this->farika = $this->load->database('farika', TRUE);
        $this->farika2 = $this->load->database('farika-tax', TRUE);
    }

    public function index()
    {
        $data['page'] = 'List Tamu';

        $this->load->view('template/top');
        $this->load->view('template/head');
        $this->load->view('template/nav', $data);
        $this->load->view('guest/index');
        $this->load->view('template/foot');
    }

    public function get_list_tamu()
    {
        if($this->input->is_ajax_request())
        {

            $output = '';
            $dateAwal = date('m/d/Y', strtotime($this->input->POST('dateAwal')));
            $dateAkhir = date('m/d/Y', strtotime($this->input->POST('dateAkhir')));
            $tipe = $this->input->post('tipe');

            if($tipe == "SEMUA"){
                $tipe = "";
            }

            $q = "SELECT * FROM MASTERGUEST WHERE TIPETAMU LIKE '%$tipe%' AND TANGGALBERKUNJUNG BETWEEN '$dateAwal' AND '$dateAkhir' ORDER BY TANGGALBERKUNJUNG DESC, JAMKEDATANGAN DESC;";
            $query = $this->farika->query($q);

            if($query->num_rows() > 0){

				$output .= 
				'
				<table id="tablePenyerahan" class="table table-hover table-bordered dt-responsive align-middle nowrap w-100">
				<thead class="table-light">
					<tr>
						<th class="text-center" ">NO.</th>
						<th class="text-center" ">NAMA</th>
						<th class="text-center" ">TIPE TAMU</th>
                        <th class="text-center" ">NAMA PERUSAHAAN</th>
                        <th class="text-center" ">TANGGAL</th>
						<th class="text-center" ">WAKTU KEDATANGAN</th>
                        <th class="text-center" ">WAKTU SELESAI</th>
						<th class="text-center" ">UPDATE JAM</th>
                        <th class="text-center" ">TTD PIC</th>
                        <th class="text-center" ">DOKUMENTASI</th>
                        <th class="text-center" ">DETAIL</th>
					</tr>
				</thead>
				<tbody>
				';
				
				$no = 1;
				foreach($query->result() as $row){

                    $pill = "";
                    $btnUpdate = '<button class="btn btn-sm" style="color:purple;border-color:purple"><i class="bx bx-check-circle font-size-16 align-middle"></i> SELESAI</button>';

                    if($tipe == "SEMUA"){
                        $tipe = "";
                    }

                    if($row->JAMSELESAI == ""){
                        $btnUpdate = '<p class="text-muted fw-bold mb-0 font-size-12"><button class="btn btn-sm btn-primary waves-effect waves-light btnUpdate"><i class="bx bx-time font-size-16 align-middle"></i> UPDATE</button></p>';
                    }

                    if($row->TIPETAMU == "PRIBADI"){
                        $pill = '<span class="badge rounded-pill" style="background-color:green">PRIBADI</span>';
                    }else{
                        $pill = '<span class="badge rounded-pill" style="background-color:blue">PERUSAHAAN</span>';
                    }
                    
                    $txtNamaPerusahaan = "-";
                    if($row->TIPETAMU == "PERUSAHAAN"){
                        $txtNamaPerusahaan = $row->NAMAPERUSAHAAN;
                    }

                    $txtJamSelesai = "-";
                    if($row->JAMSELESAI <> ""){
                        $txtJamSelesai = $row->JAMSELESAI;
                    }

                    $btnTTD = '<button class="btn btn-sm" style="color:#03A8B0;border-color:#03A8B0"><i class="bx bx-check-circle font-size-16 align-middle"></i> SELESAI</button>';
                    if($row->OTOPIC == 0 || $row->OTOPIC == NULL){
                        // $btnTTD = '<p class="text-muted fw-bold mb-0 font-size-12"><button class="btn btn-sm waves-effect waves-light btnTTD" data-id="' . $row->ID . '" style="background-color: #03A8B0;color:white"><i class="bx bx-pencil font-size-14 align-middle"></i> TTD</button></p>';
                        $btnTTD = '<p class="text-muted fw-bold mb-0 font-size-12"><button class="btn btn-sm waves-effect waves-light btnSignatureOperator" style="background-color: #03A8B0;color:white" data-id="' . $row->ID . '" data-no="' . $row->NIKPIC . '" data-nama="' . $row->NAMAPIC . '"><i class="bx bxs-user"></i> PIC</button></p>';
                    }
				
					$output .= 
					'
					<tr class="fw-bold text-muted">
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $no . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMA .'</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $pill . '</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $txtNamaPerusahaan .'</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->TANGGALBERKUNJUNG) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->JAMKEDATANGAN . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $txtJamSelesai . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $btnUpdate . '</td>
                        <td style="display:none;"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->ID . '</p></td>
                        <td class="text-center">
                            ' . $btnTTD . '
                        </td>
                        <td class="text-center">
                            <p class="text-muted fw-bold mb-0 font-size-12"><button class="btn btn-sm waves-effect waves-light modalFoto" data-id="' . $row->ID . '"  style="background-color:rgb(123, 17, 150);color:white"><i class="bx bx-camera font-size-14 align-middle"></i> FOTO</button></p>
                        </td>
                        <td class="text-center">
                            <p class="text-muted fw-bold mb-0 font-size-12"><button class="btn btn-sm waves-effect waves-light modalTicket" data-bs-toggle="modal" data-bs-target="#deliveryTicketModal" data-id="' . $row->ID . '" data-tamu="' . $row->IDTAMU . '" style="background-color: #ec9b2c;color:white"><i class="bx bx-file font-size-14 align-middle"></i> DETAIL</button></p>
                        </td>
					</tr>
					';
					$no++;
				}
				$output .= "</tbody></table>";

				echo $output;
			}else{
				echo '<p class="text-muted mb-0 text-center">data tidak ditemukan</p>';
			}


        }else{
            exit('No direct script access allowed');
        }
    }
    private function _dateFormat($date)
	{

		$arrBulan = array(
			"01" => 'Jan',
			"02" => 'Feb',
			"03" => 'Mar',
			"04" => 'Apr',
			"05" => 'Mei',
			"06" => 'Jun',
			"07" => 'Jul',
			"08" => 'Ags',
			"09" => 'Sep',
			"10" => 'Okt',
			"11" => 'Nov',
			"12" => 'Des',
		);

		$newDate = strtotime($date);
		$tgl = date('d', $newDate);
		$bln = $arrBulan[date('m', $newDate)];
		$thn = date('Y', $newDate);

		return $tgl . ' ' . $bln . ', ' . $thn;

	}

    public function simpan()
    {
        if($this->input->is_ajax_request())
        {
            $no_bukti = $this->gen_kode_tamu();
            $tanggal = 'NOW';
            $jamDatang = 'NOW';
            $nama = $this->input->post('nama');
            $tipe = $this->input->post('tipe1');
            $noHP = $this->input->post('noHP');
            $pendidikan_terakhir = $this->input->post('pendidikan_terakhir');
            $jurusan = $this->input->post('jurusan');
            $jenisKelamin = $this->input->post('jenisKelamin');
            $keperluan = $this->input->post('keperluan');
            $bukti = $this->input->post('bukti');
            $nikPIC = $this->input->post('nikPIC');
            $pic = $this->input->post('pic');
            $nopol = $this->input->post('nopol');
            $buktiTAMU = $this->input->post('buktiTAMU');

            // $widthKTP = $this->input->post('widthKTP');
            // $heightKTP = $this->input->post('heightKTP');
            $widthTAMU = $this->input->post('widthTAMU');
            $heightTAMU = $this->input->post('heightTAMU');



            // $posisi = $this->config->item('upload_path').'/';

            // if(!is_dir($posisi)){
            //     mkdir($posisi);
            // }

            // //SET KTP PATH
            // // $config['upload_path']        = $posisi;
            // // $config['allowed_types']      = 'jpg|png|jpeg';
            // // $now = date('Y-m-d-H-i-s');
            // // $config['file_name']          = $nama.'-KTP(PRIBADI)('.$now.').png';
            // // $config['max_size']             = 1024;
            // // $config['overwrite'] = true;

            // // move_uploaded_file($_FILES['imgFileKTP']['tmp_name'], 'uploads/' . $config['file_name']);

            // //SET TAMU PATH
            // $config2['upload_path']        = $posisi;
            // $config2['allowed_types']      = 'jpg|png|jpeg';
            // $now = date('Y-m-d-H-i-s');
            // $config2['file_name']          = $nama.'-TAMU(PRIBADI)('.$now.').png';
            // $config2['max_size']             = 1024;
            // $config2['overwrite'] = true;

            // move_uploaded_file($_FILES['imgFileTAMU']['tmp_name'], 'uploads/' . $config2['file_name']);
    
            $dataMaster = array(
                'IDTAMU' => $no_bukti,
                'TANGGALBERKUNJUNG' => $tanggal,
                'JAMKEDATANGAN' => $jamDatang,
                'NAMA' => $nama,
                'TIPETAMU' => $tipe,
                'NOHP' => $noHP,
                'JENJANG' => $pendidikan_terakhir,
                'PENDIDIKAN' => $jurusan,
                'JENISKELAMIN' => $jenisKelamin,
                'KEPERLUAN' => $keperluan,
                'NIKPIC' => $nikPIC,
                'NAMAPIC' => $pic,
                'NOPOL' => $nopol,
                // 'KTP' => $config['upload_path'].$config['file_name'],
                // 'WIDTHKTP' => $widthKTP,
                // 'HEIGHTKTP' => $heightKTP,
                'WIDTHTAMU' => $widthTAMU,
                'HEIGHTTAMU' => $heightTAMU,
            );
            $dataFOTO = array(
                'id_tamu' => $no_bukti,
                'gambar' => $buktiTAMU,
                'jenis' => 'FOTOTAMU_PRIBADI',
                'width' => $widthTAMU,
                'height' => $heightTAMU
            );
            
            $result_foto = $this->tamu->insert('gambar_tamu', $dataFOTO);
            $result = $this->farika->insert('MASTERGUEST', $dataMaster);

            if($result&&$result_foto){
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

    public function simpan2()
    {
        if($this->input->is_ajax_request())
        {
            $no_bukti = $this->gen_kode_tamu();
            $tanggal = 'NOW';
            $jamDatang = 'NOW';
            $nama = $this->input->post('nama2');
            $nama_perusahaan = $this->input->post('nama_perusahaan');
            $tipe = $this->input->post('tipe2');
            $noHP = $this->input->post('noHP2');
            $keperluan = $this->input->post('keperluan2');
            $pic = $this->input->post('pic2');
            $nikPIC = $this->input->post('nikPIC2');
            $buktiTAMU = $this->input->post('buktiTAMU2');

            // $widthKTP = $this->input->post('widthKTP');
            // $heightKTP = $this->input->post('heightKTP');
            $widthTAMU = $this->input->post('widthTAMU2');
            $heightTAMU = $this->input->post('heightTAMU2');
            
            
            // $posisi = $this->config->item('upload_path').'/';

            // if(!is_dir($posisi)){
            //     mkdir($posisi);
            // }

            // //SET KTP PATH
            // // $config['upload_path']        = $posisi;
            // // $config['allowed_types']      = 'jpg|png|jpeg|heic';
            // // $now = date('Y-m-d-H-i-s');
            // // $config['file_name']          = $nama.'-KTP(PERUSAHAAN)('.$now.').png';
            // // $config['max_size']             = 1024;
            // // $config['overwrite'] = true;

            // // move_uploaded_file($_FILES['imgFileKTP']['tmp_name'], 'uploads/' . $config['file_name']);

            // //SET TAMU PATH
            // $config2['upload_path']        = $posisi;
            // $config2['allowed_types']      = 'jpg|png|jpeg|heic';
            // $now = date('Y-m-d-H-i-s');
            // $config2['file_name']          = $nama.'-TAMU(PERUSAHAAN)('.$now.').png';
            // $config2['max_size']             = 1024;
            // $config2['overwrite'] = true;

            // move_uploaded_file($_FILES['imgFileTAMU']['tmp_name'], 'uploads/' . $config2['file_name']);

            $dataMaster = array(
                'IDTAMU' => $no_bukti,
                'TANGGALBERKUNJUNG' => $tanggal,
                'JAMKEDATANGAN' => $jamDatang,
                'NAMA' => $nama,
                'TIPETAMU' => $tipe,
                'NOHP' => $noHP,
                'NAMAPERUSAHAAN' => $nama_perusahaan,
                'KEPERLUAN' => $keperluan,
                'NAMAPIC' => $pic,
                'NIKPIC' => $nikPIC,
                'WIDTHTAMU' => $widthTAMU,
                'HEIGHTTAMU' => $heightTAMU,
            );
            $dataFOTO = array(
                'id_tamu' => $no_bukti,
                'gambar' => $buktiTAMU,
                'jenis' => 'FOTOTAMU_PERUSAHAAN',
                'width' => $widthTAMU,
                'height' => $heightTAMU
            );
            
            $result_foto = $this->tamu->insert('gambar_tamu', $dataFOTO);
            $result = $this->farika->insert('MASTERGUEST', $dataMaster);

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

    public function simpanFoto()
    {
        if($this->input->is_ajax_request())
        {
            $id = $this->input->post('id');
            $jenis_foto = $this->input->post('jenis_foto');
            $width2 = $this->input->post('width2');
            $height2 = $this->input->post('height2');
            

            $posisi = $this->config->item('upload_path').'/';

            if(!is_dir($posisi)){
                mkdir($posisi);
            }

            //SET KTP PATH
            $config['upload_path']        = $posisi;
            $config['allowed_types']      = 'jpg|png|jpeg|heic';
            $now = date('Y-m-d-H-i-s');
            $config['file_name']          = $id.'Dokumentasi(' . $jenis_foto . ')('.$now.').png';
            $config['max_size']             = 1024;
            $config['overwrite'] = true;

            move_uploaded_file($_FILES['imgFileFoto']['tmp_name'], 'uploads/' . $config['file_name']);

            $data_serah = array(
                'JENIS' => $jenis_foto,
                'WIDTH' => $width2,
                'HEIGHT' => $height2,
                'FOTO' => $config['upload_path'].$config['file_name'],
                'ID' => $id
            );
            
            $result = $this->farika->insert('MASTERGUEST_FOTO', $data_serah);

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

    public function detail_guest()
    {
        if ($this->input->is_ajax_request()){
            $output = '';

            $dataId = $this->input->get('dataId');
            // $dataTicket = $this->farika->get_where('TIKET', ['NODELIVERY' => $dataId])->result();

            $q = "SELECT * FROM MASTERGUEST MG WHERE ID='$dataId'";

            $dataTicket = $this->farika->query($q)->result();

            if ($dataTicket){

                $output .= '<div class="row">';

                foreach($dataTicket as $row){

                    $FOTO = '';
                    $KTP = '';
                    $TTDPIC = '';
                    $KTP = $row->KTP == NULL ? base_url('assets/images/image_placeholder.png') : base_url('' . $row->KTP . '');
                    $TTDPIC = $row->TTDPIC == NULL ? base_url('assets/images/image_placeholder.png') : $row->TTDPIC;
                    if($row->IDTAMU == ''){
                        $FOTO = $row->FOTO == NULL ? base_url('assets/images/image_placeholder.png') : base_url('' . $row->FOTO . '');
                    }else{
                        $fotoByPHP = $this->tamu->get_where('gambar_tamu', ['id_tamu' => $row->IDTAMU])->result();
                        foreach($fotoByPHP as $rows) {
                            $FOTO = $rows->gambar == NULL ? base_url('assets/images/image_placeholder.png') : $rows->gambar;
                        }
                    }

                    

                    $sizeKTP = '';
                    $sizeTAMU = '';

                    if($row->WIDTHKTP > $row->HEIGHTKTP){
                        $sizeKTP = 'width="250" height="150"';
                    }else{
                        $sizeKTP = 'width="150" height="250"';
                    }

                    if($row->WIDTHTAMU > $row->HEIGHTTAMU){
                        $sizeTAMU = 'width="250" height="150"';
                    }else{
                        $sizeTAMU = 'width="150" height="250"';
                    }

                    $output .= '

                    <div class="col-xl-4">
                        <p>Nama Tamu : </p>
                    </div>
                    <div class="col-xl-8">
                        <p><b>' . $row->NAMA . '</b></p>
                    </div>

                    <div class="col-xl-4">
                        <p>TIPE TAMU : </p>
                    </div>
                    <div class="col-xl-8">
                        <p><b>' . $row->TIPETAMU . '</b></p>
                    </div>

                    ';

                    if($row->TIPETAMU == "PERUSAHAAN"){
                        $output .= '
                        <div class="col-xl-4">
                            <p>Nama Perusahaan : </p>
                        </div>
                        <div class="col-xl-8">
                            <p><b>' . $row->NAMAPERUSAHAAN . '</b></p>
                        </div>';
                    }

                    $output .= 
                    '<table class="table table-hover table-bordered dt-responsive align-middle nowrap w-100">
                        <tbody>
                            <tr>
                                <th class="table-light">TANGGAL</th>
                                <td>' . $this->_dateFormat($row->TANGGALBERKUNJUNG) . '</td>
                                <th class="table-light">NO HP</th>
                                <td>' . $row->NOHP . '</td>
                            </tr>
                            <tr>
                                <th class="table-light">JAM DATANG</th>
                                <td>' . $row->JAMKEDATANGAN . '</td>
                                <th class="table-light">JAM SELESAI</th>
                                <td>' . $row->JAMSELESAI . '</td>
                            </tr>
                            <tr>
                                <th class="table-light">JENIS KELAMIN</th>
                                <td>' . $row->JENISKELAMIN . '</td>
                                <th class="table-light">JENJANG PENDIDIKAN</th>
                                <td>' . $row->JENJANG . ' ' . $row->PENDIDIKAN . '</td>
                            </tr>
                            <tr>
                                <th class="table-light">PIC</th>
                                <td colspan="3">' . $row->NAMAPIC . '</td>
                            </tr>
                            <tr>
                                <th class="table-light">KEPERLUAN</th>
                                <td colspan="3">' . $row->KEPERLUAN . '</td>
                            </tr>
                        </tbody>
                    </table>';
                }

                $output .= '</div>';
                
                $output .= 
                '<div class="row mt-6 mb-3">
                    <div class="col-sm-12">
                        <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-camera fs-5 text-primary"></i> DATA FOTO <i class="bx bxs-camera fs-5 text-primary"></i></p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="row g-0 align-items-center">
                                <div class="col-md-8">
                                    <div class="card-body sm-3">
                                        <h5 class="card-title"><a class="fw-bold text-primary">FOTO TAMU</a></h5>
                                        <p class="card-text">
                                            <img id="PreviewImg" name="PreviewImg[]" class="rounded" src="' . $FOTO . '" ' . $sizeTAMU . ' alt="gambar">
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                ';

                echo $output;

            }else{
                echo '<p class="text-center">Gagal mendapatkan data</p>';
            }

            // echo json_encode($dataTicket);
        }else{
            echo 'No direct script access allowed';
            exit();
        }
    }

    public function update_ttd()
    {
        if($this->input->is_ajax_request())
        {
            $dataId = $this->input->post('dataId');
            $dataSign = $this->input->post('dataSign');

            if($this->farika->update('MASTERGUEST', ['TTDPIC' => $dataSign], ['ID' => $dataId])){
                $output = array(
                    'status' => true,
                    'message' => 'Data berhasil tersimpan'
                );
            }

            echo json_encode($output);

        }else{
            echo 'No direct script access allowed';
        }
    }

    public function modal_cari()
    {
        if($this->input->is_ajax_request())
        {

            $txCari = strtoupper($this->input->get('txCari'));
            $tipeCari = $this->input->get('tipeCari');
            $txMethod = $this->input->get('txMethod');
            $output = '';

            $output .= '           
                <table id="datatableCari" class="table table-hover table-bordered dt-responsive align-middle table-nowrap w-100">
            ';

            if($tipeCari == "NIK"){
                $q = "SELECT FIRST 50 * FROM 
                (SELECT MK.NIK, MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.AKTIF = 'Y' ORDER BY NIK ASC) 
                WHERE (UPPER(NIK) LIKE '%$txCari%' OR UPPER(NAMA) LIKE '%$txCari%')";
                $query = $this->farika->query($q);

                if($query->num_rows() > 0){

                    $output .= '
                        <thead class="table-light">
                            <tr>
                                <th>NIK</th>
                                <th>NAMA</th>
                            </tr>
                        </thead>
                        <tbody>
                    ';

                    foreach($query->result() as $row){
                        $output .= '
                            <tr style="cursor: pointer;" class="rowCari" data-search="NIK" data-title="' . $row->NIK . '" data-value="' . $row->NAMA . '">
                                <td>' . $row->NIK . '</td>
                                <td>' . $row->NAMA . '</td>
                            </tr>
                        ';
                    }

                }

            }else if($tipeCari == "NIK2"){
                $q = "SELECT FIRST 50 * FROM 
                (SELECT MK.NIK, MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.AKTIF = 'Y' ORDER BY NIK ASC) 
                WHERE (UPPER(NIK) LIKE '%$txCari%' OR UPPER(NAMA) LIKE '%$txCari%')";
                $query = $this->farika->query($q);

                if($query->num_rows() > 0){

                    $output .= '
                        <thead class="table-light">
                            <tr>
                                <th>NIK</th>
                                <th>NAMA</th>
                            </tr>
                        </thead>
                        <tbody>
                    ';

                    foreach($query->result() as $row){
                        $output .= '
                            <tr style="cursor: pointer;" class="rowCari" data-search="NIK2" data-title="' . $row->NIK . '" data-value="' . $row->NAMA . '">
                                <td>' . $row->NIK . '</td>
                                <td>' . $row->NAMA . '</td>
                            </tr>
                        ';
                    }

                }

            }else if($tipeCari == "NIK3"){
                $q = "SELECT FIRST 50 * FROM 
                (SELECT MK.NIK, MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.AKTIF = 'Y' ORDER BY NIK ASC) 
                WHERE (UPPER(NIK) LIKE '%$txCari%' OR UPPER(NAMA) LIKE '%$txCari%')";
                $query = $this->farika->query($q);

                if($query->num_rows() > 0){

                    $output .= '
                        <thead class="table-light">
                            <tr>
                                <th>NIK</th>
                                <th>NAMA</th>
                            </tr>
                        </thead>
                        <tbody>
                    ';

                    foreach($query->result() as $row){
                        $output .= '
                            <tr style="cursor: pointer;" class="rowCari" data-search="NIK3" data-title="' . $row->NIK . '" data-value="' . $row->NAMA . '">
                                <td>' . $row->NIK . '</td>
                                <td>' . $row->NAMA . '</td>
                            </tr>
                        ';
                    }

                }

            }else{
                echo '<div class="text-center">Maaf, terjadi kesalahan pada server</div>';
            }

            $output .= '
                    </tbody>
                </table>
                ';

            echo $output;

        }else{
            echo 'No direct script access allowed';
            exit();
        }
    }

    public function updateJam()
	{
		if($this->input->is_ajax_request())
        {
			$idTRANS = $this->input->post('idTRANS');
			$q = $this->farika->get_where('MASTERGUEST', ['ID' => $idTRANS]);
			// $q2 = $this->farika->get_where('DETAILJADWAL', ['KODEJADWAL' => $kodeJadwal, 'NAMABARANG' => $namaBarang]);

			if($q->num_rows() > 0){

				$data = array(
					'JAMSELESAI' => 'NOW'
				);
				$result = $this->farika->update('MASTERGUEST', $data, ['ID' => $idTRANS]);
				if($result){
					$output = array(
						'status' => true,
						'message' => 'Data berhasil tersimpan'
					);
				}else{
					$output = array(
						'status' => false,
						'message' => 'Gagal menyimpan data'
					);
				}
				echo json_encode($output);
			}
			
		}else{
			echo 'No direct script access allowed';
            exit();
		}
	}
    public function updatedata(){
        $nama = $this->input->post('nama3', true);
        $posisi = $this->config->item('upload_path').'/';

		if(!is_dir($posisi)){
			mkdir($posisi);
		}
		$config['upload_path']        = $posisi;
		$config['allowed_types']      = 'jpg|png';
		$now = date('Y-m-d-H-i-s');
		$config['file_name']          = $nama.'ktpjam'.$now.'.png';
		$config['max_size']             = 1024;
		$config['overwrite'] = true;	
		$this->load->library('upload', $config);
		$this->upload->initialize($config);
		//
		$filektp= $this->input->post('pathKTP3', true);
				
		if ( !$this->upload->do_upload('KTP3'))
		{
			$error = array('error' => $this->upload->display_errors());
			$this->session->set_flashdata('error', 'Gambar KTP Kosong');
			$gambarktp = $filektp;			
		}else{
			$data = array('upload_data' => $this->upload->data());
			$gambarktp = $config['upload_path'].$config['file_name'];
		}

        $dataMaster = array(
            'NAMA' => $nama,
            'KTP' => $gambarktp
        );
            
        $result = $this->farika->insert('MASTERGUEST', $dataMaster);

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
        
	}

    public function gen_kode_tamu()
    {
            // $txt = $this->input->get('txt');
            $arrRomawi = array(
                '01' => 'I',
                '02' => 'II',
                '03' => 'III',
                '04' => 'IV',
                '05' => 'V',
                '06' => 'VI',
                '07' => 'VII',
                '08' => 'VIII',
                '09' => 'IX',
                '10' => 'X',
                '11' => 'XI',
                '12' => 'XII',
            );

            $bulan = $arrRomawi[date('m')];
            $tahun = date('Y');
            $noBukti = $bulan . "/FRP/GUEST/" . $tahun;
            $q = "SELECT MAX(MP.IDTAMU) AS NOMORBUKTI FROM MASTERGUEST MP WHERE MP.IDTAMU LIKE '____%$noBukti'";
            $q = $this->farika->query($q)->row();
            if($q->NOMORBUKTI == ""){
                $newNoBukti = "0001/" . $bulan . "/FRP/GUEST/" . $tahun;
            }else{
                $currentNoBukti = $q->NOMORBUKTI;
                $getNo = str_replace('/', '', substr($currentNoBukti, 0, 4));
                $increment = str_pad($getNo + 1, 4, "0", STR_PAD_LEFT);
                $newNoBukti = $increment . "/" . $bulan . "/FRP/GUEST/" . $tahun;
            }
            return $newNoBukti;
    }

    public function fotoDokumentasi()
    {
        if($this->input->is_ajax_request())
        {
            $dataId = $this->input->get('dataId');
            $q = "SELECT ID, FOTO, JENIS, WIDTH, HEIGHT, TANGGALUPLOAD
                    FROM MASTERGUEST_FOTO
                    WHERE ID = '$dataId'";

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
                    'FOTO' => $row->FOTO,
                    'JENIS' => $row->JENIS,
                    'WIDTH' => $row->WIDTH,
                    'HEIGHT' => $row->HEIGHT,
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
    public function hapus_foto()
    {
        if($this->input->is_ajax_request())
        {

            $nama = $this->input->post('nama');
            $id = $this->input->post('id');

            $countFoto = $this->farika->get_where('MASTERGUEST_FOTO', ['FOTO' => $nama, 'ID' => $id]);

            if($countFoto->num_rows() > 0){

                if($this->farika->delete('MASTERGUEST_FOTO', ['FOTO' => $nama, 'ID' => $id])){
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

    public function otorisasi_PIC()
    {
        if($this->input->is_ajax_request())
        {
            $nik = $this->input->post('nik');
            $pass = $this->input->post('pass');
            $dataId = $this->input->post('id');
            $noBukti = $this->input->post('noBukti');
            
            $checkData= $this->farika->get_where('MASTERKARYAWAN', ['UPPER(NIK)' => strtoupper($nik), 'PASSWORD' => $pass]);
            // echo $checkData;
            if($checkData->num_rows() > 0){
                // echo 'No direct script access allowed 222';
                $checkOto = $this->farika->get_where('MASTERGUEST', ['ID' => $dataId]);

                if($checkOto->num_rows() > 0){

                    if($this->farika->update('MASTERGUEST', ['OTOPIC' => 1], ['ID' => $dataId])){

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
            }else{
                $output = array(
                    'status' => false,
                    'message' => 'PASSWORD SALAH'
                );
            }
            echo json_encode($output);
        }
        else
        {
            echo 'No direct script access allowed';
        }
    }
}