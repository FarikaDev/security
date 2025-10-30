<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <input id="txSearch" name="txSearch" type="text" class="form-control" placeholder="CARI NOMOR BUKTI/NIK SUPIR/NOMOR POLISI">
                <input id="1" name="1" type="text" class="form-control" style="background-color: white;border:1px white;cursor: default" readonly>
                <input id="2" name="2" type="text" class="form-control" style="background-color: white;border:1px white;cursor: default" readonly>
                <div class="flex-shrink-0">
                    <button type="button" class="btn btn-soft-primary waves-effect waves-light shadow" id="btnTambahPenyerahan"><i class="bx bx-plus-circle font-size-16 align-middle"></i> TAMBAH</button>
                </div>
                <!-- <div class="col-xl-10 col-md-12 col-sm-12">
                    <div id="containerSearch" class="input-group">
                        <input id="txSearch" name="txSearch" type="text" class="form-control" placeholder="CARI NOMOR BUKTI">
                        <button id="btnCari" class="btn btn-primary btn-waves waves-light">CARI</button>
                    </div>
                </div>
                <input id="2" name="2" type="text" class="form-control" style="background-color: white;border:1px white;cursor: default" readonly> 
                <div class="flex-shrink-0">
                    <button type="button" class="btn btn-soft-primary waves-effect waves-light shadow" id="btnTambahPenyerahan"><i class="bx bx-plus-circle font-size-16 align-middle"></i> TAMBAH</button>
                </div> -->
            </div>
            <div class="card-body px-0">
                <div class="table-responsive px-3" data-simplebar style="max-height: 600px;height:600px;">
                    <div id="showDataPenyerahan" class="row table-responsive">
                    </div>
                </div>                 
            </div>                     
        </div>                       
    </div>                       
