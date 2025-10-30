<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller {

	function __construct()
    {

        parent::__construct();
		if(!$this->session->userdata('nama')){
            redirect('beranda');
        }
        $this->load->model('JadwalModel', 'model');
		$this->farika = $this->load->database('farika', TRUE);
		$this->farika2 = $this->load->database('farika-tax', TRUE);

    }

    public function index()
	{

        $data['page'] = 'Jadwal';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('jadwal/index');
		$this->load->view('template/foot');
	}

	public function fetch_jadwal()
	{
		if($this->input->is_ajax_request())
		{

			$output = "";
			$data = $this->model->fetchJadwal();

			if($data){

				$output .= 
				'
				<table id="datatable" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO</th>
						<th class="text-center" style="width:50px;">TANGGAL</th>
						<th>KODE JADWAL</th>
						<th>PELANGGAN</th>
						<th class="text-center" style="width:50px;">MUTU</th>
						<th class="text-center" style="width:50px;">VOLUME</th>
						<th>LOKASI</th>
						<th class="text-center">NO POLISI</th>
						<th class="text-center">JAM KELUAR</th>
						<th class="text-center">JAM MASUK</th>
						<th class="text-center">OPSI</th>
					</tr>
				</thead>
				<tbody>
				';

				$no = 1;
				foreach($data as $row){

					$noPol = !$row->NOPOLISICP ? '<span class="badge bg-info">NO CP</span>' : '<p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOPOLISICP . '</p>';

					$jamKeluar = (!$row->NOPOLISICP ? '<span class="badge bg-info">NO CP</span>' : (!$row->JAMKELUARCP ? '<button data-id="' . str_replace('/','-', $row->KODEJADWAL) . '" class="btn btn-primary btn-sm btnJamKeluar">Update</button>' : '<p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->JAMKELUARCP) . '</p><p class="text-muted fw-bold mb-0 font-size-12"><i class="bx bxs-time"></i> ' . date('H:i', strtotime($row->JAMKELUARCP)) . '</p>'));

					$jamMasuk = (!$row->NOPOLISICP ? '<span class="badge bg-info">NO CP</span>' : ($row->NOPOLISICP && !$row->JAMKELUARCP ? '<button class="btn btn-secondary btn-sm" disabled>Update</button>' : ($row->JAMKELUARCP && !$row->JAMMASUKCP ? '<button data-id="' . str_replace('/','-',$row->KODEJADWAL) . '" class="btn btn-primary btn-sm btnJamMasuk">Update</button>' : '<p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->JAMMASUKCP) . '</p><p class="text-muted fw-bold mb-0 font-size-12"><i class="bx bxs-time"></i> ' . date('H:i', strtotime($row->JAMMASUKCP)) . '</p>')));

					// button detail jadwal
					$btnDetail = '<button class="btn btn-secondary btn-sm" disabled>DETAIL</button>';
					$countDetail = $this->model->getCountDetail(str_replace('/','-', $row->KODEJADWAL));
					if($countDetail > 0){
						$btnDetail = '<a href="' . base_url('jadwal/detail/') . str_replace('/','-', $row->KODEJADWAL) . '" class="btn btn-primary btn-sm">DETAIL</a>';
					}

					$output .= 
					'
					<tr>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $no . '</p></td>
						<td class="text-center">
							<p class="text-muted fw-bold mb-0 font-size-12">
								' . $this->_dateFormat($row->TANGGAL) . '
							</p>
						</td>
						<td><p class="text-muted fw-bold mb-0 font-size-12">' . $row->KODEJADWAL . '</p></td>
						<td>
							' . $this->_wrapText($row->NAMAPELANGGAN) . '
						</td>
						<td>
							<p class="text-center text-muted fw-bold mb-0 font-size-12">
								' . $row->MUTUBETON . ' ' . $row->MUTUBETON1 . ' ' . $row->MUTUBETON2 . '
							</p>
							<p class="text-center text-muted fw-bold mb-0 font-size-12">
								SLUMP ' . $row->SLUMP . '
							</p>
						</td>
						<td>
							<p class="text-center text-muted fw-bold mb-0 font-size-12">
								' . round($row->VOLUME, 1) . '
							</p>
						</td>
						<td>
							' . $this->_wrapText($row->LOKASI) . '
						</td>
						<td class="text-center">
							' . $noPol . '
						</td>
						<td class="text-center">
							' . $jamKeluar . '
						</td>
						<td class="text-center">
							' . $jamMasuk . '
						</td>
						<td class="text-center">
							' . $btnDetail . '
						</td>
                	</tr>
					';
					$no++;
				}

				$output .= "</tbody></table>";

				echo $output;
			}else{
				echo '<p class="text-muted mb-0 text-center">Jadwal hari ini tidak ada</p>';
			}

			

		}else{
			exit('No direct script access allowed');
		}
	}


	public function detail($param)
	{
		if(!$param){
			redirect('jadwal');
		}else{

			$output = "";
	
			$id = str_replace('-','/', $param);
			$countDetail = $this->model->getCountDetail($id);

			if($countDetail > 0){

				$data['page'] = 'Detail Jadwal ' . $id;
				$data['id'] = $id;

				$this->load->view('template/top');
				$this->load->view('template/head');
				$this->load->view('template/nav', $data);
				$this->load->view('jadwal/detail', $data);
				$this->load->view('template/foot');

			}else{
				redirect('jadwal');
			}
		}
	}

	public function get_detail_by_id()
	{
		if($this->input->is_ajax_request())
		{
			$output = "";
			$id = $this->input->get('dataId');
			$data = $this->model->getDetailById($id);
			if($data){
				$output = 
				'
				<table id="tableDetail" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO</th>
						<th style="width:100px;">KODE JADWAL</th>
						<th class="text-center" style="width:50px;">GAMBAR</th>
						<th>NAMA BARANG</th>
						<th class="text-center" style="width:110px;">QTY AWAL</th>
						<th class="text-center" style="width:50px;">QTY KELUAR</th>
					</tr>
				</thead>
				<tbody>
				';

				$no = 1;
				foreach($data as $row){
					$output .= 
					'
					<tr class="fw-bold text-muted">
						<td class="text-center">' . $no . '</td>
						<td>' . $row->KODEJADWAL . '</td>
						<td  class="text-center"><img src="' . base_url('assets/images/barang/') . str_replace(" ", "", $row->NAMABARANG) . '.jpg" class="avatar-md rounded-circle"></td>
						<td>' . $row->NAMABARANG . '</td>
						<td class="text-center">' . floatval($row->QTY) . '</td>
						<td class="text-center">' . floatval($row->QTYKELUAR) . '</td>
					</tr>
					';
					$no++;
				}

				$output .= 
				'
				<tfoot>
					<th colspan="6"><button data-id="' . str_replace('/','-',$row->KODEJADWAL) . '" class="btn btn-primary btn-sm btnSPB">TAMBAH SPB</button></th>
				</tfoot>
				';

				$output .= "</tbody></table>";

				echo $output;
			}else{
				echo '<p class="text-muted mb-0 text-center">Semua barang telah keluar</p>';
			}

		}else{
			exit('No direct script access allowed');
		}
	}

	public function simpan_spb()
	{
		if($this->input->is_ajax_request())
		{
		
			$kodeJadwal = str_replace('-','/', $this->input->post('kodejadwal'));
			$noSpb = $this->input->post('nospb');
			$noPolisi = $this->input->post('no_polisi');
			$countNama = count($this->input->post('namabarang'));		

			if($countNama > 0){

				$checkQty = FALSE;

				for($i=0; $i < $countNama; $i++){

					// $qtyKembali = 0;

					// $qCheck = $this->farika->get_where('DETAILJADWAL', array(
					// 	'KODEJADWAL' => $kodeJadwal,
					// 	'NAMABARANG' => $this->input->post('namabarang')[$i]
					// ));
					
					// if($qCheck->num_rows() > 0){
					// 	$dataCheck = $qCheck->row();
					// 	$qtyKembali = floatval($dataCheck->QTYKEMBALI);
					// }

					$qtyAwal = floatval($this->input->post('qtyawal')[$i]);
					$qtyKeluar = floatval($this->input->post('qtykeluar')[$i]);

					if($qtyKeluar > $qtyAwal){
						$checkQty = TRUE;
					}
				}

				if($checkQty == TRUE){
					$output = array(
						'status' => false,
						'message' => 'QTYKELUAR tidak boleh besar dari QTY'
					);
				}else{

					for($i=0; $i < $countNama; $i++){

						$oldQtyKembali = 0;
						$q = $this->farika->get_where('DETAILJADWAL', array(
							'KODEJADWAL' => $kodeJadwal,
							'NAMABARANG' => $this->input->post('namabarang')[$i]
						));
						if($q->num_rows() > 0){
							$dataOld = $q->row();
							$oldQtyKembali = floatval($dataOld->QTYKELUAR);
						}

						$qtyKeluar = floatval($this->input->post('qtykeluar')[$i])+$oldQtyKembali;

						$data = array(
							'QTYKELUAR' => $qtyKeluar
						);

						$this->farika->update('DETAILJADWAL', $data, array(
							'KODEJADWAL' => $kodeJadwal,
							'NAMABARANG' => $this->input->post('namabarang')[$i]
						));

						if(floatval($this->input->post('qtykeluar')[$i]) > 0){

							$dataInsert = array(
								'KODEJADWAL' => $kodeJadwal,
								'NOSPB' => $noSpb,
								'NAMABARANG' => $this->input->post('namabarang')[$i],
								'WAKTU' => 'NOW',
								'NOPOLISI' => $noPolisi,
								'OPERATOR' => $this->session->userdata('nama'),
								'QTY' => floatval($this->input->post('qtykeluar')[$i])
							);

							$result = $this->farika->insert('DETAILJADWALSPB', $dataInsert);

							if($result){
								$output = array(
									'status' => true,
									'message' => 'SPB berhasil tersimpan'
								);
							}else{
								$output = array(
									'status' => false,
									'message' => 'Gagal menyimpan data'
								);
							}

						}

						
			

					}
					
					echo json_encode($output);
	
				}

			}

		}else{
			exit('No direct script access allowed');
		}
	}


	public function detail_jadwal()
	{
		if($this->input->is_ajax_request())
		{
			$id = $this->input->get('dataId');
			$count = $this->model->getCountDetail($id);
			if($count > 0)
			{
				$data = $this->model->getDetailById($id);
				if($data){
					echo json_encode($data);				
				}
			}

		}else{
			exit('No direct script access allowed');
		}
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



	private function _wrapText($str)
	{

		$newStr = "";

		if(strlen($str) > 20){
			$newStr = '<p class="text-muted fw-bold mb-0 font-size-12">';

			$explode = explode(" ", $str);
			$bagi = count($explode)/2;

			for($i=0; $i < count($explode); $i++){

				if($i === intval($bagi)){
					$newStr .= '</p><p class="text-muted fw-bold mb-0 font-size-12">';
				}

				$newStr .= $explode[$i] . " ";

			}

			return $newStr .= '</p>';
		}else{
			return $newStr .= '<p class="text-muted fw-bold mb-0 font-size-12"> ' . $str . '</p';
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


	public function update_jamkeluar()
	{
		if($this->input->is_ajax_request())
		{

			$id = $this->input->post('dataId');
			$count = $this->model->getCount($id);

			if($count > 0){

				$result = $this->model->updateJamKeluar($id);
				if($result){

					$output = array(
						'status' => true,
						'message' => 'Jam keluar telah terupdate'
					);

				}else{
					$output = array(
						'status' => false,
						'message' => 'Jam keluar gagal diupdate'
					);
				}
			}else{
				$output = array(
					'status' => false,
					'message' => 'Kesalahan telah terjadi'
				);
			}

			echo json_encode($output);


		}else{
			exit('No direct script access allowed');
		}
	}

	public function update_jammasuk()
	{
		if($this->input->is_ajax_request())
		{

			$id = $this->input->post('dataId');
			$count = $this->model->getCount($id);

			if($count > 0){

				$result = $this->model->updateJamMasuk($id);
				if($result){

					$output = array(
						'status' => true,
						'message' => 'Jam masuk telah terupdate'
					);

				}else{
					$output = array(
						'status' => false,
						'message' => 'Jam masuk gagal diupdate'
					);
				}
			}else{
				$output = array(
					'status' => false,
					'message' => 'Kesalahan telah terjadi'
				);
			}
			echo json_encode($output);
		}else{
			exit('No direct script access allowed');
		}
	}
	public function pb()
	{

        $data['page'] = 'Barang Kembali';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('jadwal/pb');
		$this->load->view('template/foot');
	}



}