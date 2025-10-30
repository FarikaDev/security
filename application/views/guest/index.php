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

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
            <div class="col-12">
                    <div class="col-xl-12 col-md-12 col-sm-12">
                        <form id="previewSKB" method="post" action="<?= base_url('SKB/prepare_laporan') ?>" class="needs-validation">
                            <div id="containerSearch" class="input-group">
                                <input type="text" class="form-control" value="TANGGAL AWAL" style="border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                                <input type="text" class="form-control" value="TANGGAL AKHIR" style="border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                                <input type="text" class="form-control" value="TIPE TAMU" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                                <button id="btnCari1" class="btn disabled" style="color:white">CARI</button>
                            </div>
                            <div id="containerSearch" class="input-group">
                                <input type="text" id="tgl_awal" name="tgl_awal" class="form-control">
                                <input type="text" id="tgl_akhir" name="tgl_akhir" class="form-control">
                                <select name="tipe" id="tipe" class="form-select" >
                                    <option value="SEMUA">SEMUA</option>
                                    <option value="PRIBADI">PRIBADI</option>
                                    <option value="PERUSAHAAN">PERUSAHAAN</option>
                                </select>   
                                <button id="btnCari" class="btn btn-primary btn-waves waves-light">TAMPILKAN </button>
                            </div>
                            <br>
                            <button type="button" class="btn btn-soft-primary waves-effect waves-light shadow" id="btnTambahTamu"><i class="bx bx-plus-circle font-size-16 align-middle"></i> TAMBAH</button>
                            <!-- <a class="btn btn-outline-secondary btn-sm btnTicketList" data-bs-toggle="modal" id="btnTambahTamu2" data-bs-target="#TicketListModal" title="View ticket"><i class="bx bx-plus-circle"></i> TAMBAH</a> -->
                        </form>
                        <!-- <label for="cbx_tgl" class="col-auto me-3 mt-1"><input type="checkbox" id="cbx_tgl" name="cbx_tgl" class="form-check-input"> CARI BERDASARKAN TANGGAL/LOKASI</label> -->
                    </div>
                </div>
            </div>

            <div class="card-body px-0">
                <div class="table-responsive px-3" data-simplebar style="max-height: 600px;height:600px;">
                    <div id="containerTamu" class="row table-responsive">
                    </div>
                </div>                 
            </div>                     
        </div>                       
    </div>                       
</div>

<form id="modalPribadi" method="post" action="" class="needs-validation">
    <div class="modal fade" id="formPribadi" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="usersModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="usersModalLabel">TAMBAH TAMU</h5>
                    <!-- <button id="modalCloseUsers" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                </div>

                <div class="modal-body">

                    <div class="row mb-3">
                        <label for="nama" class="col-sm-4 col-form-label">NAMA PENGUNJUNG</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase;border-color:grey">
                            <span id="namaErr" class="text-danger"></span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="tipe" class="col-sm-4 col-form-label">TIPE</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="tipe1" name="tipe1" value="PRIBADI" style="background-color: #f9f9f9;border-color:grey" readonly>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="noHP" class="col-sm-4 col-form-label">NOHP</label>
                        <div class="col-sm-8">
                            <input type="text" onkeypress='return event.charCode >= 48 && event.charCode <= 57' class="form-control" id="noHP" name="noHP" style="border-color:grey">
                            <span id="noHPErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="jadwal_pengecoran" class="col-sm-4 col-form-label">PENDIDIKAN TERAKHIR</label>
                        <div class="col-sm-8">
                            <div class="input-group">
                                <select name="pendidikan_terakhir" class="col-sm-2" id="pendidikan_terakhir" style="border-color:grey;border-radius:3px">
                                    <option value="SD">-</option>
                                    <option value="SD">SD</option>
                                    <option value="SMP">SMP</option>
                                    <option value="SMA">SMA</option>
                                    <option value="SMK">SMK</option>
                                    <option value="D3">D3</option>
                                    <option value="D4">D4</option>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                </select>
                                <input type="text" style="text-transform:uppercase;border-color:grey" class="form-control" id="jurusan" name="jurusan" placeholder="JURUSAN(SMK,D3,D4,S1,S2)/NAMA SEKOLAH(SD,SMP,SMA)">
                                <!-- <span class="input-group-text"><i class="bx bx-calendar"></i></span> -->
                            </div>
                            <span id="pendidikanErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="jenis_kelamin" class="col-sm-4 col-form-label">JENIS KELAMIN</label>
                        <div class="col-auto me-2">
                            <input class="form-check-input" type="radio" id="rd_laki" name="rd_jk" value="LAKI-LAKI">
                            <label for="rd_laki" class="form-check-label">LAKI-LAKI</label>
                        </div>
                        <div class="col-auto me-2">
                            <input class="form-check-input" type="radio" id="rd_perempuan" name="rd_jk" value="PEREMPUAN">
                            <label for="rd_perempuan" class="form-check-label">PEREMPUAN</label>
                        </div>
                        <span class="col-auto"></span>
                        <span id="jkErr" class="col-sm-8 text-danger"></span>
                    </div>

                    <div class="row mb-3">
                        <label for="pic" class="col-sm-4 col-form-label">NAMA PIC</label>
                        <div class="col-sm-8">
                            <input type="hidden" id="nikPIC" name="nikPIC">
                            <input type="text" class="form-control" id="pic" name="pic" style="text-transform:uppercase;border-color:grey;background-color: #f9f9f9;cursor:pointer" placeholder="CARI NIK" readonly>
                            <span id="picErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-0">
                        <input type="hidden" class="form-control" id="jenisKelamin" name="jenisKelamin">
                    </div>

                    <div class="row mb-3">
                        <label for="keperluan" class="col-form-label col-sm-4">KEPERLUAN KUNJUNGAN</label>
                        <div class="col-sm-8">
                            <textarea style="resize:none;text-transform:uppercase;border-color:grey" name="keperluan" id="keperluan" rows="4" class="form-control"></textarea>
                            <span id="keperluanErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="nopol" class="col-sm-4 col-form-label">NOMOR POLISI</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nopol" name="nopol" style="text-transform:uppercase;border-color:grey">
                            <span id="nopolErr" class="text-danger"></span>
                        </div>
                    </div>


                    <!-- <div class="row mb-3">
                        <label for="imgFile" class="col-sm-4 col-form-label">FOTO KTP</label>
                        <div class="col-sm-8">
                            <label for="imgFile">
                                <input type="hidden" id="widthKTP" name="widthKTP">
                                <input type="hidden" id="heightKTP" name="heightKTP">
                                <img id="imgPreviewKTP" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" width="250" height="150" alt="gambar">
                                <img id="imgPreviewKTPhidden" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" alt="gambar" hidden>
                            </label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4"></div>
                        <div class="custom-file col-sm-8">
                            <label for="imgFileKTP" class="btn btn-outline-primary btn-sm waves-effect waves-light">
                            <input type="file" id="imgFileKTP" name="imgFileKTP" accept="image/png, image/jpeg, image/jpg, image/heic" src="<?= base_url('assets/images/image_placeholder.png')?>"><i class="bx bx-upload"> UPLOAD</i> 
                        </label>
                        </div>
                    </div> -->
                    <div class="row mb-3">
                        <label for="imgFile" class="col-sm-4 col-form-label">FOTO TAMU</label>
                        <div class="col-sm-8">
                            <label for="imgFileTAMU">
                                <input type="hidden" id="buktiTAMU" name="buktiTAMU">
                                <input type="hidden" id="widthTAMU" name="widthTAMU">
                                <input type="hidden" id="heightTAMU" name="heightTAMU">
                                <img id="imgPreviewTAMU" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" width="250" height="150" alt="gambar">
                                <img id="imgPreviewTAMUhidden" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" alt="gambar" hidden>
                            </label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4"></div>
                        <div class="custom-file col-sm-8">
                            <label for="imgFileTAMU" class="btn btn-outline-primary btn-sm waves-effect waves-light">
                            <input type="file" id="imgFileTAMU" name="imgFileTAMU" src="<?= base_url('assets/images/image_placeholder.png')?>"><i class="bx bx-upload"></i> UPLOAD</label>
                        </div>
                    </div>

                    <!-- <div class="row mb-3">
                        <label for="imgFile" class="col-sm-4 col-form-label">FOTO TAMU</label>
                        <div class="col-sm-8">
                            <label for="imgFile">
                                <input type="hidden" id="widthTAMU" name="widthTAMU">
                                <input type="hidden" id="heightTAMU" name="heightTAMU">
                                <img id="imgPreviewTAMU" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" width="250" height="150" alt="gambar">
                                <img id="imgPreviewTAMUhidden" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" alt="gambar" hidden>
                            </label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4"></div>
                        <div class="custom-file col-sm-8">
                            <label for="imgFileTAMU" class="btn btn-outline-primary btn-sm waves-effect waves-light">
                            <input type="file" id="imgFileTAMU" name="imgFileTAMU" src="<?= base_url('assets/images/image_placeholder.png')?>"><i class="bx bx-upload"></i> UPLOAD</label>
                        </div>
                    </div> -->

                </div>
                <div class="modal-footer">
                    <button id="btnSave1" class="btn btn-primary">SIMPAN</button>
                    <button id="btnCancel1" type="button" class="btn btn-light" data-bs-dismiss="modal">BATAL</button>
                </div>
            </div>
        </div>
    </div>