</div>
<!-- modal serah terima -->
<form action="" id="penyerahanForm">
    <div id="penyerahanModal" class="modal fade" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true" aria-labelledby="penyerahanModalLabel">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">FORM PENYERAHAN</h5>
                    <button id="penyerahanModalClose" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    <div class="row mb-0">
                        <span class="col-sm-4"></span>
                        <div class="col-auto">
                            <input class="form-check-input" type="radio" id="rd_serah" name="jenis_form" value="serah" disabled>
                            <label for="rd_serah" class="form-check-label" disabled>SERAH TERIMA</label>
                        </div>
                        <div class="col-auto">
                            <input class="form-check-input" type="radio" id="rd_kembali" name="jenis_form" value="kembali" disabled>
                            <label for="rd_kembali" class="form-check-label" disabled>PENGEMBALIAN</label>
                        </div>
                    </div>
                    <div class="row mb-0">
                        <input type="hidden" class="form-control" id="jenis" name="jenis">
                    </div>
                    <div class="row mb-0">
                        <input type="hidden" class="form-control" id="no_bukti_new" name="no_bukti_new">
                    </div>
                    <br>

                    <div class="row mb-3">
                        <label for="no_bukti" class="col-sm-4 col-form-label">NOMOR BUKTI PENYERAHAN</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="no_bukti" name="no_bukti" readonly style="background-color: #f9f9f9;">
                            <span id="no_buktiErr" class="col-sm-8 text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="no_bukti2" class="col-sm-4 col-form-label">NOMOR BUKTI PENGEMBALIAN</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="no_bukti2" name="no_bukti2" readonly style="background-color: #f9f9f9;">
                            <span id="no_bukti2Err" class="col-sm-8 text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="no_buktiRef" class="col-sm-4 col-form-label">NOMOR BUKTI REFERENSI <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="no_buktiRef" name="no_buktiRef" placeholder="CARI NOMOR REFERENSI" readonly style="background-color: #f9f9f9;cursor:pointer;">
                            <span id="refErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="noPolisi" class="col-sm-4 col-form-label">NOMOR POLISI <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="noPolisi" name="noPolisi" placeholder="CARI NOMOR POLISI" readonly style="background-color: #f9f9f9;cursor:pointer;">
                            <span id="polisiErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="tgl_serah" class="col-sm-4 col-form-label">TANGGAL PENYERAHAN<span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <div class="input-group">
                                <input type="text" class="form-control" id="tgl_serah" name="tgl_serah">
                            </div>
                            <span id="tgl_serahErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="lokasi" class="col-sm-4 col-form-label">LOKASI <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <select name="lokasi" id="lokasi" class="form-select" ></select>
                            <span id="lokasiErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3 mt-3">
                        <div class="col-sm-12">
                            <p class="mb-0 text-muted fw-bold">DISERAHKAN DARI : </i></p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="nikSupir1" class="col-sm-4 col-form-label">NIK SUPIR <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nikSupir1" name="nikSupir1" readonly style="background-color: #f9f9f9;cursor:pointer;">
                            <span id="niksupir2Err" class="text-danger"></span>
                        </div>
                    </div>

                    

                    <div class="row mb-3">
                        <label for="namaSupir1" class="col-sm-4 col-form-label">NAMA SUPIR <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="namaSupir1" name="namaSupir1" readonly style="background-color: #f9f9f9;cursor:pointer;">
                            <span id="namasupir2Err" class="text-danger"></span>
                        </div>
                    </div>

                    <div id="div_supirPenerima">
                        <div class="row mb-3 mt-3">
                            <div class="col-sm-12">
                                <p class="mb-0 text-muted fw-bold">DISERAHKAN KEPADA : </i></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="nikSupir2" class="col-sm-4 col-form-label">NIK PENERIMA</label>
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <input type="text" id="nikSupir2" name="nikSupir2" class="form-control" readonly style="background-color: #f9f9f9;cursor:pointer" placeholder="CARI NIK PENERIMA"/>
                                </div>
                                <span id="namaupErr" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="namaSupir2" class="col-sm-4 col-form-label">NAMA PENERIMA<span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="namaSupir2" name="namaSupir2" readonly style="background-color: #f9f9f9;cursor:pointer;">
                                <span id="namasupirErr" class="text-danger"></span>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3 mt-3">
                        <div class="col-sm-12">
                            <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-truck fs-5 text-success"></i> DATA PERLENGKAPAN MOBIL <i class="bx bxs-truck fs-5 text-success"></i></p>
                        </div>
                    </div>
                    <div class="row mb-3" id="div_perlengkapan">
                        
                    </div>

                    <hr>

                    <div class="row mb-3 mt-3">
                        <div class="col-sm-12">
                            <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-truck fs-5 text-success"></i> DATA SERIAL BAN <i class="bx bxs-truck fs-5 text-success"></i></p>
                        </div>
                    </div>

                    <div id="showDataSerial"><p style="text-align:center">PILIH NOMOR MOBIL TERLEBIH DAHULU</p></div>

                    <div id="hiddenSerial"></div>

                    <hr>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">KELENGKAPAN SURAT</label>
                        <div class="col-sm-8">
                            <label for="cbx_stnk" class="col-auto me-3 mt-1"><input type="checkbox" id="cbx_stnk" name="cbx_stnk" class="form-check-input"> STNK</label>
                            <label for="cbx_kir" class="col-auto me-3 mt-1"><input type="checkbox" id="cbx_kir" name="cbx_kir" class="form-check-input"> BUKU KIR</label>
                            <label for="cbx_gate" class="col-auto me-3 mt-1"><input type="checkbox" id="cbx_gate" name="cbx_gate" class="form-check-input"> KARTU GATE PASS</label>
                        </div>
                    </div>

                    <div class="row mb-0">
                        <label for="kebersihan" class="col-sm-4 col-form-label">KEBERSIHAN GENTONG</label>
                        <div class="col-auto">
                            <input class="form-check-input" type="radio" id="rd_bersih" name="kebersihan" value="BERSIH">
                            <label for="rd_bersih" class="form-check-label">BERSIH</label>
                        </div>
                        <div class="col-auto">
                            <input class="form-check-input" type="radio" id="rd_tidak" name="kebersihan" value="KOTOR">
                            <label for="rd_tidak" class="form-check-label">TIDAK BERSIH</label>
                        </div>
                    </div>

                    <div class="row mb-0">
                        <input type="hidden" class="form-control" id="bersih" name="bersih">
                    </div>

                    <div class="row mb-3">
                        <label for="kebersihan_m3" class="col-form-label col-sm-4">JUMLAH BEKUAN</label>
                        <div class="col-sm-8">
                            <input type="text" id="kebersihan_m3" name="kebersihan_m3" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="" value="0">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="imgFile" class="col-sm-4 col-form-label">FOTO BUKTI</label>
                        <div class="col-sm-8">
                            <label for="imgFile">
                                <input type="hidden" id="bukti" name="bukti">
                                <img id="imgPreview" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" width="250" height="150" alt="gambar">
                            </label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4"></div>
                        <div class="custom-file col-sm-8">
                            <label for="imgFile" class="btn btn-outline-primary btn-sm waves-effect waves-light"><input type="file" id="imgFile" name="imgFile" accept="image/png, image/jpeg"><i class="bx bx-upload"></i> UPLOAD</label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="keterangan" class="col-form-label col-sm-4">KETERANGAN</label>
                        <div class="col-sm-8">
                            <textarea style="resize: none;" name="keterangan" id="keterangan" rows="4" class="form-control"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button id="btnSimpanpenyerahan" type="button" class="btn btn-primary waves-effect waves-light">SIMPAN</button>
                        <button id="btnCancelpenyerahan" type="button" class="btn btn-light">BATAL</button>
                    </div>

                </div>

            </div>
        </div>
    </div>
