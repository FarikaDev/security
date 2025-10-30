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

@media screen and (max-width: 1000px) {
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
<link href="<?= base_url('assets') ?>/libs/choices.js/public/assets/styles/choices.min.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css') ?>">

<div class="row">
    <div class="col-12" style="max-width: 1160px;">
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
                    <table class="table table-hover dt-responsive table-nowrap align-middle mb-0 tableProduk">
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
                                        <div>
                                            <p class="mb-0 font-size-16"><b>SURAT PENGANTAR BARANG</b></p>
                                            <p class="mb-0 font-size-12">TANGGAL : <?= date('d M, Y', strtotime($master->TANGGAL)) ?></p>
                                            <p class="mb-0 font-size-12">NOMOR : <?= $master->NOPENGANTAR ?></p>
                                            <p class="mb-0 font-size-12">ASAL : <?= $master->LOKASI ?></p>
                                            <p class="mb-0 font-size-12">TUJUAN : <?= $master->LOKASITUJUAN ?></p>
                                        </div>
                                    </div>
                                </th>
                            </tr>
                            <tr>
                                <!-- <th colspan="2"><hr style="color:black;"></th> -->
                            </tr>
                        </thead>
                        <!-- <tbody>
                            <tr> -->
                                <!-- <td colspan="2"><p class="fw-bold py-3">Tagihan Kepada : <?= $master_invoice->bill_to ?></p></td> -->
                            <!-- </tr>
                        </tbody> -->
                    </table>
                    <table class="table table-hover table-bordered dt-responsive table-nowrap align-middle mb-0 tableProduk">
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
                                    <td class="border-1 border-dark p-2"><?= $row->KODEBARANG ?></td>
                                    <td class="border-1 border-dark p-2"><?= $row->NAMABARANG ?></td>
                                    <td class="border-1 border-dark p-2"><?= $row->NOPOLISI ?></td>
                                    <td class="border-1 border-dark p-2 text-end"><?= number_format($row->QTY, 0, ',', '.') ?></td>
                                    
                                </tr>
                            <?php $no++; endforeach; ?>
                    </table>
                    <br>
                    <div class="row mb-3">
                        <div class="d-flex justify-content-between mb-3">
                            <div>Operator</div>
                            <div>Dibawa Oleh</div>
                            <div>Diperiksa Oleh</div>
                            <div>Penerima</div>
                        </div>
                        <div class="d-flex justify-content-between mb-3 me-3" >
                            <div><?= $ttd_operator->STATUSOPERAT != NULL ? '<p class="fw-bold text-primary">SUDAH DI ACC</p>' : '<button id="btnSignatureOperator" data-id="OPERATOR" class="btn btn-soft-primary waves-effect waves-light d-print-none"><i class="bx bxs-like"></i> ACC OPERATOR</button>'?></div>
                            <div><?= $ttd_pembawa->STATUSSUPIR != NULL ? '<p class="fw-bold text-primary">SUDAH DI ACC</p>' : '<button id="btnSignaturePembawa" data-id="PEMBAWA" class="btn btn-soft-primary waves-effect waves-light d-print-none"><i class="bx bxs-like"></i> ACC PEMBAWA</button>'?></div>
                            <div>
                                <?php
                                    if($this->session->userdata('jabatan') == "SECURITY" AND $this->session->userdata('lokasi') == $master->LOKASITUJUAN){
                                        if($ttd_pemeriksa->STATUSPEMERIKSA != NULL){
                                            echo '<p class="fw-bold text-primary">SUDAH DI ACC</p>';
                                        }else{
                                            echo '<button id="btnSignaturePemeriksa" data-id="PEMERIKSA" class="btn btn-soft-primary waves-effect waves-light d-print-none"><i class="bx bxs-like"></i> ACC PEMERIKSA</button>';
                                        }
                                    }else{
                                        if($ttd_pemeriksa->STATUSPEMERIKSA != NULL){
                                            echo '<p class="fw-bold text-primary">SUDAH DI ACC</p>';
                                        }else{
                                            echo '<button class="btn btn-soft-primary waves-effect waves-light d-print-none"><i class="bx bxs-lock"></i> BELUM DIPERIKSA</button>';
                                        }
                                    }
                                ?>
                            </div>
                            <div><?= $ttd_penerima->STATUSPENERIMA != NULL ? '<p class="fw-bold text-primary">SUDAH DI ACC</p>' : '<button id="btnSignaturePenerima" data-id="PENERIMA" class="btn btn-soft-primary waves-effect waves-light d-print-none"><i class="bx bxs-like"></i> ACC PENERIMA</button>'?></div>
                        </div>
                        <div class="d-flex justify-content-between mb-3 me-3">
                            <!-- <div id="namaoperat"></div> -->
                            <div><?= $dataNama->OPERAT != null ? $dataNama->OPERAT : '<p style="color: white !important">______________</p>'?></div>
                            <div><?= $dataNama->SUPIR != null ? $dataNama->SUPIR : '<p style="color: white !important">______________</p>'?></div>
                            <div><?= $dataNama->NAMAPEMERIKSA != null ? $dataNama->NAMAPEMERIKSA : '<p style="color: white !important">______________</p>'?></div>
                            <div><?= $dataNama->PENERIMA != null ? $dataNama->PENERIMA : '<p style="color: white !important">______________</p>'?></div>
                            <!-- <div><u><?= $nikPenerima->NAMA ?></div> -->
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

<form id="accForm" method="post" action="" class="needs-validation">
<div class="modal fade" id="accModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="accModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="accModalLabel">OTORISASI <div id="jenisACC"></div></h5>
                    <!-- <button id="signatureCancelDraw" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                </div>
                <div class="modal-body">
                    <!-- <div class="row mb-3">
                        <label for="nomobil_list" class="col-sm-4 col-form-label">NIK</label>
                        <div class="col-sm-8">
                            <select name="nik_list" id="nik_list" class="form-select"></select>
                            <span id="nikErr" class="text-danger"></span>
                        </div>
                    </div> -->
                    <div class="row mb-3">
                        <label for="nomobil_list" class="col-sm-4 col-form-label">NIK</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nik_list" name="nik_list" style="background-color: #f9f9f9;" readonly>
                            <span id="namaErr" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="sn_unit" class="col-sm-4 col-form-label">NAMA</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nama" name="nama" style="background-color: #f9f9f9;" readonly>
                            <span id="namaErr" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">PASSWORD</label>
                        <div class="col-sm-8">
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" placeholder="Masukkan kata sandi anda">
                                <label for="checkBaru" class="form-check-label">
                                    <button class="btn btn-info" id="btn-show-password" title="Tampilkan Password" type="button" style="margin-right:10px"><i id="icon-show-password" class="fa fa-eye"></i></button>
                                </label>
                            </div>
                            <span id="passwordErr" class="text-danger"></span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <input type="hidden" id="idACC" name="idACC">
                    <label class="btn btn-primary waves-effect waves-light" id="btnOtoSKB"><i class="bx bx-lock"></i> OTORISASI</label>
                    <button id="btnTutupOto" type="button" class="btn btn-danger waves-effect waves-primary" style="background-color:red"><i class="bx bxs-x"></i> TUTUP</button>
                </div>
            </div>
        </div>
    </form>
</div>

<form id="accForm2" method="post" action="" class="needs-validation">
<div class="modal fade" id="accModal2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="accModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="accModalLabel">OTORISASI PEMERIKSA<div id="jenisACC"></div></h5>
                    <!-- <button id="signatureCancelDraw" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <label class="col-sm-8 col-form-label">PASSWORD</label>
                        <div class="col-sm-12">
                            <div class="input-group">
                                <input type="password" class="form-control" id="password2" placeholder="Masukkan kata sandi anda">
                                <label for="checkBaru" class="form-check-label">
                                    <button class="btn btn-info" id="btn-show-password2" title="Tampilkan Password" type="button" style="margin-right:20px"><i id="icon-show-password2" class="fa fa-eye"></i></button>
                                </label>
                            </div>
                            <span id="passwordErr" class="text-danger"></span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <input type="hidden" id="idACC2" name="idACC2">
                    <label class="btn btn-primary waves-effect waves-light" id="btnOtoSKB2"><i class="bx bx-lock"></i> OTORISASI</label>
                    <button id="btnTutupOto2" type="button" class="btn btn-danger waves-effect waves-primary" style="background-color:red"><i class="bx bxs-x"></i> TUTUP</button>
                </div>
            </div>
        </div>
    </form>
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

<script src="<?= base_url('assets') ?>/libs/sweetalert2/sweetalert2.min.js"></script>
<!-- choices js -->
<script src="<?= base_url('assets/libs/flatpickr/flatpickr.min.js') ?>"></script>

<script src="<?= base_url('assets') ?>/libs/choices.js/public/assets/scripts/choices.min.js"></script>

<script src="<?= base_url('assets') ?>/libs/glightbox/js/glightbox.min.js"></script>
<!-- choices -->
<script src="<?= base_url('assets') ?>/libs/choices.js/public/assets/scripts/choices.min.js"></script>

<script src="<?= base_url('assets/js/jquery-ui.min.js') ?>"></script>


<script type="text/javascript">
    var canvas = $('#signature-pad')[0];
    let clearDraw = $('#clearDraw');
    let saveDraw = $('#btnSimpanDraw');
    let btnOtoSKB = $('#btnOtoSKB');
    let btnOtoSKB2 = $('#btnOtoSKB2');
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
    signatureCancelDraw.click(function(e){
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
    // let choices;
    const listNIK = () => {
        let dataNikOP = '<?= $master->NIKOPERAT ?>';
        let dataNikSupir = '<?= $master->NIKSUPIR ?>';
        let dataNikTerima = '<?= $master->NIKPENERIMA ?>';
        let noPengantar = '<?=$master->NOPENGANTAR?>';

        $.ajax({
            url: '<?= base_url('SKB/nama_list2') ?>',
            method: 'GET',
            data: { noPengantar:noPengantar},
            dataType: 'JSON',
            beforeSend: () => {

            },
        }).done( res => {
            console.log(res);
            let htmlOP = '';
            let htmlSUPIR = '';
            let htmlPENERIMA = '';
            // let operat = res.data[0].OPERAT;
            if(dataNikOP != null){
                htmlOP = `<u>${operat}</u>`
                $('#namaoperat').html(htmlOP);
            }else{
                htmlOP = `<u><p style="color: white !important">______________</p></u>`
                $('#namaoperat').html(htmlOP);
            }

            // if (res.error){
            //     $('#nama').val('');
            // }

            // if (res.success){
            //     $('#nama').val(res.data[0].NAMA);
            // }
        });
        // $.ajax({
        //     url: '<?= base_url('SKB/list_nik') ?>',
        //     method: 'GET', 
        //     dataType: 'JSON',
        //     beforeSend: () => {}
        // }).done( res => {
        //     // console.log(res[0].KODEPERSON);
        //     var html = '<option value="">-- SILAHKAN PILIH NIK --</option>';

        //     for(i=0; i < res.length; i++){
        //         html += `<option value="${res[i].NIK}">${res[i].NIK}</option>`;
        //     }

        //     // console.log(html);

        //     $('#nik_list').html(html);
        //     choices = new Choices($('#nik_list')[0]);
        //     $('.choices').addClass('mb-0');
        //     // $('#kodeperson_list').selectpicker();
        // });
    }

    // listNIK();

    // const cmbNIKList = $('#nik_list');
    // cmbNIKList.on('change', function(e){
    //     e.preventDefault();

    //     let dataNikCode = $('#nik_list').val();


    //     $.ajax({
    //         url: '<?= base_url('SKB/nama_list') ?>',
    //         method: 'GET',
    //         data: { dataNikCode:dataNikCode },
    //         dataType: 'JSON',
    //         beforeSend: () => {

    //         },
    //     }).done( res => {
    //         // console.log(res);

    //         if (res.error){
    //             $('#nama').val('');
    //         }

    //         if (res.success){
    //             $('#nama').val(res.data[0].NAMA);
    //         }
    //     });

    // });
    $('#btnSignaturePembawa').click(function(e){
        e.preventDefault();

        const dataId = $(this).data('id');
        $('#idACC').val(dataId);
        $('#nik_list').val('<?= $master->NIKSUPIR ?>');
        let dataNikCode = $('#nik_list').val();


        $.ajax({
            url: '<?= base_url('SKB/nama_list') ?>',
            method: 'GET',
            data: { dataNikCode:dataNikCode },
            dataType: 'JSON',
            beforeSend: () => {

            },
        }).done( res => {
            // console.log(res);

            if (res.error){
                $('#nama').val('');
            }

            if (res.success){
                $('#nama').val(res.data[0].NAMA);
            }
        });


        $('#accModal').modal('show');

    });

    $('#btnSignaturePemeriksa').click(function(e){
        e.preventDefault();

        const dataId = $(this).data('id');
        $('#idACC2').val(dataId);


        $('#accModal2').modal('show');

    });
    $('#btnSignatureOperator').click(function(e){
        e.preventDefault();

        const dataId = $(this).data('id');
        $('#idACC').val(dataId);
        $('#nik_list').val('<?= $master->NIKOPERAT ?>');
        let dataNikCode = $('#nik_list').val();


        $.ajax({
            url: '<?= base_url('SKB/nama_list') ?>',
            method: 'GET',
            data: { dataNikCode:dataNikCode },
            dataType: 'JSON',
            beforeSend: () => {

            },
        }).done( res => {
            // console.log(res);

            if (res.error){
                $('#nama').val('');
            }

            if (res.success){
                $('#nama').val(res.data[0].NAMA);
            }
        });


        $('#accModal').modal('show');

    });


    $('#btnSignaturePenerima').click(function(e){
        e.preventDefault();

        const dataId = $(this).data('id');
        $('#idACC').val(dataId);
        $('#nik_list').val('<?= $master->NIKPENERIMA ?>');
        let dataNikCode = $('#nik_list').val();


        $.ajax({
            url: '<?= base_url('SKB/nama_list') ?>',
            method: 'GET',
            data: { dataNikCode:dataNikCode },
            dataType: 'JSON',
            beforeSend: () => {

            },
        }).done( res => {
            // console.log(res);

            if (res.error){
                $('#nama').val('');
            }

            if (res.success){
                $('#nama').val(res.data[0].NAMA);
            }
        });

        $('#accModal').modal('show');

    });
    // btnTutupOto
    $("#btnTutupOto").click(function(){
        $('#accForm')[0].reset();
        $('#accModal').modal('hide');
    });

    $("#btnTutupOto2").click(function(){
        $('#accForm2')[0].reset();
        $('#accModal2').modal('hide');
    });

    $("#btn-show-password").click(function(){
        showpassword();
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
    function showpassword(){
        var x = document.getElementById("password");
        if (x.type === "password") {
            x.type = "text";
            $("#icon-show-password").removeClass("fa-eye");
            $("#icon-show-password").addClass("fa-eye-slash");
        } else {
            x.type = "password";
            $("#icon-show-password").removeClass("fa-eye-slash");
            $("#icon-show-password").addClass("fa-eye");
        }
    }
    function showpassword2(){
        var x = document.getElementById("password2");
        if (x.type === "password") {
            x.type = "text";
            $("#icon-show-password2").removeClass("fa-eye");
            $("#icon-show-password2").addClass("fa-eye-slash");
        } else {
            x.type = "password";
            $("#icon-show-password2").removeClass("fa-eye-slash");
            $("#icon-show-password2").addClass("fa-eye");
        }
    }
    function validations(){
        let nik = $('#nik_list').val();
        let pass = $('#password').val();

        if(!nik){
            $('#nikErr').text('Pilih NIK karyawan terlebih dahulu');
            return false;
        }else{
            $('#nik').text('');
        }

        if(!pass){
            $('#passwordErr').text('Kata sandi tidak boleh kosong');
            return false;
        }else{
            $('#passwordErr').text('');
        }
        return true;
    }
    // btnOtoSKB
    btnOtoSKB.click(function(e){
        e.preventDefault();

        let validation = validations();
        let nik = $('#nik_list').val();
        let pass = $('#password').val();
        let id = $('#idACC').val();
        const noBukti = "<?= $master->NOPENGANTAR ?>";
        let btn = $(this);

        if(!validation){
            return;
        }


        $.ajax({
            url: '<?= base_url('SKB/otorisasi_skb') ?>',
            method: 'POST',
            data: {nik,pass,id,noBukti},
            dataType: 'JSON',
            beforeSend: function(){
                btn.text('memproses');
                btn.prepend(iconLoad);
                btn.prop('disabled', true);
            },
        }).done(res => {
            console.log(res);
            if(!res.status){
                Swal.fire({
                    title: 'Gagal!',
                    text: res.message,
                    icon: 'error',
                    showConfirmButton: false,
                    timer: 2000
                });
                btn.empty();
                btn.text('OTORISASI');
                btn.prop('disabled', false);
                return;
            }
            Swal.fire({
                title: 'Success!',
                text: res.message,
                icon: 'success',
                showConfirmButton: false,
                timer: 2000
            });
            // $('#accForm')[0].reset();
            // $('#accModal').modal('hide');
            location.reload();
            btn.empty();
            btn.text('OTORISASI');
            btn.prop('disabled', false);
            // window.location.href = res.redirect;
            // $('#username').val('');
            // $('#password').val('');
        });    
    });

    btnOtoSKB2.click(function(e){
        e.preventDefault();

        let pass = $('#password2').val();
        const noBukti = "<?= $master->NOPENGANTAR ?>";
        const loc = "<?= $master->LOKASITUJUAN ?>";
        let btn = $(this);

        if(!pass){
            $('#passwordErr2').text('Kata sandi tidak boleh kosong');
            return false;
        }else{
            $('#passwordErr2').text('');
        }


        $.ajax({
            url: '<?= base_url('SKB/otorisasi_skb2') ?>',
            method: 'POST',
            data: {pass,noBukti,loc},
            dataType: 'JSON',
            beforeSend: function(){
                btn.text('memproses');
                btn.prepend(iconLoad);
                btn.prop('disabled', true);
            },
        }).done(res => {
            console.log(res);
            if(!res.status){
                Swal.fire({
                    title: 'Gagal!',
                    text: res.message,
                    icon: 'error',
                    showConfirmButton: false,
                    timer: 2000
                });
                btn.empty();
                btn.text('OTORISASI');
                btn.prop('disabled', false);
                return;
            }
            Swal.fire({
                title: 'Success!',
                text: res.message,
                icon: 'success',
                showConfirmButton: false,
                timer: 2000
            });
            location.reload();
            btn.empty();
            btn.text('OTORISASI');
            btn.prop('disabled', false);
        });    
    });

</script>