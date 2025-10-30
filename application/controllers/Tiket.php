<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tiket extends CI_Controller {

	function __construct()
    {

        parent::__construct();
		if(!$this->session->userdata('nama')){
            redirect('auth');
        }
        // $this->load->model('PbModel', 'model');
		$this->farika = $this->load->database('farika', TRUE);
		$this->farika2 = $this->load->database('farika-tax', TRUE);
        $this->phpmyadmin = $this->load->database('phpmyadmin', TRUE);

    }

    public function index()
	{
		$data['page'] = 'Tiket';

		$this->load->view('template/top');
		$this->load->view('template/head');
		$this->load->view('template/nav', $data);
		$this->load->view('tiket/index');
		$this->load->view('template/foot');
	}

    public function get_all_record()
	{
		if($this->input->is_ajax_request())
		{
			$output = "";
			// $data = $this->model->fetchBarangKembali($txCari);
			$q = "SELECT td.* FROM tiket_delay td ORDER BY td.date DESC, td.time DESC";

            // var_dump($q);die;
            $query = $this->phpmyadmin->query($q);
			if($query->num_rows() > 0){
				$output .= 
				'
				<table id="tableTiket" class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-center" style="width:50px;">NO.</th>
						<th class="text-center" style="width:50px;">NOMOR SERI</th>
						<th class="text-center" style="width:100px;">TANGGAL</th>
						<th class="text-center" style="width:100px;">JAM</th>
						<th class="text-center" style="width:50px;">UPDATE</th>
					</tr>
				</thead>
				<tbody>
				';
				
				$no = 1;
				foreach($query->result() as $row){
					
					$output .= 
					'
					<tr class="fw-bold text-muted">
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $no . '</p></td>
                        <td hidden><p class="text-muted fw-bold mb-0 font-size-12">' . $row->id . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->noserial . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $this->_dateFormat($row->date) . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">' . $row->time . '</p></td>
						<td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12"><button class="btn btn-sm btn-primary waves-effect waves-light btnUpdate"><i class="bx bx-export font-size-16 align-middle"></i></button></p></td>
					</tr>
					';
					$no++;
				}
				$output .= "</tbody></table>";

				echo $output;
			}else{
				echo '<p class="text-muted mb-0 text-center">TIDAK ADA DATA TIKET</p>';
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
    private function ping($host){
        $reply = 1;
        $test_ping = exec("ping -n $reply $host",$output,$status);
        if($status == 0){
            $rVal = 0;
        }else{
            $rVal = 1;
        }
        return $rVal;
    }
    public function UpdateTicket()
    {
        if($this->input->is_ajax_request())
        {
            $serial = $this->input->post('serial');
            $data = array(
                'STATUSMOBIL' => 'C',
                'JAMKELUAR' => 'NOW'
            );
            // $db2 = "10.10.1.203:D:\Database 2020\FARIKA2020.TCS";
            $db2 = "localhost:D:\ABDI\DB\FARIKA2020.TCS";
            $user2 = "SYSDBA";
            $password2= "mixer_center";
            $txt = "";
            switch (connection_status())
            {
                case CONNECTION_NORMAL:
                    $txt = "Normal";
                    break;
                case CONNECTION_ABORTED:
                    $txt = "Unknown";
                    break;
                case CONNECTION_TIMEOUT:
                    $txt = "Unknown";
                    break;
                case (CONNECTION_ABORTED & CONNECTION_TIMEOUT):
                    $txt = "Unknown";
                    break;
                default:
                    $txt = "Unknown";
                    break;
            }
            if($txt === "Unknown"){
                $data_delay = array(
                    'noserial' => $serial
                );
                if($this->db->insert('tiket_delay', $data_delay)){
                    $output = array(
                        'status' => false,
                        'message' => 'ANDA SEDANG OFFLINE, DATA TIKET AKAN DIARAHKAN TERLEBIH DAHULU KE TABEL LOKAL'
                    );
                }
            }else{
                $host = '10.10.1.203';
                $up = $this->ping($host);
                if ($up == 0){
                    $conn2=ibase_connect($db2, $user2, $password2);
                    $sql = "UPDATE TIKET SET JAMKELUAR = 'NOW' WHERE NOSERI='$serial'";
                    $result = ibase_query($conn2, $sql);
                    if ($result === 1) {
                        $output = array(
                            'status' => true,
                            'message' => 'JAM TIKET TELAH DIUPDATE',
                        );
                    }
                    ibase_close($conn2);
                }else{
                    $data_delay = array(
                        'noserial' => $serial
                    );
                    if($this->db->insert('tiket_delay', $data_delay)){
                        $output = array(
                            'status' => false,
                            'message' => 'SERVER SEDANG OFFLINE, DATA TIKET AKAN DIARAHKAN TERLEBIH DAHULU KE TABEL LOKAL',
                        );
                    }
                }
            }
            echo json_encode($output);
        }else{
            echo 'No direct script access allowed';
            exit();
        }
    }
    public function UpdateTicket_Delay()
    {
        if($this->input->is_ajax_request())
        {
            $id = $this->input->post('id');
            $nomorSeri = $this->input->post('nomorSeri');
            $time = $this->input->post('time');
            $data = array(
                'STATUSMOBIL' => 'C',
                'JAMKELUAR' => 'NOW'
            );
            // $db2 = "10.10.1.203:D:\Database 2020\FARIKA2020.TCS";
            $db2 = "localhost:D:\ABDI\DB\FARIKA2020.TCS";
            $user2 = "SYSDBA";
            $password2= "mixer_center";
            switch (connection_status())
            {
                case CONNECTION_NORMAL:
                    $txt = "Normal";
                    break;
                case CONNECTION_ABORTED:
                    $txt = "Unknown";
                    break;
                case CONNECTION_TIMEOUT:
                    $txt = "Unknown";
                    break;
                case (CONNECTION_ABORTED & CONNECTION_TIMEOUT):
                    $txt = "Unknown";
                    break;
                default:
                    $txt = "Unknown";
                    break;
            }
            if($txt === "Unknown"){
                $output = array(
                    'status' => false,
                    'message' => 'ANDA SEDANG OFFLINE, DATA TIDAK DAPAT DIUPDATE'
                );
            }else{
                $host="10.10.1.203";
                $up = $this->ping($host);
                if ($up == 0){
                    $conn2=ibase_connect($db2, $user2, $password2);
                    $sql = "UPDATE TIKET SET JAMKELUAR = '$time' WHERE NOSERI='$nomorSeri'";
                    $result = ibase_query($conn2, $sql);
                    if ($result === 1) {
                        $this->db->delete('tiket_delay', ['id' => $id]);
                        $output = array(
                            'status' => true,
                            'message' => 'JAM TIKET TELAH DIUPDATE'
                        );
                    }
                    ibase_close($conn2);
                    // echo "Ping successful!";
                }else{
                    $output = array(
                        'status' => false,
                        'message' => 'SERVER MASIH OFFLINE, DATA TIDAK DAPAT DIUPDATE'
                    );
                    // echo "Ping unsuccessful!";
                }
            }
            
            echo json_encode($output);
        }else{
            echo 'No direct script access allowed';
            exit();
        }
    }


}