<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SerahTerima extends CI_Controller {

	function __construct()
    {

        parent::__construct();
		if(!$this->session->userdata('nama')){
            redirect('beranda');
        }
        $this->load->model('MemoModel', 'model');
		$this->farika = $this->load->database('farika', TRUE);
		$this->farika2 = $this->load->database('farika-tax', TRUE);
		$this->farikamobil = $this->load->database('farikamobil', TRUE);

    }

    public function index()
	{

		$data['page'] = 'Data Serah Terima dan Pengembalian';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('serah_terima/index');
		$this->load->view('template/foot');
	}
	public function get_all_record()
	{
		if($this->input->is_ajax_request())
		{
			$output = "";
			$txCari = strtoupper($this->input->get('txSearch'));
			// $data = $this->model->fetchBarangKembali($txCari);
			// $q = "SELECT MPL.TANGGAL, MPL.NOBUKTI, MPL.NIKSUPIR, MPL.NAMASUPIR, 'KEMBALI' AS SERAHTERIMA, 'PENGEMBALIAN' AS STATUS, MPL.NOPOLISI, MPL.NOBUKTISERAH
			// 	FROM MASTERPENGEMBALIANMOBIL MPL";
            // $q = "SELECT FIRST 30 DISTINCT M.* FROM MASTERPENGEMBALIANMOBIL M, PENGEMBALIANMOBILDETAIL D, SERIALBANPENGEMBALIANMOBIL S, MASTERPERLENGKAPANMOBIL MPM WHERE M.NOBUKTI = D.NOBUKTI AND M.NOBUKTI = S.REFERENSI AND M.NOBUKTI LIKE '%PMB%' AND (M.NOBUKTI LIKE '%$txCari%' OR M.NOPOLISI LIKE '%$txCari%' OR M.NIKSUPIR LIKE '%$txCari%') ORDER BY M.TANGGAL DESC";
            $q = "SELECT FIRST 20 DISTINCT M.* FROM MASTERPENGEMBALIANMOBIL M, PENGEMBALIANMOBILDETAIL D, SERIALBANPENGEMBALIANMOBIL S WHERE M.NOBUKTI = D.NOBUKTI AND M.NOBUKTI = S.REFERENSI AND M.NOBUKTI LIKE '%PMB%' AND (M.NOBUKTI LIKE '%$txCari%' OR M.NOPOLISI LIKE '%$txCari%' OR M.NIKSUPIR LIKE '%$txCari%') ORDER BY M.TANGGAL DESC";
            
            // var_dump($q);die;
            $query = $this->farikamobil->query($q);
			if($query->num_rows() > 0){
				$output .= 
				'
				<table id="tablePenyerahan" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO.</th>
						<th class="text-center" style="width:50px;">NOMOR BUKTI</th>
						<th class="text-center" style="width:100px;">TANGGAL</th>
						<th class="text-center" style="width:100px;">NOMOR POLISI</th>
						<th class="text-center" style="width:50px;">NIK PENYERAH</th>
						<th class="text-center" style="width:50px;">NAMA PENYERAH</th>
                        <th class="text-center" style="width:50px;">NIK PENERIMA</th>
                        <th class="text-center" style="width:50px;">NAMA PENERIMA</th>
						<th class="text-center" style="width:50px;">STATUS</th>
						<th class="text-center" style="width:50px;">EDIT</th>
						<th class="text-center" style="width:50px;">TTD</th>
                        <th class="text-center" style="width:50px;">KASBON</th>
					</tr>
				</thead>
				<tbody>
				';
				
				$no = 1;
				foreach($query->result() as $row){
					
					$pill = '';
                    $button = '';
                    $btn_edit = '';
                    $pKasbon = '';
                    // GET NOMOR PENYERAHAN UNTUK MENGETAHUI APAKAH NOMOR PENGEMBALIAN INI SERAH-TERIMA ATAU PENGEMBALIAN
                    $q1 = "SELECT NOPENYERAHAN FROM MASTERPERLENGKAPANMOBIL WHERE NOBUKTI = '$row->NOBUKTISERAH'";
                    $q1 = $this->farikamobil->query($q1)->result();
                    $nope = '';
                    $nobs = '';
                    $niks = '';
                    $namas = '';
                    $hitung = '';
                    foreach ($q1 as $row1) {
                        $nope = $row1->NOPENYERAHAN;
                    }
                    // GET NOMOR BUKTI SERAH UNTUK MENGETAHUI APAKAH NOMOR PENGEMBALIAN INI MASIH BISA DI UBAH ATAU TIDAK
                    $q1 = "SELECT NOBUKTISERAH FROM MASTERPENGEMBALIANMOBIL WHERE NOBUKTISERAH = '$nope'";
                    $q1 = $this->farikamobil->query($q1)->result();
                    foreach ($q1 as $row1) {
                        $nobs = $row1->NOBUKTISERAH;
                    }
                    // GET NIK DAN NAMA SUPIR SELANJUTNYA
                    $q1 = "SELECT NIKSUPIR, NAMASUPIR FROM MASTERPERLENGKAPANMOBIL WHERE NOBUKTI = '$nope'";
                    $q1 = $this->farikamobil->query($q1)->result();
                    foreach ($q1 as $row1) {
                        $niks = $row1->NIKSUPIR;
                        $namas = $row1->NAMASUPIR;
                    }
                    if($nope <> ""){
                        $pill1 = '<span class="badge bg-primary rounded-pill">SERAH-TERIMA</span>';
                        $button = '<a href="' . base_url('SerahTerima/penyerahan_previews/') . str_replace('/','-',$row->NOBUKTI) . '" class="btn btn-primary btn-sm"><i class="bx bx-pen font-size-16 align-middle"></i></a>';
                        if($nobs <> ""){
                            $btn_edit = '<button class="btn btn-sm btn-primary waves-effect waves-light btnEdit" disabled><i class="bx bx-edit-alt font-size-16 align-middle"></i></button>';
                        }else{
                            $btn_edit = '<button class="btn btn-sm btn-primary waves-effect waves-light btnEdit"><i class="bx bx-edit-alt font-size-16 align-middle"></i></button>';
                        }   
                    }else{
                        $pill1 = '<span class="badge bg-primary rounded-pill">PENGEMBALIAN</span>';
                        $button = '<a href="' . base_url('SerahTerima/pengembalian_previews/') . str_replace('/','-',$row->NOBUKTI) . '" class="btn btn-primary btn-sm"><i class="bx bx-pen font-size-16 align-middle"></i></a>';
                        $btn_edit = '<button class="btn btn-sm btn-primary waves-effect waves-light btnEdit2"><i class="bx bx-edit-alt font-size-16 align-middle"></i></button>';
                        $niks = '-';
                        $namas = '-';
                    }
                    $q1 = "SELECT NOBUKTI FROM DETAILKASBONMOBIL WHERE NOBUKTI = '$row->NOBUKTI'";
                    $q1 = $this->farikamobil->query($q1)->result();
                    foreach ($q1 as $row1) {
                        $hitung = $row1->NOBUKTI;
                    }
                    if($hitung <> ""){
                        $pKasbon = '<a href="' . base_url('SerahTerima/print_kasbon_penyerahan/') . str_replace('/','-',$row->NOBUKTI) . '" class="btn btn-primary btn-sm"><i class="bx bx-wallet-alt font-size-16 align-middle"></i></a>';
                    }else{
                        $pKasbon = '-';
                    }
					$output .= 
					'
					<tr class="fw-bold text-muted">
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $no . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOBUKTI .'</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->TANGGAL) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOPOLISI . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NIKSUPIR . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMASUPIR . '</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $niks . '</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $namas . '</p></td>
						<td class="text-center">'.$pill1.'</td>
						<td class="text-center">'.$btn_edit.'</td>
                        <td class="text-center">'.$button.'</td>
                        <td class="text-center">'.$pKasbon.'</td>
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
	public function gen_kode_serah()
    {
        if($this->input->is_ajax_request())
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
            $noBukti = $bulan . "/FRP/DPM/" . $tahun;
            $q = "SELECT MAX(MP.NOBUKTI) AS NOMORBUKTI FROM MASTERPERLENGKAPANMOBIL MP WHERE MP.NOBUKTI LIKE '____%$noBukti'";
            $q = $this->farikamobil->query($q)->row();
            if($q->NOMORBUKTI == ""){
                $newNoBukti = "0001/" . $bulan . "/FRP/DPM/" . $tahun;
            }else{
                $currentNoBukti = $q->NOMORBUKTI;
                $getNo = str_replace('/', '', substr($currentNoBukti, 0, 4));
                $increment = str_pad($getNo + 1, 4, "0", STR_PAD_LEFT);
                $newNoBukti = $increment . "/" . $bulan . "/FRP/DPM/" . $tahun;
            }
            echo $newNoBukti;
        }else{
            echo 'No direct script access allowed';
        }
    }
    public function gen_kode_penyerahan2()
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
            $noBukti = $bulan . "/FRP/DPM/" . $tahun;
            $q = "SELECT MAX(MP.NOBUKTI) AS NOMORBUKTI FROM MASTERPERLENGKAPANMOBIL MP WHERE MP.NOBUKTI LIKE '____%$noBukti'";
            $q = $this->farikamobil->query($q)->row();
            if($q->NOMORBUKTI == ""){
                $newNoBukti = "0001/" . $bulan . "/FRP/DPM/" . $tahun;
            }else{
                $currentNoBukti = $q->NOMORBUKTI;
                $getNo = str_replace('/', '', substr($currentNoBukti, 0, 4));
                $increment = str_pad($getNo + 1, 4, "0", STR_PAD_LEFT);
                $newNoBukti = $increment . "/" . $bulan . "/FRP/DPM/" . $tahun;
            }
            return $newNoBukti;
    }
    public function gen_kode_pengembalian()
    {
        if($this->input->is_ajax_request())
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
            $noBukti = $bulan . "/FRP/PMB/" . $tahun;
            $q = "SELECT MAX(MP.NOBUKTI) AS NOMORBUKTI FROM MASTERPENGEMBALIANMOBIL MP WHERE MP.NOBUKTI LIKE '____%$noBukti'";
            $q = $this->farikamobil->query($q)->row();
            if($q->NOMORBUKTI == ""){
                $newNoBukti = "0001/" . $bulan . "/FRP/PMB/" . $tahun;
            }else{
                $currentNoBukti = $q->NOMORBUKTI;
                $getNo = str_replace('/', '', substr($currentNoBukti, 0, 4));
                $increment = str_pad($getNo + 1, 4, "0", STR_PAD_LEFT);
                $newNoBukti = $increment . "/" . $bulan . "/FRP/PMB/" . $tahun;
            }
            echo $newNoBukti;
        }else{
            echo 'No direct script access allowed';
        }
    }
    public function gen_kode_pengembalian2()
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
            $noBukti = $bulan . "/FRP/PMB/" . $tahun;
            $q = "SELECT MAX(MP.NOBUKTI) AS NOMORBUKTI FROM MASTERPENGEMBALIANMOBIL MP WHERE MP.NOBUKTI LIKE '____%$noBukti'";
            $q = $this->farikamobil->query($q)->row();
            if($q->NOMORBUKTI == ""){
                $newNoBukti = "0001/" . $bulan . "/FRP/PMB/" . $tahun;
            }else{
                $currentNoBukti = $q->NOMORBUKTI;
                $getNo = str_replace('/', '', substr($currentNoBukti, 0, 4));
                $increment = str_pad($getNo + 1, 4, "0", STR_PAD_LEFT);
                $newNoBukti = $increment . "/" . $bulan . "/FRP/PMB/" . $tahun;
            }
            return $newNoBukti;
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

            if($tipeCari == "REFERENSI"){
                $q = "SELECT FIRST 50 MP.NOBUKTI, MP.NOPOLISI, MP.NIKSUPIR, MP.NAMASUPIR, PM.STNK, PM.BUKUKIR, PM.KARTUGATEPASS,
						PM.KEBERSIHANGENTONG, PM.KEBRESIHANGENTONGM3
						FROM MASTERPERLENGKAPANMOBIL MP, KELENGKAPANSURATMOBIL PM
						WHERE (UPPER(MP.NOBUKTI) LIKE '%$txCari%' OR MP.NOPOLISI LIKE '%$txCari%') 
						AND MP.NOBUKTI = PM.NOBUKTI
						ORDER BY MP.NOBUKTI DESC";
                $query = $this->farikamobil->query($q);

                if($query->num_rows() > 0){

                    $output .= '
                        <thead class="table-light">
                            <tr>
                                <th>NOMOR BUKTI</th>
                                <th>NOMOR MOBIL</th>
                            </tr>
                        </thead>
                        <tbody>
                    ';

                    foreach($query->result() as $row){
                        $output .= '
                            <tr onselectstart="return false;" style="cursor: pointer;" class="rowCari" data-search="REFERENSI" data-title="'. $row->NOBUKTI .'" data-value="' . $row->NOPOLISI. '" data-nik="' . $row->NIKSUPIR. '" data-nama="' . $row->NAMASUPIR. '" data-stnk="' . $row->STNK. '" data-kir="' . $row->BUKUKIR. '" data-gate="' . $row->KARTUGATEPASS. '" data-kg="' . $row->KEBERSIHANGENTONG. '" data-kgm="' . $row->KEBRESIHANGENTONGM3. '">
                                <td>' . $row->NOBUKTI . '</td>
                                <td>' . $row->NOPOLISI . '</td>
                            </tr>
                        ';
                    }

                }

            }else if($tipeCari == "SUPIR"){
                $q = "SELECT FIRST 100 NIK, NAMA FROM MASTERKARYAWAN WHERE (UPPER(NIK) LIKE '%$txCari%' OR UPPER(NAMA) LIKE '%$txCari%') ORDER BY NIK";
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
                            <tr onselectstart="return false;" style="cursor: pointer;" class="rowCari" data-search="SUPIR" data-title="'. $row->NIK .'" data-value="' . $row->NAMA. '">
                                <td>' . $row->NIK. '</td>
                                <td>' . $row->NAMA . '</td>
                            </tr>
                        ';
                    }

                }
            }
            else{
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
    public function get_serial()
    {
        if($this->input->is_ajax_request())
        {
        	$nomorBukti = $this->input->get('title');
            $nomorMobil = $this->input->get('value');
            $datadetail = array();
            $query_mobil = "SELECT SERAHTERIMA FROM MASTERPERLENGKAPANMOBIL WHERE NOBUKTI = '$nomorBukti'";
            $qm = $this->farikamobil->query($query_mobil);
            $datadetail = array();
            $row_qm = $qm->row();
            if($row_qm->SERAHTERIMA == "SUDAH"){
                $output1 = array (
                    'status' => false,
                    'stats' => "1",
                    'message' => 'MOBIL SUDAH SERAH TERIMA'
                );
                $data['output'] = $output1;
            }else{
                $q = "SELECT SB.*, (SELECT FIRST 1 KK.NAMA FROM KATEGORIKENDARAAN KK, MASTERKENDARAAN MK WHERE MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = SB.NOPOLISI) AS JENIS FROM SERIALBAN SB, SERIALBANSORT SS WHERE SB.SERIAL = SS.SERIAL AND SB.IDTRANS = SS.IDTRANS AND (UPPER(SB.SERIAL) LIKE '%%' OR UPPER(SB.NOBUKTI) LIKE '%%') AND (UPPER(NAMABARANG) LIKE '%%') AND SB.NOPOLISI = '$nomorMobil' AND STATUS ='DIPAKAI' ORDER BY SB.SERIAL";
                        // $q1 = "SELECT MK.NAMALOKASI FROM MASTERLOKASI MK WHERE (UPPER(MK.KODELOKASI) LIKE '%$lokasiBp%'";
                $detailPerlengkapan = $this->farikamobil->get_where('PERLENGKAPANMOBIL', ['NOBUKTI' => $nomorBukti])->result();
                $data_perlengkapan = array();
                foreach($detailPerlengkapan as $row){
                    $data_perlengkapan[] = array(
                        'NOBUKTI' =>  $row->NOBUKTI,
                        'KODEBARANG' =>  $row->KODEBARANG,
                        'NAMABARANG' => $row->NAMABARANG,
                        'SATUAN' => $row->SATUAN,
                        'KETERANGAN' => $row->KETERANGAN,
                        'QTY' => floatval($row->QTY)
                    );
                }
                $query = $this->farika->query($q);
                foreach($query->result() as $row){
                    $datadetail[] = array(
                        'TANGGAL' => $row->TANGGAL,
                        'NOBUKTI' => $row->NOBUKTI,
                        'KODEBARANG' => $row->KODEBARANG,
                        'NAMABARANG' => $row->NAMABARANG,
                        'STATUS' => $row->STATUS,
                        'SERIAL' => $row->SERIAL,
                        'KONDISI' => $row->KONDISI,
                        'KETERANGAN' => $row->KETERANGAN
                    );
                }
                $output = array (
                    'status' => true,
                    'stats' => "2",
                    'message' => 'MOBIL SUDAH DALAM STATUS PENYERAHAN'
                );
                $data['output'] = $output;
                $data['tes'] = $datadetail;
                $data['perlengkapan'] = $data_perlengkapan;
            }
            echo json_encode($data);
        }else{
            echo 'No direct script access allowed';
            exit();
        }
    }
    public function simpan_penyerahan()
    {
        if($this->input->is_ajax_request())
        {	
            // $tgl_input = date('Y-m-d H:i:s');
        	$no_buktiSerah = $this->gen_kode_penyerahan2();
        	$no_buktiPengembalian = $this->gen_kode_pengembalian2();
        	$no_buktiRef = $this->input->post('no_buktiRef');
        	$noPolisi = $this->input->post('noPolisi');
        	$lokasi = $this->input->post('lokasi');
            $bukti = $this->input->post('bukti');
        	$tgl_serah = date('Y-m-d', strtotime($this->input->post('tgl_serah')));
        	$nikSupirSebelum = $this->input->post('nikSupir1');
            $namaSupirSebelum = $this->input->post('namaSupir1');
            $nikSupirNow = $this->input->post('nikSupir2');
            $namaSupirNow = $this->input->post('namaSupir2');
            $jenis_form = $this->input->post('jenis');
            $countBarangMobil = count($this->input->post('namabarang'));
            $countBarangSerial = count($this->input->post('barang_serial'));
            $stnk =  $this->input->post('cbx_stnk') == true ? "ADA" : "TIDAK ADA";
            $kir =  $this->input->post('cbx_kir') == true ? "ADA" : "TIDAK ADA";
            $gate =  $this->input->post('cbx_gate') == true ? "ADA" : "TIDAK ADA";
            $kebersihan_gentong =  $this->input->post('bersih');
            $keterangan = $this->input->post('keterangan');
            $kebersihan_m3 = $this->input->post('kebersihan_m3');
            $kode_barang ='';
            if($jenis_form === "SERAH"){
            	//SAVE DATA PENYERAHAN
	            $data_serah = array(
	                'TANGGAL' => $tgl_serah,
	                'NOBUKTI' => $no_buktiSerah,
	                'NIKSUPIR' => $nikSupirNow,
	                'NAMASUPIR' => $namaSupirNow,
	                'OPERAT' => $this->session->userdata('nama'),
	                'NOPOLISI' => $noPolisi,
                    'NIKSUPIRSEBELUM' => $nikSupirSebelum,
                    'NAMASUPIRSEBELUM' => $namaSupirSebelum,
	                'JENIS' => "",
	                'LOKASI' => $lokasi,
	                'FOTOBUKTI' => $bukti,
	                'SERAHTERIMA' => 'BELUM',
                    'KET' => $keterangan
	            );
	            $result_serah = $this->farikamobil->insert('MASTERPERLENGKAPANMOBIL', $data_serah);
	            //SAVE DATA SURAT
	            $data_surat = array(
	                'NOBUKTI' => $no_buktiSerah,
	                'NOPOLISI' => $noPolisi,
	                'NIKSUPIR' => $nikSupirNow,
	                'STNK' => $stnk,
	                'BUKUKIR' => $kir,
	                'KARTUGATEPASS' => $gate,
	                'KEBERSIHANGENTONG' => $kebersihan_gentong,
	                'KEBRESIHANGENTONGM3' => $kebersihan_m3
	            );
	            $result_surat = $this->farikamobil->insert('KELENGKAPANSURATMOBIL', $data_surat);
	             //UPDATE DATA PENYERAHAN SEBELUMNYA
	            $data = array(
	                'SERAHTERIMA' => 'SUDAH',
                    'NOPENYERAHAN' => $no_buktiSerah
	            );
	            $result_update = $this->farikamobil->update('MASTERPERLENGKAPANMOBIL', $data, ['NOBUKTI' => $no_buktiRef]);
	            //SAVE DATA PERLENGKAPAN MOBIL
	            for($i=0; $i < $countBarangMobil; $i++){
	                $data_perlengkapan = array(
	                    'NOBUKTI' => $no_buktiSerah,
	                    'KODEBARANG' => $this->input->post('kodebarang')[$i],
	                    'NAMABARANG' => $this->input->post('namabarang')[$i],
	                    'SATUAN' => $this->input->post('satuan')[$i],
	                    'QTY' => $this->input->post('qty_now')[$i],
	                    'KETERANGAN' => $this->input->post('ket')[$i]
	                );
	                $this->farikamobil->insert('PERLENGKAPANMOBIL', $data_perlengkapan);
	            }
	            //SAVE SERIAL
	            for($i=0; $i < $countBarangSerial; $i++){
	                $data_serial = array(
	                    'REFERENSI' => $no_buktiSerah,
	                    'TANGGAL' => $this->input->post('tgl_serial')[$i],
	                    'NOBUKTI' => $this->input->post('bukti_serial')[$i],
	                    'KODEBARANG' => $this->input->post('kode_serial')[$i],
	                    'NAMABARANG' => $this->input->post('barang_serial')[$i],
	                    'SERIAL' => $this->input->post('serial')[$i],
	                    'STATUS' => $this->input->post('status_serial')[$i],
	                    'KONDISI' => $this->input->post('kondisi_serial')[$i],
	                    'KETERANGAN' => $this->input->post('ket_serial')[$i],
	                    'NOPOLISI' => $noPolisi,
	                    'JENIS' => $this->input->post('kondisi_serial')[$i],
	                    'LOKASI' => $lokasi
	                );
                    $data_serialKembali = array(
                        'REFERENSI' => $no_buktiPengembalian,
                        'NOBUKTI' => $this->input->post('bukti_serial')[$i],
                        'KODEBARANG' => $this->input->post('kode_serial')[$i],
                        'NAMABARANG' => $this->input->post('barang_serial')[$i],
                        'SERIAL' => $this->input->post('serial')[$i],
                        'KONDISI' => $this->input->post('kondisi_serial')[$i],
                        'KETERANGAN' => $this->input->post('ket_serial')[$i],
                        'NOPOLISI' => $noPolisi,
                        'LOKASI' => $lokasi
                    );
	                $this->farikamobil->insert('SERIALBANPERLENGKAPANMOBIL', $data_serial);
                    $this->farikamobil->insert('SERIALBANPENGEMBALIANMOBIL', $data_serialKembali);
            	}
            	//SAVE MASTER PENGEMBALIAN
            	$data_kembali = array(
	                'TANGGAL' => $tgl_serah,
                    'TANGGALSERAH' => $tgl_serah,
	                'NOBUKTISERAH' => $no_buktiRef,
	                'NOBUKTI' => $no_buktiPengembalian,
	                'NIKSUPIR' => $nikSupirSebelum,
	                'NAMASUPIR' => $namaSupirSebelum,
	                'OPERAT' => $this->session->userdata('nama'),
	                'NOPOLISI' => $noPolisi,
	                'LOKASI' => $lokasi,
	                'FOTOBUKTI' => $bukti,
	                'STNK' => $stnk,
	                'BUKUKIR' => $kir,
	                'KARTUGATEPASS' => $gate,
	                'KEBERSIHANGENTONG' => $kebersihan_gentong,
	                'KEBERSIHANGENTONGM3' => $kebersihan_m3,
                    'KETERANGAN'=>$keterangan
	            );
	            $result_kembali = $this->farikamobil->insert('MASTERPENGEMBALIANMOBIL', $data_kembali);
	            //SAVE PENGEMBALIAN DETAIL
	            for($i=0; $i < $countBarangMobil; $i++){
	                $data_perlengkapanKembali = array(
	                    'NOBUKTI' => $no_buktiPengembalian,
	                    'KODEBARANG' => $this->input->post('kodebarang')[$i],
	                    'NAMABARANG' => $this->input->post('namabarang')[$i],
	                    'SATUAN' => $this->input->post('satuan')[$i],
	                    'QTY' => $this->input->post('qty')[$i],
                        'QTYKEMBALI' => $this->input->post('qty_now')[$i],
	                    'KETERANGAN' => $this->input->post('ket')[$i]
	                );
	                $this->farikamobil->insert('PENGEMBALIANMOBILDETAIL', $data_perlengkapanKembali);
	            }
                $lokasi = $this->input->post('lokasi');
                $qty_selisih = 0;
                $harga_barang = 0;
                $total_harga = 0;
                $grand_total = 0;
                $status_jurnal = 0;
                //SAVE DETAIL KASBON MOBIL
                for($i=0; $i < $countBarangMobil; $i++){
                    $qty_selisih = $this->input->post('qty')[$i] - $this->input->post('qty_now')[$i];
                    $kode = (string)$this->input->post('kodebarang')[$i];
                    $q = "SELECT FIRST 1 PD.HARGASATUAN AS HARGA FROM PENERIMAANBARANGDTL PD, PENERIMAANBARANG PM WHERE PM.LOKASIPINDAH ='$lokasi' AND PD.NOPENERIMAAN = PM.NOPENERIMAAN  AND PD.KODEBARANG = '$kode' ORDER BY PM.TANGGAL DESC";
                    $q = $this->farikamobil->query($q)->result();
                    foreach ($q as $row) {
                        $harga_barang = $row->HARGA;
                    }
                    $total_harga = $harga_barang*$qty_selisih;
                    if($qty_selisih > 0){
                        $grand_total += $total_harga;
                        $status_jurnal +=1;
                        $data_kas = array(
                            'NOBUKTI' => $no_buktiPengembalian,
                            'NIKSUPIR' => $nikSupirSebelum,
                            'NAMASUPIR' => $namaSupirSebelum,
                            'KODEBARANG' => $this->input->post('kodebarang')[$i],
                            'NAMABARANG' => $this->input->post('namabarang')[$i],
                            'SATUAN' => $this->input->post('satuan')[$i],
                            'QTY' => $qty_selisih,
                            'HARGASATUAN' => $harga_barang,
                            'TOTALHARGA' => $total_harga
                        );
                        $this->farikamobil->insert('DETAILKASBONMOBIL', $data_kas);
                           
                    }
                }
                if($status_jurnal > 0){
                    $q = $this->farika->get_where('DETAILKASBON', ['NOBUKTI' => $no_buktiPengembalian]);
                    if($q->num_rows() == 0){
                        //SAVE DETAIL KASBON
                        $data_kasbon = array(
                            'NOBUKTI' => $no_buktiPengembalian,
                            'NIK' => $nikSupirSebelum,
                            'NAMA' => $namaSupirSebelum,
                            'KET' => 'Kasbon Pengembalian Mobil',
                            'JUMLAH' => $grand_total
                        );
                        // $result_kasbon = $this->farika->insert('DETAILKASBON', $data_kasbon);
                    }
                    $q = $this->farika->get_where('MASTERJURNAL', ['KODEJURNAL' => $no_buktiPengembalian]);
                    if($q->num_rows() == 0){
                        //SAVE MASTER JURNAL
                        $data_jurnal = array(
                            'KODEJURNAL' => $no_buktiPengembalian,
                            'TANGGALJURNAL' => $tgl_serah,
                            'STATUS' => 'P',
                            'JENIS' => 'KASBON',
                            'KOREKSI' => 'N',
                            'RATE' => '1',
                            'MATAUANG' => 'IDR',
                            'OPERATOR' => $this->session->userdata('nama'),
                            'TANGGALOPERATOR' => 'NOW',
                            'SALDOTOTAL' => $grand_total,
                            'NILAI' => $grand_total
                        );
                        // $result_jurnal = $this->farika->insert('MASTERJURNAL', $data_jurnal);
                    }
                    $kode_akun = '';
                    if($jenis_form === 'SERAH'){
                        $kode_akun = '10101';
                    }else{
                        $kode_akun = '10105';
                    }
                    //$q = "SELECT NOMORBUKTI FROM BUKUKASBON WHERE NOBUKTI = '$no_buktiPengembalian'";
                    $q = $this->farika->get_where('BUKUKASBON', ['NOBUKTI' => $no_buktiPengembalian]);
                    if($q->num_rows() == 0){
                        //SAVE BUKU KASBON
                        $data_buku = array(
                            'NOBUKTI' => $no_buktiPengembalian,
                            'TANGGAL' => $tgl_serah,
                            'KODEAKUN' => $kode_akun,
                            'JUMLAH' => $grand_total,
                            'OPERATORKU' => $this->session->userdata('nama'),
                            'MATAUANG' => 'IDR',
                            'LOKASI' => 'KTR',
                            'TGLINPUT' => 'NOW'
                        );
                        // $result_buku = $this->farika->insert('BUKUKASBON', $data_buku);
                    }
                    $q = $this->farika->get_where('TRANSAKSIJURNAL', ['KODEJURNAL' => $no_buktiPengembalian]);
                    //$q = "SELECT KODEJURNAL FROM TRANSAKSIJURNAL WHERE KODEJURNAL = '$no_buktiPengembalian'";
                    if($q->num_rows() == 0){
                        //SAVE TRANSAKSI JURNAL
                        $data_TJ1 = array(
                            'KODEJURNAL' => $no_buktiPengembalian,
                            'KODEPERKIRAAN' => '10101',
                            'NAMAPERKIRAAN' => 'KAS KANTOR',
                            'CREDIT' => $grand_total,
                            'KETERANGAN' => 'Kasbon Karyawan Serah Terima Unit',
                            'MATAUANG' => 'IDR',
                            'RATE' => '1',
                            'NILAI' => $grand_total,
                            'NIK' => $nikSupirSebelum,
                            'LOKASI' => 'KTR'
                        );
                        // $this->farika->insert('TRANSAKSIJURNAL', $data_TJ1);
                        //SAVE TRANSAKSI JURNAL 2
                        $data_TJ2 = array(
                            'KODEJURNAL' => $no_buktiPengembalian,
                            'KODEPERKIRAAN' => '10105',
                            'NAMAPERKIRAAN' => 'KAS KANTOR',
                            'DEBIT' => $grand_total,
                            'KETERANGAN' => 'Kasbon Karyawan Serah Terima Unit',
                            'MATAUANG' => 'IDR',
                            'RATE' => '1',
                            'NILAI' => $grand_total,
                            'NIK' => $nikSupirSebelum,
                            'LOKASI' => 'KTR'
                        );
                        // $this->farika->insert('TRANSAKSIJURNAL', $data_TJ2);
                    }
                }
                
	            if($result_serah && $result_surat && $result_kembali){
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
	        }else if($jenis_form === "KEMBALI"){
                $data = array(
                    'SERAHTERIMA' => 'SUDAH',
                );
                $result_update = $this->farikamobil->update('MASTERPERLENGKAPANMOBIL', $data, ['NOBUKTI' => $no_buktiRef]);
                //SAVE SERIAL
                for($i=0; $i < $countBarangSerial; $i++){
                    $data_serialKembali = array(
                        'REFERENSI' => $no_buktiPengembalian,
                        'NOBUKTI' => $this->input->post('bukti_serial')[$i],
                        'KODEBARANG' => $this->input->post('kode_serial')[$i],
                        'NAMABARANG' => $this->input->post('barang_serial')[$i],
                        'SERIAL' => $this->input->post('serial')[$i],
                        'KONDISI' => $this->input->post('kondisi_serial')[$i],
                        'KETERANGAN' => $this->input->post('ket_serial')[$i],
                        'NOPOLISI' => $noPolisi,
                        'LOKASI' => $lokasi
                    );
                    $this->farikamobil->insert('SERIALBANPENGEMBALIANMOBIL', $data_serialKembali);
                }
                //SAVE MASTER PENGEMBALIAN
                $data_kembali = array(
                    'TANGGAL' => $tgl_serah,
                    'TANGGALSERAH' => $tgl_serah,
                    'NOBUKTISERAH' => $no_buktiRef,
                    'NOBUKTI' => $no_buktiPengembalian,
                    'NIKSUPIR' => $nikSupirSebelum,
                    'NAMASUPIR' => $namaSupirSebelum,
                    'OPERAT' => $this->session->userdata('nama'),
                    'NOPOLISI' => $noPolisi,
                    'LOKASI' => $lokasi,
                    'FOTOBUKTI' => $bukti,
                    'STNK' => $stnk,
                    'BUKUKIR' => $kir,
                    'KARTUGATEPASS' => $gate,
                    'KEBERSIHANGENTONG' => $kebersihan_gentong,
                    'KEBERSIHANGENTONGM3' => $kebersihan_m3,
                    'KETERANGAN' => $keterangan
                );
                $result_kembali = $this->farikamobil->insert('MASTERPENGEMBALIANMOBIL', $data_kembali);
                //SAVE PENGEMBALIAN DETAIL
                for($i=0; $i < $countBarangMobil; $i++){
                    $data_perlengkapanKembali = array(
                        'NOBUKTI' => $no_buktiPengembalian,
                        'KODEBARANG' => $this->input->post('kodebarang')[$i],
                        'NAMABARANG' => $this->input->post('namabarang')[$i],
                        'SATUAN' => $this->input->post('satuan')[$i],
                        'QTY' => $this->input->post('qty')[$i],
                        'QTYKEMBALI' => $this->input->post('qty_now')[$i],
                        'KETERANGAN' => $this->input->post('ket')[$i]
                    );
                    $this->farikamobil->insert('PENGEMBALIANMOBILDETAIL', $data_perlengkapanKembali);
                }
                $lokasi = $this->input->post('lokasi');
                $qty_selisih = 0;
                $harga_barang = 0;
                $total_harga = 0;
                $grand_total = 0;
                $status_jurnal = 0;
                //SAVE DETAIL KASBON MOBIL
                for($i=0; $i < $countBarangMobil; $i++){
                    $qty_selisih = $this->input->post('qty')[$i] - $this->input->post('qty_now')[$i];
                    $kode = (string)$this->input->post('kodebarang')[$i];
                    $q = "SELECT FIRST 1 PD.HARGASATUAN AS HARGA FROM PENERIMAANBARANGDTL PD, PENERIMAANBARANG PM WHERE PM.LOKASIPINDAH ='$lokasi' AND PD.NOPENERIMAAN = PM.NOPENERIMAAN  AND PD.KODEBARANG = '$kode' ORDER BY PM.TANGGAL DESC";
                    $q = $this->farikamobil->query($q)->result();
                    foreach ($q as $row) {
                        $harga_barang = $row->HARGA;
                    }
                    $total_harga = $harga_barang*$qty_selisih;
                    if($qty_selisih > 0){
                        $grand_total += $total_harga;
                        $status_jurnal +=1;
                        $data_kas = array(
                            'NOBUKTI' => $no_buktiPengembalian,
                            'NIKSUPIR' => $nikSupirSebelum,
                            'NAMASUPIR' => $namaSupirSebelum,
                            'KODEBARANG' => $this->input->post('kodebarang')[$i],
                            'NAMABARANG' => $this->input->post('namabarang')[$i],
                            'SATUAN' => $this->input->post('satuan')[$i],
                            'QTY' => $qty_selisih,
                            'HARGASATUAN' => $harga_barang,
                            'TOTALHARGA' => $total_harga
                        );
                        $this->farikamobil->insert('DETAILKASBONMOBIL', $data_kas);
                        
                        
                        //$q = "SELECT KODEJURNAL FROM MASTERJURNAL WHERE KODEJURNAL = '$no_buktiPengembalian'";
                           
                    }
                }
                if($status_jurnal > 0){
                    $q = $this->farika->get_where('DETAILKASBON', ['NOBUKTI' => $no_buktiPengembalian]);
                    if($q->num_rows() == 0){
                        //SAVE DETAIL KASBON
                        $data_kasbon = array(
                            'NOBUKTI' => $no_buktiPengembalian,
                            'NIK' => $nikSupirSebelum,
                            'NAMA' => $namaSupirSebelum,
                            'KET' => 'Kasbon Pengembalian Mobil',
                            'JUMLAH' => $grand_total
                        );
                        // $result_kasbon = $this->farika->insert('DETAILKASBON', $data_kasbon);
                    }
                    $q = $this->farika->get_where('MASTERJURNAL', ['KODEJURNAL' => $no_buktiPengembalian]);
                    if($q->num_rows() == 0){
                        //SAVE MASTER JURNAL
                        $data_jurnal = array(
                            'KODEJURNAL' => $no_buktiPengembalian,
                            'TANGGALJURNAL' => $tgl_serah,
                            'STATUS' => 'P',
                            'JENIS' => 'KASBON',
                            'KOREKSI' => 'N',
                            'RATE' => '1',
                            'MATAUANG' => 'IDR',
                            'OPERATOR' => $this->session->userdata('nama'),
                            'TANGGALOPERATOR' => 'NOW',
                            'SALDOTOTAL' => $grand_total,
                            'NILAI' => $grand_total,
                            'STATUSTAX'=>'N'
                        );
                        // $result_jurnal = $this->farika->insert('MASTERJURNAL', $data_jurnal);
                    }
                    $kode_akun = '';
                    if($jenis_form === 'SERAH'){
                        $kode_akun = '10101';
                    }else{
                        $kode_akun = '10105';
                    }
                    //$q = "SELECT NOMORBUKTI FROM BUKUKASBON WHERE NOBUKTI = '$no_buktiPengembalian'";
                    $q = $this->farika->get_where('BUKUKASBON', ['NOBUKTI' => $no_buktiPengembalian]);
                    if($q->num_rows() == 0){
                        //SAVE BUKU KASBON
                        $data_buku = array(
                            'NOBUKTI' => $no_buktiPengembalian,
                            'TANGGAL' => $tgl_serah,
                            'KODEAKUN' => $kode_akun,
                            'JUMLAH' => $grand_total,
                            'OPERATORKU' => $this->session->userdata('nama'),
                            'MATAUANG' => 'IDR',
                            'RATE'=>'1',
                            'STATUSTAX'=>'N',
                            'LOKASI' => 'KTR',
                            'TGLINPUT' => 'NOW'
                        );
                        // $result_buku = $this->farika->insert('BUKUKASBON', $data_buku);
                    }
                    $q = $this->farika->get_where('TRANSAKSIJURNAL', ['KODEJURNAL' => $no_buktiPengembalian]);
                    //$q = "SELECT KODEJURNAL FROM TRANSAKSIJURNAL WHERE KODEJURNAL = '$no_buktiPengembalian'";
                    if($q->num_rows() == 0){
                        //SAVE TRANSAKSI JURNAL
                        $data_TJ1 = array(
                            'KODEJURNAL' => $no_buktiPengembalian,
                            'KODEPERKIRAAN' => '10101',
                            'NAMAPERKIRAAN' => 'Kas Kantor',
                            'CREDIT' => $grand_total,
                            'KETERANGAN' => 'Kasbon Karyawan Serah Terima Unit',
                            'MATAUANG' => 'IDR',
                            'RATE' => '1',
                            'NILAI' => $grand_total,
                            'NIK' => $nikSupirSebelum,
                            'LOKASI' => 'KTR'
                        );
                        // $this->farika->insert('TRANSAKSIJURNAL', $data_TJ1);
                        //SAVE TRANSAKSI JURNAL 2
                        $data_TJ2 = array(
                            'KODEJURNAL' => $no_buktiPengembalian,
                            'KODEPERKIRAAN' => '10501',
                            'NAMAPERKIRAAN' => 'Piutang Karyawan',
                            'DEBIT' => $grand_total,
                            'KETERANGAN' => 'Kasbon Karyawan Serah Terima Unit',
                            'MATAUANG' => 'IDR',
                            'RATE' => '1',
                            'NILAI' => $grand_total,
                            'NIK' => $nikSupirSebelum,
                            'LOKASI' => 'KTR'
                        );
                        // $this->farika->insert('TRANSAKSIJURNAL', $data_TJ2);
                    }
                }
                
                if($result_update && $result_kembali){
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
            
        }else{
            echo 'No direct script access allowed';
        }
    }
    public function ubah_penyerahan()
    {
        if($this->input->is_ajax_request())
        {   
            // $tgl_input = date('Y-m-d H:i:s');
            $no_buktiSerah = $this->input->post('no_bukti');
            $no_buktiPengembalian = $this->input->post('no_bukti2');
            $no_buktiRef = $this->input->post('no_buktiRef');
            $noPolisi = $this->input->post('noPolisi');
            $lokasi = $this->input->post('lokasi');
            $bukti = $this->input->post('bukti');
            $tgl_serah = date('Y-m-d', strtotime($this->input->post('tgl_serah')));
            $nikSupirSebelum = $this->input->post('nikSupir1');
            $namaSupirSebelum = $this->input->post('namaSupir1');
            $nikSupirNow = $this->input->post('nikSupir2');
            $namaSupirNow = $this->input->post('namaSupir2');
            $jenis_form = $this->input->post('jenis');
            $countBarangMobil = count($this->input->post('namabarang'));
            $countBarangSerial = count($this->input->post('barang_serial'));
            $stnk =  $this->input->post('cbx_stnk') == true ? "ADA" : "TIDAK ADA";
            $kir =  $this->input->post('cbx_kir') == true ? "ADA" : "TIDAK ADA";
            $gate =  $this->input->post('cbx_gate') == true ? "ADA" : "TIDAK ADA";
            $kebersihan_gentong =  $this->input->post('bersih');
            $keterangan = $this->input->post('keterangan');
            $kebersihan_m3 = $this->input->post('kebersihan_m3');
            $kode_barang ='';
            if($jenis_form === "SERAH"){
                //CEK DATA MASTER, SURAT, SERIAL, PERLENGKAPAN AND THEN DELETE(PENGEMBALIAN)
                $q = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $no_buktiPengembalian]);
                if($q->num_rows() > 0){
                    $checkSerialPengembalian = $this->farikamobil->get_where('SERIALBANPENGEMBALIANMOBIL', ['REFERENSI' => $no_buktiPengembalian])->num_rows();
                    $checkPerlengkapan = $this->farikamobil->get_where('PENGEMBALIANMOBILDETAIL', ['NOBUKTI' => $no_buktiPengembalian])->num_rows();

                    if($checkSerialPengembalian > 0){
                        $this->farikamobil->delete('SERIALBANPENGEMBALIANMOBIL', ['REFERENSI' => $no_buktiPengembalian]);
                    }
                    if($checkPerlengkapan > 0){
                        $this->farikamobil->delete('PENGEMBALIANMOBILDETAIL', ['NOBUKTI' => $no_buktiPengembalian]);
                    }
                    $this->farikamobil->delete('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $no_buktiPengembalian]);
                }
                //CEK DATA MASTER, SURAT, SERIAL, PERLENGKAPAN AND THEN DELETE(PERLENGKAPAN)
                $q = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $no_buktiSerah]);
                if($q->num_rows() > 0){
                    $checkSerialPengembalian = $this->farikamobil->get_where('SERIALBANPERLENGKAPANMOBIL', ['REFERENSI' => $no_buktiSerah])->num_rows();
                    $checkPerlengkapan = $this->farikamobil->get_where('PERLENGKAPANMOBIL', ['NOBUKTI' => $no_buktiSerah])->num_rows();
                    $checkSurat = $this->farikamobil->get_where('KELENGKAPANSURATMOBIL', ['NOBUKTI' => $no_buktiSerah])->num_rows();

                    if($checkSerialPengembalian > 0){
                        $this->farikamobil->delete('SERIALBANPERLENGKAPANMOBIL', ['REFERENSI' => $no_buktiSerah]);
                    }
                    if($checkPerlengkapan > 0){
                        $this->farikamobil->delete('PERLENGKAPANMOBIL', ['NOBUKTI' => $no_buktiSerah]);
                    }
                    if($checkSurat > 0){
                        $this->farikamobil->delete('KELENGKAPANSURATMOBIL', ['NOBUKTI' => $no_buktiSerah]);
                    }
                    $this->farikamobil->delete('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $no_buktiSerah]);
                }
                //CEK DATA JURNAL AND THEN DELETE(PERLENGKAPAN)
                $checkDetailKasbonM = $this->farikamobil->get_where('DETAILKASBONMOBIL', ['NOBUKTI' => $no_buktiPengembalian])->num_rows();
                $checkDetailKasbon = $this->farika->get_where('DETAILKASBON', ['NOBUKTI' => $no_buktiPengembalian])->num_rows();
                $checkMasterJurnal = $this->farika->get_where('MASTERJURNAL', ['KODEJURNAL' => $no_buktiPengembalian])->num_rows();
                $checkBukuKasbon = $this->farika->get_where('BUKUKASBON', ['NOBUKTI' => $no_buktiPengembalian])->num_rows();
                $checkTJ = $this->farika->get_where('TRANSAKSIJURNAL', ['KODEJURNAL' => $no_buktiPengembalian])->num_rows();

                if($checkDetailKasbonM > 0){
                    $this->farikamobil->delete('DETAILKASBONMOBIL', ['NOBUKTI' => $no_buktiPengembalian]);
                }
                if($checkDetailKasbon > 0){
                    $this->farika->delete('DETAILKASBON', ['NOBUKTI' => $no_buktiPengembalian]);
                }
                if($checkMasterJurnal > 0){
                    $this->farika->delete('MASTERJURNAL', ['KODEJURNAL' => $no_buktiPengembalian]);
                }
                if($checkBukuKasbon > 0){
                    $this->farika->delete('BUKUKASBON', ['NOBUKTI' => $no_buktiPengembalian]);
                }
                if($checkTJ > 0){
                    $this->farika->delete('TRANSAKSIJURNAL', ['KODEJURNAL' => $no_buktiPengembalian]);
                }
                
                //SAVE DATA PENYERAHAN
                $data_serah = array(
                    'TANGGAL' => $tgl_serah,
                    'NOBUKTI' => $no_buktiSerah,
                    'NIKSUPIR' => $nikSupirNow,
                    'NAMASUPIR' => $namaSupirNow,
                    'OPERAT' => $this->session->userdata('nama'),
                    'NOPOLISI' => $noPolisi,
                    'NIKSUPIRSEBELUM' => $nikSupirSebelum,
                    'NAMASUPIRSEBELUM' => $namaSupirSebelum,
                    'JENIS' => "",
                    'LOKASI' => $lokasi,
                    'FOTOBUKTI' => $bukti,
                    'SERAHTERIMA' => 'BELUM',
                    'KET' => $keterangan
                );
                $result_serah = $this->farikamobil->insert('MASTERPERLENGKAPANMOBIL', $data_serah);
                //SAVE DATA SURAT
                $data_surat = array(
                    'NOBUKTI' => $no_buktiSerah,
                    'NOPOLISI' => $noPolisi,
                    'NIKSUPIR' => $nikSupirNow,
                    'STNK' => $stnk,
                    'BUKUKIR' => $kir,
                    'KARTUGATEPASS' => $gate,
                    'KEBERSIHANGENTONG' => $kebersihan_gentong,
                    'KEBRESIHANGENTONGM3' => $kebersihan_m3
                );
                $result_surat = $this->farikamobil->insert('KELENGKAPANSURATMOBIL', $data_surat);
                 //UPDATE DATA PENYERAHAN SEBELUMNYA
                $data = array(
                    'SERAHTERIMA' => 'SUDAH',
                    'NOPENYERAHAN' => $no_buktiSerah
                );
                $result_update = $this->farikamobil->update('MASTERPERLENGKAPANMOBIL', $data, ['NOBUKTI' => $no_buktiRef]);
                //SAVE DATA PERLENGKAPAN MOBIL
                for($i=0; $i < $countBarangMobil; $i++){
                    $data_perlengkapan = array(
                        'NOBUKTI' => $no_buktiSerah,
                        'KODEBARANG' => $this->input->post('kodebarang')[$i],
                        'NAMABARANG' => $this->input->post('namabarang')[$i],
                        'SATUAN' => $this->input->post('satuan')[$i],
                        'QTY' => $this->input->post('qty_now')[$i],
                        'KETERANGAN' => $this->input->post('ket')[$i]
                    );
                    $this->farikamobil->insert('PERLENGKAPANMOBIL', $data_perlengkapan);
                }
                //SAVE SERIAL
                for($i=0; $i < $countBarangSerial; $i++){
                    $data_serial = array(
                        'REFERENSI' => $no_buktiSerah,
                        'TANGGAL' => $this->input->post('tgl_serial')[$i],
                        'NOBUKTI' => $this->input->post('bukti_serial')[$i],
                        'KODEBARANG' => $this->input->post('kode_serial')[$i],
                        'NAMABARANG' => $this->input->post('barang_serial')[$i],
                        'SERIAL' => $this->input->post('serial')[$i],
                        'STATUS' => $this->input->post('status_serial')[$i],
                        'KONDISI' => $this->input->post('kondisi_serial')[$i],
                        'KETERANGAN' => $this->input->post('ket_serial')[$i],
                        'NOPOLISI' => $noPolisi,
                        'JENIS' => $this->input->post('kondisi_serial')[$i],
                        'LOKASI' => $lokasi
                    );
                    $data_serialKembali = array(
                        'REFERENSI' => $no_buktiPengembalian,
                        'NOBUKTI' => $this->input->post('bukti_serial')[$i],
                        'KODEBARANG' => $this->input->post('kode_serial')[$i],
                        'NAMABARANG' => $this->input->post('barang_serial')[$i],
                        'SERIAL' => $this->input->post('serial')[$i],
                        'KONDISI' => $this->input->post('kondisi_serial')[$i],
                        'KETERANGAN' => $this->input->post('ket_serial')[$i],
                        'NOPOLISI' => $noPolisi,
                        'LOKASI' => $lokasi
                    );
                    $this->farikamobil->insert('SERIALBANPERLENGKAPANMOBIL', $data_serial);
                    $this->farikamobil->insert('SERIALBANPENGEMBALIANMOBIL', $data_serialKembali);
                }
                //SAVE MASTER PENGEMBALIAN
                $data_kembali = array(
                    'TANGGAL' => $tgl_serah,
                    'NOBUKTISERAH' => $no_buktiRef,
                    'NOBUKTI' => $no_buktiPengembalian,
                    'NIKSUPIR' => $nikSupirSebelum,
                    'NAMASUPIR' => $namaSupirSebelum,
                    'OPERAT' => $this->session->userdata('nama'),
                    'NOPOLISI' => $noPolisi,
                    'LOKASI' => $lokasi,
                    'FOTOBUKTI' => $bukti,
                    'STNK' => $stnk,
                    'BUKUKIR' => $kir,
                    'KARTUGATEPASS' => $gate,
                    'KEBERSIHANGENTONG' => $kebersihan_gentong,
                    'KEBERSIHANGENTONGM3' => $kebersihan_m3,
                    'KETERANGAN' => $keterangan
                );
                $result_kembali = $this->farikamobil->insert('MASTERPENGEMBALIANMOBIL', $data_kembali);
                //SAVE PENGEMBALIAN DETAIL
                for($i=0; $i < $countBarangMobil; $i++){
                    $data_perlengkapanKembali = array(
                        'NOBUKTI' => $no_buktiPengembalian,
                        'KODEBARANG' => $this->input->post('kodebarang')[$i],
                        'NAMABARANG' => $this->input->post('namabarang')[$i],
                        'SATUAN' => $this->input->post('satuan')[$i],
                        'QTY' => $this->input->post('qty')[$i],
                        'QTYKEMBALI' => $this->input->post('qty_now')[$i],
                        'KETERANGAN' => $this->input->post('ket')[$i]
                    );
                    $this->farikamobil->insert('PENGEMBALIANMOBILDETAIL', $data_perlengkapanKembali);
                }
                $lokasi = $this->input->post('lokasi');
                $qty_selisih = 0;
                $harga_barang = 0;
                $total_harga = 0;
                $grand_total = 0;
                $status_jurnal = 0;
                //SAVE DETAIL KASBON MOBIL
                for($i=0; $i < $countBarangMobil; $i++){
                    $qty_selisih = $this->input->post('qty')[$i] - $this->input->post('qty_now')[$i];
                    $kode = (string)$this->input->post('kodebarang')[$i];
                    $q = "SELECT FIRST 1 PD.HARGASATUAN AS HARGA FROM PENERIMAANBARANGDTL PD, PENERIMAANBARANG PM WHERE PM.LOKASIPINDAH ='$lokasi' AND PD.NOPENERIMAAN = PM.NOPENERIMAAN  AND PD.KODEBARANG = '$kode' ORDER BY PM.TANGGAL DESC";
                    $q = $this->farikamobil->query($q)->result();
                    foreach ($q as $row) {
                        $harga_barang = $row->HARGA;
                    }
                    $total_harga = $harga_barang*$qty_selisih;
                    if($qty_selisih > 0){
                        $grand_total += $total_harga;
                        $status_jurnal +=1;
                        $data_kas = array(
                            'NOBUKTI' => $no_buktiPengembalian,
                            'NIKSUPIR' => $nikSupirSebelum,
                            'NAMASUPIR' => $namaSupirSebelum,
                            'KODEBARANG' => $this->input->post('kodebarang')[$i],
                            'NAMABARANG' => $this->input->post('namabarang')[$i],
                            'SATUAN' => $this->input->post('satuan')[$i],
                            'QTY' => $qty_selisih,
                            'HARGASATUAN' => $harga_barang,
                            'TOTALHARGA' => $total_harga
                        );
                        $this->farikamobil->insert('DETAILKASBONMOBIL', $data_kas);
                           
                    }
                }
                if($status_jurnal > 0){
                    $q = $this->farika->get_where('DETAILKASBON', ['NOBUKTI' => $no_buktiPengembalian]);
                    if($q->num_rows() == 0){
                        //SAVE DETAIL KASBON
                        $data_kasbon = array(
                            'NOBUKTI' => $no_buktiPengembalian,
                            'NIK' => $nikSupirSebelum,
                            'NAMA' => $namaSupirSebelum,
                            'KET' => 'Kasbon Pengembalian Mobil',
                            'JUMLAH' => $grand_total
                        );
                        // $result_kasbon = $this->farika->insert('DETAILKASBON', $data_kasbon);
                    }
                    $q = $this->farika->get_where('MASTERJURNAL', ['KODEJURNAL' => $no_buktiPengembalian]);
                    if($q->num_rows() == 0){
                        //SAVE MASTER JURNAL
                        $data_jurnal = array(
                            'KODEJURNAL' => $no_buktiPengembalian,
                            'TANGGALJURNAL' => $tgl_serah,
                            'STATUS' => 'P',
                            'JENIS' => 'KASBON',
                            'KOREKSI' => 'N',
                            'RATE' => '1',
                            'MATAUANG' => 'IDR',
                            'OPERATOR' => $this->session->userdata('nama'),
                            'TANGGALOPERATOR' => 'NOW',
                            'SALDOTOTAL' => $grand_total,
                            'NILAI' => $grand_total
                        );
                        // $result_jurnal = $this->farika->insert('MASTERJURNAL', $data_jurnal);
                    }
                    $kode_akun = '';
                    if($jenis_form === 'SERAH'){
                        $kode_akun = '10101';
                    }else{
                        $kode_akun = '10105';
                    }
                    //$q = "SELECT NOMORBUKTI FROM BUKUKASBON WHERE NOBUKTI = '$no_buktiPengembalian'";
                    $q = $this->farika->get_where('BUKUKASBON', ['NOBUKTI' => $no_buktiPengembalian]);
                    if($q->num_rows() == 0){
                        //SAVE BUKU KASBON
                        $data_buku = array(
                            'NOBUKTI' => $no_buktiPengembalian,
                            'TANGGAL' => $tgl_serah,
                            'KODEAKUN' => $kode_akun,
                            'JUMLAH' => $grand_total,
                            'OPERATORKU' => $this->session->userdata('nama'),
                            'MATAUANG' => 'IDR',
                            'LOKASI' => 'KTR',
                            'TGLINPUT' => 'NOW'
                        );
                        // $result_buku = $this->farika->insert('BUKUKASBON', $data_buku);
                    }
                    $q = $this->farika->get_where('TRANSAKSIJURNAL', ['KODEJURNAL' => $no_buktiPengembalian]);
                    //$q = "SELECT KODEJURNAL FROM TRANSAKSIJURNAL WHERE KODEJURNAL = '$no_buktiPengembalian'";
                    if($q->num_rows() == 0){
                        //SAVE TRANSAKSI JURNAL
                        $data_TJ1 = array(
                            'KODEJURNAL' => $no_buktiPengembalian,
                            'KODEPERKIRAAN' => '10101',
                            'NAMAPERKIRAAN' => 'KAS KANTOR',
                            'CREDIT' => $grand_total,
                            'KETERANGAN' => 'Kasbon Karyawan Serah Terima Unit',
                            'MATAUANG' => 'IDR',
                            'RATE' => '1',
                            'NILAI' => $grand_total,
                            'NIK' => $nikSupirSebelum,
                            'LOKASI' => 'KTR'
                        );
                        // $this->farika->insert('TRANSAKSIJURNAL', $data_TJ1);
                        //SAVE TRANSAKSI JURNAL 2
                        $data_TJ2 = array(
                            'KODEJURNAL' => $no_buktiPengembalian,
                            'KODEPERKIRAAN' => '10105',
                            'NAMAPERKIRAAN' => 'KAS KANTOR',
                            'DEBIT' => $grand_total,
                            'KETERANGAN' => 'Kasbon Karyawan Serah Terima Unit',
                            'MATAUANG' => 'IDR',
                            'RATE' => '1',
                            'NILAI' => $grand_total,
                            'NIK' => $nikSupirSebelum,
                            'LOKASI' => 'KTR'
                        );
                        // $this->farika->insert('TRANSAKSIJURNAL', $data_TJ2);
                    }
                }
                
                if($result_serah && $result_surat && $result_kembali){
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
            }else if($jenis_form === "KEMBALI"){
                //CEK DATA MASTER, SURAT, SERIAL, PERLENGKAPAN AND THEN DELETE(PENGEMBALIAN)
                $q = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $no_buktiPengembalian]);
                if($q->num_rows() > 0){
                    $checkSerialPengembalian = $this->farikamobil->get_where('SERIALBANPENGEMBALIANMOBIL', ['REFERENSI' => $no_buktiPengembalian])->num_rows();
                    $checkPerlengkapan = $this->farikamobil->get_where('PENGEMBALIANMOBILDETAIL', ['NOBUKTI' => $no_buktiPengembalian])->num_rows();

                    if($checkSerialPengembalian > 0){
                        $this->farikamobil->delete('SERIALBANPENGEMBALIANMOBIL', ['REFERENSI' => $no_buktiPengembalian]);
                    }
                    if($checkPerlengkapan > 0){
                        $this->farikamobil->delete('PENGEMBALIANMOBILDETAIL', ['NOBUKTI' => $no_buktiPengembalian]);
                    }
                    $this->farikamobil->delete('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $no_buktiPengembalian]);
                }
                //CEK DATA JURNAL AND THEN DELETE(PERLENGKAPAN)
                $checkDetailKasbonM = $this->farikamobil->get_where('DETAILKASBONMOBIL', ['NOBUKTI' => $no_buktiPengembalian])->num_rows();
                $checkDetailKasbon = $this->farika->get_where('DETAILKASBON', ['NOBUKTI' => $no_buktiPengembalian])->num_rows();
                $checkMasterJurnal = $this->farika->get_where('MASTERJURNAL', ['KODEJURNAL' => $no_buktiPengembalian])->num_rows();
                $checkBukuKasbon = $this->farika->get_where('BUKUKASBON', ['NOBUKTI' => $no_buktiPengembalian])->num_rows();
                $checkTJ = $this->farika->get_where('TRANSAKSIJURNAL', ['KODEJURNAL' => $no_buktiPengembalian])->num_rows();

                if($checkDetailKasbonM > 0){
                    $this->farikamobil->delete('DETAILKASBONMOBIL', ['NOBUKTI' => $no_buktiPengembalian]);
                }
                if($checkDetailKasbon > 0){
                    $this->farika->delete('DETAILKASBON', ['NOBUKTI' => $no_buktiPengembalian]);
                }
                if($checkMasterJurnal > 0){
                    $this->farika->delete('MASTERJURNAL', ['KODEJURNAL' => $no_buktiPengembalian]);
                }
                if($checkBukuKasbon > 0){
                    $this->farika->delete('BUKUKASBON', ['NOBUKTI' => $no_buktiPengembalian]);
                }
                if($checkTJ > 0){
                    $this->farika->delete('TRANSAKSIJURNAL', ['KODEJURNAL' => $no_buktiPengembalian]);
                }

                $data = array(
                    'SERAHTERIMA' => 'SUDAH',
                );
                $result_update = $this->farikamobil->update('MASTERPERLENGKAPANMOBIL', $data, ['NOBUKTI' => $no_buktiRef]);
                //SAVE SERIAL
                for($i=0; $i < $countBarangSerial; $i++){
                    $data_serialKembali = array(
                        'REFERENSI' => $no_buktiPengembalian,
                        'NOBUKTI' => $this->input->post('bukti_serial')[$i],
                        'KODEBARANG' => $this->input->post('kode_serial')[$i],
                        'NAMABARANG' => $this->input->post('barang_serial')[$i],
                        'SERIAL' => $this->input->post('serial')[$i],
                        'KONDISI' => $this->input->post('kondisi_serial')[$i],
                        'KETERANGAN' => $this->input->post('ket_serial')[$i],
                        'NOPOLISI' => $noPolisi,
                        'LOKASI' => $lokasi
                    );
                    $this->farikamobil->insert('SERIALBANPENGEMBALIANMOBIL', $data_serialKembali);
                }
                //SAVE MASTER PENGEMBALIAN
                $data_kembali = array(
                    'TANGGAL' => $tgl_serah,
                    'TANGGALSERAH' => $tgl_serah,
                    'NOBUKTISERAH' => $no_buktiRef,
                    'NOBUKTI' => $no_buktiPengembalian,
                    'NIKSUPIR' => $nikSupirSebelum,
                    'NAMASUPIR' => $namaSupirSebelum,
                    'OPERAT' => $this->session->userdata('nama'),
                    'NOPOLISI' => $noPolisi,
                    'LOKASI' => $lokasi,
                    'FOTOBUKTI' => $bukti,
                    'STNK' => $stnk,
                    'BUKUKIR' => $kir,
                    'KARTUGATEPASS' => $gate,
                    'KEBERSIHANGENTONG' => $kebersihan_gentong,
                    'KEBERSIHANGENTONGM3' => $kebersihan_m3,
                    'KETERANGAN'=>$keterangan
                );
                $result_kembali = $this->farikamobil->insert('MASTERPENGEMBALIANMOBIL', $data_kembali);
                //SAVE PENGEMBALIAN DETAIL
                for($i=0; $i < $countBarangMobil; $i++){
                    $data_perlengkapanKembali = array(
                        'NOBUKTI' => $no_buktiPengembalian,
                        'KODEBARANG' => $this->input->post('kodebarang')[$i],
                        'NAMABARANG' => $this->input->post('namabarang')[$i],
                        'SATUAN' => $this->input->post('satuan')[$i],
                        'QTY' => $this->input->post('qty')[$i],
                        'QTYKEMBALI' => $this->input->post('qty_now')[$i],
                        'KETERANGAN' => $this->input->post('ket')[$i]
                    );
                    $this->farikamobil->insert('PENGEMBALIANMOBILDETAIL', $data_perlengkapanKembali);
                }
                $lokasi = $this->input->post('lokasi');
                $qty_selisih = 0;
                $harga_barang = 0;
                $total_harga = 0;
                $grand_total = 0;
                $status_jurnal = 0;
                //SAVE DETAIL KASBON MOBIL
                for($i=0; $i < $countBarangMobil; $i++){
                    $qty_selisih = $this->input->post('qty')[$i] - $this->input->post('qty_now')[$i];
                    $kode = (string)$this->input->post('kodebarang')[$i];
                    $q = "SELECT FIRST 1 PD.HARGASATUAN AS HARGA FROM PENERIMAANBARANGDTL PD, PENERIMAANBARANG PM WHERE PM.LOKASIPINDAH ='$lokasi' AND PD.NOPENERIMAAN = PM.NOPENERIMAAN  AND PD.KODEBARANG = '$kode' ORDER BY PM.TANGGAL DESC";
                    $q = $this->farikamobil->query($q)->result();
                    foreach ($q as $row) {
                        $harga_barang = $row->HARGA;
                    }
                    $total_harga = $harga_barang*$qty_selisih;
                    if($qty_selisih > 0){
                        $grand_total += $total_harga;
                        $status_jurnal +=1;
                        $data_kas = array(
                            'NOBUKTI' => $no_buktiPengembalian,
                            'NIKSUPIR' => $nikSupirSebelum,
                            'NAMASUPIR' => $namaSupirSebelum,
                            'KODEBARANG' => $this->input->post('kodebarang')[$i],
                            'NAMABARANG' => $this->input->post('namabarang')[$i],
                            'SATUAN' => $this->input->post('satuan')[$i],
                            'QTY' => $qty_selisih,
                            'HARGASATUAN' => $harga_barang,
                            'TOTALHARGA' => $total_harga
                        );
                        $this->farikamobil->insert('DETAILKASBONMOBIL', $data_kas);
                        
                        
                        //$q = "SELECT KODEJURNAL FROM MASTERJURNAL WHERE KODEJURNAL = '$no_buktiPengembalian'";
                           
                    }
                }
                if($status_jurnal > 0){
                    $q = $this->farika->get_where('DETAILKASBON', ['NOBUKTI' => $no_buktiPengembalian]);
                    if($q->num_rows() == 0){
                        //SAVE DETAIL KASBON
                        $data_kasbon = array(
                            'NOBUKTI' => $no_buktiPengembalian,
                            'NIK' => $nikSupirSebelum,
                            'NAMA' => $namaSupirSebelum,
                            'KET' => 'Kasbon Pengembalian Mobil',
                            'JUMLAH' => $grand_total
                        );
                        $result_kasbon = $this->farika->insert('DETAILKASBON', $data_kasbon);
                    }
                    $q = $this->farika->get_where('MASTERJURNAL', ['KODEJURNAL' => $no_buktiPengembalian]);
                    if($q->num_rows() == 0){
                        //SAVE MASTER JURNAL
                        $data_jurnal = array(
                            'KODEJURNAL' => $no_buktiPengembalian,
                            'TANGGALJURNAL' => $tgl_serah,
                            'STATUS' => 'P',
                            'JENIS' => 'KASBON',
                            'KOREKSI' => 'N',
                            'RATE' => '1',
                            'MATAUANG' => 'IDR',
                            'OPERATOR' => $this->session->userdata('nama'),
                            'TANGGALOPERATOR' => 'NOW',
                            'SALDOTOTAL' => $grand_total,
                            'NILAI' => $grand_total,
                            'STATUSTAX'=>'N'
                        );
                        // $result_jurnal = $this->farika->insert('MASTERJURNAL', $data_jurnal);
                    }
                    $kode_akun = '';
                    if($jenis_form === 'SERAH'){
                        $kode_akun = '10101';
                    }else{
                        $kode_akun = '10105';
                    }
                    //$q = "SELECT NOMORBUKTI FROM BUKUKASBON WHERE NOBUKTI = '$no_buktiPengembalian'";
                    $q = $this->farika->get_where('BUKUKASBON', ['NOBUKTI' => $no_buktiPengembalian]);
                    if($q->num_rows() == 0){
                        //SAVE BUKU KASBON
                        $data_buku = array(
                            'NOBUKTI' => $no_buktiPengembalian,
                            'TANGGAL' => $tgl_serah,
                            'KODEAKUN' => $kode_akun,
                            'JUMLAH' => $grand_total,
                            'OPERATORKU' => $this->session->userdata('nama'),
                            'MATAUANG' => 'IDR',
                            'RATE'=>'1',
                            'STATUSTAX'=>'N',
                            'LOKASI' => 'KTR',
                            'TGLINPUT' => 'NOW'
                        );
                        // $result_buku = $this->farika->insert('BUKUKASBON', $data_buku);
                    }
                    $q = $this->farika->get_where('TRANSAKSIJURNAL', ['KODEJURNAL' => $no_buktiPengembalian]);
                    //$q = "SELECT KODEJURNAL FROM TRANSAKSIJURNAL WHERE KODEJURNAL = '$no_buktiPengembalian'";
                    if($q->num_rows() == 0){
                        //SAVE TRANSAKSI JURNAL
                        $data_TJ1 = array(
                            'KODEJURNAL' => $no_buktiPengembalian,
                            'KODEPERKIRAAN' => '10101',
                            'NAMAPERKIRAAN' => 'Kas Kantor',
                            'CREDIT' => $grand_total,
                            'KETERANGAN' => 'Kasbon Karyawan Serah Terima Unit',
                            'MATAUANG' => 'IDR',
                            'RATE' => '1',
                            'NILAI' => $grand_total,
                            'NIK' => $nikSupirSebelum,
                            'LOKASI' => 'KTR'
                        );
                        // $this->farika->insert('TRANSAKSIJURNAL', $data_TJ1);
                        //SAVE TRANSAKSI JURNAL 2
                        $data_TJ2 = array(
                            'KODEJURNAL' => $no_buktiPengembalian,
                            'KODEPERKIRAAN' => '10501',
                            'NAMAPERKIRAAN' => 'Piutang Karyawan',
                            'DEBIT' => $grand_total,
                            'KETERANGAN' => 'Kasbon Karyawan Serah Terima Unit',
                            'MATAUANG' => 'IDR',
                            'RATE' => '1',
                            'NILAI' => $grand_total,
                            'NIK' => $nikSupirSebelum,
                            'LOKASI' => 'KTR'
                        );
                        // $this->farika->insert('TRANSAKSIJURNAL', $data_TJ2);
                    }
                }
                
                if($result_update && $result_kembali){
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
            
        }else{
            echo 'No direct script access allowed';
        }
    }
    public function penyerahan_previews($param)
    {
        if(!$param){
            redirect('penyerahan');
        }else{
            $id = str_replace('-','/',$param);
            $q1 = "SELECT NOBUKTISERAH FROM MASTERPENGEMBALIANMOBIL WHERE NOBUKTI = '$id'";
            $q1 = $this->farikamobil->query($q1)->result();
            $id_2 = '';
            foreach ($q1 as $row1) {
                $id_2 = $row1->NOBUKTISERAH;
            }
            $q2 = "SELECT NOPENYERAHAN FROM MASTERPERLENGKAPANMOBIL WHERE NOBUKTI = '$id_2'";
            $q2 = $this->farikamobil->query($q2)->result();
            $id_3 = '';
            foreach ($q2 as $row2) {
                $id_3 = $row2->NOPENYERAHAN;
            }
            $q = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $id]);
            // $countDetail = $this->model->getCountDetail($id);

            if ($q->num_rows() > 0) {

                $data['page'] = 'PREVIEW PENYERAHAN';
                $data['form'] = 'SERAH TERIMA';
                $data['id'] = $id;
                $data['serial'] = $this->farikamobil->get_where('SERIALBANPENGEMBALIANMOBIL', ['REFERENSI' => $id])->result();
                $data['perlengkapan'] = $this->farikamobil->get_where('PENGEMBALIANMOBILDETAIL', ['NOBUKTI' => $id])->result();
                $data['ref2'] = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $id_3])->row();
                $data['master'] = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $id])->row();
                $data['ref'] = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $id_2])->row();
                // $data['surat'] = $this->farikamobil->get_where('KELENGKAPANSURATMOBIL', ['NOBUKTI' => $id])->row();

                $this->load->view('template/top');
                // $this->load->view('template/head');
                // $this->load->view('template/nav', $data);
                $this->load->view('serah_terima/preview_serah', $data);
                $this->load->view('template/foot');

            }
        }
    }
    public function pengembalian_previews($param)
    {
        if(!$param){
            redirect('penyerahan');
        }else{
            $id = str_replace('-','/',$param);
            $q1 = "SELECT NOBUKTISERAH FROM MASTERPENGEMBALIANMOBIL WHERE NOBUKTI = '$id'";
            $q1 = $this->farikamobil->query($q1)->result();
            $id_2 = '';
            foreach ($q1 as $row1) {
                $id_2 = $row1->NOBUKTISERAH;
            }
            $q2 = "SELECT NOPENYERAHAN FROM MASTERPERLENGKAPANMOBIL WHERE NOBUKTI = '$id_2'";
            $q2 = $this->farikamobil->query($q2)->result();
            $id_3 = '';
            foreach ($q2 as $row2) {
                $id_3 = $row2->NOPENYERAHAN;
            }
            $q = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $id]);
            // $countDetail = $this->model->getCountDetail($id);

            if ($q->num_rows() > 0) {

                $data['page'] = 'PREVIEW PENYERAHAN';
                $data['form'] = 'PENGEMBALIAN MOBIL';
                $data['id'] = $id;
                $data['serial'] = $this->farikamobil->get_where('SERIALBANPENGEMBALIANMOBIL', ['REFERENSI' => $id])->result();
                $data['perlengkapan'] = $this->farikamobil->get_where('PENGEMBALIANMOBILDETAIL', ['NOBUKTI' => $id])->result();
                $data['ref2'] = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $id_3])->row();
                $data['master'] = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $id])->row();
                if($id == '0005/III/FRP/PMB/2024'){
                    $data['ref'] = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $id])->row();
                }else{
                    $data['ref'] = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $id_2])->row();
                }
                // $data['surat'] = $this->farikamobil->get_where('KELENGKAPANSURATMOBIL', ['NOBUKTI' => $id])->row();

                $this->load->view('template/top');
                // $this->load->view('template/head');
                // $this->load->view('template/nav', $data);
                $this->load->view('serah_terima/preview_kembali', $data);
                $this->load->view('template/foot');

            }
        }
    }
    public function update_ttd_penyerahan()
    {
        if($this->input->is_ajax_request())
        {

            $noBukti = $this->input->post('noBukti');
            $dataId = $this->input->post('dataId');
            $dataSign = $this->input->post('dataSign');

            if($dataId == "PEMBUAT"){

                $check = $this->farikamobil->select('TTD_PEMBUAT')->where(['NOBUKTI' => $noBukti])->get('MASTERPENGEMBALIANMOBIL')->row();

                if($check->TTD_PEMBUAT == NULL){

                    if($this->farikamobil->update('MASTERPENGEMBALIANMOBIL', ['TTD_PEMBUAT' => $dataSign], ['NOBUKTI' => $noBukti])){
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
                    
                    if($this->farikamobil->update('MASTERPENGEMBALIANMOBIL', ['TTD_PEMBUAT' => $dataSign], ['NOBUKTI' => $noBukti])){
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

                
            }else if($dataId == "PENERIMA"){
                
                $check = $this->farikamobil->select('TTD_PENERIMA')->where(['NOBUKTI' => $noBukti])->get('MASTERPENGEMBALIANMOBIL')->row();

                if($check->TTD_PENERIMA == NULL){

                    if($this->farikamobil->update('MASTERPENGEMBALIANMOBIL', ['TTD_PENERIMA' => $dataSign], ['NOBUKTI' => $noBukti])){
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
                    
                    if($this->farikamobil->update('MASTERPENGEMBALIANMOBIL', ['TTD_PENERIMA' => $dataSign], ['NOBUKTI' => $noBukti])){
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

            }else if($dataId == "PENYERAH"){
                
                $check = $this->farikamobil->select('TTD_PENYERAH')->where(['NOBUKTI' => $noBukti])->get('MASTERPENGEMBALIANMOBIL')->row();

                if($check->TTD_PENYERAH == NULL){

                    if($this->farikamobil->update('MASTERPENGEMBALIANMOBIL', ['TTD_PENYERAH' => $dataSign], ['NOBUKTI' => $noBukti])){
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
                    
                    if($this->farikamobil->update('MASTERPENGEMBALIANMOBIL', ['TTD_PENYERAH' => $dataSign], ['NOBUKTI' => $noBukti])){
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
    public function get_penyerahan_by_id()
    {
        if($this->input->is_ajax_request())
        {

            $nomorBukti = $this->input->get('nomorBukti');
            $nomorMobil = $this->input->get('nomorMobil');
            $q = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $nomorBukti]);

            if($q->num_rows() > 0){
                $data['perlengkapan'] = $this->farikamobil->get_where('PENGEMBALIANMOBILDETAIL', ['NOBUKTI' => $nomorBukti])->result();
                $q_serial = "SELECT SB.*, (SELECT FIRST 1 KK.NAMA FROM KATEGORIKENDARAAN KK, MASTERKENDARAAN MK WHERE MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = SB.NOPOLISI) AS JENIS FROM SERIALBAN SB, SERIALBANSORT SS WHERE SB.SERIAL = SS.SERIAL AND SB.IDTRANS = SS.IDTRANS AND (UPPER(SB.SERIAL) LIKE '%%' OR UPPER(SB.NOBUKTI) LIKE '%%') AND (UPPER(NAMABARANG) LIKE '%%') AND SB.NOPOLISI = '$nomorMobil' AND STATUS ='DIPAKAI' ORDER BY SB.SERIAL";
                $data['serial'] = $this->farika->query($q_serial)->result();
                $data['master'] = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $nomorBukti])->row();

                $q = "SELECT NOBUKTISERAH FROM MASTERPENGEMBALIANMOBIL WHERE NOBUKTI = '$nomorBukti'";
                $q = $this->farikamobil->query($q)->result();
                $nomorPerlengkapan = '';
                foreach ($q as $row) {
                    $nomorPerlengkapan = $row->NOBUKTISERAH;
                }

                $q = "SELECT NOPENYERAHAN FROM MASTERPERLENGKAPANMOBIL WHERE NOBUKTI = '$nomorPerlengkapan'";
                $q = $this->farikamobil->query($q)->result();
                $nomorPenyerahan = '';
                foreach ($q as $row) {
                    $nomorPenyerahan = $row->NOPENYERAHAN;
                }

                $data['master_perlengkapan'] = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $nomorPerlengkapan])->row();
                $data['master_perlengkapan_new'] = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $nomorPenyerahan])->row();
                $q = "SELECT NOPENYERAHAN FROM MASTERPERLENGKAPANMOBIL WHERE NOBUKTI = '$nomorPerlengkapan'";
                $data['jenis'] = $this->farikamobil->query($q)->row();
            }
            echo json_encode($data);

        }else{
            echo 'No direct script access allowed';
        }
    }
    public function get_pengembalian_by_id()
    {
        if($this->input->is_ajax_request())
        {

            $nomorBukti = $this->input->get('nomorBukti');
            $nomorMobil = $this->input->get('nomorMobil');
            $q = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $nomorBukti]);

            if($q->num_rows() > 0){
                $data['perlengkapan'] = $this->farikamobil->get_where('PENGEMBALIANMOBILDETAIL', ['NOBUKTI' => $nomorBukti])->result();
                $q_serial = "SELECT SB.*, (SELECT FIRST 1 KK.NAMA FROM KATEGORIKENDARAAN KK, MASTERKENDARAAN MK WHERE MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = SB.NOPOLISI) AS JENIS FROM SERIALBAN SB, SERIALBANSORT SS WHERE SB.SERIAL = SS.SERIAL AND SB.IDTRANS = SS.IDTRANS AND (UPPER(SB.SERIAL) LIKE '%%' OR UPPER(SB.NOBUKTI) LIKE '%%') AND (UPPER(NAMABARANG) LIKE '%%') AND SB.NOPOLISI = '$nomorMobil' AND STATUS ='DIPAKAI' ORDER BY SB.SERIAL";
                $data['serial'] = $this->farika->query($q_serial)->result();
                $data['master'] = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $nomorBukti])->row();

                $q = "SELECT NOBUKTISERAH FROM MASTERPENGEMBALIANMOBIL WHERE NOBUKTI = '$nomorBukti'";
                $q = $this->farikamobil->query($q)->result();
                $nomorPerlengkapan = '';
                foreach ($q as $row) {
                    $nomorPerlengkapan = $row->NOBUKTISERAH;
                }

                $q = "SELECT NOPENYERAHAN FROM MASTERPERLENGKAPANMOBIL WHERE NOBUKTI = '$nomorPerlengkapan'";
                $q = $this->farikamobil->query($q)->result();
                $nomorPenyerahan = '';
                foreach ($q as $row) {
                    $nomorPenyerahan = $row->NOPENYERAHAN;
                }

                $data['master_perlengkapan'] = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $nomorPerlengkapan])->row();
                $data['master_perlengkapan_new'] = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $nomorPenyerahan])->row();
                $q = "SELECT NOPENYERAHAN FROM MASTERPERLENGKAPANMOBIL WHERE NOBUKTI = '$nomorPerlengkapan'";
                $data['jenis'] = $this->farikamobil->query($q)->row();
            }
            echo json_encode($data);

        }else{
            echo 'No direct script access allowed';
        }
    }
    public function print_kasbon_penyerahan($param)
    {
        if(!$param){
            redirect('SerahTerima');
        }else{
            $id = str_replace('-','/',$param);
            // $q1 = "SELECT NOBUKTISERAH FROM MASTERPENGEMBALIANMOBIL WHERE NOBUKTI = '$id'";
            // $q1 = $this->farikamobil->query($q1)->result();
            // $id_2 = '';
            // foreach ($q1 as $row1) {
            //     $id_2 = $row1->NOBUKTISERAH;
            // }
            // $q2 = "SELECT NOPENYERAHAN FROM MASTERPERLENGKAPANMOBIL WHERE NOBUKTI = '$id_2'";
            // $q2 = $this->farikamobil->query($q2)->result();
            // $id_3 = '';
            // foreach ($q2 as $row2) {
            //     $id_3 = $row2->NOPENYERAHAN;
            // }
            $q = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $id]);
            // $countDetail = $this->model->getCountDetail($id);

            if ($q->num_rows() > 0) {

                $data['page'] = 'PREVIEW PENYERAHAN';
                $data['form'] = 'SERAH TERIMA';
                $data['id'] = $id;
                $data['kasbon'] = $this->farikamobil->get_where('DETAILKASBONMOBIL', ['NOBUKTI' => $id])->result();
                $data['master'] = $this->farikamobil->get_where('MASTERPENGEMBALIANMOBIL', ['NOBUKTI' => $id])->row();
                $q = "SELECT SUM(TOTALHARGA) AS TOTAL FROM DETAILKASBONMOBIL WHERE NOBUKTI = '$id'";
                $data['total'] = $this->farikamobil->query($q)->row();
                

                $this->load->view('template/top');
                $this->load->view('serah_terima/print_kasbon_penyerahan', $data);
                $this->load->view('template/foot');

            }
        }
    }
}