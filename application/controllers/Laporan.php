<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

	function __construct()
    {

        parent::__construct();
		if(!$this->session->userdata('nama')){
            redirect('beranda');
        }
        if($this->session->userdata('lokasi') == "KUBANG"){
            redirect('beranda');
        }
        $this->load->model('PbModel', 'model');
		$this->farika = $this->load->database('farika', TRUE);
		$this->farika2 = $this->load->database('farika-tax', TRUE);
		$this->farikamobil = $this->load->database('farikamobil', TRUE);

    }

    public function index()
    {
        $data['page'] = 'Laporan';
        redirect('laporan/pengembalian_barang');
    }
    public function keluar()
    {
        $data['page'] = 'Laporan';
        redirect('laporan/barang_keluar');
    }

    public function pengembalian_barang()
    {
        $data['page'] = 'Laporan Pengembalian Barang';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('laporan/pengembalian_barang');
		$this->load->view('template/foot');
    }
    public function barang_keluar()
    {
        $data['page'] = 'Laporan Barang Keluar';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('laporan/barang_keluar');
		$this->load->view('template/foot');
    }
    public function memo()
    {
        $data['page'] = 'Laporan Pengembalian Barang Memo';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('laporan/memo');
		$this->load->view('template/foot');
    }
    public function all_memo()
    {
        $data['page'] = 'Laporan Memo';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('laporan/all_memo');
		$this->load->view('template/foot');
    }
	public function spb()
    {
        $data['page'] = 'Laporan SPB';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('laporan/spb');
		$this->load->view('template/foot');
    }

    public function data_pengembalian_barang()
    {
        if($this->input->is_ajax_request())
        {
            $output = "";
            $txSearch = strtoupper($this->input->get('txSearch'));
            $dateAwal = date('m/d/Y', strtotime($this->input->get('dateAwal')));
            $dateAkhir = date('m/d/Y', strtotime($this->input->get('dateAkhir')));
            $namaBarang = strtoupper($this->input->get('namaBarang'));

			if($namaBarang == "SEMUA"){
				$filterbarang = "";
			}else{
				$filterbarang = "AND UPPER(DJ.NAMABARANG) LIKE '%$namaBarang%'";
			}
			$q = "SELECT DISTINCT DJ.KODEJADWAL, DJ.NOSPB, DJ.NAMABARANG, 
       				(SELECT FIRST 1 DJS.WAKTU 
       				FROM DETAILJADWALSPB DJS 
       				WHERE DJS.KODEJADWAL = DJ.KODEJADWAL 
       				AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG), 
       				(SELECT FIRST 1 DJS.NOPOLISI 
       				FROM DETAILJADWALSPB DJS 
       				WHERE DJS.KODEJADWAL = DJ.KODEJADWAL 
       				AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG), 
       				(SELECT FIRST 1 DJS.OPERATOR 
       				FROM DETAILJADWALSPB DJS 
       				WHERE DJS.KODEJADWAL = DJ.KODEJADWAL 
       				AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG), 
       				(SELECT SUM(DJS.QTY) 
      				FROM DETAILJADWAL DJS 
       				WHERE DJS.KODEJADWAL = DJ.KODEJADWAL AND DJS.NAMABARANG = DJ.NAMABARANG) AS QTYAWAL, 
       				(SELECT SUM(DJS.QTY-DJS.QTYKEMBALI) 
       				FROM DETAILJADWALSPB DJS 
       				WHERE DJS.KODEJADWAL = DJ.KODEJADWAL AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG) AS QTYSISA, 
       				(SELECT SUM(DJS.QTYKEMBALI) 
       				FROM DETAILJADWALSPB DJS 
       				WHERE DJS.KODEJADWAL = DJ.KODEJADWAL AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG) AS QTYKEMBALI 
				FROM DETAILJADWALSPB DJ
				WHERE (SELECT FIRST 1 DJS.WAKTU 
       			FROM DETAILJADWALSPB DJS 
       			WHERE DJS.KODEJADWAL = DJ.KODEJADWAL 
       			AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG) > '$dateAwal'
				AND (SELECT FIRST 1 DJS.WAKTU 
      			FROM DETAILJADWALSPB DJS 
       			WHERE DJS.KODEJADWAL = DJ.KODEJADWAL 
       			AND DJS.NOSPB = DJ.NOSPB AND DJS.NAMABARANG = DJ.NAMABARANG) < '$dateAkhir'
				$filterbarang
				AND UPPER(DJ.KODEJADWAL) LIKE '%$txSearch%'
				ORDER BY DJ.WAKTU DESC";

            // var_dump($q);die;
            $query = $this->farika->query($q);
            if($query->num_rows() > 0){

                $output .= 
				'
				<table id="tableBarangKembali" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO.</th>
						<th style="width:100px;">NO. JADWAL</th>
						<th style="width:100px;">NO. SPB</th>
						<th class="text-center" style="width:50px;">GAMBAR</th>
						<th>NAMA BARANG</th>
						<th class="text-center" style="width:50px;">WAKTU</th>
						<th class="text-center" style="width:50px;">NO. POLISI</th>
						<th class="text-center" style="width:50px;">OPERATOR</th>
						<th class="text-center" style="width:50px;">QTY AWAL</th>
						<th class="text-center" style="width:50px;">QTY SISA</th>
						<th class="text-center" style="width:50px;">QTY KEMBALI</th>
						<th class="text-center" style="width:50px;">STATUS</th>
						<th class="text-center" style="width:50px;">DETAIL</th>
					</tr>
				</thead>
				<tbody>
				';

                $no = 1;
				foreach($query->result() as $row){
					$pill = '';
					if($row->QTYSISA > 0){
						$pill = '<span class="badge bg-warning rounded-pill">PENDING</span>';
					}else{
						$pill = '<span class="badge bg-success rounded-pill">SELESAI</span>';
					}
					$output .= 
					'
					<tr class="fw-bold text-muted">
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $no . '</p></td>
						<td><p class="text-muted fw-bold mb-0 font-size-12">' . $row->KODEJADWAL . '</p></td>
						<td><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOSPB . '</p></td>
						<td  class="text-center"><img src="' . base_url('assets/images/barang/') . str_replace(" ", "", $row->NAMABARANG) . '.jpg" class="avatar-md rounded-circle"></td>
						<td><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMABARANG . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->WAKTU) . '</p><p class="text-muted fw-bold mb-0 font-size-12"><i class="bx bxs-time"></i> '. date('H:i', strtotime($row->WAKTU)) .'</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOPOLISI . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->OPERATOR . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . floatval($row->QTYAWAL) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . floatval($row->QTYSISA) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . floatval($row->QTYKEMBALI) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-14">' . $pill . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-14"><button class="btn btn-sm btn-primary waves-effect waves-light btnViewDetail">DETAIL</button></p></td>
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

    public function get_detail_pengembalian()
    {
        if($this->input->is_ajax_request())
        {
            $nomorJadwal = $this->input->get('nomorJadwal');
            $namaBarang = $this->input->get('namaBarang');
            $q = "SELECT DJ.WAKTU, DJ.NOPOLISI, DJ.OPERATOR, DJ.QTYKEMBALI
					FROM DETAILJADWALSPB DJ
					WHERE UPPER(DJ.KODEJADWAL) LIKE '%$nomorJadwal%'
					AND UPPER(DJ.NAMABARANG) LIKE '%$namaBarang%'
					AND DJ.QTY < 1
					ORDER BY DJ.WAKTU;";
            // $q1 = "SELECT MK.NAMALOKASI FROM MASTERLOKASI MK WHERE (UPPER(MK.KODELOKASI) LIKE '%$lokasiBp%'";
            $query = $this->farika->query($q);
                $dataDetail = array();
                foreach($query->result() as $row){
                    $dataDetail[] = array(
                        'TANGGAL' => $this->_dateFormat($row->WAKTU),
                        'JAM' => date('H:i', strtotime($row->WAKTU)),
                        'NOPOLISI' => $row->NOPOLISI,
                        'OPERATOR' => $row->OPERATOR,
                        'QTY' => number_format($row->QTYKEMBALI)
                    );
                }
                $data['tes'] = $dataDetail;
            echo json_encode($data);

        }else{
            echo 'No direct script access allowed';
            exit();
        }
    }
    public function data_pengembalian_memo()
    {
        if($this->input->is_ajax_request())
        {
            $output = "";
			$txSearch = strtoupper($this->input->get('txSearch'));
            $dateAwal = date('m/d/Y', strtotime($this->input->get('dateAwal')));
            $dateAkhir = date('m/d/Y', strtotime($this->input->get('dateAkhir')));
            $q = "SELECT TDM.ID_DTLMEMO, TDM.TANGGAL, TDM.NOMORMEMO, TDM.NAMABARANG, TDM.QTYKELUAR, (TDM.QTYKELUAR - TDM.QTYKEMBALI) AS QTYSISA, TDM.QTYKEMBALI, TDM.FOTO
				FROM TBLDTLMEMO TDM, TBLMEMO TM
				WHERE TM.NOMORMEMO = TDM.NOMORMEMO
				AND TDM.TANGGAL BETWEEN '$dateAwal' AND '$dateAkhir'
				AND TDM.NOMORMEMO LIKE '%$txSearch%'
				AND TM.STATUS_KEMBALI = 1";
			// $data = $this->model->fetchLaporanBarangMemo($txCari);
			$query = $this->farika->query($q);
            if($query->num_rows() > 0){
				$output .= 
				'
				<table id="tableBarangKembali" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO.</th>
						<th style="width:100px;">TANGGAL</th>
						<th style="width:100px;">NOMOR MEMO</th>
						<th>NAMA BARANG</th>
						<th class="text-center">GAMBAR</th>
						<th class="text-center" style="width:50px;">QTY AWAL</th>
						<th class="text-center" style="width:50px;">QTY SISA</th>
						<th class="text-center" style="width:50px;">QTY KEMBALI</th>
						<th class="text-center" style="width:50px;">STATUS</th>
						<th class="text-center" style="width:50px;">OPSI</th>
					</tr>
				</thead>
				<tbody>
				';
				
				$no = 1;
				foreach($query->result() as $row){
					if($row->FOTO == NULL){
						$str_gbr = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAMgAAADICAYAAACtWK6eAAAAAXNSR0IArs4c6QAABTpJREFUeF7t1bGNw1AMBUG5NHWuUtSJDDi+M+CX7jg2Aw7/Qq/neZ7DjwCBPwVeAvEyCPwvIBCvg8AXAYF4HgQE4g0Q2AR8QTY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc3fBO77Pq7rOgTym5t/RwTO8/wE8gaLcyW5Wwe5UAAAAABJRU5ErkJggg==";
					}else{
						$base_foto = $row->FOTO;
						$str_gbr = "data:image/jpg;base64," . $base_foto;
					}
					$pill = '';
					if($row->QTYSISA > 0){
						$pill = '<span class="badge bg-warning rounded-pill">PENDING</span>';
					}else{
						$pill = '<span class="badge bg-success rounded-pill">SELESAI</span>';
					}
					$output .= 
					'
					<tr class="fw-bold text-muted">
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $no . '</p></td>
						<td><p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->TANGGAL) . '</p></td>
						<td><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOMORMEMO . '</p></td>
						<td><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMABARANG . '</p></td>
						<td  class="text-center"><img src="' . $str_gbr . '" class="avatar-md rounded-circle"></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . floatval($row->QTYKELUAR) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . floatval($row->QTYSISA) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . floatval($row->QTYKEMBALI) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-14">' . $pill . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-14"><button class="btn btn-sm btn-primary waves-effect waves-light btnViewDetail">DETAIL</button></p></td>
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
    public function get_detail_pengembalian_memo()
    {
        if($this->input->is_ajax_request())
        {
            $nomorMemo = $this->input->get('nomorMemo');
            $namaBarang = $this->input->get('namaBarang');
            $q = "SELECT DBM.WAKTU, DBM.NAMABARANG, DBM.OPERATOR, DBM.NOPOLISI, DBM.QTY
				FROM DETAILBARANGMEMO DBM
				WHERE UPPER(DBM.NAMABARANG) LIKE '%$namaBarang%'
				AND UPPER(DBM.NOMORMEMO) LIKE '%$nomorMemo%'
				ORDER BY DBM.WAKTU ASC";
            // $q1 = "SELECT MK.NAMALOKASI FROM MASTERLOKASI MK WHERE (UPPER(MK.KODELOKASI) LIKE '%$lokasiBp%'";
            $query = $this->farika->query($q);
                $dataDetail = array();
                foreach($query->result() as $row){
                    $dataDetail[] = array(
                        'TANGGAL' => $this->_dateFormat($row->WAKTU),
                        'JAM' => date('H:i', strtotime($row->WAKTU)),
                        'NOPOLISI' => $row->NOPOLISI,
                        'OPERATOR' => $row->OPERATOR,
                        'QTY' => number_format($row->QTY)
                    );
                }
                $data['tes'] = $dataDetail;
            echo json_encode($data);

        }else{
            echo 'No direct script access allowed';
            exit();
        }
    }
    public function data_laporan_memo()
	{
		if($this->input->is_ajax_request())
		{
			$output = "";
			$txCari = strtoupper($this->input->get('txSearch'));
			$dateAwal = date('m/d/Y', strtotime($this->input->get('dateAwal')));
            $dateAkhir = date('m/d/Y', strtotime($this->input->get('dateAkhir')));
            $stats = strtoupper($this->input->get('stats'));
            $lokasi = strtoupper($this->input->get('lokasi'));
			$q = "SELECT * FROM TBLMEMO 
			WHERE STATUSPELAKSANAAN ='ACC'
			AND (TANGGAL > '$dateAwal' AND TANGGAL < '$dateAkhir')
			AND STATUSSECURITY LIKE '%$stats%'
			AND LOKASI LIKE '%$lokasi%'
			AND NOMORMEMO LIKE '%$txCari%'
			ORDER BY TANGGAL DESC";
            $query = $this->farika->query($q);
			if($query->num_rows() > 0){
				$output .= 
				'
				<table id="tableMemo" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO.</th>
						<th style="width:100px;">TANGGAL</th>
						<th style="width:100px;">NO. MEMO</th>
						<th class="text-center" style="width:50px;">KEPALA BAGIAN</th>
						<th class="text-center" style="width:50px;">NAMA TUJUAN</th>
						<th class="text-center" style="width:50px;">JAM PELAKSANAAN</th>
						<th class="text-center" style="min-width:50px;">ISI MEMO</th>
						<th class="text-center" style="width:40px;">STATUS SECURITY</th>
						<th class="text-center" style="width:50px;">LOKASI</th>
						<th class="text-center" style="width:50px;">OPERATOR</th>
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
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->TANGGAL) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOMORMEMO . '</p></td>
						<td style="display:none;">' . $row->ISIMEMO . '</td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->KEPADABAGIAN . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMATUJUAN . '</p></td>
						<td class="text-center">' . $btnJK . '</td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12"><button class="btn btn-sm btn-primary waves-effect waves-light btnView">LIHAT ISI MEMO</button></p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-15">' . $pill . '</p></td>
						<td style="display:none;">' . $row->STATUSSECURITY . '</td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->LOKASI . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMASECURITY . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->KETERANGAN . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOSPB. '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->DARIBAGIAN . '</p></td>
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
	public function get_lokasi()
    {
        if($this->input->is_ajax_request())
        {

            $q = "SELECT MK.KODELOKASI, MK.NAMALOKASI FROM MASTERLOKASI MK WHERE MK.STATUS ='Y' ORDER BY MK.NAMALOKASI";
            $query = $this->farika->query($q);
            if($query->num_rows() > 0){
                echo json_encode($query->result());
            }
        }else{
            exit('No direct script access allowed');
        }
    }
	public function get_isi_memo()
    {
        if($this->input->is_ajax_request())
        {
            $nomorMemo = $this->input->get('nomorMemo');
            $q = "SELECT ISIMEMO
					FROM TBLMEMO
					WHERE NOMORMEMO = '$nomorMemo'";
            // $q1 = "SELECT MK.NAMALOKASI FROM MASTERLOKASI MK WHERE (UPPER(MK.KODELOKASI) LIKE '%$lokasiBp%'";
            $query = $this->farika->query($q);
                $dataDetail = array();
                foreach($query->result() as $row){
                    $dataDetail[] = array(
                        'NAMABARANG' => $row->NAMABARANG,
                        'QTYKELUAR' => $row->QTYKELUAR
                    );
                }
                $data['tes'] = $dataDetail;
            echo json_encode($data);

        }else{
            echo 'No direct script access allowed';
            exit();
        }
    }
    public function data_barang_keluar()
    {
        if($this->input->is_ajax_request())
        {
            $output = "";
            $txSearch = strtoupper($this->input->get('txSearch'));
            $dateAwal = date('m/d/Y', strtotime($this->input->get('dateAwal')));
            $dateAkhir = date('m/d/Y', strtotime($this->input->get('dateAkhir')));
            $statusBarang = strtoupper($this->input->get('statusBarang'));
            $namaBarang = strtoupper($this->input->get('namaBarang'));

			if($statusBarang == "SEMUA"){
				$filterStatus = "";
			}elseif($statusBarang == "KELUAR"){
				$filterStatus = " AND DJ.QTY > 0";
			}elseif($statusBarang == "KEMBALI"){
				$filterStatus = " AND DJ.QTY < 1";
			}

			if($namaBarang == "SEMUA"){
				$filterbarang = "";
			}else{
				$filterbarang = "AND UPPER(DJ.NAMABARANG) LIKE '%$namaBarang%'";
			}

			$q = "SELECT 
			DJ.KODEJADWAL, 
			DJ.NOSPB, 
			DJ.NAMABARANG, 
			DJ.WAKTU, 
			DJ.NOPOLISI, 
			DJ.OPERATOR, 
			(SELECT SUM(QTY) FROM DETAILJADWAL WHERE KODEJADWAL = DJ.KODEJADWAL AND NAMABARANG = DJ.NAMABARANG) AS QTYAWAL, 
			DJ.QTY AS QTYKELUAR, 
			DJ.QTYKEMBALI
			FROM DETAILJADWALSPB DJ WHERE CAST(DJ.WAKTU AS DATE) 
			BETWEEN '$dateAwal' AND '$dateAkhir' AND DJ.QTY > 0 
			AND (UPPER(DJ.KODEJADWAL) LIKE '%$txSearch%' OR UPPER(DJ.NOSPB) LIKE '%$txSearch%' 
			OR UPPER(DJ.NAMABARANG) LIKE '%$txSearch%') $filterbarang ORDER BY DJ.WAKTU";

            // var_dump($q);die;
            $query = $this->farika->query($q);
            if($query->num_rows() > 0){

                $output .= 
				'
				<table id="tableBarangKembali" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO.</th>
						<th style="width:100px;">NO. JADWAL</th>
						<th style="width:100px;">NO. SPB</th>
						<th class="text-center" style="width:50px;">GAMBAR</th>
						<th>NAMA BARANG</th>
						<th class="text-center" style="width:50px;">WAKTU</th>
						<th class="text-center" style="width:50px;">NO. POLISI</th>
						<th class="text-center" style="width:50px;">OPERATOR</th>
						<th class="text-center" style="width:50px;">QTY AWAL</th>
						<th class="text-center" style="width:50px;">QTY KELUAR</th>
						<th class="text-center" style="width:50px;">STATUS</th>
					</tr>
				</thead>
				<tbody>
				';

                $no = 1;
				$totalAwal = 0;
				$totalKeluar = 0;
				$totalKembali = 0;
				foreach($query->result() as $row){

					$totalAwal += floatval($row->QTYAWAL);
					$totalKeluar += floatval($row->QTYKELUAR);
					$totalKembali += floatval($row->QTYKEMBALI);
					
					$qtyAwal = floatval($row->QTYKELUAR);
					$qtyAkhir = floatval($row->QTYKEMBALI);

					$strStatus = '';

					if($qtyAwal > 0){
						$strStatus = '<span class="badge bg-danger">KELUAR</span>';
					}else{
						$strStatus = '<span class="badge bg-success">KEMBALI</span>';
					}


					$output .= 
					'
					<tr class="fw-bold text-muted">
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $no . '</p></td>
						<td><p class="text-muted fw-bold mb-0 font-size-12">' . $row->KODEJADWAL . '</p></td>
						<td><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOSPB . '</p></td>
						<td class="text-center"><img src="' . base_url('assets/images/barang/') . str_replace(" ", "", $row->NAMABARANG) . '.jpg" class="avatar-md rounded-circle"></td>
						<td><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMABARANG . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->WAKTU) . '</p><p class="text-muted fw-bold mb-0 font-size-12"><i class="bx bxs-time"></i> '. date('H:i', strtotime($row->WAKTU)) .'</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOPOLISI . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->OPERATOR . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . floatval($row->QTYAWAL) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . floatval($row->QTYKELUAR) . '</p></td>
						<td class="text-center">' . $strStatus . '</td>
					</tr>
					';
					$no++;
				}

				$output .= 
				'
				<tfoot>
					<tr>
						<th colspan="8">TOTAL</th>
						<th class="text-center">' . $totalAwal . '</th>
						<th class="text-center">' . $totalKeluar . '</th>
						<th></th>
					</tr>
				</tfoot>
				';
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


    public function get_namabarang()
    {
        if($this->input->is_ajax_request())
        {

            $q = "SELECT DISTINCT NAMABARANG FROM DETAILJADWALSPB";
            $query = $this->farika->query($q);
            if($query->num_rows() > 0){
                echo json_encode($query->result());
            }
        }else{
            exit('No direct script access allowed');
        }
    }
	public function data_spb()
	{
		if($this->input->is_ajax_request())
		{
			$output = "";
			$txCari = strtoupper($this->input->get('txSearch'));
			$stats = strtoupper($this->input->get('stats'));
			if($stats == 'PENDING'){
				$sql = "AND (STATUSSECURITY IS NULL OR STATUSSECURITY LIKE '%PENDING%')";
			}else if($stats == 'DITOLAK'){
				$sql = "AND STATUSSECURITY LIKE '%DITOLAK'";
			}else if($stats == 'DILAKSANAKAN'){
				$sql = "AND STATUSSECURITY LIKE '%DILAKSANAKAN'";
			}else{
				$sql = '';
			}
			$dateAwal = date('m/d/Y', strtotime($this->input->get('dateAwal')));
            $dateAkhir = date('m/d/Y', strtotime($this->input->get('dateAkhir')));
			$q = "SELECT FIRST 50 TANGGAL, NOPENGANTAR, NAMAPENERIMA, LOKASI, LOKASITUJUAN, JAMUPDATESECURITY, STATUSSECURITY, KETSECURITY, OPERATSECURITY
            FROM PENGANTARBARANG
            WHERE TANGGAL BETWEEN '$dateAwal' AND '$dateAkhir' AND LOKASITUJUAN = 'KUBANG' AND NOPENGANTAR LIKE '%$txCari%' $sql ORDER BY TANGGAL DESC";
            $query = $this->farika->query($q);
			if($query->num_rows() > 0){
				$output .= 
				'
				<table id="tableMemo" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO.</th>
						<th class="text-center" style="width:100px;">TANGGAL</th>
						<th class="text-center" style="width:100px;">NO. PENGANTARAN</th>
                        <th class="text-center" style="width:100px;">JAM PELAKSANAAN</th>
                        <th class="text-center" style="width:100px;">STATUS SECURITY</th>
						<th class="text-center" style="width:50px;">NAMA PENERIMA</th>
						<th class="text-center" style="width:50px;">LOKASI KELUAR BARANG</th>
						<th class="text-center" style="width:50px;">LOKASI TUJUAN</th>
						<th class="text-center" style="width:50px;">OPERAT</th>
						<th class="text-center" style="width:50px;">OPSI</th>
					</tr>
				</thead>
				<tbody>
				';
				
				$no = 1;
				foreach($query->result() as $row){
					$btnJM = '';
					$pill = '';
					$operat = '';
					
					//JAM PELAKSANAAN
					if($row->JAMUPDATESECURITY <>""){
						$btnJM = '<p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->JAMUPDATESECURITY) . '</p><p class="text-muted fw-bold mb-0 font-size-12"><i class="bx bxs-time"></i> '. date('H:i', strtotime($row->JAMUPDATESECURITY)) .'</p>';
					}else{
                        $btnJM = '-';
					}
					if($row->OPERATSECURITY <>""){
						$operat = '<p class="text-muted fw-bold mb-0 font-size-12">' . $row->OPERATSECURITY . '</p>';
					}else{
                        $operat = '-';
					}
					//STATUS SECURITY DAN JAM UPDATE
					if($row->STATUSSECURITY == "PENDING" || $row->STATUSSECURITY == NULL){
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
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOPENGANTAR . '</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $btnJM . '</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $pill . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMAPENERIMA . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->LOKASI . '</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->LOKASITUJUAN . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $operat . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-14"><button class="btn btn-sm btn-primary waves-effect waves-light btnViewDetail">DETAIL</button></p></td>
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
	public function get_detail_barang()
    {
        if($this->input->is_ajax_request())
        {
            $nomorSPB = $this->input->get('nomorSPB');
            $q = "SELECT NAMABARANG, QTY, SATUAN
					FROM PENGANTARBARANGDTL
					WHERE NOPENGANTAR = '$nomorSPB'";
            // $q1 = "SELECT MK.NAMALOKASI FROM MASTERLOKASI MK WHERE (UPPER(MK.KODELOKASI) LIKE '%$lokasiBp%'";
            $query = $this->farika->query($q);
                $dataDetail = array();
                foreach($query->result() as $row){
                    $dataDetail[] = array(
                        'NAMABARANG' => $row->NAMABARANG,
                        'QTY' => number_format($row->QTY),
                        'SATUAN' => $row->SATUAN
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