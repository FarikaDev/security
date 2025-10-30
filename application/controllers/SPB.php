<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SPB extends CI_Controller {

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

		$data['page'] = 'SPB';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('spb/index');
		$this->load->view('template/foot');
	}

    public function get_all_record()
	{
		if($this->input->is_ajax_request())
		{
			$output = "";
			$txCari = strtoupper($this->input->get('txSearch'));
			// $q = "SELECT FIRST 50 TANGGAL, NOPENGANTAR, NAMAPENERIMA, LOKASI, LOKASITUJUAN, JAMUPDATESECURITY, STATUSSECURITY, KETSECURITY
            // FROM PENGANTARBARANG
            // WHERE TANGGAL > '06/01/2023' AND LOKASITUJUAN = 'KUBANG' AND NOPENGANTAR LIKE '%$txCari%' ORDER BY TANGGAL DESC";
			$q = "SELECT FIRST 50 TANGGAL, NOPENGANTAR, NAMAPENERIMA, LOKASI, LOKASITUJUAN, STATUS, JAMUPDATESECURITY, STATUSSECURITY, KETSECURITY
			FROM(
			SELECT TANGGAL, NOPENGANTAR, NAMAPENERIMA, LOKASI, LOKASITUJUAN, STATUS, JAMUPDATESECURITY, STATUSSECURITY, KETSECURITY
			FROM PENGANTARBARANG
			WHERE TANGGAL = 'NOW'
			UNION ALL
			SELECT TANGGAL, NOPENGANTAR, NAMAPENERIMA, LOKASI, LOKASITUJUAN, STATUS, JAMUPDATESECURITY, STATUSSECURITY, KETSECURITY
			FROM PENGANTARBARANG
			WHERE TANGGAL > '06/10/2023' AND TANGGAL < 'NOW' AND STATUS = 'PENDING')
			WHERE  NOPENGANTAR LIKE '%$txCari%' AND LOKASITUJUAN = 'KUBANG' ORDER BY TANGGAL DESC";
            $query = $this->farika->query($q);
			if($query->num_rows() > 0){
				$output .= 
				'
				<table id="tableMemo" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO.</th>
						<th style="width:50px;">EDIT</th>
						<th class="text-center" style="width:100px;">TANGGAL</th>
						<th class="text-center" style="width:100px;">NO. PENGANTARAN</th>
                        <th class="text-center" style="width:100px;">JAM PELAKSANAAN</th>
                        <th class="text-center" style="width:100px;">STATUS SECURITY</th>
						<th class="text-center" style="width:50px;">NAMA PENERIMA</th>
						<th class="text-center" style="width:50px;">LOKASI KELUAR BARANG</th>
						<th class="text-center" style="width:50px;">LOKASI TUJUAN</th>
					</tr>
				</thead>
				<tbody>
				';
				
				$no = 1;
				foreach($query->result() as $row){
					$btnJM = '';
					$pill = '';
					
					//JAM PELAKSANAAN
					if($row->JAMUPDATESECURITY <>""){
						$btnJM = '<p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->JAMUPDATESECURITY) . '</p><p class="text-muted fw-bold mb-0 font-size-12"><i class="bx bxs-time"></i> '. date('H:i', strtotime($row->JAMUPDATESECURITY)) .'</p>';
					}else{
                        $btnJM = '-';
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
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12"><button class="btn btn-sm btn-primary waves-effect waves-light btnEditSPB">EDIT</button></p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->TANGGAL) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NOPENGANTAR . '</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $btnJM . '</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $pill . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->NAMAPENERIMA . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->LOKASI . '</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->LOKASITUJUAN . '</p></td>
						<td style="display:none;"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->KETSECURITY . '</p></td>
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
	public function simpan_spb()
	{
		if($this->input->is_ajax_request())
        {
			$noSPB = $this->input->post('noSPB');
			$ketSPB = $this->input->post('ketSPB');
			$status = $this->input->post('status');
			$operator = $this->session->userdata('nama');
			$q = $this->farika->get_where('PENGANTARBARANG', ['NOPENGANTAR' => $noSPB]);
			// $q2 = $this->farika->get_where('DETAILJADWAL', ['KODEJADWAL' => $kodeJadwal, 'NAMABARANG' => $namaBarang]);


			if($q->num_rows() > 0){

				$data = array(
					'JAMUPDATESECURITY' => 'NOW',
					'KETSECURITY' => $ketSPB,
					'STATUSSECURITY' => $status,
					'OPERATSECURITY' => $this->session->userdata('nama')
				);
				$result = $this->farika->update('PENGANTARBARANG', $data, ['NOPENGANTAR' => $noSPB]);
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