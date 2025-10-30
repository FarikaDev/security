<style>
    .wrapper {
  position: relative;
  width: 400px;
  height: 200px;
  -moz-user-select: none;
  -webkit-user-select: none;
  -ms-user-select: none;
  user-select: none;
  border: 1px solid #ced4da;
  border-radius: .25rem;
}

.signature-pad {
  position: absolute;
  left: 0;
  top: 0;
  width:400px;
  height:200px;
  border: 1px solid #ced4da;
  border-radius: .25rem;
  background-color: white;
}

@media screen and (max-width: 796px) {
  /*#kopSuratKiri,
  #kopSuratKanan, 
  .penanda,
  .frp-barcode{
    display: none;
  }*/
  /* .body-korp{
    font-size: 9px !important;
  } */

  /*.text-top{
    vertical-align: text-top;
  }*/
}
@media print{
	
	@page {
    size: auto;
    margin: 7mm;
    height: 99%;
  }
}

</style>

<?php

    $dayArr = array(
        1 => 'senin',
        2 => 'selasa',
        3 => 'rabu',
        4 => 'kamis',
        5 => 'jumat',
        6 => 'sabtu',
        7 => 'minggu'
    );

    $monthArr = array(
        'January' => 'Januari',
        'February' => 'Februari',
        'March' => 'Maret',
        'April' => 'April',
        'May' => 'Mei',
        'June' => 'Juni',
        'July' => 'Juli',
        'August' => 'Agustus',
        'September' => 'September',
        'October' => 'Oktober',
        'November' => 'November',
        'December' => 'Desember',
    );

    $day = date('d');
    $month = date('F');
    $year = date('Y');
    $days = date('N');

?>

<!-- Sweetalert2 CSS -->
<link href="<?= base_url('assets') ?>/libs/sweetalert2/sweetalert3.min.css" rel="stylesheet" type="text/css" />

