<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pb extends CI_Controller {

	function __construct()
    {

        parent::__construct();
		if(!$this->session->userdata('nama')){
            redirect('beranda');
        }
        $this->load->model('PbModel', 'model');
		$this->farika = $this->load->database('farika', TRUE);
		$this->farika2 = $this->load->database('farika-tax', TRUE);

    }

    public function index()
	{

		$data['page'] = 'Barang Kembali - JADWAL';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('pb/index');
		$this->load->view('template/foot');
	}
	public function memo()
	{

		$data['page'] = 'Barang Kembali - MEMO';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('pb/memo');
		$this->load->view('template/foot');
	}


	public function get_all_record()
	{
		if($this->input->is_ajax_request())
		{
			$output = "";
			$txCari = strtoupper($this->input->get('txSearch'));
			$data = $this->model->fetchBarangKembali($txCari);
			if($data){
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
						<th class="text-center" style="width:50px;">OPSI</th>
					</tr>
				</thead>
				<tbody>
				';
				
				$no = 1;
				foreach($data as $row){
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
						<td class="text-center"><button class="btn btn-sm btn-primary waves-effect waves-light btnBarangKembali">UPDATE</button></td>
					</tr>
					';
					$no++;
				}
				$output .= "</tbody></table>";

				echo $output;
			}else{
				echo '<p class="text-muted mb-0 text-center">DATA TIDAK DITEMUKAN</p>';
			}
		}else{
			exit('No direct script access allowed');
		}
	}
	public function get_all_record_memo()
	{
		if($this->input->is_ajax_request())
		{
			$output = "";
			$txCari = strtoupper($this->input->get('txSearch'));
			$data = $this->model->fetchBarangKembaliMemo($txCari);
			if($data){
				$output .= 
				'
				<table id="tableBarangKembali" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO.</th>
						<th class="text-center" style="width:100px;">TANGGAL</th>
						<th class="text-center" style="width:100px;">NOMOR MEMO</th>
						<th>NAMA BARANG</th>
						<th>GAMBAR</th>
						<th class="text-center" style="width:50px;">QTY AWAL</th>
						<th class="text-center" style="width:50px;">QTY SISA</th>
						<th class="text-center" style="width:50px;">QTY KEMBALI</th>
						<th class="text-center" style="width:50px;">OPSI</th>
					</tr>
				</thead>
				<tbody>
				';
				
				$no = 1;
				foreach($data as $row){
					if($row->FOTO == NULL){
						$str_gbr = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAMgAAADICAYAAACtWK6eAAAAAXNSR0IArs4c6QAABTpJREFUeF7t1bGNw1AMBUG5NHWuUtSJDDi+M+CX7jg2Aw7/Qq/neZ7DjwCBPwVeAvEyCPwvIBCvg8AXAYF4HgQE4g0Q2AR8QTY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc3fBO77Pq7rOgTym5t/RwTO8/wE8gaLcyW5Wwe5UAAAAABJRU5ErkJggg==";
					}else{
						$base_foto = $row->FOTO;
						$str_gbr = "data:image/jpg;base64," . $base_foto;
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
						<td style="display:none;">' . $row->ID_DTLMEMO . '</td>
						<td class="text-center"><button class="btn btn-sm btn-primary waves-effect waves-light btnBarangKembali">UPDATE</button></td>
					</tr>
					';
					$no++;
				}
				$output .= "</tbody></table>";

				echo $output;
			}else{
				echo '<p class="text-muted mb-0 text-center">DATA TIDAK DITEMUKAN</p>';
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

	// modal cari
    public function modal_cari()
    {
        if($this->input->is_ajax_request())
        {

            $txCari = $this->input->get('txCari');
            $tipeCari = $this->input->get('tipeCari');
            $txMethod = $this->input->get('txMethod');
            $output = '';

            $output .= '           
                <table id="datatableCari" class="table table-hover table-bordered dt-responsive align-middle table-nowrap w-100">
            ';

			if($tipeCari == "KENDARAAN"){

				$data = $this->model->getCariKendaraan($txCari);

                if($data){

                    $output .= '
                        <thead class="table-light">
                            <tr>
                                <th>NO POLISI</th>
                                <th>MERK</th>
                            </tr>
                        </thead>
                        <tbody>
                    ';

                    foreach($data as $row){
                        $output .= '
                            <tr style="cursor: pointer;" class="rowCari" data-search="KENDARAAN" data-title="' . $row->NOPOLISI . '">
                                <td>' . $row->NOPOLISI . '</td>
                                <td>' . $row->MERK . '</td>
                            </tr>
                        ';
                    }

                }		
			}else{
				echo '<div class="text-center">Maaf, terjadi kesalahan pada server</div>';
			}

			$output .= 
			'
            </tbody>
        	</table>
            ';

            echo $output;

		}else{
			echo 'No direct script access allowed';
            exit();
		}
	}


	public function simpan_spb()
	{
		if($this->input->is_ajax_request())
        {
			$noSpb = $this->input->post('noSpb');
			$kodeJadwal = $this->input->post('kodeJadwal');
			$namaBarang = $this->input->post('namaBarang');
			$qtyKembali = $this->input->post('qtyKembali');
			$noPolisi = $this->input->post('noPolisi');
			$q = $this->farika->get_where('DETAILJADWALSPB', ['KODEJADWAL' => $kodeJadwal, 'NOSPB' => $noSpb, 'NAMABARANG' => $namaBarang]);
			// $q2 = $this->farika->get_where('DETAILJADWAL', ['KODEJADWAL' => $kodeJadwal, 'NAMABARANG' => $namaBarang]);


			if($q->num_rows() > 0){

			// 	$dataOld = $q2->row();
			// 	$newQty = (floatval($dataOld->QTYKEMBALI)+floatval($qtyKembali));

			// 	$result2 = $this->farika->update('DETAILJADWAL', ['QTYKEMBALI' => $newQty], array(
			// 		'KODEJADWAL' => $kodeJadwal,
			// 		'NAMABARANG' => $namaBarang 
			// 	));

				$data = array(
					'KODEJADWAL' => $kodeJadwal,
					'NOSPB' => $noSpb,
					'NAMABARANG' => $namaBarang,
					'WAKTU' => 'NOW',
					'NOPOLISI' => $noPolisi,
					'OPERATOR' => $this->session->userdata('nama'),
					'QTYKEMBALI' => floatval($qtyKembali)
				);
				$result = $this->farika->insert('DETAILJADWALSPB', $data);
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

	public function simpan_pb_memo()
	{
		if($this->input->is_ajax_request())
        {
			$nomorMemo = $this->input->post('nomorMemo');
			$id = $this->input->post('id');
			$namaBarang = $this->input->post('namaBarang');
			$qty = $this->input->post('qty');
			$qty2 = floatval($qty);
			$qtyKembali = $this->input->post('qtyKembali');
			$qtyKembali2 = floatval($qtyKembali);
			$qtyakhir = $qty2+$qtyKembali2;
			$noPolisi = $this->input->post('noPolisi');
			$keterangan = $this->input->post('keterangan');
			$q = $this->farika->get_where('TBLDTLMEMO', ['ID_DTLMEMO' => $id, 'NOMORMEMO' => $nomorMemo]);
			// $q2 = $this->farika->get_where('DETAILJADWAL', ['KODEJADWAL' => $kodeJadwal, 'NAMABARANG' => $namaBarang]);


			if($q->num_rows() > 0){

			// 	$dataOld = $q2->row();
			// 	$newQty = (floatval($dataOld->QTYKEMBALI)+floatval($qtyKembali));

			// 	$result2 = $this->farika->update('DETAILJADWAL', ['QTYKEMBALI' => $newQty], array(
			// 		'KODEJADWAL' => $kodeJadwal,
			// 		'NAMABARANG' => $namaBarang 
			// 	));

				$data = array(
					'NOMORMEMO' => $nomorMemo,
					'WAKTU' => 'NOW',
					'NAMABARANG' => $namaBarang,
					'KETERANGAN' => $keterangan,
					'NOPOLISI' => $noPolisi,
					'OPERATOR' => $this->session->userdata('nama'),
					'QTY' => floatval($qtyKembali)
				);
				$data2 = array(
					'QTYKEMBALI' => floatval($qtyakhir)
				);
				$result = $this->farika->insert('DETAILBARANGMEMO', $data);
				// $result = $this->farika2->insert('DETAILBARANGMEMO', $data);
				$resultMemo = $this->farika->update('TBLDTLMEMO', $data2, ['ID_DTLMEMO' => $id]);
				// $resultMemo = $this->farika2->update('TBLDTLMEMO', $data2, ['ID_DTLMEMO' => $id]);
				if($result&&$resultMemo){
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

}