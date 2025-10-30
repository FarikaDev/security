<!-- Sweetalert2 CSS -->
<link href="<?= base_url('assets') ?>/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<?php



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

?>

<style>
    .table-condensed>thead>tr>th, 
    .table-condensed>tbody>tr>th, 
    .table-condensed>tfoot>tr>th {
        padding: 1px;
    }
    .table-condensed>thead>tr>td, 
    .table-condensed>tbody>tr>td, 
    .table-condensed>tfoot>tr>td {
        padding: 1px;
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


</style>
<div class="row">
    <div class="col-12" style="max-width: 1100px;">
        <div class="card">
            <div class="card-body">
                <!-- <div class="invoice-title">
                    <div class="d-flex">
                        <div class="flex-shrink-0 me-2">
                            <img src="<?= base_url('assets/images/logo_frp_Indonesia.png') ?>" width="100" alt="">
                        </div>
                        <div class="fw-bold">
                            <p class="mb-0 font-size-16">PT. FARIKA RIAU PERKASA</p>
                            <p class="mb-0 font-size-12">Jl. Soekarno Hatta Komp. SKA, Ruko Blok E No. 62</p>
                            <p class="mb-0 font-size-12">Tel : (0761) 571655 - 571662, Fax : (0761) 571946</p>
                            <p class="mb-0 font-size-12">Pekanbaru 28294 - Riau</p>
                            <p class="mb-0 font-size-12">Indonesia</p>
                        </div>
                    </div>
                </div> -->
                <div class="table-responsive">
                    <table class="table table-condensed table-borderless table-nowrap mb-0">
                        <thead>
                            <tr>
                                <th>
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-2">
                                            <img src="<?= base_url('assets/images/logo_frp_Indonesia.png') ?>" width="100" alt="">
                                        </div>
                                        
                                        <div>
                                            <p class="mb-0 font-size-16">PT. FARIKA RIAU PERKASA</p>
                                            <p class="mb-0 font-size-12">Jl. Soekarno Hatta Komp. SKA, Ruko Blok E No. 62</p>
                                            <p class="mb-0 font-size-12">Tel : (0761) 571655 - 571662, Fax : (0761) 571946</p>
                                            <p class="mb-0 font-size-12">Pekanbaru 28294 - Riau</p>
                                            <p class="mb-0 font-size-12">Indonesia</p>
                                        </div>
                                    </div>
                                </th>
                                <th>
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 ms-2">
                                            <!-- <p>Tanggal : <?= $day . " " . $monthArr[$month] . " " . $year ?></p>
                                            <p>Nomor : <?= $master->NOPENGANTAR ?></p> -->
                                        </div>
                                        <div>
                                            <p class="mb-0 font-size-16"><b>SURAT PENGANTAR BARANG</b></p>
                                            <p class="mb-0 font-size-12">TANGGAL : <?= $day . " " . $monthArr[$month] . " " . $year ?></p>
                                            <p class="mb-0 font-size-12">NOMOR : <?= $master->NOPENGANTAR ?></p>
                                            <p class="mb-0 font-size-12">ASAL : <?= $master->LOKASI ?></p>
                                            <p class="mb-0 font-size-12">TUJUAN : <?= $master->LOKASITUJUAN ?></p>
                                        </div>
                                    </div>
                                </th>
                            </tr>
                            <tr>
                                <th colspan="2"><hr style="color:black;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <!-- <td colspan="2"><p class="fw-bold py-3">Tagihan Kepada : <?= $master_invoice->bill_to ?></p></td> -->
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table-condensed table-nowrap mb-0">
                        <thead>
                            <tr>
                                <th class="border-1 border-dark p-2 text-center">KODE BARANG</th>
                                <th class="border-1 border-dark p-2">NAMA BARANG</th>
                                <th class="border-1 border-dark p-2 text-center">NO POLISI</th>
                                <th class="border-1 border-dark p-2 text-end">QTY</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($detail as $row) : ?>
                                <tr>
                                    <!-- <td class="border-1 border-dark p-2 text-center"><?= $no ?></td> -->
                                    <td class="border-1 border-dark p-2"><?= $row->KODEBARANG ?></td>
                                    <td class="border-1 border-dark p-2"><?= $row->NAMABARANG ?></td>
                                    <td class="border-1 border-dark p-2"><?= $row->NOPOLISI ?></td>
                                    <td class="border-1 border-dark p-2 text-end"><?= number_format($row->QTY, 0, ',', '.') ?></td>
                                    <!-- <td class="border-1 border-dark p-2 text-end"><?= number_format($row->total_harga, 0, ',', '.') ?></td> -->
                                </tr>
                            <?php $no++; endforeach; ?>
                    </table>
                    <div class="row mb-3">
                        <div class="d-flex justify-content-between mb-3">
                            <div>Dibuat Oleh</div>
                            <div>Diterima Oleh</div>
                            <div>Diketahui Oleh</div>
                            <div>Diperiksa Oleh</div>
                        </div>
                        <div class="d-flex justify-content-between mb-3 me-3" >
                            <div><?= $ttd_penerima->TTDPENERIMA != NULL ? '<img src="' . $ttd_penerima->TTDPENERIMA . '" alt="" width="130">' : '<button id="btnSignaturePenerima" data-id="PENERIMA" class="btn btn-soft-primary waves-effect waves-light d-print-none"><i class="bx bxs-pen"></i> Tanda Tangan</button>'?></div>
                            <div><?= $ttd_pembawa->TTDPEMBAWA != NULL ? '<img src="' . $ttd_pembawa->TTDPEMBAWA . '" alt="" width="150">' : '<button id="btnSignaturePembawa" data-id="PEMBAWA" class="btn btn-soft-primary waves-effect waves-light d-print-none"><i class="bx bxs-pen"></i> Tanda Tangan</button>'?></div>
                            <div><?= $ttd_pemeriksa->TTDPEMERIKSA != NULL ? '<img src="' . $ttd_pemeriksa->TTDPEMERIKSA . '" alt="" width="150">' : '<button id="btnSignaturePemeriksa" data-id="PEMERIKSA" class="btn btn-soft-primary waves-effect waves-light d-print-none"><i class="bx bxs-pen"></i> Tanda Tangan</button>'?></div>
                            <div><?= $ttd_hormat->TTDHORMAT != NULL ? '<img src="' . $ttd_hormat->TTDHORMAT . '" alt="" width="150">' : '<button id="btnSignatureHormat" data-id="HORMAT" class="btn btn-soft-primary waves-effect waves-light d-print-none"><i class="bx bxs-pen"></i> Tanda Tangan</button>'?></div>
                            <!-- <div><button id="btnSignaturePembuat" data-id="PEMBUAT" class="btn btn-soft-primary waves-effect waves-light"><i class="bx bxs-pen"></i> Tanda Tangan</button></div>
                            <div><button id="btnSignaturePenerima" data-id="PENERIMA" class="btn btn-soft-primary waves-effect waves-light"><i class="bx bxs-pen"></i> Tanda Tangan</button></div> -->
                            <!-- <div><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAMgAAADICAYAAACtWK6eAAAAAXNSR0IArs4c6QAABTpJREFUeF7t1bGNw1AMBUG5NHWuUtSJDDi+M+CX7jg2Aw7/Qq/neZ7DjwCBPwVeAvEyCPwvIBCvg8AXAYF4HgQE4g0Q2AR8QTY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc3fBO77Pq7rOgTym5t/RwTO8/wE8gaLcyW5Wwe5UAAAAABJRU5ErkJggg==" style="width:60px;height:60px"></div>
                            <div><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAMgAAADICAYAAACtWK6eAAAAAXNSR0IArs4c6QAABTpJREFUeF7t1bGNw1AMBUG5NHWuUtSJDDi+M+CX7jg2Aw7/Qq/neZ7DjwCBPwVeAvEyCPwvIBCvg8AXAYF4HgQE4g0Q2AR8QTY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc1NQCCbm6mIgEAih7bmJiCQzc1UREAgkUNbcxMQyOZmKiIgkMihrbkJCGRzMxUREEjk0NbcBASyuZmKCAgkcmhrbgIC2dxMRQQEEjm0NTcBgWxupiICAokc2pqbgEA2N1MRAYFEDm3NTUAgm5upiIBAIoe25iYgkM3NVERAIJFDW3MTEMjmZioiIJDIoa25CQhkczMVERBI5NDW3AQEsrmZiggIJHJoa24CAtncTEUEBBI5tDU3AYFsbqYiAgKJHNqam4BANjdTEQGBRA5tzU1AIJubqYiAQCKHtuYmIJDNzVREQCCRQ1tzExDI5mYqIiCQyKGtuQkIZHMzFREQSOTQ1twEBLK5mYoICCRyaGtuAgLZ3ExFBAQSObQ1NwGBbG6mIgICiRzampuAQDY3UxEBgUQObc3fBO77Pq7rOgTym5t/RwTO8/wE8gaLcyW5Wwe5UAAAAABJRU5ErkJggg==" style="width:60px;height:60px"></div>
                            <div></div>
                            <div></div> -->
                        </div>
                        <div class="d-flex justify-content-between mb-3 me-3">
                            <div><u><?= $master->OPERAT ?></u></div>
                            <div><u><?= $master->NAMASUPIR ?></u></div>
                            <div><u><p style="color: white !important">______________</p></u></div>
                            <div><u><p style="color: white !important">______________</p></u></div>
                        </div>
                    </div>
                    <!-- <div class="d-print-none mt-3">
                        <button onclick="history.back()" class="btn btn-light btn-sm waves-effect waves-light">KEMBALI</button>
                        <button id="editInvoice" data-no="<?= $master_invoice->no_invoice ?>" class="btn btn-warning btn-sm waves-effect waves-light"><i class="bx bx-edit"></i> EDIT</button>
                        <?= $master_invoice->status_acc > 0 ? '<button onclick="window.print()" class="btn btn-info btn-sm waves-effect waves-light"><i class="bx bx-printer"></i> PRINT</button>' : '' ?>
                        <button id="btnCopyLink" class="btn btn-primary btn-sm waves-light waves-effect"><i class="bx bx-copy"></i> COPY</button>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end modal invoice produk -->

<form id="signatureForm" method="post" action="" class="needs-validation">
<div class="modal fade" id="signatureModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="signatureModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="signatureModalLabel">TANDA TANGAN</h5>
                    <button id="signatureCancelDraw" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div id="signatureData" class="modal-body">
                <div class="row mb-3">
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <p class="card-text">
                                                <input type="hidden" id="noPen" name="noPen" value="">
                                                <img id="imgPreview" name="imgPreview" class="rounded"  width="250" height="150" alt="gambar">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>           

                <div class="modal-footer">
                    <input type="hidden" id="dataId" name="dataId">
                    <label class="btn btn-primary waves-effect waves-light" for="imgFileEdit"><i class="bx bx-upload"></i> UPLOAD</label>
                    <input type="file" id="imgFileEdit" name="imgFileUp" style="display: none;">
                    <button id="btnSimpanDraw" type="button" class="btn btn-success waves-effect waves-primary">SIMPAN</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="<?= base_url('assets') ?>/libs/sweetalert2/sweetalert2.min.js"></script>
<!-- <script src="<?= base_url('assets/') ?>js/pages/two-step-verification.init.js"></script> -->
<!-- <script src="<?= base_url('assets') ?>/libs/sweetalert2/sweetalert3.min.js"></script> -->
<script src="<?= base_url('assets/signature_pad/signature_pad.umd.js') ?>"></script>

<script type="text/javascript">
    // const iconLoad = '<i id="iconLoad" class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i>';
    // const loader = '<div class="text-center"><div class="spinner-border text-primary m-1" role="status"><span class="sr-only">Loading...</span></div></div>';

    // const pageBody = $('body');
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
	    const noBukti = "<?= $master->NOPENGANTAR ?>";
	    const dataId = $('#dataId').val();

	    // console.log(dataSign, spjbId, dataId);

	    $.ajax({
	        url: '<?= base_url('SKB/update_ttd') ?>',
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