</form>

<form id="modalPerusahaan" method="post" action="" class="needs-validation">
    <div class="modal fade" id="formPerusahaan" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="usersModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="usersModalLabel">TAMBAH TAMU</h5>
                    <!-- <button id="modalCloseUsers" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                </div>

                <div class="modal-body">

                    <div class="row mb-3">
                        <label for="nama2" class="col-sm-4 col-form-label">NAMA PENGUNJUNG</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nama2" name="nama2" style="text-transform:uppercase;border-color:grey">
                            <span id="nama2Err" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="nama_perusahaan" class="col-sm-4 col-form-label">NAMA PERUSAHAAN</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan" style="text-transform:uppercase;border-color:grey">
                            <span id="namaPerusahaanErr" class="text-danger"></span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="tipe2" class="col-sm-4 col-form-label">TIPE</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="tipe2" name="tipe2" value="PERUSAHAAN" style="border-color:grey" readonly>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="noHP2" class="col-sm-4 col-form-label">NOHP</label>
                        <div class="col-sm-8">
                            <input type="text" onkeypress='return event.charCode >= 48 && event.charCode <= 57' class="form-control" id="noHP2" name="noHP2" style="border-color:grey">
                            <span id="noHP2Err" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="pic2" class="col-sm-4 col-form-label">NAMA PIC</label>
                        <div class="col-sm-8">
                            <input type="hidden" id="nikPIC2" name="nikPIC2">
                            <input type="text" class="form-control" id="pic2" name="pic2" style="text-transform:uppercase;border-color:grey;background-color: #f9f9f9;cursor:pointer" placeholder="CARI NIK" readonly>
                            <span id="pic2Err" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="keperluan2" class="col-form-label col-sm-4">KEPERLUAN KUNJUNGAN</label>
                        <div class="col-sm-8">
                            <textarea style="resize:none;text-transform:uppercase;border-color:grey" name="keperluan2" id="keperluan2" rows="4" class="form-control"></textarea>
                            <span id="keperluan2Err" class="text-danger"></span>
                        </div>
                    </div>

                    <!-- <div class="row mb-3">
                        <label for="imgFile" class="col-sm-4 col-form-label">FOTO KTP</label>
                        <div class="col-sm-8">
                            <label for="imgFile">
                                <input type="hidden" id="widthKTP2" name="widthKTP2" value="420">
                                <input type="hidden" id="heightKTP2" name="heightKTP2" value="420">
                                <img id="imgPreviewKTP2" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" width="250" height="150" alt="gambar">
                                <img id="imgPreviewKTPhidden2" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" alt="gambar" hidden>
                            </label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4"></div>
                        <div class="custom-file col-sm-8">
                            <label for="imgFileKTP2" class="btn btn-outline-primary btn-sm waves-effect waves-light">
                            <input type="file" id="imgFileKTP2" name="imgFileKTP2" accept="image/png, image/jpeg, image/jpg, image/heic" src="<?= base_url('assets/images/image_placeholder.png')?>"><i class="bx bx-upload"> UPLOAD</i> 
                        </label>
                        </div>
                    </div> -->

                    <!-- <div class="row mb-3">
                        <label for="imgFile" class="col-sm-4 col-form-label">FOTO TAMU</label>
                        <div class="col-sm-8">
                            <label for="imgFile">
                                <input type="hidden" id="widthTAMU2" name="widthTAMU2">
                                <input type="hidden" id="heightTAMU2" name="heightTAMU2">
                                <img id="imgPreviewTAMU2" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" width="250" height="150" alt="gambar">
                                <img id="imgPreviewTAMUhidden2" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" alt="gambar" hidden>
                            </label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4"></div>
                        <div class="custom-file col-sm-8">
                            <label for="imgFileTAMU" class="btn btn-outline-primary btn-sm waves-effect waves-light">
                            <input type="file" id="imgFileTAMU2" name="imgFileTAMU2" src="<?= base_url('assets/images/image_placeholder.png')?>"><i class="bx bx-upload"></i> UPLOAD</label>
                        </div>
                    </div> -->

                    <div class="row mb-3">
                        <label for="imgFile" class="col-sm-4 col-form-label">FOTO TAMU</label>
                        <div class="col-sm-8">
                            <label for="imgFileTAMU2">
                                <input type="hidden" id="buktiTAMU2" name="buktiTAMU2">
                                <input type="hidden" id="widthTAMU2" name="widthTAMU2">
                                <input type="hidden" id="heightTAMU2" name="heightTAMU2">
                                <img id="imgPreviewTAMU2" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" width="250" height="150" alt="gambar">
                                <img id="imgPreviewTAMUhidden2" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" alt="gambar" hidden>
                            </label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4"></div>
                        <div class="custom-file col-sm-8">
                            <label for="imgFileTAMU2" class="btn btn-outline-primary btn-sm waves-effect waves-light">
                            <input type="file" id="imgFileTAMU2" name="imgFileTAMU2" src="<?= base_url('assets/images/image_placeholder.png')?>"><i class="bx bx-upload"></i> UPLOAD</label>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button id="btnSave2" class="btn btn-primary">SIMPAN</button>
                    <button id="btnCancel2" type="button" class="btn btn-light" data-bs-dismiss="modal">BATAL</button>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="modal fade" id="deliveryTicketModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="concreteDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deliveryTicketModalLabel">DETAIL PENGUNJUNG</h5>
                <button id="modalClosedeliveryTicket" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="showDatadeliveryTicket" class="modal-body">
            </div>
            <div class="modal-footer">
                <button id="btnCanceldeliveryTicket" type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- modal cari -->