<div class="row">
    <div class="col-lg-12" style="min-width: 500px;max-width:1000px;">
        <div class="card">
            <div class="card-body">
                <div class="invoice-title">
                	<div class="d-print-none mt-3">
	                    <div class="float-end">
	                        <a onclick="window.print()" class="btn btn-sm btn-primary waves-effect waves-light me-1" target="_blank"><i class="bx bx-printer"></i> PRINT</a>
	                        <button onclick="history.back()" class="btn btn-sm btn-light waves-effect waves-light">KEMBALI</button>
	                    </div>
	                </div>
                    <div class="text-center">
                        <h5 class="mb-0 fs-5">PENGEMBALIAN MOBIL</h5>
                        <h5 class="mb-4 fs-6">NO. <?= $master->NOBUKTI ?></h5>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-12">
                        <table class="top-table">
                        	<tr class="text-top">
                                <td style="width: 200px">TANGGAL PENGAMBILAN</td>
                                <td style="width: 150px">:</td>
                                <td style="width: 250px;"><?= $master->TANGGAL ?></td>
                                <td style="width: 250px">TANGGAL PENGEMBALIAN</td>
                                <td style="width: 150px">:</td>
                                <td style="width: 250px;">
                                    <?php
                                        if($ref->NOBUKTI == "0005/III/FRP/PMB/2024"){
                                            echo $ref->TANGGALSERAH;
                                        }else{
                                            echo $ref->TANGGAL;
                                        }
                                    ?>
                                </td>
                            </tr>
                            <tr class="text-top">
                                <td style="width: 250px">NOMOR PENGEMBALIAN</td>
                                <td style="width: 150px">:</td>
                                <td style="width: 250px;"><?= $master->NOBUKTI ?></td>
                                <td style="width: 220px">NOMOR PENGAMBILAN</td>
                                <td style="width: 150px">:</td>
                                <td style="width: 250px;">
                                    <?php
                                        if($ref->NOBUKTI == "0005/III/FRP/PMB/2024"){
                                            echo $ref->NOBUKTISERAH;
                                        }else{
                                            echo $ref->NOBUKTI;
                                        }
                                    ?>
                                </td>
                            </tr>
                            <tr class="text-top">
                                <td style="width: 200px">NOMOR POLISI</td>
                                <td style="width: 150px">:</td>
                                <td style="width: 250px;"><?= $master->NOPOLISI ?></td>
                                <td style="width: 220px"></td>
                                <td style="width: 150px"></td>
                                <td style="width: 250px"></td>
                            </tr>
                        </table>
                        <div class="col-sm-12 mt-2">
                            <p class="mb-0"><b>DISERAHKAN OLEH :</b></p>
                            <table class="top-table">
                                <tr class="text-top">
                                    <td style="width: 200px">NIK SUPIR</td>
                                    <td style="width: 150px">:</td>
                                    <td style="width: 250px;"><?=  $master->NIKSUPIR ?></td>
                                    <td style="width: 250px">NAMA SUPIR</td>
                                    <td style="width: 150px">:</td>
                                    <td style="width: 250px;"><?= $master->NAMASUPIR ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-sm-12 mt-2">
	                        <p class="mb-0"><b>Kelengkapan Surat dan Kebersihan :</b></p>
	                        <div class="form-group">
	                            <input type="checkbox" class="form-check-input" id="check_stnk" <?= $master->STNK == "ADA" ? 'checked' : '' ?>>
	                            <label class="form-check-label me-3" for="check_kir"> <b>STNK</b></label>
	                            <input type="checkbox" class="form-check-input" id="check_kir" <?= $master->BUKUKIR == "ADA" ? 'checked' : '' ?>>
	                            <label class="form-check-label" for="check_gate"> <b>BUKU KIR</b></label>
	                            <input type="checkbox" class="form-check-input" id="check_gate" <?= $master->KARTUGATEPASS == "ADA" ? 'checked' : '' ?>>
	                            <label class="form-check-label" for="check_kebersihan"> <b>KARTU GATE PASS</b></label>
	                            <input type="checkbox" class="form-check-input" id="check_kebersihan" <?= $master->KEBERSIHANGENTONG == "BERSIH" ? 'checked' : '' ?>>
	                            <label class="form-check-label me-3" for="check_stnk"> <b>KEBERSIHAN GENTONG</b></label>
	                        </div>
	                    </div>
	                    <div class="col-sm-12 mt-3">
	                        <p class="mb-3"><b>DATA PERLENGKAPAN MOBIL</b></p>
	                    </div>
	                    <div class="col-sm-12 p-0">
                            <div class="table-responsive ms-2">
                                <table class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0 tableProduk">
                                    <thead>
                                        <tr height="2em">
                                            <th>KODE BARANG</th>
                                            <th class="text-center" style="width: 150px;">NAMA BARANG</th>
                                            <th class="text-center">QTY</th>
                                            <th class="text-center">QTY KEMBALI</th>
                                            <th>SATUAN</th>
                                            <th>KETERANGAN</th>
                                        </tr>
                                    </thead>
                                    <?php for($i=0; $i < count($perlengkapan); $i++)  : ?>
                                    <tbody>
                                        <tr height="10px">
	                                        <td style="height: 10px;"><?= $perlengkapan[$i]->KODEBARANG ?></td>
	                                        <td style="height: 10px;"><?= $perlengkapan[$i]->NAMABARANG ?></td>
	                                        <td style="height: 10px;"><?= $perlengkapan[$i]->QTY ?></td>
                                            <td style="height: 10px;"><?= $perlengkapan[$i]->QTYKEMBALI ?></td>
	                                        <td style="height: 10px;"><?= $perlengkapan[$i]->SATUAN ?></td>
	                                        <td style="height: 10px;"><?= $perlengkapan[$i]->KETERANGAN ?></td>
                                        </tr>
                                	</tbody>
                                	<?php endfor; ?>
                                </table>
                            </div>
                    	</div>
                    	<div class="col-sm-12 mt-3">
	                        <p class="mb-3"><b>DATA SERIAL BAN</b></p>
	                    </div>
                    	<div class="col-sm-12 p-0">
                            <div class="table-responsive ms-2">
                                <table class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0 tableProduk">
                                    <thead>
                                        <tr>
                                            <th>NAMA BARANG</th>
                                            <th class="text-center">SERIAL</th>
                                            <th class="text-center">KONDISI</th>
                                            <th>KETERANGAN</th>
                                        </tr>
                                    </thead>
                                    <?php for($i=0; $i < count($serial); $i++)  : ?>
                                    <tbody>
                                        <tr>
	                                        <td><?= $serial[$i]->NAMABARANG ?></td>
	                                        <td><?= $serial[$i]->SERIAL ?></td>
	                                        <td><?= $serial[$i]->KONDISI ?></td>
	                                        <td><?= $serial[$i]->KETERANGAN ?></td> 
                                        </tr>
                                	</tbody>
                                	<?php endfor; ?>
                                </table>
                            </div>
                    	</div>
                	</div>
                </div>	
                        <!-- <p class="mb-0 mt-5">Pekanbaru, <?= $day . ' ' . $monthArr[$month] . ' ' . $year ?></p> -->
                    <div class="row mb-3">
                        <div class="d-flex justify-content-between mb-3">
                            <div>Dibuat Oleh</div>
                            <div>Di Serahkan Oleh</div>
                            <div>Diterima Oleh</div>
                            <div>Diketahui Oleh</div>
                            <div>Diperiksa Oleh</div>
                        </div>
                        <div class="d-flex justify-content-between mb-3 me-3" >
                            <div><?= $master->TTD_PEMBUAT != NULL ? '<img src="' . $master->TTD_PEMBUAT . '" alt="" width="130">' : '<button id="btnSignaturePembuat" data-id="PEMBUAT" class="btn btn-soft-primary waves-effect waves-light d-print-none"><i class="bx bxs-pen"></i> Tanda Tangan</button>'?></div>
                            <div><?= $master->TTD_PENYERAH != NULL ? '<img src="' . $master->TTD_PENYERAH . '" alt="" width="150">' : '<button id="btnSignaturePenyerah" data-id="PENYERAH" class="btn btn-soft-primary waves-effect waves-light d-print-none"><i class="bx bxs-pen"></i> Tanda Tangan</button>'?></div>
                            <div><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAMgAAADICAYAAACtWK6eAAAAAXNSR0IArs4c6QAABTpJREFUeF7t1bGNw1AMBUG5NHWuUtSJDDi+M+CX7jg2Aw7/Qq/neZ7DjwCBPwVeAvEyCPwvIBCvg8AXAYF4HgQE4g0Q2AR8QTY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc3fBO77Pq7rOgTym5t/RwTO8/wE8gaLcyW5Wwe5UAAAAABJRU5ErkJggg==" style="width:60px;height:60px"></div>
                            <!-- <div><button id="btnSignaturePembuat" data-id="PEMBUAT" class="btn btn-soft-primary waves-effect waves-light"><i class="bx bxs-pen"></i> Tanda Tangan</button></div>
                            <div><button id="btnSignaturePenerima" data-id="PENERIMA" class="btn btn-soft-primary waves-effect waves-light"><i class="bx bxs-pen"></i> Tanda Tangan</button></div> -->
                            <div><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAMgAAADICAYAAACtWK6eAAAAAXNSR0IArs4c6QAABTpJREFUeF7t1bGNw1AMBUG5NHWuUtSJDDi+M+CX7jg2Aw7/Qq/neZ7DjwCBPwVeAvEyCPwvIBCvg8AXAYF4HgQE4g0Q2AR8QTY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc3fBO77Pq7rOgTym5t/RwTO8/wE8gaLcyW5Wwe5UAAAAABJRU5ErkJggg==" style="width:60px;height:60px"></div>
                            <div><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAMgAAADICAYAAACtWK6eAAAAAXNSR0IArs4c6QAABTpJREFUeF7t1bGNw1AMBUG5NHWuUtSJDDi+M+CX7jg2Aw7/Qq/neZ7DjwCBPwVeAvEyCPwvIBCvg8AXAYF4HgQE4g0Q2AR8QTY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc3fBO77Pq7rOgTym5t/RwTO8/wE8gaLcyW5Wwe5UAAAAABJRU5ErkJggg==" style="width:60px;height:60px"></div>
                            <div></div>
                            <div></div>
                        </div>
                        <div class="d-flex justify-content-between mb-3 me-3">
                            <div><u><?= $master->OPERAT ?></u>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</div>
                            <div><u><?= $ref->NAMASUPIR ?></u></div>
                            <div><u><p style="color: white !important">______________</p></u></div>
                            <div><u><p style="color: white !important">______________</p></u></div>
                            <div><u><p style="color: white !important">______________</p></u></div>
                        </div>
                    </div>
                    <!-- <div class="d-print-none mt-3">
	                    <div class="float-end">
	                        <a onclick="window.print()" class="btn btn-sm btn-primary waves-effect waves-light me-1" target="_blank"><i class="bx bx-printer"></i> PRINT</a>
	                        <button onclick="history.back()" class="btn btn-sm btn-light waves-effect waves-light">KEMBALI</button>
	                    </div>
	                </div> -->
                </div>


                
            </div>
        </div>
    </div>
