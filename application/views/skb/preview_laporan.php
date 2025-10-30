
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
  #kopSuratKiri,
  #kopSuratKanan, 
  .penanda,
  .frp-barcode{
    display: none;
  }
  /* .body-korp{
    font-size: 9px !important;
  } */

  .text-top{
    vertical-align: text-top;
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

    // if(count($dataReadymix) > 1){
    //     $i=1;
    //     foreach($dataReadymix as $row){
    //         $outputRD .= '
    //         <tr class="text-top">
    //             <td style="width: 200px;">Mutu Beton ' . $i . '</td>
    //             <td style="width: 10px;">:</td>
    //             <td>' . $row->nama_barang . '</td>
    //         </tr>
    //         ';
    //         $outputVolRD .= '
    //         <tr class="text-top">
    //             <td style="width: 200px;">Volume ' . $i . '</td>
    //             <td style="width: 10px;">:</td>
    //             <td>' . $row->qty_barang . ' ' . strtolower($row->satuan_barang) .'</td>
    //         </tr>
    //         ';
    //         $outputHrgRD .= '
    //         <tr class="text-top">
    //             <td style="width: 200px;">Harga Satuan Readymix ' . $i . '</td>
    //             <td style="width: 10px;">:</td>
    //             <td>Rp. ' . number_format($row->harga_barang, 0, ',','.') . ',-</td>
    //         </tr>
    //         ';
    //         $i++;
    //     }
    // }else{
    //     foreach($dataReadymix as $row){
    //         $outputRD .= '
    //         <tr class="text-top">
    //             <td style="width: 200px;">Mutu Beton</td>
    //             <td style="width: 10px;">:</td>
    //             <td>' . $row->nama_barang . '</td>
    //         </tr>
    //         ';
    //         $outputVolRD .= '
    //         <tr class="text-top">
    //             <td style="width: 200px;">Volume</td>
    //             <td style="width: 10px;">:</td>
    //             <td>' . $row->qty_barang . ' ' . strtolower($row->satuan_barang) .'</td>
    //         </tr>
    //         ';
    //         $outputHrgRD .= '
    //         <tr class="text-top">
    //             <td style="width: 200px;">Harga Satuan Readymix</td>
    //             <td style="width: 10px;">:</td>
    //             <td>Rp. ' . number_format($row->harga_barang, 0, ',','.') . ',-</td>
    //         </tr>
    //         ';
    //     }
    // }
    
// $strDonasi = '';

// if($master_spjb->kode_spjb == "0013/SPJB/FRP/PKU/XII/2022"){
//     $strDonasi = 
//     '<tr class="text-top">
//         <td style="width: 200px;">Donasi dari PT. Farika Riau Perkasa</td>
//         <td style="width: 10px;">:</td>
//         <td>Rp. 100.000.000,-</td>
//     </tr>';
// }
   

?>

<!-- Sweetalert2 CSS -->
<link href="<?= base_url('assets') ?>/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />

<div class="row">
    <div class="col-lg-12" style="min-width: 500px;max-width:1000px;">
        <div class="card">
            <div class="card-body">
                <div class="d-print-none mt-3">
                        <div class="float-end">
                            <!-- <a onclick="window.print()" class="btn btn-sm btn-primary waves-effect waves-light me-1" target="_blank"><i class="bx bx-printer"></i> PRINT</a> -->
                            <form id="previewSKB" method="post" action="<?= base_url('SKB/export') ?>" class="needs-validation">
                                <input type="hidden" id="tgl_awal" name="tgl_awal" class="form-control" value="<?= $tanggal_awal;?>">
                                <input type="hidden" id="tgl_akhir" name="tgl_akhir" class="form-control" value="<?= $tanggal_akhir;?>">
                                <input type="hidden" id="lokasi" name="lokasi" class="form-control" value="<?= $lokasi;?>">
                                <a onclick="window.print()" class="btn btn-sm btn-danger waves-effect waves-light me-1" target="_blank"><i class="bx bx-clipboard"></i> PDF</a>
                                <button id="submit" class="btn btn-sm btn-success waves-effect waves-light me-1"><i class="bx bxs-spreadsheet"></i> EXCEL</button>
                                <!-- <button onclick="history.back()" class="btn btn-sm btn-light waves-effect waves-light">KEMBALI</button> -->
                                <!-- <button id="submit" class="btn btn-danger btn-waves">PREVIEW <i class="bx bxs-printer"></i></button> -->
                            </form>
                            <!-- <button onclick="history.back()" class="btn btn-sm btn-light waves-effect waves-light">KEMBALI</button> -->
                        </div>
                    </div>
                <div class="invoice-title">
                    <div class="text-center">
                        <h2 class="mb-0 fs-5">LAPORAN SKB</h2>
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-sm-12">
                        <table class="top-table">
                            <tr class="text-top">
                                <td style="width: 200px;">PERIODE</td>
                                <td style="width: 10px;">:</td>
                                <td><?= date('d M, Y', strtotime($tanggal_awal));?> - <?= date('d M, Y', strtotime($tanggal_akhir));?> </td>
                            </tr>
                            <tr class="text-top">
                                <td style="width: 200px;">LOKASI</td>
                                <td style="width: 10px;">:</td>
                                <td><?= $lokasi;?></td>
                            </tr>
                            <tr class="text-top">
                                <td style="width: 200px;">KELENGKAPAN</td>
                                <td style="width: 10px;">:</td>
                                <td><?= $kelengkapan;?></td>
                            </tr>
                        </table>
                        <hr>
                        <table class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0 tableProduk">
                            <thead>
                                <tr>
                                    <th class="border-1 border-dark p-2 text-center">TANGGAL</th>
                                    <th class="border-1 border-dark p-2">NO. PENGANTAR</th>
                                    <th class="border-1 border-dark p-2 text-center">LOKASI</th>
                                    <th class="border-1 border-dark p-2 text-center">LOKASI TUJUAN</th>
                                    <th class="border-1 border-dark p-2 text-center">BARANG</th>
                                    <th class="border-1 border-dark p-2 text-center">BON</th>
                                    <th class="border-1 border-dark p-2 text-center">SKB</th>
                                    <th class="border-1 border-dark p-2 text-center">NO. PO</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; foreach($master_skb as $row) : ?>
                                    <?php if($kelengkapan == "SEMUA") : ?>
                                        <tr>
                                            <td class="border-1 border-dark p-2"><?= date('d M, Y', strtotime($row->TANGGAL)) ?></td>
                                            <td class="border-1 border-dark p-2"><?= $row->NOPENGANTAR ?></td>
                                            <td class="border-1 border-dark p-2"><?= $row->LOKASI ?></td>
                                            <td class="border-1 border-dark p-2"><?= $row->LOKASITUJUAN ?></td>
                                            <?php if($row->BARANG > 0) { ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-check-circle bx-sm"></i></td>
                                            <?php }else{ ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-x-circle bx-sm"></i></td>
                                            <?php }; ?>
                                            <?php if($row->BON > 0) { ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-check-circle bx-sm"></i></td>
                                            <?php }else{ ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-x-circle bx-sm"></i></td>
                                            <?php }; ?>
                                            <?php if($row->SKB > 0) { ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-check-circle bx-sm"></i></td>
                                            <?php }else{ ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-x-circle bx-sm"></i></td>
                                            <?php }; ?>
                                            <td class="border-1 border-dark p-2"><?= $row->NOPO ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <?php if($kelengkapan == "BELUM LENGKAP") : ?>
                                        <?php if($row->BARANG == "0"||$row->BON == "0"||$row->SKB == "0") : ?>
                                        <tr>
                                            <td class="border-1 border-dark p-2"><?= date('d M, Y', strtotime($row->TANGGAL)) ?></td>
                                            <td class="border-1 border-dark p-2"><?= $row->NOPENGANTAR ?></td>
                                            <td class="border-1 border-dark p-2"><?= $row->LOKASI ?></td>
                                            <td class="border-1 border-dark p-2"><?= $row->LOKASITUJUAN ?></td>
                                            <?php if($row->BARANG > 0) { ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-check-circle bx-sm"></i></td>
                                            <?php }else{ ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-x-circle bx-sm"></i></td>
                                            <?php }; ?>
                                            <?php if($row->BON > 0) { ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-check-circle bx-sm"></i></td>
                                            <?php }else{ ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-x-circle bx-sm"></i></td>
                                            <?php }; ?>
                                            <?php if($row->SKB > 0) { ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-check-circle bx-sm"></i></td>
                                            <?php }else{ ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-x-circle bx-sm"></i></td>
                                            <?php }; ?>
                                            <td class="border-1 border-dark p-2"><?= $row->NOPO ?></td>
                                        </tr>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <?php if($kelengkapan == "LENGKAP") : ?>
                                        <?php if($row->BARANG > 0 && $row->BON > 0 && $row->SKB > 0) : ?>
                                        <tr>
                                            <td class="border-1 border-dark p-2"><?= date('d M, Y', strtotime($row->TANGGAL)) ?></td>
                                            <td class="border-1 border-dark p-2"><?= $row->NOPENGANTAR ?></td>
                                            <td class="border-1 border-dark p-2"><?= $row->LOKASI ?></td>
                                            <td class="border-1 border-dark p-2"><?= $row->LOKASITUJUAN ?></td>
                                            <?php if($row->BARANG > 0) { ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-check-circle bx-sm"></i></td>
                                            <?php }else{ ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-x-circle bx-sm"></i></td>
                                            <?php }; ?>
                                            <?php if($row->BON > 0) { ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-check-circle bx-sm"></i></td>
                                            <?php }else{ ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-x-circle bx-sm"></i></td>
                                            <?php }; ?>
                                            <?php if($row->SKB > 0) { ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-check-circle bx-sm"></i></td>
                                            <?php }else{ ?>
                                                <td class="border-1 border-dark p-2 text-center"><i class="bx bxs-x-circle bx-sm"></i></td>
                                            <?php }; ?>
                                            <td class="border-1 border-dark p-2"><?= $row->NOPO ?></td>
                                        </tr>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php $no++; endforeach; ?>
                        </table>
                        <br>
                    </div>
                    
                    
                    <br>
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
<!-- end signature modal -->

<!-- Sweetalert2 JS -->
<script src="<?= base_url('assets') ?>/libs/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= base_url('assets/signature_pad/signature_pad.umd.js') ?>"></script>


<script type="text/javascript">

// var canvas = document.getElementById('signature-pad');
var canvas = $('#signature-pad')[0];
let clearDraw = $('#clearDraw');
let saveDraw = $('#btnSimpanDraw');
let signatureCancelDraw = $('#signatureCancelDraw');


// const iconLoad = '<i id="iconLoad" class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i>';
// const loader = '<div class="text-center"><div class="spinner-border text-primary m-1" role="status"><span class="sr-only">Loading...</span></div></div>';

// Adjust canvas coordinate space taking into account pixel ratio,
// to make it look crisp on mobile devices.
// This also causes canvas to be cleared.
function resizeCanvas() {
    // When zoomed out to less than 100%, for some very strange reason,
    // some browsers report devicePixelRatio as less than 1
    // and only part of the canvas is cleared then.
    var ratio =  Math.max(window.devicePixelRatio || 1, 1);
    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = canvas.offsetHeight * ratio;
    canvas.getContext("2d").scale(ratio, ratio);
}

// window.onresize = resizeCanvas;
// resizeCanvas();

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

// One could simply use Canvas#toBlob method instead, but it's just to show
// that it can be done using result of SignaturePad#toDataURL.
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

</script>