<div id="spjbMasterCariModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalSpjbMasterCariTitle" class="modal-title">FORM PENCARIAN <span class="text-primary" id="tipeCari"></span></h5>
                <button id="modalCloseSpjbMasterCari" type="button" class="btn-close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <input type="text" id="txCari" name="txCari" class="form-control" placeholder="KETIK DISINI UNTUK MENCARI" />
                    </div>
                </div>
                <div id="showDataSpjbMasterCari" class="table-responsive" style="max-height: 375px;height:375px;">
                </div>
            </div>
        </div>
    </div>
</div>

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

<form id="signatureForm2" method="post" action="" class="needs-validation">
<div class="modal fade" id="signatureModal2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="signatureModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="signatureModalLabel2">UPLOAD FOTO</h5>
                    <button id="signatureCancelDraw2" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div id="signatureData" class="modal-body">
                    <div class="row mb-3" style="border-color:white">
                        <div class="col-lg-3" style="border-color:white">
                            <div class="row g-0 align-items-center">
                                <div class="col-md-3 input-group">
                                    <div class="card-body align-items-center">
                                        <div id="containerSearch2" class="input-group">
                                            <input type="text" class="form-control" value="JENIS FOTO" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                                        </div>
                                        <select name="jenis_foto" id="jenis_foto" class="form-select" >
                                            <option value="BERITA ACARA">BERITA ACARA</option>
                                            <option value="KEGIATAN">KEGIATAN</option>
                                            
                                        </select>
                                        <br>
                                        <p class="card-text">
                                            <input type="hidden" id="dataIdFoto" name="dataIdFoto">
                                            <input type="hidden" id="width2" name="width2">
                                            <input type="hidden" id="height2" name="height2">
                                            <img id="imgPreview2" name="imgPreview2" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" width="420" heigth="262.5" alt="gambar">
                                            <img id="imgPreviewhidden2" name="imgPreviewhidden2" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" alt="gambar" hidden>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>           

                <div class="modal-footer">
                    <label class="btn btn-primary waves-effect waves-light" for="imgFileUp"><i class="bx bx-upload"></i> UPLOAD FOTO</label>
                    <input type="file" id="imgFileUp" name="imgFileUp" accept="image/*" hidden>
                    <button id="btnSimpanFoto" type="button" class="btn btn-success waves-effect waves-primary"><i class="bx bxs-save"></i> SIMPAN</button>
                </div>
            </div>
        </div>
    </form>
</div>

<div id="detailJadwalModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static"> 
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalDetailJadwalTitle" class="modal-title text-muted"></h5>
                <button id="modalCloseDetailJadwal" type="button" class="btn-close"></button>
            </div>
            <div class="modal-body">
                <div id="showDataModaldetailJadwal">       
                </div>
            </div>
            <!-- <div class="modal-footer">
                <button id="btnSimpanSPB" type="button" class="btn btn-primary waves-effect waves-light">SIMPAN</button>
                <button id="btnCancelSPB" type="button" class="btn btn-light">BATAL</button>
            </div> -->
        </div>
    </div>
</div>

<form id="accForm" method="post" action="" class="needs-validation">
<div class="modal fade" id="accModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="accModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="accModalLabel">OTORISASI PIC<div id="jenisACC"></div></h5>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <label for="nomobil_list" class="col-sm-4 col-form-label">NIK</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nik_PIC" name="nik_PIC" placeholder="CARI NIK PIC" style="background-color: #f9f9f9;" readonly>
                            <input type="hidden" class="form-control" id="hiddennik_PIC" name="hiddennik_PIC" placeholder="CARI NIK PIC" style="background-color: #f9f9f9;" readonly>
                            <span id="nikErr" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="sn_unit" class="col-sm-4 col-form-label">NAMA</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nama_PIC" name="nama_PIC" style="background-color: #f9f9f9;" readonly>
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