</div>


<!-- signature modal -->
<form id="signatureForm" method="post" action="" class="needs-validation">
<div class="modal fade" id="signatureModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="signatureModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="signatureModalLabel">TANDA TANGAN</h5>
                    <button id="signatureCancelDraw" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div id="signatureData" class="modal-body">

                    <div class="wrapper m-auto">
                        <canvas id="signature-pad" class="signature-pad" width="400" height="200"></canvas>
                    </div>
                    

                </div>           

                <div class="modal-footer">
                    <input type="hidden" id="dataId" name="dataId">
                    <button id="btnSimpanDraw" type="button" class="btn btn-primary waves-effect waves-primary">SIMPAN</button>
                    <button id="clearDraw" type="button" class="btn btn-light waves-effect waves-light">RESET</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="<?= base_url('assets') ?>/libs/sweetalert2/sweetalert3.min.js"></script>
<script src="<?= base_url('assets/signature_pad/signature_pad.umd.js') ?>"></script>


<script type="text/javascript">
	var canvas = $('#signature-pad')[0];
	let clearDraw = $('#clearDraw');
	let saveDraw = $('#btnSimpanDraw');
	let signatureCancelDraw = $('#signatureCancelDraw');

	function resizeCanvas() {
	    var ratio =  Math.max(window.devicePixelRatio || 1, 1);
	    canvas.width = canvas.offsetWidth * ratio;
	    canvas.height = canvas.offsetHeight * ratio;
	    canvas.getContext("2d").scale(ratio, ratio);
	}

	var signaturePad = new SignaturePad(canvas, {
	  backgroundColor: 'rgb(255, 255, 255)' // necessary for saving image as JPEG; can be removed is only saving as PNG or SVG
	});

	clearDraw.click(function(e){
	    e.preventDefault();
	    signaturePad.clear();
	});

	function download(dataURL, filename) {
	  const blob = dataURLToBlob(dataURL);
	  const url = window.URL.createObjectURL(blob);

	  const a = document.createElement("a");
	  a.style = "display: none";
	  a.href = url;
	  a.download = filename;

	  document.body.appendChild(a);
	  a.click();

	  window.URL.revokeObjectURL(url);
	}

	function dataURLToBlob(dataURL) {
	  // Code taken from https://github.com/ebidel/filer.js
	  const parts = dataURL.split(';base64,');
	  const contentType = parts[0].split(":")[1];
	  const raw = window.atob(parts[1]);
	  const rawLength = raw.length;
	  const uInt8Array = new Uint8Array(rawLength);

	  for (let i = 0; i < rawLength; ++i) {
	    uInt8Array[i] = raw.charCodeAt(i);
	  }

	  return new Blob([uInt8Array], { type: contentType });
	}
	$('#btnSignaturePembuat').click(function(e){
	    e.preventDefault();

	    const dataId = $(this).data('id');
	    $('#dataId').val(dataId);


	    $('#signatureModal').modal('show');

	});
    $('#btnSignaturePenyerah').click(function(e){
        e.preventDefault();

        const dataId = $(this).data('id');
        $('#dataId').val(dataId);


        $('#signatureModal').modal('show');

    });


	$('#btnSignaturePenerima').click(function(e){
	    e.preventDefault();

	    const dataId = $(this).data('id');
	    $('#dataId').val(dataId);


	    $('#signatureModal').modal('show');

	});

	saveDraw.click(function(e){
	    e.preventDefault();

	    if (signaturePad.isEmpty()) {

	        Swal.fire({
	            title: 'Error!',
	            text: 'Tanda tangan terlebih dahulu',
	            icon: 'error',
	            showConfirmButton: false,
	            timer: 2000
	        });

	        return;
	    }
	    var dataSign = signaturePad.toDataURL('image/jpeg');
	    const noBukti = "<?= $master->NOBUKTI ?>";
	    const dataId = $('#dataId').val();

	    // console.log(dataSign, spjbId, dataId);

	    $.ajax({
	        url: '<?= base_url('SerahTerima/update_ttd_penyerahan') ?>',
	        method: 'POST',
	        data: {noBukti,dataSign,dataId},
	        dataType: 'JSON',
	        beforeSend: function(){
	            saveDraw.text('MEMPROSES');
	            saveDraw.prepend(iconLoad);
	            saveDraw.prop('disabled', true);
	        },
	    }).done( res => {

	        console.log(res);

	        if (!res.status){
	            Swal.fire({
	                title: 'Error!',
	                text: res.message,
	                icon: 'error',
	                showConfirmButton: false,
	                timer: 2000
	            });

	            saveDraw.empty();
	            saveDraw.prop('disabled', false);
	            saveDraw.text("SIMPAN");

	            return;
	        }

	        Swal.fire({
	            title: 'Success!',
	            text: res.message,
	            icon: 'success',
	            showConfirmButton: false,
	            timer: 2000
	        });
	        $('#signatureModal').modal('hide');
	        location.reload();

	        saveDraw.empty();
	        saveDraw.prop('disabled', false);
	        saveDraw.text("SIMPAN");
	                
	    });
	});


</script>