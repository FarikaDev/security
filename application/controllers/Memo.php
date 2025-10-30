<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Memo extends CI_Controller {

	function __construct()
    {

        parent::__construct();
		if(!$this->session->userdata('nama')){
            redirect('beranda');
        }
        $this->load->model('MemoModel', 'model');
		$this->farika = $this->load->database('farika', TRUE);
		$this->farika2 = $this->load->database('farika-tax', TRUE);

    }

    public function index()
	{

		$data['page'] = 'Data Memo Barang';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('memo/index');
		$this->load->view('template/foot');
	}
	public function mobil()
	{

		$data['page'] = 'Data Memo Mobil';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('memo/mobil');
		$this->load->view('template/foot');
	}

	public function get_all_record()
	{
		if($this->input->is_ajax_request())
		{
			$output = "";
			$txCari = strtoupper($this->input->get('txSearch'));
			$q = "SELECT FIRST 30 TANGGAL, NOMORMEMO, KEPADABAGIAN, NAMATUJUAN, ISIMEMO, STATUSSECURITY, 
 				JAMMASUK, JAMKELUAR, KETERANGAN, NOSPB, 
      			DARIBAGIAN, PERIHAL, '' AS NOPOLISI, '' AS LOKASI, '' AS NIK, '' AS NAMA, '' AS IDTRANS FROM(
				SELECT TANGGAL, NOMORMEMO, KEPADABAGIAN, NAMATUJUAN, ISIMEMO, STATUSSECURITY, 
				JAMMASUK, JAMKELUAR, KETERANGAN, NOSPB, 
      			DARIBAGIAN, PERIHAL, '' AS NOPOLISI, '' AS LOKASI, '' AS NIK, '' AS NAMA, '' AS IDTRANS FROM TBLMEMO WHERE 
      			STATUSPELAKSANAAN ='ACC' AND TANGGAL ='NOW'
 				UNION ALL
				SELECT TANGGAL, NOMORMEMO, KEPADABAGIAN, NAMATUJUAN, ISIMEMO, STATUSSECURITY, 
 				JAMMASUK, JAMKELUAR, KETERANGAN, NOSPB, 
      			DARIBAGIAN, PERIHAL, '' AS NOPOLISI, '' AS LOKASI, '' AS NIK, '' AS NAMA, '' AS IDTRANS FROM TBLMEMO WHERE 
      			STATUSPELAKSANAAN ='ACC' AND STATUSSECURITY = 'PENDING' AND (TANGGAL > '01/01/2023' AND TANGGAL < 'NOW'))
				ORDER BY TANGGAL DESC";
            $query = $this->farika->query($q);
			if($query->num_rows() > 0){
				$output .= 
				'
				<table id="tableMemo" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO.</th>
						<th style="width:50px;">EDIT</th>
						<th style="width:100px;">TANGGAL</th>
						<th style="width:100px;">NO. MEMO</th>
						<th class="text-center" style="width:50px;">KEPALA BAGIAN</th>
						<th class="text-center" style="width:50px;">NAMA TUJUAN</th>
						<th class="text-center" style="width:50px;">JAM PELAKSANAAN</th>
						<th class="text-center" style="min-width:50px;">ISI MEMO</th>
						<th class="text-center" style="width:40px;">STATUS SECURITY</th>
						<th class="text-center" style="width:50px;">KETERANGAN</th>
						<th class="text-center" style="width:50px;">NOSPB</th>
						<th class="text-center" style="width:50px;">DARI BAGIAN</th>
					</tr>
				</thead>
				<tbody>
				';
				
				$no = 1;
				foreach($query->result() as $row){
					$btnEdit = '';
					$btnJK = '';
					$btnJM = '';
					$pill = '';
					if($row->NOMORMEMO <>""){
						$btnEdit = '<button class="btn btn-sm btn-primary waves-effect waves-light btnEditMemo">EDIT</button>';
					}
					//JAM KELUAR
					if($row->JAMKELUAR <>""){
						$btnJK = '<p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->JAMKELUAR) . '</p><p class="text-muted fw-bold mb-0 font-size-12"><i class="bx bxs-time"></i> '. date('H:i', strtotime($row->JAMKELUAR)) .'</p>';
					}else{
						if($row->NOMORMEMO <>""){
							$btnJK = '';
						}else{
							$btnJK = '<p class="text-muted fw-bold mb-0 font-size-12"><button class="btn btn-sm btn-primary waves-effect waves-light btnEditJK">JAM KELUAR</button></p>';
						}
					}
					//JAM MASUK
					if($row->JAMMASUK <>""){
						$btnJM = '<p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->JAMMASUK) . '</p><p class="text-muted fw-bold mb-0 font-size-12"><i class="bx bxs-time"></i> '. date('H:i', strtotime($row->JAMMASUK)) .'</p>';
					}else{
						if($row->NOMORMEMO <>""){
							$btnJM = '';
						}else{
							$btnJM = '<p class="text-muted fw-bold mb-0 font-size-12"><button class="btn btn-sm btn-primary waves-effect waves-light btnEditJM">JAM MASUK</button></p>';
						}
					}
					//STATUS SECURITY
					if($row->STATUSSECURITY == "PENDING"){
						$pill = '<span class="badge bg-warning rounded-pill">PENDING</span>';
					}else if($row->STATUSSECURITY == "DITOLAK"){
						$pill = '<span class="badge bg-danger rounded-pill">DITOLAK</span>';
					}else if($row->STATUSSECURITY == "DILAKSANAKAN"){
						$pill = '<span class="badge bg-success rounded-pill">DILAKSANAKAN</span>';
					}else{
						$pill = '';
					}
					$output .= 
					'
					<tr class="fw-bold text-muted">
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $no . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">'. $btnEdit .'</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->TANGGAL) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOMORMEMO . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->KEPADABAGIAN . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMATUJUAN . '</p></td>
						<td class="text-center">' . $btnJK . '</td>
						<td style="white-space:nowrap"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->ISIMEMO . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-15">' . $pill . '</p></td>
						<td style="display:none;">' . $row->STATUSSECURITY . '</td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->KETERANGAN . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOSPB. '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->DARIBAGIAN . '</p></td>
						<td style="display:none;">' . $row->IDTRANS . '</td>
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
	public function get_all_record_mobil()
	{
		if($this->input->is_ajax_request())
		{
			$output = "";
			$txCari = strtoupper($this->input->get('txSearch'));
			$lokasi = strtoupper($this->input->get('lokasi'));
			$cbx_tgl = strtoupper($this->input->get('cbx_tgl'));
			$dateAwal = date('m/d/Y', strtotime($this->input->get('dateAwal')));
            $dateAkhir = date('m/d/Y', strtotime($this->input->get('dateAkhir')));
			if($cbx_tgl == 0){
				$q = "SELECT DISTINCT TANGGAL, NOMORMEMO, KEPADABAGIAN, NAMATUJUAN, ISIMEMO, STATUSSECURITY, JAMMASUK, JAMKELUAR, KETERANGAN, NOSPB, 
     			DARIBAGIAN, PERIHAL, NOPOLISI, LOKASI, NIK, NAMA, IDTRANS FROM(
				SELECT TANGGALINPUT AS TANGGAL,'' AS NOMORMEMO, '' KEPADABAGIAN, DITUJUKAN AS NAMATUJUAN, PEKERJAAN AS 
     			ISIMEMO, '' AS STATUSSECURITY, JAMMASUKMOBIL AS JAMMASUK, JAMKELUARMOBIL AS JAMKELUAR, '' AS KETERANGAN,
     			'' AS NOSPB, '' DARIBAGIAN, '' AS PERIHAL, NOPOLISI, LOKASI, NIK , NAMA, IDTRANS FROM TBLMEMOMOBIL WHERE 
     			TANGGALREALISASI ='NOW' AND LOKASI LIKE '%PABRIK BARU%'
     			UNION ALL
				SELECT TANGGALINPUT AS TANGGAL,'' AS NOMORMEMO, '' KEPADABAGIAN, DITUJUKAN AS NAMATUJUAN, PEKERJAAN AS 
     			ISIMEMO, '' AS STATUSSECURITY, JAMMASUKMOBIL AS JAMMASUK, JAMKELUARMOBIL AS JAMKELUAR, '' AS KETERANGAN,
     			'' AS NOSPB, '' DARIBAGIAN, '' AS PERIHAL, NOPOLISI, LOKASI, NIK , NAMA, IDTRANS FROM TBLMEMOMOBIL WHERE 
     			TANGGALREALISASI > '08/01/2023' OR (JAMMASUKMOBIL = NULL OR JAMKELUARMOBIL = NULL) AND LOKASI LIKE '%PABRIK BARU%') WHERE LOKASI LIKE '%PABRIK BARU%' AND NOPOLISI LIKE '%$txCari%' ORDER BY TANGGAL DESC";
			}else{
				$q = "SELECT TANGGALINPUT AS TANGGAL,'' AS NOMORMEMO, '' KEPADABAGIAN, DITUJUKAN AS NAMATUJUAN, PEKERJAAN AS 
				ISIMEMO, '' AS STATUSSECURITY, JAMMASUKMOBIL AS JAMMASUK, JAMKELUARMOBIL AS JAMKELUAR, '' AS KETERANGAN,
				'' AS NOSPB, '' DARIBAGIAN, '' AS PERIHAL, NOPOLISI, LOKASI, NIK , NAMA, IDTRANS FROM TBLMEMOMOBIL WHERE 
				TANGGALREALISASI >= '$dateAwal' AND TANGGALREALISASI <= '$dateAkhir' AND LOKASI LIKE '%$lokasi%' AND NOPOLISI LIKE '%$txCari%'";
			}
            // var_dump($q);die;
            $query = $this->farika->query($q);
			if($query->num_rows() > 0){
				$output .= 
				'
				<table id="tableMemo" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO.</th>
						<th style="width:100px;">TANGGAL</th>
						<th class="text-center" style="width:50px;">KEPALA BAGIAN</th>
						<th class="text-center" style="width:50px;">NAMA TUJUAN</th>
						<th class="text-center" style="width:50px;">JAM KELUAR</th>
						<th class="text-center" style="width:50px;">JAM MASUK</th>
						<th class="text-center" style="width:50px;">ISI MEMO</th>
						<th class="text-center" style="width:50px;">NO POLISI</th>
						<th class="text-center" style="width:50px;">LOKASI</th>
						<th class="text-center" style="width:50px;">NIK</th>
						<th class="text-center" style="width:50px;">NAMA</th>
					</tr>
				</thead>
				<tbody>
				';
				
				$no = 1;
				foreach($query->result() as $row){
					$btnEdit = '';
					$btnJK = '';
					$btnJM = '';
					$pill = '';
					if($row->NOMORMEMO <>""){
						$btnEdit = '<button class="btn btn-sm btn-primary waves-effect waves-light btnEditMemo">EDIT</button>';
					}
					//JAM KELUAR
					if($row->JAMKELUAR <>""){
						$btnJK = '<p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->JAMKELUAR) . '</p><p class="text-muted fw-bold mb-0 font-size-12"><i class="bx bxs-time"></i> '. date('H:i', strtotime($row->JAMKELUAR)) .'</p>';
					}else{
						if($row->NOMORMEMO <>""){
							$btnJK = '';
						}else{
							$btnJK = '<p class="text-muted fw-bold mb-0 font-size-12"><button class="btn btn-sm btn-primary waves-effect waves-light btnEditJK">JAM KELUAR</button></p>';
						}
					}
					//JAM MASUK
					if($row->JAMMASUK <>""){
						$btnJM = '<p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->JAMMASUK) . '</p><p class="text-muted fw-bold mb-0 font-size-12"><i class="bx bxs-time"></i> '. date('H:i', strtotime($row->JAMMASUK)) .'</p>';
					}else{
						if($row->NOMORMEMO <>""){
							$btnJM = '';
						}else{
							$btnJM = '<p class="text-muted fw-bold mb-0 font-size-12"><button class="btn btn-sm btn-primary waves-effect waves-light btnEditJM">JAM MASUK</button></p>';
						}
					}
					//STATUS SECURITY
					if($row->STATUSSECURITY == "PENDING"){
						$pill = '<span class="badge bg-warning rounded-pill">PENDING</span>';
					}else if($row->STATUSSECURITY == "DITOLAK"){
						$pill = '<span class="badge bg-danger rounded-pill">DITOLAK</span>';
					}else if($row->STATUSSECURITY == "DILAKSANAKAN"){
						$pill = '<span class="badge bg-success rounded-pill">DILAKSANAKAN</span>';
					}else{
						$pill = '';
					}
					$output .= 
					'
					<tr class="fw-bold text-muted">
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $no . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->TANGGAL) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->KEPADABAGIAN . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMATUJUAN . '</p></td>
						<td class="text-center">' . $btnJK . '</td>
						<td class="text-center">' . $btnJM . '</td>
						<td><p class="text-muted fw-bold mb-0 font-size-12">' . $row->ISIMEMO . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOPOLISI . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->LOKASI . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NIK . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMA . '</p></td>
						<td style="display:none;">' . $row->IDTRANS . '</td>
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
	public function simpan_memo()
	{
		if($this->input->is_ajax_request())
        {
			$nomorMemo = $this->input->post('nomorMemo');
			$jamKeluar = $this->input->post('jamKeluar');
			$ket_memo = $this->input->post('ket_memo');
			$status = $this->input->post('status');
			$noSPB = $this->input->post('noSPB');
			$operator = $this->session->userdata('nama');
			$q = $this->farika->get_where('TBLMEMO', ['NOMORMEMO' => $nomorMemo]);
			// $q2 = $this->farika->get_where('DETAILJADWAL', ['KODEJADWAL' => $kodeJadwal, 'NAMABARANG' => $namaBarang]);


			if($q->num_rows() > 0){

				$data = array(
					'JAMKELUAR' => 'NOW',
					'KETERANGAN' => $ket_memo,
					'STATUSSECURITY' => $status,
					'NOSPB' => $noSPB,
					'NAMASECURITY' => $this->session->userdata('nama')
				);
				$result = $this->farika->update('TBLMEMO', $data, ['NOMORMEMO' => $nomorMemo]);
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
	public function simpan_JK()
	{
		if($this->input->is_ajax_request())
        {
			$idTrans = $this->input->post('idTrans');
			$q = $this->farika->get_where('TBLMEMOMOBIL', ['IDTRANS' => $idTrans]);
			// $q2 = $this->farika->get_where('DETAILJADWAL', ['KODEJADWAL' => $kodeJadwal, 'NAMABARANG' => $namaBarang]);


			if($q->num_rows() > 0){

				$data = array(
					'JAMKELUARMOBIL' => 'NOW'
				);
				$result = $this->farika->update('TBLMEMOMOBIL', $data, ['IDTRANS' => $idTrans]);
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
	public function simpan_JM()
	{
		if($this->input->is_ajax_request())
        {
			$idTrans = $this->input->post('idTrans');
			$q = $this->farika->get_where('TBLMEMOMOBIL', ['IDTRANS' => $idTrans]);
			// $q2 = $this->farika->get_where('DETAILJADWAL', ['KODEJADWAL' => $kodeJadwal, 'NAMABARANG' => $namaBarang]);


			if($q->num_rows() > 0){

				$data = array(
					'JAMMASUKMOBIL' => 'NOW'
				);
				$result = $this->farika->update('TBLMEMOMOBIL', $data, ['IDTRANS' => $idTrans]);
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
	public function get_detail_barang()
    {
        if($this->input->is_ajax_request())
        {
            $nomorMemo = $this->input->get('nomorMemo');
            $q = "SELECT NAMABARANG, QTYKELUAR, FOTO
					FROM TBLDTLMEMO
					WHERE NOMORMEMO = '$nomorMemo'";
            // $q1 = "SELECT MK.NAMALOKASI FROM MASTERLOKASI MK WHERE (UPPER(MK.KODELOKASI) LIKE '%$lokasiBp%'";
            $query = $this->farika->query($q);
                $dataDetail = array();
                foreach($query->result() as $row){
					if($row->FOTO == NULL){
						$str_gbr = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAMgAAADICAYAAACtWK6eAAAAAXNSR0IArs4c6QAABTpJREFUeF7t1bGNw1AMBUG5NHWuUtSJDDi+M+CX7jg2Aw7/Qq/neZ7DjwCBPwVeAvEyCPwvIBCvg8AXAYF4HgQE4g0Q2AR8QTY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc3fBO77Pq7rOgTym5t/RwTO8/wE8gaLcyW5Wwe5UAAAAABJRU5ErkJggg==";
					}else{
						$base_foto = $row->FOTO;
						$str_gbr = "data:image/jpg;base64," . $base_foto;
					}
                    $dataDetail[] = array(
                        'NAMABARANG' => $row->NAMABARANG,
                        'QTYKELUAR' => number_format($row->QTYKELUAR),
						'FOTO' => $str_gbr
                    );
                }
                $data['tes'] = $dataDetail;
            echo json_encode($data);

        }else{
            echo 'No direct script access allowed';
            exit();
        }
    }
}