<script src="<?= base_url('assets/signature_pad/signature_pad.umd.js') ?>"></script>
<script src="<?= base_url('assets') ?>/libs/sweetalert2/sweetalert3.min.js"></script>
<script type="text/javascript">

    let globalTimeout = null;
    const btnTambahTamu = $('#btnTambahTamu');
    const formPribadi = $('#formPribadi');
    const formPerusahaan = $('#formPerusahaan');
    const btnSave1 = $('#btnSave1');
    const btnSave2 = $('#btnSave2');
    const rd_laki = $('#rd_laki');
    const rd_perempuan = $('#rd_perempuan');
    const btnCancel1 = $('#btnCancel1');
    const btnCancel2 = $('#btnCancel2');
    const searchPIC = $('#pic');
    const searchPIC2 = $('#pic2');
    const searchPIC3 = $('#nik_PIC');

    const spjbMasterCariModal = $('#spjbMasterCariModal');
    const showDataSpjbMasterCari = $('#showDataSpjbMasterCari');
    const modalCloseSpjbMasterCari = $('#modalCloseSpjbMasterCari');

    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const snap = $('#snap')
    const errorMsgElement = document.getElementById('spanErrorMsg');

    const video2 = document.getElementById('video2');
    const canvas2 = document.getElementById('canvas2');
    const snap2 = $('#snap2')
    const errorMsgElement2 = document.getElementById('spanErrorMsg2');

    var canvasTTD = $('#signature-pad')[0];
	let clearDraw = $('#clearDraw');
	let saveDraw = $('#btnSimpanDraw');
	let signatureCancelDraw = $('#signatureCancelDraw');

    let saveImage = $('#btnSimpanFoto');
    let btnOtoSKB = $('#btnOtoSKB');

	function resizeCanvas() {
	    var ratio =  Math.max(window.devicePixelRatio || 1, 1);
	    canvasTTD.width = canvasTTD.offsetWidth * ratio;
	    canvasTTD.height = canvasTTD.offsetHeight * ratio;
	    canvasTTD.getContext("2d").scale(ratio, ratio);
	}

	var signaturePad = new SignaturePad(canvasTTD, {
	  backgroundColor: 'rgb(255, 255, 255)' // necessary for saving image as JPEG; can be removed is only saving as PNG or SVG
	});

    let imgContainer = null;

    let tglAwal = flatpickr('#tgl_awal', {
        defaultDate: new Date().fp_incr(-7),
        dateFormat: 'd-m-Y'
    });

    let tglAkhir = flatpickr('#tgl_akhir', {
        defaultDate: new Date(),
        dateFormat: 'd-m-Y'
    });

    const loadData = () => {
        let dateAwal = $('#tgl_awal').val();
        let dateAkhir = $('#tgl_akhir').val();
        let tipe = $('#tipe').val();
        
        $.ajax({
            url: '<?= base_url('guest/get_list_tamu') ?>',
            method: 'POST',
            data: {dateAwal, dateAkhir, tipe},
            beforeSend: function(){
                $('#containerTamu').html(loader);
            }
        }).done(res => {
            $('#containerTamu').html(res);
        });
    }
    loadData();

    rd_laki.click(function(e){
        $('#jenisKelamin').val('LAKI-LAKI');
    });

    rd_perempuan.click(function(e){
        $('#jenisKelamin').val('PEREMPUAN');
    });

    btnTambahTamu.click(async function(e){
        e.preventDefault();

        Swal.fire({
            title: "<strong>PILIH TIPE TAMU</strong>",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#3daf1e',
            cancelButtonColor: '#1546a1',
            confirmButtonText: '<i class="fa fa-user"></i> Pribadi',
            cancelButtonText: '<i class="fa fa-building"></i> Perusahaan'
        }).then((result) => {
            if (result.isConfirmed) {
                formPribadi.modal('show');
                // init();
            }else{
                formPerusahaan.modal('show');
                // init2();
            }
            
        });

    });

    saveImage.click(function(e){
        e.preventDefault();

        if ($('#imgPreview2').attr('src') == "<?= base_url('assets/images/image_placeholder.png')?>") {
            Swal.fire({
                title: 'Error!',
                text: 'ANDA BELUM MEMILIH GAMBAR',
                icon: 'error',
                showConfirmButton: false,
                timer: 2000
            });
            return;
        }

        var id = $("#dataIdFoto").val();
        var imgFileFoto = $("#imgFileUp").prop('files')[0];
        var jenis_foto = $("#jenis_foto").val();
        var width2 = $("#width2").val();
        var height2 = $("#height2").val();

        var data = new FormData();
        data.append('id', id);
        data.append('imgFileFoto', imgFileFoto);
        data.append('jenis_foto', jenis_foto);
        data.append('width2', width2);
        data.append('height2', height2);

        $.ajax({
            url: '<?= base_url('Guest/simpanFoto') ?>',
            data: data,
            method: 'POST',
            cache: false,
            processData: false,
            contentType: false,
            dataType: 'JSON',
            beforeSend: function(){
                saveImage.text('MEMPROSES');
                saveImage.prepend(iconLoad);
                saveImage.prop('disabled', true);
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

                saveImage.empty();
                saveImage.prop('disabled', false);
                saveImage.text("SIMPAN");

                return;
            }

            Swal.fire({
                title: 'Success!',
                text: res.message,
                icon: 'success',
                showConfirmButton: false,
                timer: 2000
            });
            $('#signatureModal2').modal('hide');
            $('#dataIdFoto').val('');
            $('#imgPreview2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
            $('#imgPreview2').attr('width', 420);
            $('#imgPreview2').attr('height', 262.5);
            clickback(id);
            // location.reload();

            saveImage.empty();
            saveImage.prop('disabled', false);
            saveImage.text("SIMPAN");
                    
        });
    });

    btnSave1.click(function(e){
        e.preventDefault();

        const btn = $(this);
        const txBtn = $(this).text();
        const form = $('#modalPribadi');
        const text = $('#KTP').val();

        if(!$('#nama').val()){
            $('#namaErr').text(text);
            return;
        }else{
            $('#namaErr').text('');
        }

        if(!$('#noHP').val()){
            $('#noHPErr').text('NOMOR HP BELUM DIISI');
            return;
        }else{
            $('#noHPErr').text('');
        }

        if(!$('#jenisKelamin').val()){
            $('#jkErr').text('JENIS KELAMIN BELUM DIPILIH');
            return;
        }else{
            $('#jkErr').text('');
        }

        if(!$('#keperluan').val()){
            $('#keperluanErr').text('KEPERLUAN ANDA BELUM DIISI');
            return;
        }else{
            $('#keperluanErr').text('');
        }

        // if(!$('#pic').val()){
        //     $('#picErr').text('PIC BELUM DIISI');
        //     return;
        // }else{
        //     $('#picErr').text('');
        // }


        if(txBtn === "SIMPAN"){
            $.ajax({
                url: '<?= base_url('Guest/simpan') ?>',
                method: 'POST',
                data: $('#modalPribadi').serialize(),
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
                $('#modalPribadi')[0].reset();
                imgContainer = null;
                $('#imgPreviewKTP').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
                $('#imgPreviewTAMU').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
                $('#imgPreviewKTPhidden').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
                $('#imgPreviewTAMUhidden').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
                formPribadi.modal('hide');
                loadData();
            });
        }
    });

    btnSave2.click(function(e){
        e.preventDefault();

        const btn = $(this);
        const txBtn = $(this).text();
        const form = $('#modalPerusahaan');

        if(!$('#nama2').val()){
            $('#nama2Err').text('ISI NAMA ANDA TERLEBIH DAHULU');
            return;
        }else{
            $('#nama2Err').text('');
        }

        if(!$('#nama_perusahaan').val()){
            $('#namaPerusahaanErr').text('NAMA PERUSAHAAN BELUM DIISI');
            return;
        }else{
            $('#namaPerusahaanErr').text('');
        }

        if(!$('#noHP2').val()){
            $('#noHP2Err').text('NOMOR HP BELUM DIISI');
            return;
        }else{
            $('#noHP2Err').text('');
        }

        if(!$('#keperluan2').val()){
            $('#keperluan2Err').text('KEPERLUAN ANDA BELUM DIISI');
            return;
        }else{
            $('#keperluan2Err').text('');
        }

        // if(!$('#pic2').val()){
        //     $('#pic2Err').text('PIC BELUM DIISI');
        //     return;
        // }else{
        //     $('#pic2Err').text('');
        // }

        if(txBtn === "SIMPAN"){
            $.ajax({
                url: '<?= base_url('Guest/simpan2') ?>',
                method: 'POST',
                data: $('#modalPerusahaan').serialize(),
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
                    $('#modalPerusahaan')[0].reset();
                    $('#imgPreviewKTP2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
                    $('#imgPreviewTAMU2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
                    $('#imgPreviewKTPhidden2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
                    $('#imgPreviewTAMUhidden2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
                    formPerusahaan.modal('hide');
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
                $('#modalPerusahaan')[0].reset();
                $('#imgPreviewKTP2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
                $('#imgPreviewTAMU2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
                $('#imgPreviewKTPhidden2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
                $('#imgPreviewTAMUhidden2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
                formPerusahaan.modal('hide');
                loadData();
            });
        }

        // if(txBtn === "SIMPAN"){
        //     var nama2 = $("#nama2").val();
        //     var nama_perusahaan = $("#nama_perusahaan").val();
        //     var tipe2 = $("#tipe2").val();
        //     var noHP2 = $("#noHP2").val();
        //     var keperluan2 = $("#keperluan2").val();
        //     var nikPIC2 = $("#nikPIC2").val();
        //     var pic2 = $("#pic2").val();
        //     // var imgFileKTP = $("#imgFileKTP2").prop('files')[0];
        //     var imgFileTAMU = $("#imgFileTAMU2").prop('files')[0];

        //     // var widthKTP = $("#widthKTP2").val();
        //     // var heightKTP = $("#heightKTP2").val();

        //     var widthTAMU = $("#widthTAMU2").val();
        //     var heightTAMU = $("#heightTAMU2").val();

        //     var data = new FormData();
        //     data.append('nama2', nama2);
        //     data.append('nama_perusahaan', nama_perusahaan);
        //     data.append('tipe2', tipe2);
        //     data.append('nikPIC2', nikPIC2);
        //     data.append('pic2', pic2);
        //     data.append('noHP2', noHP2);
        //     data.append('keperluan2', keperluan2);
        //     // data.append('imgFileKTP', imgFileKTP);
        //     data.append('imgFileTAMU', imgFileTAMU);
        //     // data.append('widthKTP', widthKTP);
        //     // data.append('heightKTP', heightKTP);  
        //     data.append('widthTAMU', widthTAMU);
        //     data.append('heightTAMU', heightTAMU);  

        //     $.ajax({
        //         url: '<?= base_url('Guest/simpan2') ?>',
        //         data: data,
        //         method: 'POST',
        //         cache: false,
        //         processData: false,
        //         contentType: false,
        //         dataType: 'JSON',
        //         beforeSend: function(){
        //             btn.text('memproses');
        //             btn.prepend(iconLoad);
        //             btn.prop('disabled', true);
        //         },
        //     }).done(res => {

        //         console.log(res);
                
        //         if(!res.status){
        //             Swal.fire({
        //                 title: 'Gagal!',
        //                 text: res.message,
        //                 icon: 'error',
        //                 showConfirmButton: false,
        //                 timer: 2000
        //             });

        //             btn.empty();
        //             btn.prop('disabled', false);
        //             btn.text('SIMPAN');
        //             $('#modalPerusahaan')[0].reset();
        //             formPerusahaan.modal('hide');
        //             loadData();
        //             return;
        //         }

        //         Swal.fire({
        //             title: 'Success!',
        //             text: res.message,
        //             icon: 'success',
        //             showConfirmButton: false,
        //             timer: 2000
        //         });
        //         btn.empty();
        //         btn.prop('disabled', false);
        //         btn.text('SIMPAN');
        //         $('#modalPerusahaan')[0].reset();
        //         $('#imgPreviewKTP2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        //         $('#imgPreviewTAMU2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        //         $('#imgPreviewKTPhidden2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        //         $('#imgPreviewTAMUhidden2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        //         formPerusahaan.modal('hide');
        //         loadData();
                
        //     });
        // }
    });

    btnCancel1.click(function(e){
        e.preventDefault();
        $('#modalPribadi')[0].reset();
        imgContainer = null;
        $('#imgPreviewKTP').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        $('#imgPreviewTAMU').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        $('#imgPreviewKTPhidden').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        $('#imgPreviewTAMUhidden').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        formPribadi.modal('hide');
    });

    btnCancel2.click(function(e){
        e.preventDefault();
        $('#modalPerusahaan')[0].reset();
        imgContainer = null;
        $('#imgPreviewKTP2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        $('#imgPreviewTAMU2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        $('#imgPreviewKTPhidden2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        $('#imgPreviewTAMUhidden2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        formPerusahaan.modal('hide');
    });

    searchPIC.on('dblclick', function(e){
        e.preventDefault();

        formPribadi.modal('hide');
        $('#tipeCari').text('NIK');
        $('#spjbMasterCariModal').modal('show');
    });

    searchPIC2.on('dblclick', function(e){
        e.preventDefault();

        formPerusahaan.modal('hide');
        $('#tipeCari').text('NIK2');
        $('#spjbMasterCariModal').modal('show');
    });

    searchPIC3.on('dblclick', function(e){
        e.preventDefault();
        if($('#hiddennik_PIC').val() == ""){
            $('#accModal').modal('hide');
            $('#tipeCari').text('NIK3');
            $('#spjbMasterCariModal').modal('show');
        }
    });

    $("#btn-show-password").click(function(){
        showpassword();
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

    $("#btnTutupOto").click(function(){
        $('#accForm')[0].reset();
        $('#accModal').modal('hide');
    });

    function validations(){
        let nik = $('#nik_PIC').val();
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

    // const imgToBase64 = (fileInput) => {
    //     let image_file = fileInput.files[0];
    //     let reader = new FileReader();
    //     reader.readAsDataURL(image_file);

    //     reader.onload = (event) => {
    //         let image_url = event.target.result;
    //         let image = $('#imgPreview')[0];
    //         $('#imgPreview').attr('src', image_url);

    //         image.onload = (e) => {
    //             let canvas = document.createElement('canvas');
    //             canvas.width = 250;
    //             canvas.height = 150;

    //             const context = canvas.getContext("2d");
    //             context.drawImage(image, 0, 0, canvas.width, canvas.height);

    //             let new_image_url = context.canvas.toDataURL("image/jpeg", 90);
    //             imgContainer = new_image_url;
    //             $('#bukti').val(imgContainer);
    //         }
    //     }
    // }

    $('#imgFileTAMU').change(function(e){
        imgToBase64(this,2);
    });
    $('#imgFileTAMU2').change(function(e){
        imgToBase64(this,4);
    });
    

    btnOtoSKB.click(function(e){
        e.preventDefault();

        let validation = validations();
        let nik = $('#nik_PIC').val();
        let pass = $('#password').val();
        let id = $('#idACC').val();
        let btn = $(this);

        if(!validation){
            return;
        }


        $.ajax({
            url: '<?= base_url('Guest/otorisasi_PIC') ?>',
            method: 'POST',
            data: {nik,pass,id},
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

    spjbMasterCariModal.on('show.bs.modal', function (e) {
        
        modalCari(null);

    });

     modalCloseSpjbMasterCari.click(function(e){
        e.preventDefault();

        if(showDataSpjbMasterCari.children().length > 0){
            showDataSpjbMasterCari.children().remove();
        }

        $('#checkManual').prop('checked', false);

        if($('#tipeCari').text() === "NIK"){
            spjbMasterCariModal.modal('hide');
            formPribadi.modal('show');
            $('#tipeCari').text('');
            $('#txCari').val('');
            return;
        }
        if($('#tipeCari').text() === "NIK2"){
            spjbMasterCariModal.modal('hide');
            formPerusahaan.modal('show');
            $('#tipeCari').text('');
            $('#txCari').val('');
            return;
        }
        if($('#tipeCari').text() === "NIK3"){
            spjbMasterCariModal.modal('hide');
            $('#accModal').modal('show');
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
            url: '<?= base_url('Guest/modal_cari') ?>',
            method: 'GET',
            data: {txCari,tipeCari,txMethod},
            beforeSend: function(){
                showDataSpjbMasterCari.html(loader);
            },
        }).done(res => {
            // console.log(res);
            showDataSpjbMasterCari.html(res);
        });
    }
    
    $('#txCari').keyup(function(e){

        if (globalTimeout != null) {
            clearTimeout(globalTimeout);
        }
        globalTimeout = setTimeout(function() {
            globalTimeout = null;  

            if (e.which == 13) {
                if($('#tipeCari').text() === "NIK"){
                    modalCari(true);
                }
                if($('#tipeCari').text() === "NIK2"){
                    modalCari(true);
                }
                if($('#tipeCari').text() === "NIK3"){
                    modalCari(true);
                }
            }

            modalCari(null);

        }, 200);

    });

    pageBody.on('dblclick', '.rowCari', function(e){
        e.preventDefault();
        
        let search = $(this).data('search');
        let title = $(this).data('title');
        let value = $(this).data('value');

        $('#checkManual').prop('disabled', false);


        if(search === "NIK"){
            $('#nikPIC').val(title);
            $('#pic').val(value);

            $('#spjbMasterCariModal').modal('hide');
            $('#tipeCari').text('');
            $('#txCari').val('');
            formPribadi.modal('show');
        }
        if(search === "NIK2"){
            $('#nikPIC2').val(title);
            $('#pic2').val(value);

            $('#spjbMasterCariModal').modal('hide');
            $('#tipeCari').text('');
            $('#txCari').val('');
            formPerusahaan.modal('show');
        }
        if(search === "NIK3"){
            $('#nik_PIC').val(title);
            $('#nama_PIC').val(value);

            $('#spjbMasterCariModal').modal('hide');
            $('#tipeCari').text('');
            $('#txCari').val('');
            $('#accModal').modal('show');
        }

    });

    pageBody.on('click', '.modalTicket', function(e){
        e.preventDefault();

        let dataId = $(this).data('id');
        let tamu = $(this).data('tamu');

        $.ajax({
            url: '<?= base_url('Guest/detail_guest') ?>',
            method: 'GET',
            data: { dataId:dataId, tamu:tamu },
            beforeSend: function(){
                $('#showDatadeliveryTicket').html(loader);
            },
        }).done(function(res){
            $('#showDatadeliveryTicket').html(res);
        });
    });

    pageBody.on('click', '.btnTTD', function(e){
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
	    const dataId = $('#dataId').val();

	    // console.log(dataSign, spjbId, dataId);

	    $.ajax({
	        url: '<?= base_url('Guest/update_ttd') ?>',
	        method: 'POST',
	        data: {dataSign,dataId},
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

    $('#tgl_awal').change(function(e){
        loadData();
    });

    $('#tgl_akhir').change(function(e){
        loadData();
    });

    $('#tipe').change(function(e){
        loadData();
    });

    pageBody.on('click', '.btnUpdate', function(e){
        e.preventDefault();
        // let idTrans = $('#idTrans').val();
        const btn = $(this);
        let currRow = $(this).closest('tr');
        let idTRANS = currRow.find('td:eq(8)').text();

        $.ajax({
            url: '<?= base_url('Guest/updateJam') ?>',
            method: 'POST',
            data: {idTRANS},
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
                return;
            }

            Swal.fire({
                title: 'Berhasil!',
                text: res.message,
                icon: 'success',
                showConfirmButton: false,
                timer: 2000
            });
            loadData();
        });
        console.log(idTRANS);
        console.log('update');
    });

    const imgToBase64 = (fileInput, no) => {
        let image_file = fileInput.files[0];
        let reader = new FileReader();
        reader.readAsDataURL(image_file);

        reader.onload = (event) => {
            if(no==1){
                let image_url = event.target.result;
                let image = $('#imgPreviewKTPhidden')[0];
                let image2 = $('#imgPreviewKTP')[0];
                $('#imgPreviewKTP').attr('src', image_url);
                $('#imgPreviewKTPhidden').attr('src', image_url);

                image.onload = (e) => {
                    let canvas = document.createElement('canvas');
                    if(image.width > image.height){
                        image.width = 420;
                        image.height = 262.5;
                        $('#imgPreviewKTP').attr('width', 250);
                        $('#imgPreviewKTP').attr('height', 150);
                    }else{
                        image.width = 262.5;
                        image.height = 420;
                        $('#imgPreviewKTP').attr('width', 150);
                        $('#imgPreviewKTP').attr('height', 250);
                    }
                    $('#widthKTP').val(image.width);
                    $('#heightKTP').val(image.height);
                }
            }else if(no==2){
                // let image_url = event.target.result;
                // let image = $('#imgPreviewTAMUhidden')[0];
                // let image2 = $('#imgPreviewTAMU')[0];
                // $('#imgPreviewTAMU').attr('src', image_url);
                // $('#imgPreviewTAMUhidden').attr('src', image_url);

                // image.onload = (e) => {
                //     let canvas = document.createElement('canvas');
                //     if(image.width > image.height){
                //         image.width = 420;
                //         image.height = 262.5;
                //         $('#imgPreviewTAMU').attr('width', 250);
                //         $('#imgPreviewTAMU').attr('height', 150);
                //     }else{
                //         image.width = 262.5;
                //         image.height = 420;
                //         $('#imgPreviewTAMU').attr('width', 150);
                //         $('#imgPreviewTAMU').attr('height', 250);
                //     }
                //     $('#widthTAMU').val(image.width);
                //     $('#heightTAMU').val(image.height);
                // }
                let image_url = event.target.result;
                let image = $('#imgPreviewTAMUhidden')[0];
                let image2 = $('#imgPreviewTAMU')[0];
                $('#imgPreviewTAMU').attr('src', image_url);
                $('#imgPreviewTAMUhidden').attr('src', image_url);

                image.onload = (e) => {
                    let canvas = document.createElement('canvas');
                    canvas.width = 250;
                    canvas.height = 150;

                    if(image.width > image.height){
                        image.width = 420;
                        image.height = 262.5;
                        $('#imgPreviewTAMU').attr('width', 250);
                        $('#imgPreviewTAMU').attr('height', 150);
                    }else{
                        image.width = 262.5;
                        image.height = 420;
                        $('#imgPreviewTAMU').attr('width', 150);
                        $('#imgPreviewTAMU').attr('height', 250);
                    }
                    canvas.width = image.width;
                    canvas.height = image.height;
                    $('#widthTAMU').val(image.width);
                    $('#heightTAMU').val(image.height);

                    const context = canvas.getContext("2d");
                    context.drawImage(image, 0, 0, canvas.width, canvas.height);

                    let new_image_url = context.canvas.toDataURL("image/jpeg", 90);
                    imgContainer = new_image_url;
                    $('#buktiTAMU').val(imgContainer);
                }
            }else if(no==3){
                let image_url = event.target.result;
                let image = $('#imgPreviewKTPhidden2')[0];
                let image2 = $('#imgPreviewKTP2')[0];
                $('#imgPreviewKTP2').attr('src', image_url);
                $('#imgPreviewKTPhidden2').attr('src', image_url);

                image.onload = (e) => {
                    let canvas = document.createElement('canvas');
                    if(image.width > image.height){
                        image.width = 420;
                        image.height = 262.5;
                        $('#imgPreviewKTP2').attr('width', 250);
                        $('#imgPreviewKTP2').attr('height', 150);
                    }else{
                        image.width = 262.5;
                        image.height = 420;
                        $('#imgPreviewKTP2').attr('width', 150);
                        $('#imgPreviewKTP2').attr('height', 250);
                    }
                    $('#widthKTP2').val(image.width);
                    $('#heightKTP2').val(image.height);
                }
            }else if(no==4){
                let image_url = event.target.result;
                let image = $('#imgPreviewTAMUhidden2')[0];
                let image2 = $('#imgPreviewTAMU2')[0];
                $('#imgPreviewTAMU2').attr('src', image_url);
                $('#imgPreviewTAMUhidden2').attr('src', image_url);

                image.onload = (e) => {
                    let canvas = document.createElement('canvas');
                    canvas.width = 250;
                    canvas.height = 150;

                    if(image.width > image.height){
                        image.width = 420;
                        image.height = 262.5;
                        $('#imgPreviewTAMU2').attr('width', 250);
                        $('#imgPreviewTAMU2').attr('height', 150);
                    }else{
                        image.width = 262.5;
                        image.height = 420;
                        $('#imgPreviewTAMU2').attr('width', 150);
                        $('#imgPreviewTAMU2').attr('height', 250);
                    }
                    canvas.width = image.width;
                    canvas.height = image.height;
                    $('#widthTAMU2').val(image.width);
                    $('#heightTAMU2').val(image.height);

                    const context = canvas.getContext("2d");
                    context.drawImage(image, 0, 0, canvas.width, canvas.height);

                    let new_image_url = context.canvas.toDataURL("image/jpeg", 90);
                    imgContainer = new_image_url;
                    $('#buktiTAMU2').val(imgContainer);
                }
                // let image_url = event.target.result;
                // let image = $('#imgPreviewTAMUhidden2')[0];
                // let image2 = $('#imgPreviewTAMU2')[0];
                // $('#imgPreviewTAMU2').attr('src', image_url);
                // $('#imgPreviewTAMUhidden2').attr('src', image_url);

                // image.onload = (e) => {
                //     let canvas = document.createElement('canvas');
                //     if(image.width > image.height){
                //         image.width = 420;
                //         image.height = 262.5;
                //         $('#imgPreviewTAMU2').attr('width', 250);
                //         $('#imgPreviewTAMU2').attr('height', 150);
                //     }else{
                //         image.width = 262.5;
                //         image.height = 420;
                //         $('#imgPreviewTAMU2').attr('width', 150);
                //         $('#imgPreviewTAMU2').attr('height', 250);
                //     }
                //     $('#widthTAMU2').val(image.width);
                //     $('#heightTAMU2').val(image.height);
                // }
            }else if(no==5){
                let image_url = event.target.result;
                let image = $('#imgPreviewhidden2')[0];
                let image2 = $('#imgPreview2')[0];
                $('#imgPreview2').attr('src', image_url);
                $('#imgPreviewhidden2').attr('src', image_url);

                image.onload = (e) => {
                    let canvas = document.createElement('canvas');
                    if(image.width > image.height){
                        image.width = 420;
                        image.height = 262.5;
                        $('#imgPreview2').attr('width', 420);
                        $('#imgPreview2').attr('height', 262.5);
                    }else{
                        image.width = 262.5;
                        image.height = 420;
                        $('#imgPreview2').attr('width', 420);
                        $('#imgPreview2').attr('height', 680);
                    }
                    $('#width2').val(image.width);
                    $('#height2').val(image.height);
                }
            }
            
        }
    }

    $('#imgFileKTP').change(function(e){
        var fileName = document.getElementById("imgFileKTP").value;
        var idxDot = fileName.lastIndexOf(".") + 1;
        var extFile = fileName.substr(idxDot, fileName.length).toLowerCase();
        if (extFile=="jpg" || extFile=="jpeg" || extFile=="png" || extFile=="heic"){
            imgToBase64(this,1);
        }else{
            alert("Only jpg/jpeg and png files are allowed!");
            $('#imgPreviewKTP').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
            document.getElementById("imgFileKTP").value = "";
        }
    });

    //  $('#imgFileTAMU').change(function(e){
    //     var fileName = document.getElementById("imgFileTAMU").value;
    //     var idxDot = fileName.lastIndexOf(".") + 1;
    //     var extFile = fileName.substr(idxDot, fileName.length).toLowerCase();
    //     if (extFile=="jpg" || extFile=="jpeg" || extFile=="png" || extFile=="heic"){
    //         imgToBase64(this,2);
    //     }else{
    //         alert("Only jpg/jpeg and png files are allowed!");
    //         $('#imgFileTAMU').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
    //         document.getElementById("imgFileTAMU").value = "";
    //     }
    // });

      $('#imgFileKTP2').change(function(e){
        var fileName = document.getElementById("imgFileKTP2").value;
        var idxDot = fileName.lastIndexOf(".") + 1;
        var extFile = fileName.substr(idxDot, fileName.length).toLowerCase();
        if (extFile=="jpg" || extFile=="jpeg" || extFile=="png" || extFile=="heic"){
            imgToBase64(this,3);
        }else{
            alert("Only jpg/jpeg and png files are allowed!");
            $('#imgFileKTP2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
            document.getElementById("imgFileKTP2").value = "";
        }
    });

    //  $('#imgFileTAMU2').change(function(e){
    //     var fileName = document.getElementById("imgFileTAMU2").value;
    //     var idxDot = fileName.lastIndexOf(".") + 1;
    //     var extFile = fileName.substr(idxDot, fileName.length).toLowerCase();
    //     if (extFile=="jpg" || extFile=="jpeg" || extFile=="png" || extFile=="heic"){
    //         imgToBase64(this,4);
    //     }else{
    //         alert("Only jpg/jpeg and png files are allowed!");
    //         $('#imgFileTAMU2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
    //         document.getElementById("imgFileTAMU2").value = "";
    //     }
    // });

    $('#imgFileUp').change(function(e){
        var fileName = document.getElementById("imgFileUp").value;
        var idxDot = fileName.lastIndexOf(".") + 1;
        var extFile = fileName.substr(idxDot, fileName.length).toLowerCase();
        if (extFile=="jpg" || extFile=="jpeg" || extFile=="png" || extFile=="heic"){
            imgToBase64(this,5);
        }else{
            alert("Only jpg/jpeg and png files are allowed!");
            $('#imgFileUp').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
            document.getElementById("imgFileUp").value = "";
        }
    });

    pageBody.on('click', '.btnOpenCanvas', function(e){
        e.preventDefault();

        const id = $(this).data('id');
        $('#dataIdFoto').val(id);
        $('#detailJadwalModal').modal('hide');
        $('#signatureModal2').modal('show');

    });

    $('#signatureCancelDraw2').click(function(e){
        e.preventDefault();
        $('#imgPreview2').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        $('#imgPreview2').attr('width', 420);
        $('#imgPreview2').attr('height', 262.5);
        $('#dataIdFoto').val('');
        $('#signatureModal2').modal('hide');
        $('#detailJadwalModal').modal('show');
    });

    $('#modalCloseDetailJadwal').click(function(e){
        e.preventDefault();

        if($('#showDataModaldetailJadwal').children().length > 0){
            $('#showDataModaldetailJadwal').children().remove();
        }
        $('#detailJadwalModal').modal('hide');
    });

    const clickback = (id) => {
        let html = '';
        let size = '';

        $.ajax({
            url: '<?= base_url('Guest/fotoDokumentasi') ?>',
            method: 'GET',
            dataType: 'JSON',
            data: {id},
            beforeSend: function(){
                $('#showDataModaldetailJadwal').html(loader);
            },
        }).done(res => {

            $('#modalDetailJadwalTitle').text(`UPLOAD FOTO DOKUMENTASI`);

            html += 
                `
                <div class="flex-shrink-0">
                    <a href="javascript:void(0)" class="btn btn-primary me-1 btnOpenCanvas" data-id="${id}"><i class="bx bxs-camera-plus"></i> UPLOAD FOTO</a>
                </div>
                <div class="row mt-6 mb-3">
                    <div class="col-sm-12">
                        <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-camera fs-5 text-primary"></i> DATA FOTO <i class="bx bxs-camera fs-5 text-primary"></i></p>
                    </div>
                </div>
                <hr>
            `;

            html += '<div class="row mb-3">';
            if(res.tes.length > 0 ){
                $.each(res.tes, (i, v) => {

                    if(v.WIDTH > v.HEIGHT){
                        size = `width="328" height="200"`;
                    }else{
                        size = `width="200" height="328"`;
                    }
                    html += 
                        `
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-8">
                                        <div class="card-body sm-3">
                                            <h5 class="card-title"><a class="fw-bold text-primary">${v.JENIS}</a></h5>
                                            <p class="card-text">
                                                <img id="PreviewImg" name="PreviewImg[]" class="rounded" src="${v.FOTO}" ${size} alt="gambar">
                                                <div class="row mb-3">
                                                    <div class="col-sm-12 custom-file">
                                                        <p class="mb-0 text-muted fw-bold">WAKTU UPLOAD : <h6 class="card-title"><a class="fw-bold text-primary">${v.TANGGALUPLOAD}</a></h6></p>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-sm-8 custom-file">
                                                        <a href="javascript:void(0)" class="btn btn-danger me-1 btnHapusFoto" data-id="${v.ID}" data-nama="${v.FOTO}"><i class="bx bxs-trash"></i> HAPUS</a>
                                                    </div>
                                                </div>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }else{
                html +=
                    `
                    <div class="col-lg-12">
                        <div class="card" style="border-color:white">
                            <div class="row g-0 align-items-center">
                                <p class="mb-0 text-muted text-center fw-bold"> ----- TIDAK ADA DATA FOTO ----- </p>
                            </div>
                        </div>
                    </div>
                `;
            }

            html += '</div>';
            $('#showDataModaldetailJadwal').html(html);
            $('#detailJadwalModal').modal('show');
        })
       
    }

    pageBody.on('click', '.btnHapusFoto', function(e){
        e.preventDefault();
        const id = $(this).data('id');
        const nama = $(this).data('nama');

        $.ajax({
            url: '<?= base_url('Guest/hapus_foto') ?>',
            method: 'POST',
            data: {nama,id},
            dataType: 'JSON',
            beforeSend: function(){
                $('#btnHapusFoto').text('MEMPROSES');
                $('#btnHapusFoto').prepend(iconLoad);
                $('#btnHapusFoto').prop('disabled', true);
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

                $('#btnHapusFoto').empty();
                $('#btnHapusFoto').prop('disabled', false);
                $('#btnHapusFoto').text("HAPUS");

                return;
            }

            Swal.fire({
                title: 'Success!',
                text: res.message,
                icon: 'success',
                showConfirmButton: false,
                timer: 2000
            });
            // $('#detailJadwalModal').modal('hide');
            if($('#showDataModaldetailJadwal').children().length > 0){
                $('#showDataModaldetailJadwal').children().remove();
            }
            $('#detailJadwalModal').modal('hide');
            // clickback(id);

            $('#btnHapusFoto').empty();
            $('#btnHapusFoto').prop('disabled', false);
            $('#btnHapusFoto').text("HAPUS");
                    
        });

    });

    pageBody.on('click', '.modalFoto', function(e){
        e.preventDefault();

        let html = '';
        let size = '';

        const dataId = $(this).data('id');

        $.ajax({
            url: '<?= base_url('Guest/fotoDokumentasi') ?>',
            method: 'GET',
            dataType: 'JSON',
            data: {dataId},
            beforeSend: function(){
                $('#showDataModaldetailJadwal').html(loader);
            },
        }).done(res => {

            $('#modalDetailJadwalTitle').text(`UPLOAD FOTO DOKUMENTASI`);

            html += 
                `
                <div class="flex-shrink-0">
                    <a href="javascript:void(0)" class="btn btn-primary me-1 btnOpenCanvas" data-id="${dataId}"><i class="bx bxs-camera-plus"></i> UPLOAD FOTO</a>
                </div>
                <div class="row mt-6 mb-3">
                    <div class="col-sm-12">
                        <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-camera fs-5 text-primary"></i> DATA FOTO <i class="bx bxs-camera fs-5 text-primary"></i></p>
                    </div>
                </div>
                <hr>
            `;

            html += '<div class="row mb-3">';
            if(res.tes.length > 0 ){
                $.each(res.tes, (i, v) => {

                    if(v.WIDTH > v.HEIGHT){
                        size = `width="328" height="200"`;
                    }else{
                        size = `width="200" height="328"`;
                    }
                    html += 
                        `
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-8">
                                        <div class="card-body sm-3">
                                            <h5 class="card-title"><a class="fw-bold text-primary">${v.JENIS}</a></h5>
                                            <p class="card-text">
                                                <img id="PreviewImg" name="PreviewImg[]" class="rounded" src="${v.FOTO}" ${size} alt="gambar">
                                                <div class="row mb-3">
                                                    <div class="col-sm-12 custom-file">
                                                        <p class="mb-0 text-muted fw-bold">WAKTU UPLOAD : <h6 class="card-title"><a class="fw-bold text-primary">${v.TANGGALUPLOAD}</a></h6></p>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-sm-8 custom-file">
                                                        <a href="javascript:void(0)" class="btn btn-danger me-1 btnHapusFoto" data-id="${v.ID}" data-nama="${v.FOTO}"><i class="bx bxs-trash"></i> HAPUS</a>
                                                    </div>
                                                </div>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }else{
                html +=
                    `
                    <div class="col-lg-12">
                        <div class="card" style="border-color:white">
                            <div class="row g-0 align-items-center">
                                <p class="mb-0 text-muted text-center fw-bold"> ----- TIDAK ADA DATA FOTO ----- </p>
                            </div>
                        </div>
                    </div>
                `;
            }

            html += '</div>';
            $('#showDataModaldetailJadwal').html(html);
            $('#detailJadwalModal').modal('show');
        })
        
    });
    pageBody.on('click', '.btnSignatureOperator', function(e){
        e.preventDefault();

        const dataId = $(this).data('id');
        const nik = $(this).data('no');
        const nama = $(this).data('nama');
        $('#idACC').val(dataId);
        $('#nik_PIC').val(nik);
        $('#hiddennik_PIC').val(nik);
        $('#nama_PIC').val(nama);
        $('#accModal').modal('show');

    });
    let inactivityTimer; // Variable to store the setTimeout ID
    const inactivityDuration = 60 * 1000; // 60 seconds (adjust as needed)

    function resetInactivityTimer() {
        clearTimeout(inactivityTimer); // Clear any existing timer
        inactivityTimer = setTimeout(reloadPage, inactivityDuration); // Start a new timer
    }

    function reloadPage() {
        window.location.reload(true); // Reload the page, optionally force from server
    }

    // Attach event listeners to detect user activity
    document.addEventListener('mousemove', resetInactivityTimer);
    document.addEventListener('keypress', resetInactivityTimer);
    document.addEventListener('mousedown', resetInactivityTimer);
    document.addEventListener('scroll', resetInactivityTimer);

    // Initialize the timer on page load
    resetInactivityTimer();
</script>
