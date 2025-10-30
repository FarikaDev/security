<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pb_Memo extends CI_Controller {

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

}