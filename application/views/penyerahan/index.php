<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <!-- <input id="txSearch" name="txSearch" type="text" class="form-control" placeholder="CARI NOMOR BUKTI">
                <select name="nama_barang" id="nama_barang" class="form-select" ></select>
                <input id="1" name="1" type="text" class="form-control" style="background-color: white;border:1px white;cursor: default" readonly>
                <input id="2" name="2" type="text" class="form-control" style="background-color: white;border:1px white;cursor: default" readonly> -->
                
                <div class="col-xl-10 col-md-12 col-sm-12">
                    <div id="containerSearch" class="input-group">
                        <select name="stats" id="stats" class="form-select" >
                            <option value="BELUM">BELUM</option>
                            <option value="SUDAH">SELESAI</option>
                        </select>
                        <input id="txSearch" name="txSearch" type="text" class="form-control" placeholder="CARI NOMOR BUKTI/NIK SUPIR/NOMOR POLISI">
                        <button id="btnCari" class="btn btn-primary btn-waves waves-light">CARI</button>
                    </div>
                </div>
                <input id="2" name="2" type="text" class="form-control" style="background-color: white;border:1px white;cursor: default" readonly> 
                <div class="flex-shrink-0">
                    <button type="button" class="btn btn-soft-primary waves-effect waves-light shadow" id="btnTambahPenyerahan"><i class="bx bx-plus-circle font-size-16 align-middle"></i> TAMBAH</button>
                </div>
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
<!-- modal penyerahan -->
<form action="" id="penyerahanForm">
    <div id="penyerahanModal" class="modal fade" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true" aria-labelledby="penyerahanModalLabel">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">FORM PENYERAHAN</h5>
                    <button id="penyerahanModalClose" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    <div class="row mb-3">
                        <span class="col-sm-4"></span>
                        <span id="tipeErr" class="col-sm-8 text-danger"></span>
                    </div>

                    <div class="row mb-3">
                        <label for="no_bukti" class="col-sm-4 col-form-label">NOMOR BUKTI</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="no_bukti" name="no_bukti" readonly style="background-color: #f9f9f9;">
                            <span id="no_buktiErr" class="col-sm-8 text-danger"></span>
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
                        <label for="noPolisi" class="col-sm-4 col-form-label">NOMOR POLISI <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="noPolisi" name="noPolisi" placeholder="CARI NOMOR POLISI" readonly style="background-color: #f9f9f9;cursor:pointer;">
                            <span id="polisiErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="nikSupir" class="col-sm-4 col-form-label">NIK SUPIR <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nikSupir" name="nikSupir" placeholder="CARI NIK SUPIR" readonly style="background-color: #f9f9f9;cursor:pointer;">
                            <span id="niksupirErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="namaSupir" class="col-sm-4 col-form-label">NAMA SUPIR <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="namaSupir" name="namaSupir" readonly style="background-color: #f9f9f9;cursor:pointer;">
                            <span id="namasupirErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="lokasi" class="col-sm-4 col-form-label">LOKASI <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <select name="lokasi" id="lokasi" class="form-select" ></select>
                            <span id="namasupirErr" class="text-danger"></span>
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
                    <div id="hiddenSerial2"></div>
                    <div id="hiddenSerial3"></div>
                    <div id="hiddenSerial4"></div>
                    <div id="hiddenSerial5"></div>
                    <div id="hiddenSerial6"></div>
                    <div id="hiddenSerial7"></div>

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

                    <!-- <div class="row mb-3">
                        <label for="kebersihan_m3" class="col-form-label col-sm-4">KEBERSIHAN GENTONG M3</label>
                        <div class="col-sm-8">
                            <input type="text" id="kebersihan_m3" name="kebersihan_m3" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="" value="0">
                        </div>
                    </div> -->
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
<!-- end modal penyerahan -->
<!-- modal cari -->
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
<!-- end modal cari -->
<script type="text/javascript">
    //def
    const btnTambahPenyerahan = $('#btnTambahPenyerahan');
    const penyerahanModalClose = $('#penyerahanModalClose');
    const btnCancelpenyerahan = $('#btnCancelpenyerahan');
    const penyerahanModal = $('#penyerahanModal');
    const penyerahanCariModal = $('#penyerahanCariModal');
    const modalClosePenyerahanCari = $('#modalClosePenyerahanCari');
    const btnSimpanpenyerahan = $('#btnSimpanpenyerahan');
    let imgContainer = null;
    const rd_bersih = $('#rd_bersih');
    const rd_tidak = $('#rd_tidak');

    let globalTimeout = null;

    const loadData = () => {

        let txSearch = $('#txSearch').val();
        let stats = $('#stats').val();
        
        $.ajax({
            url: '<?= base_url('penyerahan/get_all_record') ?>',
            method: 'GET',
            data: {txSearch,stats},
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

    $('#stats').change(function(e){
        loadData();
    });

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
        genNomorBukti();
        let html = '';
        html =
        `
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">GANTUNGAN BAN SERAP</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="3200001">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="GANTUNGAN BAN SERAP">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">KACA FILM VARIASI</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="34008">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="KACA FILM VARIASI">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">PENGAMAN/KERUCUT (TRAFFIC CONE)</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="PT0002">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="PENGAMAN/KERUCUT (TRAFFIC CONE)">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">KLAKSON PANJANG</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="74002">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="KLAKSON PANJANG">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">LAMPU BESAR HINO LOHAN</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="1600001">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="LAMPU BESAR HINO LOHAN">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">LAMPU SEN DEPAN</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="BRG-00229A">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="LAMPU SEN DEPAN">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">LAMPU SEN BLKG R/L</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="5501">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="LAMPU SEN BLKG R/L">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">KACA SPION HINO LOHAN LH/RH</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="34002">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="KACA SPION HINO LOHAN LH/RH">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">ALAS LUMPUR</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="7500000A">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="ALAS LUMPUR">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">TALANG AIR HINO LOHAN</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="34000003">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="TALANG AIR HINO LOHAN">
                                                <input type="hidden" id="satuan" name="satuan[]" value="SET">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0" placeholder="KETERANGAN">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">WIPER KACA HINO LOHAN</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="92006">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="WIPER KACA HINO LOHAN">
                                                <input type="hidden" id="satuan" name="satuan[]" value="SET">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">DONGKRAK 50 TON</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="79003">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="DONGKRAK 50 TON">
                                                <input type="hidden" id="satuan" name="satuan[]" value="SET">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">KUNCI RODA</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="58001">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="KUNCI RODA">
                                                <input type="hidden" id="satuan" name="satuan[]" value="SET">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">KUNCI KONTAK</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="59001">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="KUNCI KONTAK">
                                                <input type="hidden" id="satuan" name="satuan[]" value="SET">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">TERPAL uk. 6 x 9 meter</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="850019">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="TERPAL uk. 6 x 9 meter">
                                                <input type="hidden" id="satuan" name="satuan[]" value="LBR">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">LAMPU ROTARY</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="26001A">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="LAMPU ROTARY">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">RACUN API MOBIL</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="810005">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="RACUN API MOBIL">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">KOTAK P3K</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="47002A">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="KOTAK P3K">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">PIPA 4 IN</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="800098A">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="PIPA 4 IN">
                                                <input type="hidden" id="satuan" name="satuan[]" value="MTR">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">KLEM PIPA 4</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="719">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="KLEM PIPA 4">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">SELANG FLEKSIBEL</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="7900B">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="SELANG FLEKSIBEL">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">ELBOW 125 X 275 + (270) X 90</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="PRCH-0040">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="ELBOW 125 X 275 + (270) X 90">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">KUNCI KOTREK</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="58002">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="KUNCI KOTREK">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">PALU 3 KG</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="13000010">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="PALU 3 KG">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h5 class="card-title">KUNCI L UKURAN 14</h5>
                                            <p class="card-text">
                                                <input type="hidden" id="kodebarang" name="kodebarang[]" value="BRG-00467">
                                                <input type="hidden" id="namabarang" name="namabarang[]" value="KUNCI L UKURAN 14">
                                                <input type="hidden" id="satuan" name="satuan[]" value="PCS">
                                                <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="0">
                                            </p>
                                            <p>
                                                <input type="text" id="ket" name="ket[]" class="form-control"  placeholder="KETERANGAN">
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
        `;
        $('#div_perlengkapan').html(html);
        $('#bersih').val('BERSIH');
        $('#rd_bersih').prop('checked', true);
        btnSimpanpenyerahan.text('SIMPAN')
        penyerahanModal.modal('show');
        
    });

    rd_bersih.click(function(e){
        $('#bersih').val('BERSIH');
    });

    rd_tidak.click(function(e){
        $('#bersih').val('KOTOR');
    });

    penyerahanModalClose.click(function(e){
        e.preventDefault();
        imgContainer = null;
        $('#imgPreview').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        let html = '<p style="text-align:center">PILIH NOMOR MOBIL TERLEBIH DAHULU</p>';
        let html_serial = '';

        if($('#showDataSerial').children().length > 0){
            $('#showDataSerial').children().remove();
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

    let tglBerlaku = flatpickr('#tgl_serah', {
        // defaultDate: new Date(),
        minDate: new Date(),
        dateFormat: 'd-m-Y'
    });

    const genNomorBukti = () => {

        $.ajax({
            url: '<?= base_url('penyerahan/gen_kode_penyerahan') ?>',
            method: 'GET',
            beforeSend:function(){
            },
        }).done(res => {
            $('#no_bukti').val(res);
        })
    }

    $('#noPolisi').on('dblclick', function(e){
        e.preventDefault();

        $('#penyerahanModal').modal('hide');
        $('#tipeCari').text('MOBIL');
        $('#penyerahanCariModal').modal('show');
    });

    $('#nikSupir').on('dblclick', function(e){
        e.preventDefault();

        $('#penyerahanModal').modal('hide');
        $('#tipeCari').text('SUPIR');
        $('#penyerahanCariModal').modal('show');
    });
    
    penyerahanCariModal.on('show.bs.modal', function (e) {
        
        modalCari(null);

    });

    const modalCari = (method) => {
        txCari = $('#txCari').val();
        tipeCari = $('#tipeCari').text();
        txMethod = method;

        $.ajax({
            url: '<?= base_url('penyerahan/modal_cari') ?>',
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

    modalClosePenyerahanCari.click(function(e){
        e.preventDefault();
        imgContainer = null;
        $('#imgPreview').attr('src', '<?= base_url('assets/images/idcard_placeholder.png')?>');

        if($('#showDataPenyerahanCari').children().length > 0){
            $('#showDataPenyerahanCari').children().remove();
        }

        $('#checkManual').prop('checked', false);

        if($('#tipeCari').text() === "MOBIL"){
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

    $('#txCari').keyup(function(e){
        // modalCari(null);

        if (e.key === "Enter") {
            if($('#tipeCari').text() === "MOBIL"){
                modalCari(true);
            }else if($('#tipeCari').text() === "SUPIR"){
                modalCari(true);
            }
        }
    });
    pageBody.on('dblclick', '.rowCari', function(e){
        e.preventDefault();
        
        let search = $(this).data('search');
        let title = $(this).data('title');
        let value = $(this).data('value');
        let html = "";
        let html_serial = "";
        $('#checkManual').prop('disabled', false);

        if(search === "MOBIL"){
            $('#noPolisi').val(title);
            $.ajax({
                url: '<?= base_url('penyerahan/get_serial') ?>',
                method: 'GET',
                data: {title},
                dataType: 'JSON',
                beforeSend: function(){
                    $('#showDataSerial').html(loader);
                },
            }).done(res => {
                console.log(res);
                // if(!res.output.status){
                    if(res.output.stats === "1"){
                        $('#penyerahanCariModal').modal('hide');
                        $('#tipeCari').text('');
                        $('#txCari').val('');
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
                        // return;
                    }else if(res.output.stats === "2"){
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
                        $('#showDataSerial').html(html);
                        $('#hiddenSerial').html(html_serial);
                        $('#penyerahanCariModal').modal('hide');
                        $('#tipeCari').text('');
                        $('#txCari').val('');
                        penyerahanModal.modal("show");
                    }
                // }
                
            }); 
            // penyerahanModal.animate({
            //     scrollTop: 1100
            // }, "slow");

        }else if(search === "SUPIR"){
            $('#nikSupir').val(title);
            $('#namaSupir').val(value);
            $('#penyerahanCariModal').modal('hide');
            $('#tipeCari').text('');
            $('#txCari').val('');
            penyerahanModal.modal("show");
        }
    });

    // SIMPAN PENYERAHAN
    btnSimpanpenyerahan.click(function(e){
        e.preventDefault();

        const btn = $(this);
        const txBtn = $(this).text();
        const form = $('#penyerahanForm');
        // let dummyImage = "<?= base_url('assets/images/idcard_placeholder.png')?>";

        if(!$('#no_bukti').val()){
            $('#no_buktiErr').text('NOMOR BUKTI TIDAK MUNCUL, MOHON ULANGI');
            return;
        }else{
            $('#no_buktiErr').text('');
        }
        

        if(!$('#tgl_serah').val()){
            $('#tgl_serahErr').text('TANGGAL PENYERAHAN TIDAK BOLEH KOSONG');
            return;
        }else{
            $('#tgl_serahErr').text('');
        }
        

        if(!$('#noPolisi').val()){
            $('#polisiErr').text('NOMOR POLISI TIDAK BOLEH KOSONG');
            return;
        }else{
            $('#polisiErr').text('');
        }

        if(!$('#nikSupir').val()){
            $('#niksupirErr').text('NIK SUPIR TIDAK BOLEH KOSONG');
            return;
        }else{
            $('#niksupirErr').text('');
        }

        if(txBtn === "SIMPAN"){

            // console.log(dataForm);
            // return;

            $.ajax({
                url: '<?= base_url('penyerahan/simpan_penyerahan') ?>',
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
                url: '<?= base_url('penyerahan/ubah_penyerahan') ?>',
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

        let dollarUSLocale = Intl.NumberFormat('en-US');
        let html = '';
        let html_serial = '';
        let html_serial2 = '';
        $.ajax({
            url: '<?= base_url('penyerahan/get_penyerahan_by_id') ?>',
            method: 'GET',
            data: {nomorBukti},
            dataType: 'JSON',
            beforeSend: function(){

            },
        }).done(res => {
            //MASTER
            $('#no_bukti').val(res.master.NOBUKTI);
            $('#tgl_serah').val(res.master.TANGGAL);
            $('#noPolisi').val(res.master.NOPOLISI);
            $('#nikSupir').val(res.master.NIKSUPIR);
            $('#namaSupir').val(res.master.NAMASUPIR);
            $('#lokasi').val(res.master.LOKASI);
            $('#keterangan').val(res.master.KETERANGAN);
            // $('#lokasi').val(res.master.LOKASI);
            imgContainer = res.master.FOTOBUKTI;
            
            $('#imgPreview').attr('src', imgContainer);
            //SURAT
            if(res.surat.STNK === "ADA"){
                $('#cbx_stnk').prop('checked', true);    
            }else{
                $('#cbx_stnk').prop('checked', false);    
            }
            if(res.surat.BUKUKIR === "ADA"){
                $('#cbx_kir').prop('checked', true);    
            }else{
                $('#cbx_kir').prop('checked', false);    
            }
            if(res.surat.KARTUGATEPASS === "ADA"){
                $('#cbx_gate').prop('checked', true);    
            }else{
                $('#cbx_gate').prop('checked', false);    
            }
            if(res.surat.KEBERSIHANGENTONG === "BERSIH"){
                $('#rd_bersih').prop('checked', true);
                $('#bersih').val('BERSIH');
            }else{
                $('#rd_tidak').prop('checked', true);
                $('#bersih').val('KOTOR');  
            }
            $('#kebersihan_m3').val(res.surat.KEBERSIHANGENTONGM3);
            //PERLENGKAPAN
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
                                            <input type="text" id="qty" name="qty[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="JUMLAH" value="${v.QTY}">
                                        </p>
                                        <p class="card-text">
                                            <input type="text" id="ket" name="ket[]" class="form-control" placeholder="KETERANGAN" value="${v.KETERANGAN}">
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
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
            btnSimpanpenyerahan.text('UBAH');
            penyerahanModal.modal('show');
        });

    });
    pageBody.on('click', '.showPenyerahan', function(e){
        e.preventDefault();

        let currRow = $(this).closest('tr');
        let nomorBukti = currRow.find('td:eq(1)').text();

        $.ajax({
            url: '<?= base_url('penyerahan/nomorBukti') ?>',
            method: 'POST',
            data: {dataId},
            dataType: 'JSON',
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
                    
                window.location.href = res.url;
                return;

            }

            window.location.href = res.url;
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