</form>
<!-- end modal serah terima -->
<div id="penyerahanCariModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalPenyerahanCariTitle" class="modal-title">FORM PENCARIAN <span class="text-primary" id="tipeCari"></span></h5>
                <button id="modalClosePenyerahanCari" type="button" class="btn-close"></button>
            </div>

            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <input type="text" id="txCari" name="txCari" class="form-control" placeholder="KETIK DISINI UNTUK MENCARI" />
                    </div>
                </div>
                <div id="showDataPenyerahanCari" class="table-responsive" style="max-height: 375px;height:375px;">
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    const btnTambahPenyerahan = $('#btnTambahPenyerahan');
    const penyerahanModalClose = $('#penyerahanModalClose');
    const btnCancelpenyerahan = $('#btnCancelpenyerahan');
    const penyerahanModal = $('#penyerahanModal');
    const rd_serah = $('#rd_serah');
    const rd_kembali = $('#rd_kembali');
    const div_supirPenerima = $('#div_supirPenerima');
    const penyerahanCariModal = $('#penyerahanCariModal');
    const modalClosePenyerahanCari = $('#modalClosePenyerahanCari');
    const btnPilihSupir = $('#btnPilihSupir');
    const btnSimpanpenyerahan = $('#btnSimpanpenyerahan');
    const rd_bersih = $('#rd_bersih');
    const rd_tidak = $('#rd_tidak');

    let globalTimeout = null;
    const loadData = () => {

        let txSearch = $('#txSearch').val();
        
        $.ajax({
            url: '<?= base_url('SerahTerima/get_all_record') ?>',
            method: 'GET',
            data: {txSearch},
            beforeSend: function(){
                $('#showDataPenyerahan').html(loader);
            }
        }).done(res => {
            $('#showDataPenyerahan').html(res);
        });
    }
    $('#txSearch').keyup(function(e){
        if (globalTimeout != null) {
            clearTimeout(globalTimeout);
        }
        globalTimeout = setTimeout(function() {
            globalTimeout = null;  
            if (e.key === "Enter") {
                loadData();
            }
        }, 200);    
    });

    loadData();

    const getLokasi = () =>{
        let html = '';
        $.ajax({
            url: '<?= base_url('penyerahan/get_lokasi') ?>',
            method: 'GET',
            dataType: 'JSON',
            beforeSend: function(){
                $('#lokasi').prop('disabled', true);
            }
        }).done(res => {
            $('#lokasi').prop('disabled', false);
            // html += `<option value="SEMUA">SEMUA</option>`;
            if(res){
                $.each(res, (i, v) => {
                    html += `<option value="${v.NAMALOKASI}">${v.NAMALOKASI}</option>`;
                });
            }

            $('#lokasi').html(html);
            // loadData();
        });
    }
    
    
    getLokasi();

    btnTambahPenyerahan.click(async function(e){
        e.preventDefault();
        genNomorSerahTerima();
        genNomorPengembalian();
        $('#jenis').val('SERAH');
        $('#rd_serah').prop('checked', true);
        $('#rd_kembali').prop('disabled', false);
        $('#rd_serah').prop('disabled', false);
        $('#bersih').val('BERSIH');
        $('#rd_bersih').prop('checked', true);
        btnSimpanpenyerahan.text('SIMPAN')
        penyerahanModal.modal('show');
        
    });

    rd_serah.click(function(e){
        genNomorSerahTerima();
        genNomorPengembalian();
        $('#jenis').val('SERAH');
        if(div_supirPenerima.children().length > 0){
            return;
        }
    });

    rd_kembali.click(function(e){
        $('#jenis').val('KEMBALI');
        $('#nikSupir2').val('');
        $('#namaSupir2').val('');
        genNomorSerahTerima();
        genNomorPengembalian();
    });

    rd_bersih.click(function(e){
        $('#bersih').val('BERSIH');
    });

    rd_tidak.click(function(e){
        $('#bersih').val('KOTOR');
    });

    let tglBerlaku = flatpickr('#tgl_serah', {
        minDate: new Date(),
        dateFormat: 'd-m-Y'
    });

    const genNomorSerahTerima = () => {

        $.ajax({
            url: '<?= base_url('SerahTerima/gen_kode_serah') ?>',
            method: 'GET',
            beforeSend:function(){
            },
        }).done(res => {
            $('#no_bukti').val(res);
        })
    }

    const genNomorPengembalian = () => {

        $.ajax({
            url: '<?= base_url('SerahTerima/gen_kode_pengembalian') ?>',
            method: 'GET',
            beforeSend:function(){
            },
        }).done(res => {
            $('#no_bukti2').val(res);
        })
    }

    penyerahanModalClose.click(function(e){
        e.preventDefault();
        imgContainer = null;
        $('#imgPreview').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        let html = '<p style="text-align:center">PILIH NOMOR MOBIL TERLEBIH DAHULU</p>';
        let html_serial = '';

        if($('#showDataSerial').children().length > 0){
            $('#showDataSerial').children().remove();
        }
        if($('#div_perlengkapan').children().length > 0){
            $('#div_perlengkapan').children().remove();
        }
        $('#showDataSerial').html(html);
        $('#hiddenSerial').html(html_serial);
        $('#checkManual').prop('disabled', true);

        $('#penyerahanForm')[0].reset();
        tglBerlaku.destroy();
        tglBerlaku = flatpickr('#tgl_serah', {
            minDate: new Date(),
            dateFormat: 'd-m-Y'
        });
        
        penyerahanModal.modal('hide');

    });

    btnCancelpenyerahan.click(function(e){
        e.preventDefault();
        penyerahanModalClose.click();
    });

    $('#no_buktiRef').on('dblclick', function(e){
        e.preventDefault();

        $('#penyerahanModal').modal('hide');
        $('#tipeCari').text('REFERENSI');
        $('#penyerahanCariModal').modal('show');
    });

    $('#nikSupir2').on('dblclick', function(e){
        e.preventDefault();
        if($("input[name='jenis_form']:checked").val() === "serah"){
            $('#penyerahanModal').modal('hide');
            $('#tipeCari').text('SUPIR');
            $('#penyerahanCariModal').modal('show');
        }else{
            return;
        }

        
    });

    penyerahanCariModal.on('show.bs.modal', function (e) {
        
        modalCari(null);

    });

    modalClosePenyerahanCari.click(function(e){
        e.preventDefault();
        imgContainer = null;
        $('#imgPreview').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');

        if($('#showDataPenyerahanCari').children().length > 0){
            $('#showDataPenyerahanCari').children().remove();
        }

        $('#checkManual').prop('checked', false);

        if($('#tipeCari').text() === "REFERENSI"){
            penyerahanCariModal.modal('hide');
            penyerahanModal.modal('show');
            $('#tipeCari').text('');
            $('#txCari').val('');
            return;
        }else if($('#tipeCari').text() === "SUPIR"){
            penyerahanCariModal.modal('hide');
            penyerahanModal.modal('show');
            $('#tipeCari').text('');
            $('#txCari').val('');
            return;
        }
    });

    const modalCari = (method) => {
        txCari = $('#txCari').val();
        tipeCari = $('#tipeCari').text();
        txMethod = method;

        $.ajax({
            url: '<?= base_url('SerahTerima/modal_cari') ?>',
            method: 'GET',
            data: {txCari,tipeCari,txMethod},
            beforeSend: function(){
                $('#showDataPenyerahanCari').html(loader);
            },
        }).done(res => {
            // console.log(res);
            $('#showDataPenyerahanCari').html(res);
        });
    }

    $('#txCari').keyup(function(e){
        // modalCari(null);

        if (e.key === "Enter") {
            if($('#tipeCari').text() === "SUPIR"){
                modalCari(true);
            }else if($('#tipeCari').text() === "REFERENSI"){
                modalCari(true);
            }
        }
    });
    pageBody.on('dblclick', '.rowCari', function(e){
        e.preventDefault();
        
        let search = $(this).data('search');
        let title = $(this).data('title');
        let value = $(this).data('value');
        let nik = $(this).data('nik');
        let nama = $(this).data('nama');
        let stnk = $(this).data('stnk');
        let kir = $(this).data('kir');
        let gate = $(this).data('gate');
        let kg = $(this).data('kg');
        let kgm = $(this).data('kgm');
        let html = "";
        let html_serial = "";
        let html_perlengkapan = "";
        $('#checkManual').prop('disabled', false);

        if(search === "REFERENSI"){
            $.ajax({
                url: '<?= base_url('SerahTerima/get_serial') ?>',
                method: 'GET',
                data: {title,value},
                dataType: 'JSON',
                beforeSend: function(){
                    $('#showDataSerial').html(loader);
                },
            }).done(res => {
                console.log(res);
                if(res.output.stats === "1"){
                    $('#penyerahanCariModal').modal('hide');
                    $('#tipeCari').text('');
                    $('#txCari').val('');
                    $('#no_buktiRef').val('');
                    $('#noPolisi').val('');
                    html = '<p style="text-align:center">PILIH NOMOR MOBIL TERLEBIH DAHULU</p>';
                    $('#showDataSerial').html(html);
                    Swal.fire({
                        title: 'Gagal!',
                        text: res.output.message,
                        icon: 'error',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    penyerahanModal.modal("show");
                }else if(res.output.stats === "2"){
                    if(res.perlengkapan.length > 0){
                        $.each(res.perlengkapan, (i, v) => {
                            html_perlengkapan += 
                            `
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="row g-0 align-items-center">
                                            <div class="col-md-12">
                                                <div class="card-body">
                                                    <h5 class="card-title">${v.NAMABARANG}</h5>
                                                    <p class="card-text">
                                                        <input type="hidden" id="kodebarang" name="kodebarang[]" value="${v.KODEBARANG}">
                                                        <input type="hidden" id="namabarang" name="namabarang[]" value="${v.NAMABARANG}">
                                                        <input type="hidden" id="satuan" name="satuan[]" value="${v.SATUAN}">
                                                        <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="${v.QTY}" readonly>
                                                    </p>
                                                    <h5 class="card-title">QTY SEKARANG</h5>
                                                    <p class="card-text">
                                                        <input type="text" id="qty_now" name="qty_now[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="${v.QTY}">
                                                    </p>
                                                    <p class="card-text">
                                                        <input type="text" id="ket" name="ket[]" class="form-control" placeholder="KETERANGAN" value="">
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    }
                    if(res.tes.length > 0){
                        $.each(res.tes, (i,v)=>{
                            html_serial +=
                            `
                                <input type="hidden" id="tgl_serial" name="tgl_serial[]" value="${v.TANGGAL}">
                                <input type="hidden" id="kode_serial" name="kode_serial[]" value="${v.KODEBARANG}">
                                <input type="hidden" id="bukti_serial" name="bukti_serial[]" value="${v.NOBUKTI}">
                                <input type="hidden" id="barang_serial" name="barang_serial[]" value="${v.NAMABARANG}">
                                <input type="hidden" id="serial" name="serial[]" value="${v.SERIAL}">
                                <input type="hidden" id="status_serial" name="status_serial[]" value="${v.STATUS}">
                                <input type="hidden" id="barang_serial" name="kondisi_serial[]" value="${v.KONDISI}">
                                <input type="hidden" id="ket_serial" name="ket_serial[]" value="${v.KETERANGAN}">
                            `;
                        });
                    }
                    html+=
                    `
                    <div class="row mb-0">
                        <div class="col-sm-12 table-responsive">
                            <table class="table table-bordered dt-responsive align-middle table-nowrap w-100">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">NAMA BARANG</th>
                                        <th class="text-center">SERIAL</th>
                                        <th class="text-center">KONDISI</th>
                                        <th class="text-center">KETERANGAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    if(res.tes.length > 0 ){
                        $.each(res.tes, (i, v) => {
                            html += 
                            `
                            <tr>
                                <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.NAMABARANG}</p></td>
                                <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.SERIAL}</p></td>
                                <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.KONDISI}</p></td>
                                <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.KETERANGAN}</p></td>
                            </tr>
                            `;
                                });
                    }else{
                            html +=
                            `
                            <tr>
                                <td colspan="5" class="text-center">TIDAK ADA DATA SERIAL</td>
                            </tr>
                            `;
                    }
                    html += 
                    `
                    </tbody>
                    </table>
                    </div>
                    </div>
                    `;
                    $('#no_buktiRef').val(title);
                    $('#noPolisi').val(value);
                    if(stnk === "ADA"){
                        $('#cbx_stnk').prop('checked', true);    
                    }else{
                        $('#cbx_stnk').prop('checked', false);    
                    }
                    if(kir === "ADA"){
                        $('#cbx_kir').prop('checked', true);    
                    }else{
                        $('#cbx_kir').prop('checked', false);    
                    }
                    if(kir === "ADA"){
                        $('#cbx_gate').prop('checked', true);    
                    }else{
                        $('#cbx_gate').prop('checked', false);    
                    }
                    if(kg === "BERSIH"){
                        $('#rd_bersih').prop('checked', true);
                        $('#bersih').val('BERSIH');
                    }else{
                        $('#rd_tidak').prop('checked', true);
                        $('#bersih').val('KOTOR');  
                    }
                    $('#kebersihan_m3').val(kgm);
                    $('#nikSupir1').val(nik);
                    $('#namaSupir1').val(nama);   
                    $('#showDataSerial').html(html);
                    $('#hiddenSerial').html(html_serial);
                    $('#div_perlengkapan').html(html_perlengkapan);
                    $('#penyerahanCariModal').modal('hide');
                    $('#tipeCari').text('');
                    $('#txCari').val('');
                    penyerahanModal.modal("show");
                }
            }); 
        }else if(search === "SUPIR"){
            $('#nikSupir2').val(title);
            $('#namaSupir2').val(value);
            $('#penyerahanCariModal').modal('hide');
            $('#tipeCari').text('');
            $('#txCari').val('');
            penyerahanModal.modal("show");
        }
    });

    btnSimpanpenyerahan.click(function(e){
        e.preventDefault();

        const btn = $(this);
        const txBtn = $(this).text();
        const form = $('#penyerahanForm');
        // let dummyImage = "<?= base_url('assets/images/idcard_placeholder.png')?>";

        // if(!$('#no_bukti').val()){
        //     $('#no_buktiErr').text('NOMOR BUKTI TIDAK MUNCUL, MOHON ULANGI');
        //     return;
        // }else{
        //     $('#no_buktiErr').text('');
        // }

        if(!$('#no_bukti2').val()){
            $('#no_bukti2Err').text('NOMOR BUKTI TIDAK MUNCUL, MOHON ULANGI');
            return;
        }else{
            $('#no_bukti2Err').text('');
        }
        

        if(!$('#tgl_serah').val()){
            $('#tgl_serahErr').text('TANGGAL PENYERAHAN TIDAK BOLEH KOSONG');
            return;
        }else{
            $('#tgl_serahErr').text('');
        }
        
        if($('#jenis').val() === 'SERAH'){
            if(!$('#nikSupir2').val()){
                $('#niksupir2Err').text('NIK SUPIR TIDAK BOLEH KOSONG');
                return;
            }
            if(!$('#no_bukti').val()){
                $('#no_buktiErr').text('NOMOR BUKTI TIDAK MUNCUL, MOHON ULANGI');
                return;
            }else{
                $('#no_buktiErr').text('');
            }
        }



        if(txBtn === "SIMPAN"){
            $.ajax({
                url: '<?= base_url('SerahTerima/simpan_penyerahan') ?>',
                method: 'POST',
                data: $('#penyerahanForm').serialize(),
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
                    btn.prop('disabled', false);
                    btn.text('SIMPAN');
                    penyerahanModalClose.click();
                    loadData();
                    return;
                }

                Swal.fire({
                    title: 'Success!',
                    text: res.message,
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 2000
                });
                btn.empty();
                btn.prop('disabled', false);
                btn.text('SIMPAN');
                penyerahanModalClose.click();
                loadData();
            });

        }

        if(txBtn === "UBAH"){
            
            $.ajax({
                url: '<?= base_url('SerahTerima/ubah_penyerahan') ?>',
                method: 'POST',
                data: $('#penyerahanForm').serialize(),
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
                    btn.prop('disabled', false);
                    btn.text('SIMPAN');
                    penyerahanModalClose.click();
                    loadData();
                    return;
                }

                
                Swal.fire({
                    title: 'Success!',
                    text: res.message,
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 2000
                });
                btn.empty();
                btn.prop('disabled', false);
                btn.text('SIMPAN');
                penyerahanModalClose.click();
                loadData();
            });
        }
    });
    pageBody.on('click', '.btnEdit', function(e){
        e.preventDefault();

        // const kodeSPJB = $(this).data('no');
        let currRow = $(this).closest('tr');
        let nomorBukti = currRow.find('td:eq(1)').text();
        let nomorMobil = currRow.find('td:eq(3)').text();

        let dollarUSLocale = Intl.NumberFormat('en-US');
        let html = '';
        let html_serial = '';
        let html_serial2 = '';
        $.ajax({
            url: '<?= base_url('SerahTerima/get_penyerahan_by_id') ?>',
            method: 'GET',
            data: {nomorBukti,nomorMobil},
            dataType: 'JSON',
            beforeSend: function(){

            },
        }).done(res => {
            //MASTER
            $('#no_bukti').val(res.master_perlengkapan_new.NOBUKTI);
            $('#no_bukti2').val(res.master.NOBUKTI);
            $('#no_buktiRef').val(res.master_perlengkapan.NOBUKTI);
            $('#tgl_serah').val(res.master.TANGGAL);
            $('#noPolisi').val(res.master.NOPOLISI);
            $('#nikSupir1').val(res.master_perlengkapan.NIKSUPIR);
            $('#namaSupir1').val(res.master_perlengkapan.NAMASUPIR);
            $('#keterangan').val(res.master.KETERANGAN);
            if(res.jenis.NOPENYERAHAN === null || res.jenis.NOPENYERAHAN === ''){
                $('#rd_kembali').prop('checked', true);
                $('#rd_kembali').prop('disabled', true);
                $('#rd_serah').prop('disabled', true);
                $('#jenis').val('KEMBALI');
            }else{
                $('#rd_serah').prop('checked', true);
                $('#rd_kembali').prop('disabled', true);
                $('#rd_serah').prop('disabled', true);
                $('#jenis').val('SERAH');
                $('#nikSupir2').val(res.master_perlengkapan_new.NIKSUPIR);
                $('#namaSupir2').val(res.master_perlengkapan_new.NAMASUPIR);
            }
            if(res.master.STNK === "ADA"){
                $('#cbx_stnk').prop('checked', true);    
            }else{
                $('#cbx_stnk').prop('checked', false);    
            }
            if(res.master.BUKUKIR === "ADA"){
                $('#cbx_kir').prop('checked', true);    
            }else{
                $('#cbx_kir').prop('checked', false);    
            }
            if(res.master.KARTUGATEPASS === "ADA"){
                $('#cbx_gate').prop('checked', true);    
            }else{
                $('#cbx_gate').prop('checked', false);    
            }
            if(res.master.KEBERSIHANGENTONG === "BERSIH"){
                $('#rd_bersih').prop('checked', true);
                $('#bersih').val('BERSIH');
            }else{
                $('#rd_tidak').prop('checked', true);
                $('#bersih').val('KOTOR');  
            }
            $('#lokasi').val(res.master.LOKASI);
            // $('#lokasi').val(res.master.LOKASI);
            imgContainer = res.master.FOTOBUKTI;
            $('#imgPreview').attr('src', imgContainer);
            $('#kebersihan_m3').val(res.master.KEBERSIHANGENTONGM3);
            if(res.perlengkapan.length > 0){
                $.each(res.perlengkapan, (i, v) => {
                   
                    html += 
                    `
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">${v.NAMABARANG}</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="${v.KODEBARANG}">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="${v.NAMABARANG}">
                                                <input type="hidden" id="satuan" name="satuan[]" value="${v.SATUAN}">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="${Number(v.QTY)}" readonly>
                                            </p>
                                            <h5 class="card-title">QTY SEKARANG</h5>
                                            <p class="card-text">
                                                <input type="text" id="qty_now" name="qty_now[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="${Number(v.QTYKEMBALI)}">
                                            </p>
                                            <p class="card-text">
                                                <input type="text" id="ket" name="ket[]" class="form-control" placeholder="KETERANGAN" value="">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            html_serial+=
            `
             <div class="row mb-0">
                <div class="col-sm-12 table-responsive">
                    <table class="table table-bordered dt-responsive align-middle table-nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">NAMA BARANG</th>
                                <th class="text-center">SERIAL</th>
                                <th class="text-center">KONDISI</th>
                                <th class="text-center">KETERANGAN</th>
                            </tr>
                        </thead>
                        <tbody>   
            `;
            $.each(res.serial, (i, v) => {
                html_serial += 
                `
                <tr>
                    <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.NAMABARANG}</p></td>
                    <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.SERIAL}</p></td>
                    <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.KONDISI}</p></td>
                    <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.KETERANGAN}</p></td>
                </tr>
                `;
                html_serial2 +=
                `
                <input type="hidden" id="tgl_serial" name="tgl_serial[]" value="${v.TANGGAL}">
                <input type="hidden" id="kode_serial" name="kode_serial[]" value="${v.KODEBARANG}">
                <input type="hidden" id="bukti_serial" name="bukti_serial[]" value="${v.NOBUKTI}">
                <input type="hidden" id="barang_serial" name="barang_serial[]" value="${v.NAMABARANG}">
                <input type="hidden" id="serial" name="serial[]" value="${v.SERIAL}">
                <input type="hidden" id="status_serial" name="status_serial[]" value="${v.STATUS}">
                <input type="hidden" id="barang_serial" name="kondisi_serial[]" value="${v.KONDISI}">
                <input type="hidden" id="ket_serial" name="ket_serial[]" value="${v.KETERANGAN}">
                `;
            });
            html_serial += 
            `
            </tbody>
            </table>
            </div>
            </div>
            `;
            $('#showDataSerial').html(html_serial);
            $('#hiddenSerial').html(html_serial2);
            $('#div_perlengkapan').html(html);
            btnSimpanpenyerahan.text('UBAH')
            penyerahanModal.modal('show');
        });

    });
    pageBody.on('click', '.btnEdit2', function(e){
        e.preventDefault();

        // const kodeSPJB = $(this).data('no');
        let currRow = $(this).closest('tr');
        let nomorBukti = currRow.find('td:eq(1)').text();
        let nomorMobil = currRow.find('td:eq(3)').text();

        let dollarUSLocale = Intl.NumberFormat('en-US');
        let html = '';
        let html_serial = '';
        let html_serial2 = '';
        $.ajax({
            url: '<?= base_url('SerahTerima/get_pengembalian_by_id') ?>',
            method: 'GET',
            data: {nomorBukti,nomorMobil},
            dataType: 'JSON',
            beforeSend: function(){

            },
        }).done(res => {
            //MASTER
            $('#no_bukti').val('');
            $('#no_bukti2').val(res.master.NOBUKTI);
            $('#no_buktiRef').val(res.master_perlengkapan.NOBUKTI);
            $('#tgl_serah').val(res.master.TANGGAL);
            $('#noPolisi').val(res.master.NOPOLISI);
            $('#nikSupir1').val(res.master_perlengkapan.NIKSUPIR);
            $('#namaSupir1').val(res.master_perlengkapan.NAMASUPIR);
            $('#keterangan').val(res.master.KETERANGAN);
            if(res.jenis.NOPENYERAHAN === null || res.jenis.NOPENYERAHAN === ''){
                $('#rd_kembali').prop('checked', true);
                $('#rd_kembali').prop('disabled', true);
                $('#rd_serah').prop('disabled', true);
                $('#jenis').val('KEMBALI');
            }else{
                $('#rd_serah').prop('checked', true);
                $('#rd_serah').prop('disabled', true);
                $('#rd_serah').prop('disabled', true);
                $('#jenis').val('SERAH');
            }
            if(res.master.STNK === "ADA"){
                $('#cbx_stnk').prop('checked', true);    
            }else{
                $('#cbx_stnk').prop('checked', false);    
            }
            if(res.master.BUKUKIR === "ADA"){
                $('#cbx_kir').prop('checked', true);    
            }else{
                $('#cbx_kir').prop('checked', false);    
            }
            if(res.master.KARTUGATEPASS === "ADA"){
                $('#cbx_gate').prop('checked', true);    
            }else{
                $('#cbx_gate').prop('checked', false);    
            }
            if(res.master.KEBERSIHANGENTONG === "BERSIH"){
                $('#rd_bersih').prop('checked', true);
                $('#bersih').val('BERSIH');
            }else{
                $('#rd_tidak').prop('checked', true);
                $('#bersih').val('KOTOR');  
            }
            $('#lokasi').val(res.master.LOKASI);
            // $('#lokasi').val(res.master.LOKASI);
            imgContainer = res.master.FOTOBUKTI;
            $('#imgPreview').attr('src', imgContainer);
            $('#kebersihan_m3').val(res.master.KEBERSIHANGENTONGM3);
            if(res.perlengkapan.length > 0){
                $.each(res.perlengkapan, (i, v) => {
                   
                    html += 
                    `
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">${v.NAMABARANG}</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="${v.KODEBARANG}">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="${v.NAMABARANG}">
                                                <input type="hidden" id="satuan" name="satuan[]" value="${v.SATUAN}">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="${Number(v.QTY)}" readonly>
                                            </p>
                                            <h5 class="card-title">QTY SEKARANG</h5>
                                            <p class="card-text">
                                                <input type="text" id="qty_now" name="qty_now[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="${Number(v.QTYKEMBALI)}">
                                            </p>
                                            <p class="card-text">
                                                <input type="text" id="ket" name="ket[]" class="form-control" placeholder="KETERANGAN" value="">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            html_serial+=
            `
             <div class="row mb-0">
                <div class="col-sm-12 table-responsive">
                    <table class="table table-bordered dt-responsive align-middle table-nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">NAMA BARANG</th>
                                <th class="text-center">SERIAL</th>
                                <th class="text-center">KONDISI</th>
                                <th class="text-center">KETERANGAN</th>
                            </tr>
                        </thead>
                        <tbody>   
            `;
            $.each(res.serial, (i, v) => {
                html_serial += 
                `
                <tr>
                    <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.NAMABARANG}</p></td>
                    <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.SERIAL}</p></td>
                    <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.KONDISI}</p></td>
                    <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.KETERANGAN}</p></td>
                </tr>
                `;
                html_serial2 +=
                `
                <input type="hidden" id="tgl_serial" name="tgl_serial[]" value="${v.TANGGAL}">
                <input type="hidden" id="kode_serial" name="kode_serial[]" value="${v.KODEBARANG}">
                <input type="hidden" id="bukti_serial" name="bukti_serial[]" value="${v.NOBUKTI}">
                <input type="hidden" id="barang_serial" name="barang_serial[]" value="${v.NAMABARANG}">
                <input type="hidden" id="serial" name="serial[]" value="${v.SERIAL}">
                <input type="hidden" id="status_serial" name="status_serial[]" value="${v.STATUS}">
                <input type="hidden" id="barang_serial" name="kondisi_serial[]" value="${v.KONDISI}">
                <input type="hidden" id="ket_serial" name="ket_serial[]" value="${v.KETERANGAN}">
                `;
            });
            html_serial += 
            `
            </tbody>
            </table>
            </div>
            </div>
            `;
            $('#showDataSerial').html(html_serial);
            $('#hiddenSerial').html(html_serial2);
            $('#div_perlengkapan').html(html);
            btnSimpanpenyerahan.text('UBAH')
            penyerahanModal.modal('show');
        });

    });
    const imgToBase64 = (fileInput) => {
        let image_file = fileInput.files[0];
        let reader = new FileReader();
        reader.readAsDataURL(image_file);

        reader.onload = (event) => {
            let image_url = event.target.result;
            let image = $('#imgPreview')[0];
            $('#imgPreview').attr('src', image_url);

            image.onload = (e) => {
                let canvas = document.createElement('canvas');
                canvas.width = 250;
                canvas.height = 150;

                const context = canvas.getContext("2d");
                context.drawImage(image, 0, 0, canvas.width, canvas.height);

                let new_image_url = context.canvas.toDataURL("image/jpeg", 90);
                imgContainer = new_image_url;
                $('#bukti').val(imgContainer);
            }
        }
    }

    $('#imgFile').change(function(e){
        imgToBase64(this);
    });
</script>