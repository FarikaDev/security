<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penyerahan extends CI_Controller {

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

		$data['page'] = 'Data Penyerahan Mobil';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('penyerahan/index');
		$this->load->view('template/foot');
	}

	public function get_all_record()
	{
		if($this->input->is_ajax_request())
		{
			$output = "";
			$txCari = strtoupper($this->input->get('txSearch'));
            $stats = strtoupper($this->input->get('stats'));
			// $data = $this->model->fetchBarangKembali($txCari);
			$q = "SELECT FIRST 30 * FROM MASTERPERLENGKAPANMOBIL WHERE SERAHTERIMA = '$stats' AND (NOBUKTI LIKE '%$txCari%' OR NOPOLISI LIKE '%$txCari%' OR NIKSUPIR LIKE '%$txCari%') ORDER BY TANGGAL DESC";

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
						<th class="text-center" style="width:50px;">NIK SUPIR</th>
						<th class="text-center" style="width:50px;">NAMA SUPIR</th>
						<th class="text-center" style="width:50px;">STATUS SERAH TERIMA</th>
						<th class="text-center" style="width:50px;">EDIT</th>
						<th class="text-center" style="width:50px;">TTD DAN PRINT</th>
					</tr>
				</thead>
				<tbody>
				';
				
				$no = 1;
				foreach($query->result() as $row){
					
					$pill = '';
                    $btnEdit = '';
                    $q1 = "SELECT NOBUKTI FROM MASTERPERLENGKAPANMOBIL WHERE NOPENYERAHAN = '$row->NOBUKTI'";
                    $q1 = $this->farikamobil->query($q1)->result();
                    $nope = '';
                    foreach ($q1 as $row1) {
                        $nope = $row1->NOBUKTI;
                    }
					
					//STATUS SECURITY
					if($row->SERAHTERIMA == "BELUM"){
                        if($nope<>""){
                            $pill = '<span class="badge bg-danger rounded-pill">BELUM</span>';
                            $btnEdit = '<button class="btn btn-sm btn-primary waves-effect waves-light btnEdit" disabled><i class="bx bx-edit-alt font-size-16 align-middle"></i></button>';
                        }else{
                            $pill = '<span class="badge bg-danger rounded-pill">BELUM</span>';
                            $btnEdit = '<button class="btn btn-sm btn-primary waves-effect waves-light btnEdit"><i class="bx bx-edit-alt font-size-16 align-middle"></i></button>';
                        }

					}else if($row->SERAHTERIMA== "SUDAH"){
						$pill = '<span class="badge bg-success rounded-pill">SUDAH</span>';
                        $btnEdit = '<button class="btn btn-sm btn-primary waves-effect waves-light btnEdit" disabled><i class="bx bx-edit-alt font-size-16 align-middle"></i></button>';
					}
					$output .= 
					'
					<tr class="fw-bold text-muted">
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $no . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">'. $row->NOBUKTI .'</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->TANGGAL) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOPOLISI . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NIKSUPIR . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMASUPIR . '</p></td>
						<td class="text-center">' . $pill . '</td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">'. $btnEdit .'</p></td>
                        <td class="text-center"><a href="' . base_url('penyerahan/penyerahan_previews/') . str_replace('/','-',$row->NOBUKTI) . '" class="btn btn-primary btn-sm"><i class="bx bx-pen font-size-16 align-middle"></i></a></td>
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

	public function gen_kode_penyerahan()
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

            if($tipeCari == "MOBIL"){
                // $q = "SELECT FIRST 20 KODEBARANG, NAMABARANG FROM MASTERBARANG WHERE (UPPER(KODEBARANG) LIKE '%$txCari%' OR UPPER(NAMABARANG) LIKE '%$txCari%') ORDER BY KODEBARANG ASC";
                $q = "SELECT FIRST 50 NOMOBIL, MEREK FROM KENDARAAN WHERE (UPPER(KODEKENDARAAN) LIKE '%$txCari%' OR NOMOBIL LIKE '%$txCari%')ORDER BY NOMOBIL ASC";
                $query = $this->farika->query($q);

                if($query->num_rows() > 0){

                    $output .= '
                        <thead class="table-light">
                            <tr>
                                <th>NOMOR POLISI</th>
                                <th>MEREK MOBIL</th>
                            </tr>
                        </thead>
                        <tbody>
                    ';

                    foreach($query->result() as $row){
                        $output .= '
                            <tr onselectstart="return false;" style="cursor: pointer;" class="rowCari" data-search="MOBIL" data-title="'. $row->NOMOBIL .'" data-value="' . $row->NOMOBIL. '">
                                <td>' . $row->NOMOBIL. '</td>
                                <td>' . $row->MEREK . '</td>
                            </tr>
                        ';
                    }

                }

            }else if($tipeCari == "SUPIR"){
                $q = "SELECT FIRST 50 NIK, NAMA FROM MASTERKARYAWAN WHERE (UPPER(NIK) LIKE '%$txCari%' OR UPPER(NAMA) LIKE '%$txCari%') ORDER BY NIK";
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
            $nomorMobil = $this->input->get('title');
            $query_mobil = "SELECT COUNT(MP.SERAHTERIMA) AS JML_BELUM FROM MASTERPERLENGKAPANMOBIL MP, KENDARAAN K WHERE MP.SERAHTERIMA = 'BELUM' AND K.NOMOBIL = MP.NOPOLISI AND K.NOMOBIL = '$nomorMobil'";
            $qm = $this->farikamobil->query($query_mobil);
            $datadetail = array();
            $row_qm = $qm->row();
            if($row_qm->JML_BELUM > 0){
                $output1 = array (
                    'status' => false,
                    'stats' => "1",
                    'message' => 'MOBIL MASIH DALAM STATUS BELUM PENYERAHAN'
                );
                $data['output'] = $output1;
            }else{
                $q = "SELECT SB.*, (SELECT FIRST 1 KK.NAMA FROM KATEGORIKENDARAAN KK, MASTERKENDARAAN MK WHERE MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = SB.NOPOLISI) AS JENIS FROM SERIALBAN SB, SERIALBANSORT SS WHERE SB.SERIAL = SS.SERIAL AND SB.IDTRANS = SS.IDTRANS AND (UPPER(SB.SERIAL) LIKE '%%' OR UPPER(SB.NOBUKTI) LIKE '%%') AND (UPPER(NAMABARANG) LIKE '%%') AND SB.NOPOLISI = '$nomorMobil' AND STATUS ='DIPAKAI' ORDER BY SB.SERIAL";
                        // $q1 = "SELECT MK.NAMALOKASI FROM MASTERLOKASI MK WHERE (UPPER(MK.KODELOKASI) LIKE '%$lokasiBp%'";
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
            $no_bukti = $this->gen_kode_penyerahan2();
            $tgl_serah = date('Y-m-d', strtotime($this->input->post('tgl_serah')));
            $noPolisi = $this->input->post('noPolisi');
            $lokasi = $this->input->post('lokasi');
            $bukti = $this->input->post('bukti');
            $nikSupir = $this->input->post('nikSupir');
            $namaSupir = $this->input->post('namaSupir');
            $countBarangMobil = count($this->input->post('namabarang'));
            $countBarangSerial = count($this->input->post('barang_serial'));
            $stnk =  $this->input->post('cbx_stnk') == true ? "ADA" : "TIDAK ADA";
            $kir =  $this->input->post('cbx_kir') == true ? "ADA" : "TIDAK ADA";
            $gate =  $this->input->post('cbx_gate') == true ? "ADA" : "TIDAK ADA";
            $kebersihan_gentong =  $this->input->post('bersih');
            $keterangan = $this->input->post('keterangan');
            $kebersihan_m3 = $this->input->post('kebersihan_m3');


            //SAVE DATA PENYERAHAN
            $data_serah = array(
                'TANGGAL' => $tgl_serah,
                'NOBUKTI' => $no_bukti,
                'NIKSUPIR' => $nikSupir,
                'NAMASUPIR' => $namaSupir,
                'OPERAT' => $this->session->userdata('nama'),
                'NOPOLISI' => $noPolisi,
                'JENIS' => "",
                'LOKASI' => $lokasi,
                'FOTOBUKTI' => $bukti,
                'SERAHTERIMA' => 'BELUM',
                'KET' => $keterangan
            );
            $result = $this->farikamobil->insert('MASTERPERLENGKAPANMOBIL', $data_serah);
           
            //SAVE DATA SURAT
            $data_surat = array(
                'NOBUKTI' => $no_bukti,
                'NOPOLISI' => $noPolisi,
                'NIKSUPIR' => $nikSupir,
                'STNK' => $stnk,
                'BUKUKIR' => $kir,
                'KARTUGATEPASS' => $gate,
                'KEBERSIHANGENTONG' => $kebersihan_gentong,
                'KEBRESIHANGENTONGM3' => $kebersihan_m3
            );
            $result2 = $this->farikamobil->insert('KELENGKAPANSURATMOBIL', $data_surat);
            //SAVE DATA PERLENGKAPAN MOBIL
            for($i=0; $i < $countBarangMobil; $i++){
                $data_perlengkapan = array(
                    'NOBUKTI' => $no_bukti,
                    'KODEBARANG' => $this->input->post('kodebarang')[$i],
                    'NAMABARANG' => $this->input->post('namabarang')[$i],
                    'SATUAN' => $this->input->post('satuan')[$i],
                    'QTY' => $this->input->post('qty')[$i],
                    'KETERANGAN' => $this->input->post('ket')[$i]
                );
                $this->farikamobil->insert('PERLENGKAPANMOBIL', $data_perlengkapan);
            }
            //SAVE SERIAL
            for($i=0; $i < $countBarangSerial; $i++){
                $data_serial = array(
                    'REFERENSI' => $no_bukti,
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
                $this->farikamobil->insert('SERIALBANPERLENGKAPANMOBIL', $data_serial);
            }
            if($result && $result2){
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

    public function get_penyerahan_by_id()
    {
        if($this->input->is_ajax_request())
        {

            $nomorBukti = $this->input->get('nomorBukti');
            $q = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $nomorBukti]);

            if($q->num_rows() > 0){

                $detailPerlengkapan = $this->farikamobil->get_where('PERLENGKAPANMOBIL', ['NOBUKTI' => $nomorBukti])->result();
                $detailSurat = $this->farikamobil->get_where('KELENGKAPANSURATMOBIL', ['NOBUKTI' => $nomorBukti])->result();
                $detailSerial = $this->farikamobil->get_where('SERIALBANPERLENGKAPANMOBIL', ['REFERENSI' => $nomorBukti])->result();
                //DATA PERLENGKAPAN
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
                //DATA SERIAL
                $data_serial = array();
                foreach($detailSerial as $row){
                    $data_serial[] = array(
                        'REFERENSI' => $row->REFERENSI,
                        'TANGGAL' => $row->TANGGAL,
                        'NOBUKTI' => $row->NOBUKTI,
                        'KODEBARANG' => $row->KODEBARANG,
                        'NAMABARANG' => $row->NAMABARANG,
                        'SERIAL' => $row->SERIAL,
                        'STATUS' => $row->STATUS,
                        'KONDISI' => $row->KONDISI,
                        'KETERANGAN' => $row->KETERANGAN,
                        'NOPOLISI' => $row->NOPOLISI,
                        'JENIS' => $row->JENIS
                    );
                }
                //DATA KELENGKAPAN SURAT
                foreach($detailSurat as $row){
                    $data_surat = array(
                        'NOBUKTI' => $row->NOBUKTI,
                        'NOPOLISI' => $row->NOPOLISI,
                        'NIKSUPIR' => $row->NIKSUPIR,
                        'STNK' => $row->STNK,
                        'BUKUKIR' => $row->BUKUKIR,
                        'KARTUGATEPASS' => $row->KARTUGATEPASS,
                        'KEBERSIHANGENTONG' => $row->KEBERSIHANGENTONG,
                        'KEBERSIHANGENTONGM3' => $row->KEBRESIHANGENTONGM3
                    );
                }
                //DATA MASTERPERLENGKAPANMOBIL
                foreach($q->result() as $row) {
                    $data_master = array(
                        'TANGGAL' => date('d-m-Y', strtotime($row->TANGGAL)),
                        'NOBUKTI' => $row->NOBUKTI,
                        'NIKSUPIR' => $row->NIKSUPIR,
                        'NAMASUPIR' => $row->NAMASUPIR,
                        'NOPOLISI' => $row->NOPOLISI,
                        'LOKASI' => $row->LOKASI,
                        'FOTOBUKTI' => $row->FOTOBUKTI,
                        'KETERANGAN' => $row->KET
                    );
                }
                $dataMaster['master'] = $data_master;
                $dataMaster['surat'] = $data_surat;
                $dataMaster['serial'] = $data_serial;
                $dataMaster['perlengkapan'] = $data_perlengkapan;
            }
            echo json_encode($dataMaster);

        }else{
            echo 'No direct script access allowed';
        }
    }

    public function ubah_penyerahan()
    {
        if($this->input->is_ajax_request())
        {
            // $tgl_input = date('Y-m-d H:i:s');
            $no_bukti = $this->gen_kode_penyerahan2();
            $tgl_serah = date('Y-m-d', strtotime($this->input->post('tgl_serah')));
            $noPolisi = $this->input->post('noPolisi');
            $nikSupir = $this->input->post('nikSupir');
            $namaSupir = $this->input->post('namaSupir');
            $lokasi = $this->input->post('lokasi');
            $bukti = $this->input->post('bukti');
            $countBarangMobil = count($this->input->post('namabarang'));
            $countBarangSerial = count($this->input->post('barang_serial'));
            $stnk =  $this->input->post('cbx_stnk') == true ? "ADA" : "TIDAK ADA";
            $kir =  $this->input->post('cbx_kir') == true ? "ADA" : "TIDAK ADA";
            $gate =  $this->input->post('cbx_gate') == true ? "ADA" : "TIDAK ADA";
            $kebersihan_gentong =  $this->input->post('cbx_bersih') == true ? "BERSIH" : "KOTOR";
            $keterangan = $this->input->post('keterangan');
            $kebersihan_m3 = $this->input->post('kebersihan_m3');

            //CEK DATA MASTER, SURAT, SERIAL, PERLENGKAPAN AND THEN DELETE
            $q = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $no_bukti]);
            if($q->num_rows() > 0){
                $checkSerial = $this->farikamobil->get_where('SERIALBANPERLENGKAPANMOBIL', ['REFERENSI' => $no_bukti])->num_rows();
                $checkSurat = $this->farikamobil->get_where('KELENGKAPANSURATMOBIL', ['NOBUKTI' => $no_bukti])->num_rows();
                $checkPerlengkapan = $this->farikamobil->get_where('PERLENGKAPANMOBIL', ['NOBUKTI' => $no_bukti])->num_rows();

                if($checkSerial > 0){
                    $this->farikamobil->delete('SERIALBANPERLENGKAPANMOBIL', ['REFERENSI' => $no_bukti]);
                }
                if($checkSurat > 0){
                    $this->farikamobil->delete('KELENGKAPANSURATMOBIL', ['NOBUKTI' => $no_bukti]);
                }
                if($checkPerlengkapan > 0){
                    $this->farikamobil->delete('PERLENGKAPANMOBIL', ['NOBUKTI' => $no_bukti]);
                }
            }
            //SAVE DATA PERLENGKAPAN MOBIL
            for($i=0; $i < $countBarangMobil; $i++){
                $data_perlengkapan = array(
                    'NOBUKTI' => $no_bukti,
                    'KODEBARANG' => $this->input->post('kodebarang')[$i],
                    'NAMABARANG' => $this->input->post('namabarang')[$i],
                    'SATUAN' => $this->input->post('satuan')[$i],
                    'QTY' => $this->input->post('qty')[$i],
                    'KETERANGAN' => $this->input->post('ket')[$i]
                );
                $this->farikamobil->insert('PERLENGKAPANMOBIL', $data_perlengkapan);
            }
            //SAVE SERIAL
            for($i=0; $i < $countBarangSerial; $i++){
                $data_serial = array(
                    'REFERENSI' => $no_bukti,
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
                    'LOKASI' => 'BETA'
                );
                $this->farikamobil->insert('SERIALBANPERLENGKAPANMOBIL', $data_serial);
            }
            //SAVE DATA SURAT
            $data_surat = array(
                'NOBUKTI' => $no_bukti,
                'NOPOLISI' => $noPolisi,
                'NIKSUPIR' => $nikSupir,
                'STNK' => $stnk,
                'BUKUKIR' => $kir,
                'KARTUGATEPASS' => $gate,
                'KEBERSIHANGENTONG' => $kebersihan_gentong,
                'KEBRESIHANGENTONGM3' => $kebersihan_m3
            );
            $result2 = $this->farikamobil->insert('KELENGKAPANSURATMOBIL', $data_surat);
            //SAVE DATA PENYERAHAN
            $data_serah = array(
                'TANGGAL' => $tgl_serah,
                'NOBUKTI' => $no_bukti,
                'NIKSUPIR' => $nikSupir,
                'NAMASUPIR' => $namaSupir,
                'OPERAT' => $this->session->userdata('nama'),
                'NOPOLISI' => $noPolisi,
                'JENIS' => "",
                'LOKASI' => $lokasi,
                'FOTOBUKTI' => $bukti,
                'SERAHTERIMA' => 'BELUM',
                'KET' => $keterangan,
            );
            // $result = $this->db->update('master_spjb', $dataMaster, ['kode_spjb' => $kodeSPJB]);
            $result = $this->farikamobil->update('MASTERPERLENGKAPANMOBIL', $data_serah, ['NOBUKTI' => $no_bukti]);
            if($result && $result2){
                $output = array(
                    'status' => true,
                    'message' => 'DATA BERHASIL TERUBAH'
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
    public function penyerahan_previews($param)
    {
        if(!$param){
            redirect('penyerahan');
        }else{
            $id = str_replace('-','/',$param);
            $q = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $id]);
            // $countDetail = $this->model->getCountDetail($id);

            if ($q->num_rows() > 0) {

                $data['page'] = 'PREVIEW PENYERAHAN';
                $data['id'] = $id;
                $detailPerlengkapan = $this->farikamobil->get_where('PERLENGKAPANMOBIL', ['NOBUKTI' => $id])->result();
                $detailSurat = $this->farikamobil->get_where('KELENGKAPANSURATMOBIL', ['NOBUKTI' => $id])->result();
                $detailSerial = $this->farikamobil->get_where('SERIALBANPERLENGKAPANMOBIL', ['REFERENSI' => $id])->result();
                //DATA PERLENGKAPAN
                $data_perlengkapan = array();
                foreach($detailPerlengkapan as $row){
                    $data_perlengkapan[] = array(
                        'NOBUKTI' =>  $row->NOBUKTI,
                        'KODEBARANG' =>  $row->KODEBARANG,
                        'NAMABARANG' => $row->NAMABARANG,
                        'SATUAN' => $row->SATUAN,
                        'QTY' => floatval($row->QTY)
                    );
                }
                //DATA SERIAL
                $data_serial = array();
                foreach($detailSerial as $row){
                    $data_serial[] = array(
                        'REFERENSI' => $row->REFERENSI,
                        'TANGGAL' => $this->_dateFormat($row->TANGGAL),
                        'NOBUKTI' => $row->NOBUKTI,
                        'KODEBARANG' => $row->KODEBARANG,
                        'NAMABARANG' => $row->NAMABARANG,
                        'SERIAL' => $row->SERIAL,
                        'STATUS' => $row->STATUS,
                        'KONDISI' => $row->KONDISI,
                        'KETERANGAN' => $row->KETERANGAN,
                        'NOPOLISI' => $row->NOPOLISI,
                        'JENIS' => $row->JENIS
                    );
                }
                $data['serial'] = $this->farikamobil->get_where('SERIALBANPERLENGKAPANMOBIL', ['REFERENSI' => $id])->result();
                $data['perlengkapan'] = $this->farikamobil->get_where('PERLENGKAPANMOBIL', ['NOBUKTI' => $id])->result();
                $data['master'] = $this->farikamobil->get_where('MASTERPERLENGKAPANMOBIL', ['NOBUKTI' => $id])->row();
                $data['surat'] = $this->farikamobil->get_where('KELENGKAPANSURATMOBIL', ['NOBUKTI' => $id])->row();

                $this->load->view('template/top');
                // $this->load->view('template/head');
                // $this->load->view('template/nav', $data);
                $this->load->view('penyerahan/preview', $data);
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

                $check = $this->farikamobil->select('TTD_PEMBUAT')->where(['NOBUKTI' => $noBukti])->get('MASTERPERLENGKAPANMOBIL')->row();

                if($check->TTD_PEMBUAT == NULL){

                    if($this->farikamobil->update('MASTERPERLENGKAPANMOBIL', ['TTD_PEMBUAT' => $dataSign], ['NOBUKTI' => $noBukti])){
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
                    
                    if($this->farikamobil->update('MASTERPERLENGKAPANMOBIL', ['TTD_PEMBUAT' => $dataSign], ['NOBUKTI' => $noBukti])){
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

                
            }else{
                
                $check = $this->farikamobil->select('TTD_PENERIMA')->where(['NOBUKTI' => $noBukti])->get('MASTERPERLENGKAPANMOBIL')->row();

                if($check->TTD_PENERIMA == NULL){

                    if($this->farikamobil->update('MASTERPERLENGKAPANMOBIL', ['TTD_PENERIMA' => $dataSign], ['NOBUKTI' => $noBukti])){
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
                    
                    if($this->farikamobil->update('MASTERPERLENGKAPANMOBIL', ['TTD_PENERIMA' => $dataSign], ['NOBUKTI' => $noBukti])){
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
    public function get_lokasi()
    {
        if($this->input->is_ajax_request())
        {

            $q = "SELECT NAMALOKASI FROM MSLOKASI ORDER BY NAMALOKASI";
            $query = $this->farikamobil->query($q);
            if($query->num_rows() > 0){
                echo json_encode($query->result());
            }
        }else{
            exit('No direct script access allowed');
        }
    }
}