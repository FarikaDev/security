<link href="<?= base_url('assets') ?>/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets') ?>/libs/choices.js/public/assets/styles/choices.min.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css') ?>">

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
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <div class="col-6">
                    <div class="col-xl-6 col-md-12 col-sm-12">
                        <div id="containerSearch" class="input-group">
                            <input type="text" class="form-control" value="TANGGAL" style="border:1px white solid;font-weight: bold;background-color: white;" disabled>
                            <button id="btnCari1" class="btn disabled" style="color:white"></button>
                        </div>
                        <div id="containerSearch" class="input-group">
                            <input type="text" id="tgl_awal" name="tgl_awal" class="form-control">
                            <button id="btnCari" class="btn btn-primary btn-waves waves-light">CARI </button>
                        </div>
                    </div>
                </div>
                <!-- <input id="txSearch" name="txSearch" type="text" class="form-control" placeholder="CARI NOMOR BUKTI/NIK SUPIR/NOMOR POLISI"> -->
                <input id="1" name="1" type="text" class="form-control" style="background-color: white;border:1px white;cursor: default" readonly>
                <input id="2" name="2" type="text" class="form-control" style="background-color: white;border:1px white;cursor: default" readonly>
                <div class="flex-shrink-0">
                    <!-- <button type="button" class="btn btn-soft-primary waves-effect waves-light shadow" id="btnTambahCheckUnit"><i class="bx bx-plus-circle font-size-16 align-middle"></i> TAMBAH</button> -->
                    <a class="btn btn-soft-primary waves-effect waves-light shadow" href="#" role="button" data-bs-toggle="modal" data-bs-target="#unitModal"><i class="bx bx-plus-circle font-size-16 align-middle"></i> TAMBAH</a>
                </div>
            </div>
            <div class="card-body px-0">
                <div class="table-responsive px-3" data-simplebar style="max-height: 600px;height:600px;">
                    <div id="showDataCheckUnit" class="row table-responsive">
                    </div>
                </div>                 
            </div>                     
        </div>                       
    </div>                       
</div>

<form id="unitForm" method="post" action="" class="needs-validation">
    <div class="modal fade" id="unitModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="usersModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="usersModalLabel">TAMBAH CHECK UNIT HARIAN</h5>
                    <!-- <button id="modalCloseUsers" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                </div>

                <div class="modal-body">

                    <!-- <div class="row mb-3">
                        <label for="namaperson_list" class="col-sm-4 col-form-label">TANGGAL</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="tanggalCek" name="tanggalCek" style="background-color: #f9f9f9;" readonly>
                        </div>
                    </div> -->

                    <div class="row mb-3">
                        <label for="nomobil_list" class="col-sm-4 col-form-label">NO MOBIL</label>
                        <div class="col-sm-8">
                            <select name="nomobil_list" id="nomobil_list" class="form-select">
                            </select>
                            <span id="nomobilErr" class="text-danger"></span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="tipe_list" class="col-sm-4 col-form-label">TIPE</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="tipe_list" name="tipe_list" style="background-color: #f9f9f9;" readonly>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="merek_list" class="col-sm-4 col-form-label">MEREK</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="merek_list" name="merek_list" style="background-color: #f9f9f9;" readonly>
                        </div>
                    </div>

                    <!-- <div class="row mb-3">
                        <label for="no_nik" class="col-sm-4 col-form-label">NO. NIK</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="no_nik" name="no_nik">
                        </div>
                        <div class="col-sm-2 mt-2">
                            <input type="checkbox" class="form-check-input" id="status_karyawan" name="status_karyawan">
                            <label class="form-check-label" for="status_karyawan">KONTRAK</label>
                        </div>
                    </div> -->

                    <div class="row mb-3">
                        <label for="sn_unit" class="col-sm-4 col-form-label">S/N UNIT</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="sn_unit" name="sn_unit">
                            <span id="snUnitErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="sn_engine" class="col-sm-4 col-form-label">S/N ENGINE</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="sn_engine" name="sn_engine">
                            <span id="snEngineErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="lokasi_list" class="col-sm-4 col-form-label">LOKASI</label>
                        <div class="col-sm-8">
                            <select name="lokasi_list" id="lokasi_list" class="form-select">
                            </select>
                            <span id="lokasiErr" class="text-danger"></span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="hours_meter" class="col-sm-4 col-form-label">HOURS METER</label>
                        <div class="col-sm-8">
                            <input type="text" onkeypress='return event.charCode >= 48 && event.charCode <= 57' class="form-control" id="hours_meter" name="hours_meter">
                            <span id="hpErr" class="text-danger"></span>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button id="btnSaveUnit" class="btn btn-primary">SIMPAN</button>
                    <button id="btnCancelUnit" type="button" class="btn btn-light" data-bs-dismiss="modal">BATAL</button>
                </div>
            </div>
        </div>
    </div>
</form>

<form id="checkForm" method="post" action="">
    <div class="modal fade" id="checkModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="accessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="accessModalLabel">CHECK LIST UNIT HARIAN</h4>
                    <!-- <button id="modalCloseAccess" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                </div>
                <div id="showDataAccess" class="modal-body">
                    <div class="row mb-3">
                        <div class="col-sm-12">
                            <table>
                                <tr>
                                    <td style="width:200px;"><span class="fw-bold text-muted">TANGGAL</span></td>
                                    <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                                    <td><span class="text-muted" id="tanggal"></span></td>
                                </tr>
                                <tr>
                                    <td style="width:200px;"><span class="fw-bold text-muted">KENDARAAN</span></td>
                                    <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                                    <td><span class="text-muted" id="nomobil"></span></td>
                                </tr>
                                <tr>
                                    <td style="width:200px;"><span class="fw-bold text-muted">TIPE UNIT</span></td>
                                    <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                                    <td><span class="text-muted" id="jenisKend"></span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <p class="mb-0 text-muted"><span class="fw-bold me-2">KETERANGAN</span></p>
                    <p class="mb-0 text-muted"><span class="fw-bold me-2">A &nbsp&nbsp&nbsp&nbsp&nbsp: </span><span class="text-primary fw-bold">ADA</span></p>
                    <p class="mb-0 text-muted"><span class="fw-bold me-2">B &nbsp&nbsp&nbsp&nbsp&nbsp: </span><span class="text-primary fw-bold">BAIK</span></p>
                    <p class="mb-0 text-muted"><span class="fw-bold me-2">R &nbsp&nbsp&nbsp&nbsp&nbsp: </span><span class="text-primary fw-bold">RUSAK</span></p>
                    <p class="mb-0 text-muted"><span class="fw-bold me-2">TA &nbsp&nbsp&nbsp: </span><span class="text-primary fw-bold">TIDAK ADA</span></p>
                    <br>
                    <h5 class="modal-title" id="accessModalLabel">A. ENGINE</h5>
                    <table id="datatableAccess" class="table table-hover table-bordered dt-responsive align-middle nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="border-color:white;vertical-align: middle;" rowspan="2">URAIAN</th>
                                <th class="text-center" style="border-color:white" colspan="4">NILAI KONDISI</th>
                            </tr>
                            <tr>
                                <th class="text-center" style="border-color:white">A</th>
                                <th class="text-center" style="border-color:white">B</th>
                                <th class="text-center" style="border-color:white">R</th>
                                <th class="text-center" style="border-color:white">TA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center">LEVEL AIR RADIATOR</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LEVELAIRRADIATOR_A" name="LEVELAIRRADIATOR" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LEVELAIRRADIATOR_B" name="LEVELAIRRADIATOR" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LEVELAIRRADIATOR_R" name="LEVELAIRRADIATOR" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LEVELAIRRADIATOR_TA" name="LEVELAIRRADIATOR" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">TUTUP RADIATOR</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TUTUPRADIATOR_A" name="TUTUPRADIATOR" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TUTUPRADIATOR_B" name="TUTUPRADIATOR" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TUTUPRADIATOR_R" name="TUTUPRADIATOR" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TUTUPRADIATOR_TA" name="TUTUPRADIATOR" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KEKENCANGAN FAN BELT</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KEKENCANGANFANBELT_A" name="KEKENCANGANFANBELT" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KEKENCANGANFANBELT_B" name="KEKENCANGANFANBELT" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KEKENCANGANFANBELT_R" name="KEKENCANGANFANBELT" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KEKENCANGANFANBELT_TA" name="KEKENCANGANFANBELT" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA SARINGAN UDARA</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSASARINGANUDARA_A" name="PERIKSASARINGANUDARA" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSASARINGANUDARA_B" name="PERIKSASARINGANUDARA" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSASARINGANUDARA_R" name="PERIKSASARINGANUDARA" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSASARINGANUDARA_TA" name="PERIKSASARINGANUDARA" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA LEVEL OIL ENGINE</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALEVELOILENGINE_A" name="PERIKSALEVELOILENGINE" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALEVELOILENGINE_B" name="PERIKSALEVELOILENGINE" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALEVELOILENGINE_R" name="PERIKSALEVELOILENGINE" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALEVELOILENGINE_TA" name="PERIKSALEVELOILENGINE" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">TUTUP FUEL TANK</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TUTUPFUELTANK_A" name="TUTUPFUELTANK" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TUTUPFUELTANK_B" name="TUTUPFUELTANK" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TUTUPFUELTANK_R" name="TUTUPFUELTANK" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TUTUPFUELTANK_TA" name="TUTUPFUELTANK" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA COMPRESSOR ANGIN</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSACOMPRESSORANGIN_A" name="PERIKSACOMPRESSORANGIN" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSACOMPRESSORANGIN_B" name="PERIKSACOMPRESSORANGIN" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSACOMPRESSORANGIN_R" name="PERIKSACOMPRESSORANGIN" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSACOMPRESSORANGIN_TA" name="PERIKSACOMPRESSORANGIN" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA TANGKI ANGIN</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSATANGKIANGIN_A" name="PERIKSATANGKIANGIN" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSATANGKIANGIN_B" name="PERIKSATANGKIANGIN" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSATANGKIANGIN_R" name="PERIKSATANGKIANGIN" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSATANGKIANGIN_TA" name="PERIKSATANGKIANGIN" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA BATERAI</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABATERAI_A" name="PERIKSABATERAI" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABATERAI_B" name="PERIKSABATERAI" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABATERAI_R" name="PERIKSABATERAI" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABATERAI_TA" name="PERIKSABATERAI" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA BELT ALTERNATOR</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABELTALTERNATOR_A" name="PERIKSABELTALTERNATOR" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABELTALTERNATOR_B" name="PERIKSABELTALTERNATOR" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABELTALTERNATOR_R" name="PERIKSABELTALTERNATOR" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABELTALTERNATOR_TA" name="PERIKSABELTALTERNATOR" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA MONITOR PANEL</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAMONITORPANEL_A" name="PERIKSAMONITORPANEL" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAMONITORPANEL_B" name="PERIKSAMONITORPANEL" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAMONITORPANEL_R" name="PERIKSAMONITORPANEL" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAMONITORPANEL_TA" name="PERIKSAMONITORPANEL" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA BATTERY INDICATOR</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABATTERYINDICATOR_A" name="PERIKSABATTERYINDICATOR" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABATTERYINDICATOR_B" name="PERIKSABATTERYINDICATOR" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABATTERYINDICATOR_R" name="PERIKSABATTERYINDICATOR" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABATTERYINDICATOR_TA" name="PERIKSABATTERYINDICATOR" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA TACHOMETER</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSATACHOMETER_A" name="PERIKSATACHOMETER" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSATACHOMETER_B" name="PERIKSATACHOMETER" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSATACHOMETER_R" name="PERIKSATACHOMETER" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSATACHOMETER_TA" name="PERIKSATACHOMETER" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA ENGINE PRESSURE</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAENGINEPRESSURE_A" name="PERIKSAENGINEPRESSURE" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAENGINEPRESSURE_B" name="PERIKSAENGINEPRESSURE" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAENGINEPRESSURE_R" name="PERIKSAENGINEPRESSURE" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAENGINEPRESSURE_TA" name="PERIKSAENGINEPRESSURE" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA WATER TEMPERATURE</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAWATERTEMPERATURE_A" name="PERIKSAWATERTEMPERATURE" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAWATERTEMPERATURE_B" name="PERIKSAWATERTEMPERATURE" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAWATERTEMPERATURE_R" name="PERIKSAWATERTEMPERATURE" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAWATERTEMPERATURE_TA" name="PERIKSAWATERTEMPERATURE" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA T/M TEMPERATURE</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSATMTEMPERATURE_A" name="PERIKSATMTEMPERATURE" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSATMTEMPERATURE_B" name="PERIKSATMTEMPERATURE" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSATMTEMPERATURE_R" name="PERIKSATMTEMPERATURE" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSATMTEMPERATURE_TA" name="PERIKSATMTEMPERATURE" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA AIR PRESSURE</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAAIRPRESSURE_A" name="PERIKSAAIRPRESSURE" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAAIRPRESSURE_B" name="PERIKSAAIRPRESSURE" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAAIRPRESSURE_R" name="PERIKSAAIRPRESSURE" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAAIRPRESSURE_TA" name="PERIKSAAIRPRESSURE" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA KLAKSON</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAKLAKSON_A" name="PERIKSAKLAKSON" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAKLAKSON_B" name="PERIKSAKLAKSON" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAKLAKSON_R" name="PERIKSAKLAKSON" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAKLAKSON_TA" name="PERIKSAKLAKSON" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA WIPPER</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAWIPPER_A" name="PERIKSAWIPPER" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAWIPPER_B" name="PERIKSAWIPPER" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAWIPPER_R" name="PERIKSAWIPPER" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAWIPPER_TA" name="PERIKSAWIPPER" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA LAMPU CABIN</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALAMPUCABIN_A" name="PERIKSALAMPUCABIN" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALAMPUCABIN_B" name="PERIKSALAMPUCABIN" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALAMPUCABIN_R" name="PERIKSALAMPUCABIN" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALAMPUCABIN_TA" name="PERIKSALAMPUCABIN" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA LAMPU KERJA</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALAMPUKERJA_A" name="PERIKSALAMPUKERJA" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALAMPUKERJA_B" name="PERIKSALAMPUKERJA" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALAMPUKERJA_R" name="PERIKSALAMPUKERJA" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALAMPUKERJA_TA" name="PERIKSALAMPUKERJA" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA ROTARI</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAROTARI_A" name="PERIKSAROTARI" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAROTARI_B" name="PERIKSAROTARI" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAROTARI_R" name="PERIKSAROTARI" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAROTARI_TA" name="PERIKSAROTARI" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA HAZARD DAN SEIN</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAHAZARDDANSEIN_A" name="PERIKSAHAZARDDANSEIN" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAHAZARDDANSEIN_B" name="PERIKSAHAZARDDANSEIN" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAHAZARDDANSEIN_R" name="PERIKSAHAZARDDANSEIN" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAHAZARDDANSEIN_TA" name="PERIKSAHAZARDDANSEIN" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA BACK BUZZER</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABACKBUZZER_A" name="PERIKSABACKBUZZER" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABACKBUZZER_B" name="PERIKSABACKBUZZER" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABACKBUZZER_R" name="PERIKSABACKBUZZER" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSABACKBUZZER_TA" name="PERIKSABACKBUZZER" value="TA">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <hr>
                    <h5 class="modal-title" id="accessModalLabel">B. HYDRAULIC, AIR SYSTEM & TRANSMISI</h5>
                    <br>
                    <table id="datatableAccess2" class="table table-hover table-bordered dt-responsive align-middle nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="border-color:white;vertical-align: middle;" rowspan="2">URAIAN</th>
                                <th class="text-center" style="border-color:white" colspan="4">NILAI NONDISI</th>
                            </tr>
                            <tr>
                                <th class="text-center" style="border-color:white">A</th>
                                <th class="text-center" style="border-color:white">B</th>
                                <th class="text-center" style="border-color:white">R</th>
                                <th class="text-center" style="border-color:white">TA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center">PERIKSA LEVEL OIL HYDRAULIC</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALEVELOILHYDRAULIC_A" name="PERIKSALEVELOILHYDRAULIC" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALEVELOILHYDRAULIC_B" name="PERIKSALEVELOILHYDRAULIC" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALEVELOILHYDRAULIC_R" name="PERIKSALEVELOILHYDRAULIC" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSALEVELOILHYDRAULIC_TA" name="PERIKSALEVELOILHYDRAULIC" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA HYDRAULIC TANK</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAHYDRAULICTANK_A" name="PERIKSAHYDRAULICTANK" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAHYDRAULICTANK_B" name="PERIKSAHYDRAULICTANK" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAHYDRAULICTANK_R" name="PERIKSAHYDRAULICTANK" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAHYDRAULICTANK_TA" name="PERIKSAHYDRAULICTANK" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA HOSE/PIPA HYDRAULIC</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAHOSEPIPAHYDRAULIC_A" name="PERIKSAHOSEPIPAHYDRAULIC" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAHOSEPIPAHYDRAULIC_B" name="PERIKSAHOSEPIPAHYDRAULIC" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAHOSEPIPAHYDRAULIC_R" name="PERIKSAHOSEPIPAHYDRAULIC" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAHOSEPIPAHYDRAULIC_TA" name="PERIKSAHOSEPIPAHYDRAULIC" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA OIL TRANSMISI</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAOILTRANSMISI_A" name="PERIKSAOILTRANSMISI" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAOILTRANSMISI_B" name="PERIKSAOILTRANSMISI" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAOILTRANSMISI_R" name="PERIKSAOILTRANSMISI" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAOILTRANSMISI_TA" name="PERIKSAOILTRANSMISI" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA OIL BRAKE</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAOILBRAKE_A" name="PERIKSAOILBRAKE" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAOILBRAKE_B" name="PERIKSAOILBRAKE" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAOILBRAKE_R" name="PERIKSAOILBRAKE" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAOILBRAKE_TA" name="PERIKSAOILBRAKE" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA PARKING BRAKE</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAPARKINGBRAKE_A" name="PERIKSAPARKINGBRAKE" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAPARKINGBRAKE_B" name="PERIKSAPARKINGBRAKE" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAPARKINGBRAKE_R" name="PERIKSAPARKINGBRAKE" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAPARKINGBRAKE_TA" name="PERIKSAPARKINGBRAKE" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA ALAT KEMUDI/STIR</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAALATKEMUDISTIR_A" name="PERIKSAALATKEMUDISTIR" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAALATKEMUDISTIR_B" name="PERIKSAALATKEMUDISTIR" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAALATKEMUDISTIR_R" name="PERIKSAALATKEMUDISTIR" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAALATKEMUDISTIR_TA" name="PERIKSAALATKEMUDISTIR" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA MAIN SWITCH</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAMAINSWITCH_A" name="PERIKSAMAINSWITCH" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAMAINSWITCH_B" name="PERIKSAMAINSWITCH" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAMAINSWITCH_R" name="PERIKSAMAINSWITCH" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAMAINSWITCH_TA" name="PERIKSAMAINSWITCH" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA RODA DAN BOLT</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSARODADANBOLT_A" name="PERIKSARODADANBOLT" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSARODADANBOLT_B" name="PERIKSARODADANBOLT" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSARODADANBOLT_R" name="PERIKSARODADANBOLT" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSARODADANBOLT_TA" name="PERIKSARODADANBOLT" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">PERIKSA KACA, CABIN, PINTU</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAKACACABINPINTU_A" name="PERIKSAKACACABINPINTU" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAKACACABINPINTU_B" name="PERIKSAKACACABINPINTU" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAKACACABINPINTU_R" name="PERIKSAKACACABINPINTU" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="PERIKSAKACACABINPINTU_TA" name="PERIKSAKACACABINPINTU" value="TA">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <hr>
                    <h5 class="modal-title" id="accessModalLabel">C. LAIN-LAIN</h5>
                    <br>
                    <div class="row mb-3">
                        <label for="keterangan" class="col-form-label col-sm-4">KETERANGAN</label>
                        <div class="col-sm-8">
                            <textarea style="resize: none;" name="keterangan" id="keterangan" rows="7" class="form-control"></textarea>
                            <br>
                            <button id="btnSimpanKet" type="button" data-id="" class="btn btn-primary waves-effect waves-light">SIMPAN KETERANGAN</button>
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="d-flex justify-content-between mb-3">
                            <div>SUPIR</div>
                            <div>PEMBUAT</div>
                            <div>MEKANIK</div>
                            <div>ATASAN</div>
                        </div>
                        <div class="d-flex justify-content-between mb-3 me-3" >
                            <div id="ttd_supir"></div>
                            <div id="ttd_pembuat"></div>
                            <div id="ttd_mekanik"></div>
                            <div id="ttd_atasan"></div>
                        </div>
                        <div class="d-flex justify-content-between mb-3 me-3">
                            <div><u><div id="nama_supir"></div></u></div>
                            <div><u><div id="nama_pembuat"></div></u></div>
                            <div><u><div id="nama_mekanik"></div></u></div>
                            <div><u><div id="nama_atasan"></div></u></div>
                        </div>
                    </div>
                    <!-- <div class="row mb-3">
                        <label for="keterangan" class="col-form-label col-sm-4">TTD SUPIR</label>
                        <div class="col-sm-8">
                            <div id="ttd_supir"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="keterangan" class="col-form-label col-sm-4">TTD PEMBUAT</label>
                        <div class="col-sm-8">
                            <div id="ttd_pembuat"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="keterangan" class="col-form-label col-sm-4">TTD MEKANIK</label>
                        <div class="col-sm-8">
                            <div id="ttd_mekanik"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="keterangan" class="col-form-label col-sm-4">TTD ATASAN</label>
                        <div class="col-sm-8">
                            <div id="ttd_atasan"></div>
                        </div>
                    </div> -->
                </div>
                <div class="modal-footer">
                    <button id="btnCancelCheck" type="button" class="btn btn-light">CLOSE</button>
                </div>
            </div>
        </div>
    </div>
</form>
<div>
    <input type="hidden" class="form-control" id="jenisForm" name="jenisForm" style="background-color: #f9f9f9;" readonly>
</div>

<form id="checkForm_operasional" method="post" action="">
    <div class="modal fade" id="checkModal_operasional" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="accessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="accessModalLabel">CHECK LIST UNIT HARIAN</h4>
                    <!-- <button id="modalCloseAccess" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                </div>
                <div id="showDataAccess" class="modal-body">
                    <div class="row mb-3">
                        <div class="col-sm-12">
                            <table>
                                <tr>
                                    <td style="width:200px;"><span class="fw-bold text-muted">TANGGAL</span></td>
                                    <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                                    <td><span class="text-muted" id="tanggal_operasional"></span></td>
                                </tr>
                                <tr>
                                    <td style="width:200px;"><span class="fw-bold text-muted">KENDARAAN</span></td>
                                    <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                                    <td><span class="text-muted" id="nomobil_operasional"></span></td>
                                </tr>
                                <tr>
                                    <td style="width:200px;"><span class="fw-bold text-muted">TIPE UNIT</span></td>
                                    <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                                    <td><span class="text-muted" id="jenisKend_operasional"></span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <p class="mb-0 text-muted"><span class="fw-bold me-2">KETERANGAN</span></p>
                    <p class="mb-0 text-muted"><span class="fw-bold me-2">A &nbsp&nbsp&nbsp&nbsp&nbsp: </span><span class="text-primary fw-bold">ADA</span></p>
                    <p class="mb-0 text-muted"><span class="fw-bold me-2">B &nbsp&nbsp&nbsp&nbsp&nbsp: </span><span class="text-primary fw-bold">BAIK</span></p>
                    <p class="mb-0 text-muted"><span class="fw-bold me-2">R &nbsp&nbsp&nbsp&nbsp&nbsp: </span><span class="text-primary fw-bold">RUSAK</span></p>
                    <p class="mb-0 text-muted"><span class="fw-bold me-2">TA &nbsp&nbsp&nbsp: </span><span class="text-primary fw-bold">TIDAK ADA</span></p>
                    <br>
                    <h5 class="modal-title" id="accessModalLabel">A. PERLENGKAPAN</h5>
                    <table id="datatableAccess" class="table table-hover table-bordered dt-responsive align-middle nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="border-color:white;vertical-align: middle;" rowspan="2">URAIAN</th>
                                <th class="text-center" style="border-color:white" colspan="4">NILAI KONDISI</th>
                            </tr>
                            <tr>
                                <th class="text-center" style="border-color:white">A</th>
                                <th class="text-center" style="border-color:white">B</th>
                                <th class="text-center" style="border-color:white">R</th>
                                <th class="text-center" style="border-color:white">TA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center">STNK</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="STNK_A" data-id="" name="STNK" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="STNK_B" data-id="" name="STNK" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="STNK_R" data-id="" name="STNK" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="STNK_TA" data-id="" name="STNK" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KIR</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KIR_A" name="KIR" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KIR_B" name="KIR" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KIR_R" name="KIR" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KIR_TA" name="KIR" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">AIR RADIATOR</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="AIRRADIATOR_A" name="AIRRADIATOR" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="AIRRADIATOR_B" name="AIRRADIATOR" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="AIRRADIATOR_R" name="AIRRADIATOR" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="AIRRADIATOR_TA" name="AIRRADIATOR" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">AIR AKI</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="AIRAKI_A" name="AIRAKI" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="AIRAKI_B" name="AIRAKI" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="AIRAKI_R" name="AIRAKI" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="AIRAKI_TA" name="AIRAKI" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">AIR WIPER</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="AIRWIPER_A" name="AIRWIPER" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="AIRWIPER_B" name="AIRWIPER" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="AIRWIPER_R" name="AIRWIPER" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="AIRWIPER_TA" name="AIRWIPER" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KIPAS MESIN</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KIPASMESIN_A" name="KIPASMESIN" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KIPASMESIN_B" name="KIPASMESIN" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KIPASMESIN_R" name="KIPASMESIN" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KIPASMESIN_TA" name="KIPASMESIN" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KONDISI AKI</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIAKI_A" name="KONDISIAKI" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIAKI_B" name="KONDISIAKI" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIAKI_R" name="KONDISIAKI" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIAKI_TA" name="KONDISIAKI" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KONDISI REM</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIREM_A" name="KONDISIREM" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIREM_B" name="KONDISIREM" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIREM_R" name="KONDISIREM" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIREM_TA" name="KONDISIREM" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KONDISI KOPLING</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIKOPLING_A" name="KONDISIKOPLING" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIKOPLING_B" name="KONDISIKOPLING" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIKOPLING_R" name="KONDISIKOPLING" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIKOPLING_TA" name="KONDISIKOPLING" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KONDISI BAN DEPAN</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIBANDEPAN_A" name="KONDISIBANDEPAN" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIBANDEPAN_B" name="KONDISIBANDEPAN" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIBANDEPAN_R" name="KONDISIBANDEPAN" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIBANDEPAN_TA" name="KONDISIBANDEPAN" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KONDISI BAN BELAKANG</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIBANBELAKANG_A" name="KONDISIBANBELAKANG" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIBANBELAKANG_B" name="KONDISIBANBELAKANG" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIBANBELAKANG_R" name="KONDISIBANBELAKANG" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIBANBELAKANG_TA" name="KONDISIBANBELAKANG" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KONDISI KAKI-KAKI</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIKAKIKAKI_A" name="KONDISIKAKIKAKI" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIKAKIKAKI_B" name="KONDISIKAKIKAKI" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIKAKIKAKI_R" name="KONDISIKAKIKAKI" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KONDISIKAKIKAKI_TA" name="KONDISIKAKIKAKI" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">BAN SEREP</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="BANSEREP_A" name="BANSEREP" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="BANSEREP_B" name="BANSEREP" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="BANSEREP_R" name="BANSEREP" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="BANSEREP_TA" name="BANSEREP" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KUNCI RODA</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIRODA_A" name="KUNCIRODA" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIRODA_B" name="KUNCIRODA" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIRODA_R" name="KUNCIRODA" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIRODA_TA" name="KUNCIRODA" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KUNCI PAS</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIPAS_A" name="KUNCIPAS" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIPAS_B" name="KUNCIPAS" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIPAS_R" name="KUNCIPAS" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIPAS_TA" name="KUNCIPAS" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KUNCI RING</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIRING_A" name="KUNCIRING" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIRING_B" name="KUNCIRING" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIRING_R" name="KUNCIRING" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIRING_TA" name="KUNCIRING" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KUNCI INGGRIS</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIINGGRIS_A" name="KUNCIINGGRIS" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIINGGRIS_B" name="KUNCIINGGRIS" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIINGGRIS_R" name="KUNCIINGGRIS" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIINGGRIS_TA" name="KUNCIINGGRIS" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KUNCI BUSI</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIBUSI_A" name="KUNCIBUSI" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIBUSI_B" name="KUNCIBUSI" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIBUSI_R" name="KUNCIBUSI" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KUNCIBUSI_TA" name="KUNCIBUSI" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">OBENG</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="OBENG_A" name="OBENG" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="OBENG_B" name="OBENG" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="OBENG_R" name="OBENG" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="OBENG_TA" name="OBENG" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">TANG</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TANG_A" name="TANG" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TANG_B" name="TANG" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TANG_R" name="TANG" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TANG_TA" name="TANG" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">DONGKRAK</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="DONGKRAK_A" name="DONGKRAK" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="DONGKRAK_B" name="DONGKRAK" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="DONGKRAK_R" name="DONGKRAK" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="DONGKRAK_TA" name="DONGKRAK" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">STANG DONGKRAK</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="STANGDONGKRAK_A" name="STANGDONGKRAK" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="STANGDONGKRAK_B" name="STANGDONGKRAK" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="STANGDONGKRAK_R" name="STANGDONGKRAK" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="STANGDONGKRAK_TA" name="STANGDONGKRAK" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">SEGITIGA PENGAMAN</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SEGITIGAPENGAMAN_A" name="SEGITIGAPENGAMAN" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SEGITIGAPENGAMAN_B" name="SEGITIGAPENGAMAN" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SEGITIGAPENGAMAN_R" name="SEGITIGAPENGAMAN" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SEGITIGAPENGAMAN_TA" name="SEGITIGAPENGAMAN" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">SPION LUAR</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SPIONLUAR_A" name="SPIONLUAR" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SPIONLUAR_B" name="SPIONLUAR" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SPIONLUAR_R" name="SPIONLUAR" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SPIONLUAR_TA" name="SPIONLUAR" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">SPION DALAM</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SPIONDALAM_A" name="SPIONDALAM" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SPIONDALAM_B" name="SPIONDALAM" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SPIONDALAM_R" name="SPIONDALAM" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SPIONDALAM_TA" name="SPIONDALAM" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">TUTUP BENSIN</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TUTUPBENSIN_A" name="TUTUPBENSIN" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TUTUPBENSIN_B" name="TUTUPBENSIN" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TUTUPBENSIN_R" name="TUTUPBENSIN" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="TUTUPBENSIN_TA" name="TUTUPBENSIN" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">SAFETY BELT</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SAFETYBELT_A" name="SAFETYBELT" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SAFETYBELT_B" name="SAFETYBELT" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SAFETYBELT_R" name="SAFETYBELT" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="SAFETYBELT_TA" name="SAFETYBELT" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">OBAT P3K</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="OBATP3K_A" name="OBATP3K" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="OBATP3K_B" name="OBATP3K" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="OBATP3K_R" name="OBATP3K" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="OBATP3K_TA" name="OBATP3K" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">LAMPU PLAFON</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUPLAFON_A" name="LAMPUPLAFON" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUPLAFON_B" name="LAMPUPLAFON" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUPLAFON_R" name="LAMPUPLAFON" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUPLAFON_TA" name="LAMPUPLAFON" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">LAMPU JAUH</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUJAUH_A" name="LAMPUJAUH" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUJAUH_B" name="LAMPUJAUH" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUJAUH_R" name="LAMPUJAUH" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUJAUH_TA" name="LAMPUJAUH" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">LAMPU DEKAT</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUDEKAT_A" name="LAMPUDEKAT" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUDEKAT_B" name="LAMPUDEKAT" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUDEKAT_R" name="LAMPUDEKAT" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUDEKAT_TA" name="LAMPUDEKAT" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">LAMPU MUNDUR</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUMUNDUR_A" name="LAMPUMUNDUR" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUMUNDUR_B" name="LAMPUMUNDUR" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUMUNDUR_R" name="LAMPUMUNDUR" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUMUNDUR_TA" name="LAMPUMUNDUR" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">LAMPU REM</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUREM_A" name="LAMPUREM" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUREM_B" name="LAMPUREM" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUREM_R" name="LAMPUREM" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUREM_TA" name="LAMPUREM" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">LAMPU KABUT</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUKABUT_A" name="LAMPUKABUT" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUKABUT_B" name="LAMPUKABUT" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUKABUT_R" name="LAMPUKABUT" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUKABUT_TA" name="LAMPUKABUT" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">LAMPU KUNING</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUKUNING_A" name="LAMPUKUNING" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUKUNING_B" name="LAMPUKUNING" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUKUNING_R" name="LAMPUKUNING" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUKUNING_TA" name="LAMPUKUNING" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">LAMPU SEIN</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUSEIN_A" name="LAMPUSEIN" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUSEIN_B" name="LAMPUSEIN" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUSEIN_R" name="LAMPUSEIN" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAMPUSEIN_TA" name="LAMPUSEIN" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">LAP CHAMOIS</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAPCHAMOIS_A" name="LAPCHAMOIS" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAPCHAMOIS_B" name="LAPCHAMOIS" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAPCHAMOIS_R" name="LAPCHAMOIS" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="LAPCHAMOIS_TA" name="LAPCHAMOIS" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">WIPER</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="WIPER_A" name="WIPER" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="WIPER_B" name="WIPER" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="WIPER_R" name="WIPER" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="WIPER_TA" name="WIPER" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">KLAKSON</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KLAKSON_A" name="KLAKSON" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KLAKSON_B" name="KLAKSON" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KLAKSON_R" name="KLAKSON" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="KLAKSON_TA" name="KLAKSON" value="TA">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">INDIKATOR MOBIL</td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="INDIKATORMOBIL_A" name="INDIKATORMOBIL" value="A">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="INDIKATORMOBIL_B" name="INDIKATORMOBIL" value="B">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="INDIKATORMOBIL_R" name="INDIKATORMOBIL" value="R">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" id="INDIKATORMOBIL_TA" name="INDIKATORMOBIL" value="TA">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <hr>
                    <h5 class="modal-title" id="accessModalLabel">B. LAIN-LAIN</h5>
                    <br>
                    <div class="row mb-3">
                        <label for="keterangan" class="col-form-label col-sm-4">KETERANGAN</label>
                        <div class="col-sm-8">
                            <textarea style="resize: none;" name="keterangan_operasional" id="keterangan_operasional" rows="7" class="form-control"></textarea>
                            <br>
                            <button id="btnSimpanKet_operasional" type="button" data-id="" class="btn btn-primary waves-effect waves-light">SIMPAN KETERANGAN</button>
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="d-flex justify-content-between mb-3">
                            <div>SUPIR</div>
                            <div>PEMBUAT</div>
                            <div>MEKANIK</div>
                            <div>ATASAN</div>
                        </div>
                        <div class="d-flex justify-content-between mb-3 me-3" >
                            <div id="ttd_supir_operasional"></div>
                            <div id="ttd_pembuat_operasional"></div>
                            <div id="ttd_mekanik_operasional"></div>
                            <div id="ttd_atasan_operasional"></div>
                        </div>
                        <div class="d-flex justify-content-between mb-3 me-3">
                            <div><u><div id="nama_supir_operasional"></div></u></div>
                            <div><u><div id="nama_pembuat_operasional"></div></u></div>
                            <div><u><div id="nama_mekanik_operasional"></div></u></div>
                            <div><u><div id="nama_atasan_operasional"></div></u></div>
                        </div>
                    </div>
                    <!-- <div class="row mb-3">
                        <label for="keterangan" class="col-form-label col-sm-4">TTD SUPIR</label>
                        <div class="col-sm-8">
                            <div id="ttd_supir"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="keterangan" class="col-form-label col-sm-4">TTD PEMBUAT</label>
                        <div class="col-sm-8">
                            <div id="ttd_pembuat"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="keterangan" class="col-form-label col-sm-4">TTD MEKANIK</label>
                        <div class="col-sm-8">
                            <div id="ttd_mekanik"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="keterangan" class="col-form-label col-sm-4">TTD ATASAN</label>
                        <div class="col-sm-8">
                            <div id="ttd_atasan"></div>
                        </div>
                    </div> -->
                </div>
                <div class="modal-footer">
                    <button id="btnCancelCheck_operasional" type="button" class="btn btn-light">CLOSE</button>
                </div>
            </div>
        </div>
    </div>
</form>

<form id="signatureForm" method="post" action="" class="needs-validation">
<div class="modal fade" id="signatureModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="signatureModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="signatureModalLabel">TANDA TANGAN</h5>
                    <button id="signatureCancelDraw" type="button" class="btn-close" ></button>
                </div>

                <div id="signatureData" class="modal-body">

                    <div class="wrapper m-auto">
                        <canvas id="signature-pad" class="signature-pad" width="400" height="200"></canvas>
                    </div>
                    

                </div>           

                <div class="modal-footer">
                    <input type="hidden" id="dataId" name="dataId">
                    <input type="hidden" id="idcheck" name="idcheck">
                    <button id="btnSimpanDraw" type="button" class="btn btn-primary waves-effect waves-primary">SIMPAN</button>
                    <button id="clearDraw" type="button" class="btn btn-light waves-effect waves-light">RESET</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="<?= base_url('assets') ?>/libs/sweetalert2/sweetalert2.min.js"></script>
<!-- choices js -->
<script src="<?= base_url('assets/libs/flatpickr/flatpickr.min.js') ?>"></script>

<script src="<?= base_url('assets') ?>/libs/choices.js/public/assets/scripts/choices.min.js"></script>

<script src="<?= base_url('assets') ?>/libs/glightbox/js/glightbox.min.js"></script>
<!-- choices -->
<script src="<?= base_url('assets') ?>/libs/choices.js/public/assets/scripts/choices.min.js"></script>

<script src="<?= base_url('assets/js/jquery-ui.min.js') ?>"></script>

<script src="<?= base_url('assets') ?>/libs/sweetalert2/sweetalert3.min.js"></script>

<script src="<?= base_url('assets/signature_pad/signature_pad.umd.js') ?>"></script>

<script>
    const btnCancelUnit = $('#btnCancelUnit');
    const btnCancelCheck = $('#btnCancelCheck');
    const unitModal = $('#unitModal');
    const checkModal = $('#checkModal');
    const checkModal_operasional = $('#checkModal_operasional');
    const btnSaveUnit = $('#btnSaveUnit');
    // const checkModal = $('#checkModal');

    var canvas = $('#signature-pad')[0];
    let clearDraw = $('#clearDraw');
    let saveDraw = $('#btnSimpanDraw');
    let signatureCancelDraw = $('#signatureCancelDraw');

    let tglAwal = flatpickr('#tgl_awal', {
        defaultDate: new Date(),
        dateFormat: 'd-M-Y'
    });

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
    

    let choices;
    let choices2;

    const listMobil = () => {
        $.ajax({
            url: '<?= base_url('CheckUnit/list_mobil') ?>',
            method: 'GET', 
            dataType: 'JSON',
            beforeSend: () => {}
        }).done( res => {
            // console.log(res[0].KODEPERSON);
            var html = '<option value="">-- SILAHKAN PILIH UNIT --</option>';

            for(i=0; i < res.length; i++){
                html += `<option value="${res[i].NOMOBIL}">${res[i].NOMOBIL}</option>`;
            }

            // console.log(html);

            $('#nomobil_list').html(html);
            choices = new Choices($('#nomobil_list')[0]);
            $('.choices').addClass('mb-0');
            // $('#kodeperson_list').selectpicker();
        });
    }

    
    listMobil();

    const ComboboxMobilList = $('#nomobil_list');
    ComboboxMobilList.on('change', function(e){
        e.preventDefault();

        let dataMobilCode = $('#nomobil_list').val();


        $.ajax({
            url: '<?= base_url('CheckUnit/tipeMerek_list') ?>',
            method: 'GET',
            data: { dataMobilCode:dataMobilCode },
            dataType: 'JSON',
            beforeSend: () => {

            },
        }).done( res => {
            // console.log(res);

            if (res.error){
                $('#tipe_list').val('');
                $('#merek_list').val('');
            }

            if (res.success){
                $('#tipe_list').val(res.data[0].TIPE);
                $('#merek_list').val(res.data[0].MEREK);
            }
        });

    });

    const listLokasi = () => {
        $.ajax({
            url: '<?= base_url('CheckUnit/list_lokasi') ?>',
            method: 'GET', 
            dataType: 'JSON',
            beforeSend: () => {}
        }).done( res => {
            // console.log(res[0].KODEPERSON);
            var html = '<option value="">-- SILAHKAN PILIH LOKASI --</option>';

            for(i=0; i < res.length; i++){
                html += `<option value="${res[i].NAMALOKASI}">${res[i].NAMALOKASI}</option>`;
            }

            // console.log(html);

            $('#lokasi_list').html(html);
            choices2 = new Choices($('#lokasi_list')[0]);
            $('.choices').addClass('mb-0');
            // $('#kodeperson_list').selectpicker();
        });
    }
    listLokasi();

    

    btnCancelUnit.click(function(e){
        e.preventDefault();
        $('#unitForm')[0].reset();
        unitModal.modal('hide');

    });

    signatureCancelDraw.click(function(e){
        e.preventDefault();
    });

    btnCancelCheck.click(function(e){
        e.preventDefault();
        $('#checkForm')[0].reset();
        let html = ``;
        $('#ttd_pembuat').html(html);
        $('#ttd_supir').html(html);
        $('#ttd_mekanik').html(html);
        $('#ttd_atasan').html(html);
        $('#jenisForm').val("");
        checkModal.modal('hide');
        // checkModal.hide();
    });

    $('#btnCancelCheck_operasional').click(function(e){
        e.preventDefault();
        $('#checkForm_operasional')[0].reset();
        let html = ``;
        $('#ttd_pembuat_operasional').html(html);
        $('#ttd_supir_operasional').html(html);
        $('#ttd_mekanik_operasional').html(html);
        $('#ttd_atasan_operasional').html(html);
        $('#jenisForm').val("");
        checkModal_operasional.modal('hide');
        // checkModal.hide();
    });

    $('#btnSimpanKet').click(function(e){
        e.preventDefault();

        
        const btn = $(this);
        const txBtn = $(this).text();
        const id = $(this).data('id');
        const txtKet = $('#keterangan').val();

        $.ajax({
            url: '<?= base_url('CheckUnit/simpan_ket') ?>',
            method: 'POST',
            data: {id, txtKet},
            dataType: 'JSON',
            beforeSend: function(){
                btn.text('memproses');
                btn.prepend(iconLoad);
                btn.prop('disabled', true);
            },
        }).done(res => {
            if (res.error){
                Swal.fire({
                    title: 'Gagal!',
                    text: res.message,
                    icon: 'error',
                    showConfirmButton: false,
                    timer: 2000
                });
                btn.empty();
                btn.prop('disabled', false);
                btn.text('SIMPAN KETERANGAN');
            }

            if (res.success){
                Swal.fire({
                    title: 'Success!',
                    text: res.message,
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 2000
                });
                btn.empty();
                btn.prop('disabled', false);
                btn.text('SIMPAN KETERANGAN');
            }
        });
    });

    $('#btnSimpanKet_operasional').click(function(e){
        e.preventDefault();

        
        const btn = $(this);
        const txBtn = $(this).text();
        const id = $(this).data('id');
        const txtKet = $('#keterangan_operasional').val();

        $.ajax({
            url: '<?= base_url('CheckUnit/simpan_ket') ?>',
            method: 'POST',
            data: {id, txtKet},
            dataType: 'JSON',
            beforeSend: function(){
                btn.text('memproses');
                btn.prepend(iconLoad);
                btn.prop('disabled', true);
            },
        }).done(res => {
            if (res.error){
                Swal.fire({
                    title: 'Gagal!',
                    text: res.message,
                    icon: 'error',
                    showConfirmButton: false,
                    timer: 2000
                });
                btn.empty();
                btn.prop('disabled', false);
                btn.text('SIMPAN KETERANGAN');
            }

            if (res.success){
                Swal.fire({
                    title: 'Success!',
                    text: res.message,
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 2000
                });
                btn.empty();
                btn.prop('disabled', false);
                btn.text('SIMPAN KETERANGAN');
            }
        });
    });

    btnSaveUnit.click(function(e){
        e.preventDefault();

        const btn = $(this);
        const txBtn = $(this).text();
        const form = $('#unitForm');


        if(!$('#nomobil_list').val()){
            $('#nomobilErr').text('UNIT BELUM DIPILIH');
            return;
        }else{
            $('#nomobilErr').text('');
        }

        if(!$('#lokasi_list').val()){
            $('#lokasiErr').text('LOKASI BELUM DIPILIH');
            return;
        }else{
            $('#lokasiErr').text('');
        }


        if(txBtn === "SIMPAN"){

            $.ajax({
                url: '<?= base_url('CheckUnit/simpan_unit') ?>',
                method: 'POST',
                data: $('#unitForm').serialize(),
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
                    $('#unitForm')[0].reset();
                    unitModal.modal('hide');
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
                $('#unitForm')[0].reset();
                unitModal.modal('hide');
                loadData();
                
            });
        }
    });
    $('#btnCari').click(function(e){
        e.preventDefault();

        loadData();
    });
    const loadData = () => {
        // let txSearch = $('#txSearch').val();
        let dateAwal = $('#tgl_awal').val();
        
        $.ajax({
            url: '<?= base_url('CheckUnit/get_all_record') ?>',
            method: 'POST',
            data: {dateAwal},
            beforeSend: function(){
                $('#showDataCheckUnit').html(loader);
            }
        }).done(res => {
            $('#showDataCheckUnit').html(res);
        });
    }
    loadData();

    const updateAccess = $('body').on('click', '.form-check-input', function() {
        const id = $(this).data('id');
        let jenisForm = $('#jenisForm').val();
        // const id = $(this).data('id');
        if(jenisForm === "LOADER"){
            const dataForm = {
                id : id,
                jenisForm : jenisForm,
                I1 : $("input[name='LEVELAIRRADIATOR']:checked").val(),
                I2 : $("input[name='TUTUPRADIATOR']:checked").val(),
                I3 : $("input[name='KEKENCANGANFANBELT']:checked").val(),
                I4 : $("input[name='PERIKSASARINGANUDARA']:checked").val(),
                I5 : $("input[name='PERIKSALEVELOILENGINE']:checked").val(),
                I6 : $("input[name='TUTUPFUELTANK']:checked").val(),
                I7 : $("input[name='PERIKSACOMPRESSORANGIN']:checked").val(),
                I8 : $("input[name='PERIKSATANGKIANGIN']:checked").val(),
                I9 : $("input[name='PERIKSABATERAI']:checked").val(),
                I10 : $("input[name='PERIKSABELTALTERNATOR']:checked").val(),
                I11 : $("input[name='PERIKSAMONITORPANEL']:checked").val(),
                I12 : $("input[name='PERIKSABATTERYINDICATOR']:checked").val(),
                I13 : $("input[name='PERIKSATACHOMETER']:checked").val(),
                I14 : $("input[name='PERIKSAENGINEPRESSURE']:checked").val(),
                I15 : $("input[name='PERIKSAWATERTEMPERATURE']:checked").val(),
                I16 : $("input[name='PERIKSATMTEMPERATURE']:checked").val(),
                I17 : $("input[name='PERIKSAAIRPRESSURE']:checked").val(),
                I18 : $("input[name='PERIKSAKLAKSON']:checked").val(),
                I19 : $("input[name='PERIKSAWIPPER']:checked").val(),
                I20 : $("input[name='PERIKSALAMPUCABIN']:checked").val(),
                I21 : $("input[name='PERIKSALAMPUKERJA']:checked").val(),
                I22 : $("input[name='PERIKSAROTARI']:checked").val(),
                I23 : $("input[name='PERIKSAHAZARDDANSEIN']:checked").val(),
                I24 : $("input[name='PERIKSABACKBUZZER']:checked").val(),
                I25 : $("input[name='PERIKSALEVELOILHYDRAULIC']:checked").val(),
                I26 : $("input[name='PERIKSAHYDRAULICTANK']:checked").val(),
                I27 : $("input[name='PERIKSAHOSEPIPAHYDRAULIC']:checked").val(),
                I28 : $("input[name='PERIKSAOILTRANSMISI']:checked").val(),
                I29 : $("input[name='PERIKSAOILBRAKE']:checked").val(),
                I30 : $("input[name='PERIKSAPARKINGBRAKE']:checked").val(),
                I31 : $("input[name='PERIKSAALATKEMUDISTIR']:checked").val(),
                I32 : $("input[name='PERIKSAMAINSWITCH']:checked").val(),
                I33 : $("input[name='PERIKSARODADANBOLT']:checked").val(),
                I34 : $("input[name='PERIKSAKACACABINPINTU']:checked").val(),
            };
            $.ajax({
                url: '<?= base_url('CheckUnit/update_check') ?>',
                method: 'POST',
                data: dataForm,
                dataType: 'JSON',
                beforeSend: function(resp) {},
            }).done(function(resp) {
                // console.log(resp);
                if (resp.error) {
                    Swal.fire({
                        title: 'Error!',
                        text: resp.message,
                        icon: 'error',
                        showConfirmButton: false,
                        timer: 300
                    });
                }
                if (resp.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: resp.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 300
                    });
                }
            });
        }else if(jenisForm === "OPERASIONAL"){

            const dataForm = {
                id : id,
                jenisForm : jenisForm,
                I1 : $("input[name='STNK']:checked").val(),
                I2 : $("input[name='KIR']:checked").val(),
                I3 : $("input[name='AIRRADIATOR']:checked").val(),
                I4 : $("input[name='AIRAKI']:checked").val(),
                I5 : $("input[name='AIRWIPER']:checked").val(),
                I6 : $("input[name='KIPASMESIN']:checked").val(),
                I7 : $("input[name='KONDISIAKI']:checked").val(),
                I8 : $("input[name='KONDISIREM']:checked").val(),
                I9 : $("input[name='KONDISIKOPLING']:checked").val(),
                I10 : $("input[name='KONDISIBANDEPAN']:checked").val(),
                I11 : $("input[name='KONDISIBANBELAKANG']:checked").val(),
                I12 : $("input[name='KONDISIKAKIKAKI']:checked").val(),
                I13 : $("input[name='BANSEREP']:checked").val(),
                I14 : $("input[name='KUNCIRODA']:checked").val(),
                I15 : $("input[name='KUNCIPAS']:checked").val(),
                I16 : $("input[name='KUNCIRING']:checked").val(),
                I17 : $("input[name='KUNCIINGGRIS']:checked").val(),
                I18 : $("input[name='KUNCIBUSI']:checked").val(),
                I19 : $("input[name='OBENG']:checked").val(),
                I20 : $("input[name='TANG']:checked").val(),
                I21 : $("input[name='DONGKRAK']:checked").val(),
                I22 : $("input[name='STANGDONGKRAK']:checked").val(),
                I23 : $("input[name='SEGITIGAPENGAMAN']:checked").val(),
                I24 : $("input[name='SPIONLUAR']:checked").val(),
                I25 : $("input[name='SPIONDALAM']:checked").val(),
                I26 : $("input[name='TUTUPBENSIN']:checked").val(),
                I27 : $("input[name='SAFETYBELT']:checked").val(),
                I28 : $("input[name='OBATP3K']:checked").val(),
                I29 : $("input[name='LAMPUPLAFON']:checked").val(),
                I30 : $("input[name='LAMPUJAUH']:checked").val(),
                I31 : $("input[name='LAMPUDEKAT']:checked").val(),
                I32 : $("input[name='LAMPUMUNDUR']:checked").val(),
                I33 : $("input[name='LAMPUREM']:checked").val(),
                I34 : $("input[name='LAMPUKABUT']:checked").val(),
                I35 : $("input[name='LAMPUKUNING']:checked").val(),
                I36 : $("input[name='LAMPUSEIN']:checked").val(),
                I37 : $("input[name='LAPCHAMOIS']:checked").val(),
                I38 : $("input[name='WIPER']:checked").val(),
                I39 : $("input[name='KLAKSON']:checked").val(),
                I40 : $("input[name='INDIKATORMOBIL']:checked").val(),
            };
            $.ajax({
                url: '<?= base_url('CheckUnit/update_check') ?>',
                method: 'POST',
                data: dataForm,
                dataType: 'JSON',
                beforeSend: function(resp) {},
            }).done(function(resp) {
                // console.log(resp);
                if (resp.error) {
                    Swal.fire({
                        title: 'Error!',
                        text: resp.message,
                        icon: 'error',
                        showConfirmButton: false,
                        timer: 300
                    });
                }
                if (resp.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: resp.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 300
                    });
                }
            });
        }
        
    });
    pageBody.on('click', '.checkBtn', function(e){
        e.preventDefault();

        // const kodeSPJB = $(this).data('no');
        let currRow = $(this).closest('tr');
        let id = currRow.find('td:eq(0)').text();
        let tanggal = currRow.find('td:eq(2)').text();
        let nomobil = currRow.find('td:eq(3)').text();
        let jenisKend = currRow.find('td:eq(4)').text();

        $.ajax({
            url: '<?= base_url('CheckUnit/get_dataCheck') ?>',
            method: 'GET',
            data: {id},
            dataType: 'JSON',
            beforeSend: function(){

            }
        }).done(res => {

                if(jenisKend === "LOADER"){
                    $('#jenisForm').val("LOADER");
                    $('#tanggal').html(tanggal);
                    $('#nomobil').html(nomobil);
                    $('#jenisKend').html(jenisKend);

                    if(res.detail.I1 === "A"){
                        $('#LEVELAIRRADIATOR_A').prop('checked', true);
                    }else if(res.detail.I1 === "B"){
                        $('#LEVELAIRRADIATOR_B').prop('checked', true);
                    }else if(res.detail.I1 === "R"){
                        $('#LEVELAIRRADIATOR_R').prop('checked', true);
                    }else if(res.detail.I1 === "TA"){
                        $('#LEVELAIRRADIATOR_TA').prop('checked', true);
                    }

                    if(res.detail.I2 === "A"){
                        $('#TUTUPRADIATOR_A').prop('checked', true);
                    }else if(res.detail.I2 === "B"){
                        $('#TUTUPRADIATOR_B').prop('checked', true);
                    }else if(res.detail.I2 === "R"){
                        $('#TUTUPRADIATOR_R').prop('checked', true);
                    }else if(res.detail.I2 === "TA"){
                        $('#TUTUPRADIATOR_TA').prop('checked', true);
                    }
                        
                    if(res.detail.I3 === "A"){
                        $('#KEKENCANGANFANBELT_A').prop('checked', true);
                    }else if(res.detail.I3 === "B"){
                        $('#KEKENCANGANFANBELT_A').prop('checked', true);
                    }else if(res.detail.I3 === "R"){
                        $('#KEKENCANGANFANBELT_A').prop('checked', true);
                    }else if(res.detail.I3 === "TA"){
                        $('#KEKENCANGANFANBELT_A').prop('checked', true);
                    }

                    

                    if(res.detail.I4 === "A"){
                        $('#PERIKSASARINGANUDARA_A').prop('checked', true);
                    }
                    if(res.detail.I4 === "B"){
                        $('#PERIKSASARINGANUDARA_B').prop('checked', true);
                    }
                    if(res.detail.I4 === "R"){
                        $('#PERIKSASARINGANUDARA_R').prop('checked', true);
                    }
                    if(res.detail.I4 === "TA"){
                        $('#PERIKSASARINGANUDARA_TA').prop('checked', true);
                    }

                    if(res.detail.I5 === "A"){
                        $('#PERIKSALEVELOILENGINE_A').prop('checked', true);
                    }
                    if(res.detail.I5 === "B"){
                        $('#PERIKSALEVELOILENGINE_B').prop('checked', true);
                    }
                    if(res.detail.I5 === "R"){
                        $('#PERIKSALEVELOILENGINE_R').prop('checked', true);
                    }
                    if(res.detail.I5 === "TA"){
                        $('#PERIKSALEVELOILENGINE_TA').prop('checked', true);
                    }

                    if(res.detail.I6 === "A"){
                        $('#TUTUPFUELTANK_A').prop('checked', true);
                    }else if(res.detail.I6 === "B"){
                        $('#TUTUPFUELTANK_B').prop('checked', true);
                    }else if(res.detail.I6 === "R"){
                        $('#TUTUPFUELTANK_R').prop('checked', true);
                    }else if(res.detail.I6 === "TA"){
                        $('#TUTUPFUELTANK_TA').prop('checked', true);
                    }

                    if(res.detail.I7 === "A"){
                        $('#PERIKSACOMPRESSORANGIN_A').prop('checked', true);
                    }else if(res.detail.I7 === "B"){
                        $('#PERIKSACOMPRESSORANGIN_B').prop('checked', true);
                    }else if(res.detail.I7 === "R"){
                        $('#PERIKSACOMPRESSORANGIN_R').prop('checked', true);
                    }else if(res.detail.I7 === "TA"){
                        $('#PERIKSACOMPRESSORANGIN_TA').prop('checked', true);
                    }

                    if(res.detail.I8 === "A"){
                        $('#PERIKSATANGKIANGIN_A').prop('checked', true);
                    }else if(res.detail.I8 === "B"){
                        $('#PERIKSATANGKIANGIN_B').prop('checked', true);
                    }else if(res.detail.I8 === "R"){
                        $('#PERIKSATANGKIANGIN_R').prop('checked', true);
                    }else if(res.detail.I8 === "TA"){
                        $('#PERIKSATANGKIANGIN_TA').prop('checked', true);
                    }

                    if(res.detail.I9 === "A"){
                        $('#PERIKSABATERAI_A').prop('checked', true);
                    }else if(res.detail.I9 === "B"){
                        $('#PERIKSABATERAI_B').prop('checked', true);
                    }else if(res.detail.I9 === "R"){
                        $('#PERIKSABATERAI_R').prop('checked', true);
                    }else if(res.detail.I9 === "TA"){
                        $('#PERIKSABATERAI_TA').prop('checked', true);
                    }

                    if(res.detail.I10 === "A"){
                        $('#PERIKSABELTALTERNATOR_A').prop('checked', true);
                    }else if(res.detail.I10 === "B"){
                        $('#PERIKSABELTALTERNATOR_B').prop('checked', true);
                    }else if(res.detail.I10 === "R"){
                        $('#PERIKSABELTALTERNATOR_R').prop('checked', true);
                    }else if(res.detail.I10 === "TA"){
                        $('#PERIKSABELTALTERNATOR_TA').prop('checked', true);
                    }

                    if(res.detail.I11 === "A"){
                        $('#PERIKSAMONITORPANEL_A').prop('checked', true);
                    }else if(res.detail.I11 === "B"){
                        $('#PERIKSAMONITORPANEL_B').prop('checked', true);
                    }else if(res.detail.I11 === "R"){
                        $('#PERIKSAMONITORPANEL_R').prop('checked', true);
                    }else if(res.detail.I11 === "TA"){
                        $('#PERIKSAMONITORPANEL_TA').prop('checked', true);
                    }
                    
                    if(res.detail.I12 === "A"){
                        $('#PERIKSABATTERYINDICATOR_A').prop('checked', true);
                    }else if(res.detail.I12 === "B"){
                        $('#PERIKSABATTERYINDICATOR_B').prop('checked', true);
                    }else if(res.detail.I12 === "R"){
                        $('#PERIKSABATTERYINDICATOR_R').prop('checked', true);
                    }else if(res.detail.I12 === "TA"){
                        $('#PERIKSABATTERYINDICATO_TA').prop('checked', true);
                    }

                    if(res.detail.I13 == 'A'){
                        $('#PERIKSATACHOMETER_A').prop('checked', true);
                    }else if(res.detail.I13 == 'B'){
                        $('#PERIKSATACHOMETER_B').prop('checked', true);
                    }else if(res.detail.I13 == 'R'){
                        $('#PERIKSATACHOMETER_R').prop('checked', true);
                    }else if(res.detail.I13 == 'TA'){
                        $('#PERIKSATACHOMETER_TA').prop('checked', true);
                    }else{
                        $('#PERIKSATACHOMETER_A').prop('checked', false);
                        $('#PERIKSATACHOMETER_B').prop('checked', false);
                        $('#PERIKSATACHOMETER_R').prop('checked', false);
                        $('#PERIKSATACHOMETER_TA').prop('checked', false);
                    }

                    if(res.detail.I14 === "A"){
                        $('#PERIKSAENGINEPRES.detailSURE_A').prop('checked', true);
                    }else if(res.detail.I14 === "B"){
                        $('#PERIKSAENGINEPRES.detailSURE_B').prop('checked', true);
                    }else if(res.detail.I14 === "R"){
                        $('#PERIKSAENGINEPRES.detailSURE_R').prop('checked', true);
                    }else if(res.detail.I14 === "TA"){
                        $('#PERIKSAENGINEPRES.detailSURE_TA').prop('checked', true);
                    }

                    if(res.detail.I15 === "A"){
                        $('#PERIKSAWATERTEMPERATURE_A').prop('checked', true);
                    }else if(res.detail.I15 === "B"){
                        $('#PERIKSAWATERTEMPERATURE_B').prop('checked', true);
                    }else if(res.detail.I15 === "R"){
                        $('#PERIKSAWATERTEMPERATURE_R').prop('checked', true);
                    }else if(res.detail.I15 === "TA"){
                        $('#PERIKSAWATERTEMPERATURE_TA').prop('checked', true);
                    }

                    if(res.detail.I16 === "A"){
                        $('#PERIKSATMTEMPERATURE_A').prop('checked', true);
                    }else if(res.detail.I16 === "B"){
                        $('#PERIKSATMTEMPERATURE_B').prop('checked', true);
                    }else if(res.detail.I16 === "R"){
                        $('#PERIKSATMTEMPERATURE_R').prop('checked', true);
                    }else if(res.detail.I16 === "TA"){
                        $('#PERIKSATMTEMPERATURE_TA').prop('checked', true);
                    }

                    if(res.detail.I17 === "A"){
                        $('#PERIKSAAIRPRES.detailSURE_A').prop('checked', true);
                    }else if(res.detail.I17 === "B"){
                        $('#PERIKSAAIRPRES.detailSURE_B').prop('checked', true);
                    }else if(res.detail.I17 === "R"){
                        $('#PERIKSAAIRPRES.detailSURE_R').prop('checked', true);
                    }else if(res.detail.I17 === "TA"){
                        $('#PERIKSAAIRPRES.detailSURE_TA').prop('checked', true);
                    }

                    if(res.detail.I18 === "A"){
                        $('#PERIKSAKLAKSON_A').prop('checked', true);
                    }else if(res.detail.I18 === "B"){
                        $('#PERIKSAKLAKSON_B').prop('checked', true);
                    }else if(res.detail.I18 === "R"){
                        $('#PERIKSAKLAKSON_R').prop('checked', true);
                    }else if(res.detail.I18 === "TA"){
                        $('#PERIKSAKLAKSON_TA').prop('checked', true);
                    }

                    if(res.detail.I19 === "A"){
                        $('#PERIKSAWIPPER_A').prop('checked', true);
                    }else if(res.detail.I19 === "B"){
                        $('#PERIKSAWIPPER_B').prop('checked', true);
                    }else if(res.detail.I19 === "R"){
                        $('#PERIKSAWIPPER_R').prop('checked', true);
                    }else if(res.detail.I19 === "TA"){
                        $('#PERIKSAWIPPER_TA').prop('checked', true);
                    }

                    if(res.detail.I20 === "A"){
                        $('#PERIKSALAMPUCABIN_A').prop('checked', true);
                    }else if(res.detail.I20 === "B"){
                        $('#PERIKSALAMPUCABIN_B').prop('checked', true);
                    }else if(res.detail.I20 === "R"){
                        $('#PERIKSALAMPUCABIN_R').prop('checked', true);
                    }else if(res.detail.I20 === "TA"){
                        $('#PERIKSALAMPUCABIN_TA').prop('checked', true);
                    }

                    if(res.detail.I21 === "A"){
                        $('#PERIKSALAMPUKERJA_A').prop('checked', true);
                    }else if(res.detail.I21 === "B"){
                        $('#PERIKSALAMPUKERJA_B').prop('checked', true);
                    }else if(res.detail.I21 === "R"){
                        $('#PERIKSALAMPUKERJA_R').prop('checked', true);
                    }else if(res.detail.I21 === "TA"){
                        $('#PERIKSALAMPUKERJA_TA').prop('checked', true);
                    }

                    if(res.detail.I22 === "A"){
                        $('#PERIKSAROTARI_A').prop('checked', true);
                    }else if(res.detail.I22 === "B"){
                        $('#PERIKSAROTARI_B').prop('checked', true);
                    }else if(res.detail.I22 === "R"){
                        $('#PERIKSAROTARI_R').prop('checked', true);
                    }else if(res.detail.I22 === "TA"){
                        $('#PERIKSAROTARI_TA').prop('checked', true);
                    }

                    if(res.detail.I23 === "A"){
                        $('#PERIKSAHAZARDDANSEIN_A').prop('checked', true);
                    }else if(res.detail.I23 === "B"){
                        $('#PERIKSAHAZARDDANSEIN_B').prop('checked', true);
                    }else if(res.detail.I23 === "R"){
                        $('#PERIKSAHAZARDDANSEIN_R').prop('checked', true);
                    }else if(res.detail.I23 === "TA"){
                        $('#PERIKSAHAZARDDANSEIN_TA').prop('checked', true);
                    }

                    if(res.detail.I24 === "A"){
                        $('#PERIKSABACKBUZZER_A').prop('checked', true);
                    }else if(res.detail.I24 === "B"){
                        $('#PERIKSABACKBUZZER_B').prop('checked', true);
                    }else if(res.detail.I24 === "R"){
                        $('#PERIKSABACKBUZZER_R').prop('checked', true);
                    }else if(res.detail.I24 === "TA"){
                        $('#PERIKSABACKBUZZER_TA').prop('checked', true);
                    }

                    if(res.detail.I25 === "A"){
                        $('#PERIKSALEVELOILHYDRAULIC_A').prop('checked', true);
                    }else if(res.detail.I25 === "B"){
                        $('#PERIKSALEVELOILHYDRAULIC_B').prop('checked', true);
                    }else if(res.detail.I25 === "R"){
                        $('#PERIKSALEVELOILHYDRAULIC_R').prop('checked', true);
                    }else if(res.detail.I25 === "TA"){
                        $('#PERIKSALEVELOILHYDRAULIC_TA').prop('checked', true);
                    }

                    if(res.detail.I26 === "A"){
                        $('#PERIKSAHYDRAULICTANK_A').prop('checked', true);
                    }else if(res.detail.I26 === "B"){
                        $('#PERIKSAHYDRAULICTANK_B').prop('checked', true);
                    }else if(res.detail.I26 === "R"){
                        $('#PERIKSAHYDRAULICTANK_R').prop('checked', true);
                    }else if(res.detail.I26 === "TA"){
                        $('#PERIKSAHYDRAULICTANK_TA').prop('checked', true);
                    }

                    if(res.detail.I27 === "A"){
                        $('#PERIKSAHOSEPIPAHYDRAULIC_A').prop('checked', true);
                    }else if(res.detail.I27 === "B"){
                        $('#PERIKSAHOSEPIPAHYDRAULIC_B').prop('checked', true);
                    }else if(res.detail.I27 === "R"){
                        $('#PERIKSAHOSEPIPAHYDRAULIC_R').prop('checked', true);
                    }else if(res.detail.I27 === "TA"){
                        $('#PERIKSAHOSEPIPAHYDRAULIC_TA').prop('checked', true);
                    }

                    if(res.detail.I28 === "A"){
                        $('#PERIKSAOILTRANSMISI_A').prop('checked', true);
                    }else if(res.detail.I28 === "B"){
                        $('#PERIKSAOILTRANSMISI_B').prop('checked', true);
                    }else if(res.detail.I28 === "R"){
                        $('#PERIKSAOILTRANSMISI_R').prop('checked', true);
                    }else if(res.detail.I28 === "TA"){
                        $('#PERIKSAOILTRANSMISI_TA').prop('checked', true);
                    }

                    if(res.detail.I29 === "A"){
                        $('#PERIKSAOILBRAKE_A').prop('checked', true);
                    }else if(res.detail.I29 === "B"){
                        $('#PERIKSAOILBRAKE_B').prop('checked', true);
                    }else if(res.detail.I29 === "R"){
                        $('#PERIKSAOILBRAKE_R').prop('checked', true);
                    }else if(res.detail.I29 === "TA"){
                        $('#PERIKSAOILBRAKE_TA').prop('checked', true);
                    }

                    if(res.detail.I30 === "A"){
                        $('#PERIKSAPARKINGBRAKE_A').prop('checked', true);
                    }else if(res.detail.I30 === "B"){
                        $('#PERIKSAPARKINGBRAKE_B').prop('checked', true);
                    }else if(res.detail.I30 === "R"){
                        $('#PERIKSAPARKINGBRAKE_R').prop('checked', true);
                    }else if(res.detail.I30 === "TA"){
                        $('#PERIKSAPARKINGBRAKE_TA').prop('checked', true);
                    }

                    if(res.detail.I31 === "A"){
                        $('#PERIKSAALATKEMUDISTIR_A').prop('checked', true);
                    }else if(res.detail.I31 === "B"){
                        $('#PERIKSAALATKEMUDISTIR_B').prop('checked', true);
                    }else if(res.detail.I31 === "R"){
                        $('#PERIKSAALATKEMUDISTIR_R').prop('checked', true);
                    }else if(res.detail.I31 === "TA"){
                        $('#PERIKSAALATKEMUDISTIR_TA').prop('checked', true);
                    }

                    if(res.detail.I32 === "A"){
                        $('#PERIKSAMAINSWITCH_A').prop('checked', true);
                    }else if(res.detail.I32 === "B"){
                        $('#PERIKSAMAINSWITCH_B').prop('checked', true);
                    }else if(res.detail.I32 === "R"){
                        $('#PERIKSAMAINSWITCH_R').prop('checked', true);
                    }else if(res.detail.I32 === "TA"){
                        $('#PERIKSAMAINSWITCH_TA').prop('checked', true);
                    }

                    if(res.detail.I33 === "A"){
                        $('#PERIKSARODADANBOLT_A').prop('checked', true);
                    }else if(res.detail.I33 === "B"){
                        $('#PERIKSARODADANBOLT_B').prop('checked', true);
                    }else if(res.detail.I33 === "R"){
                        $('#PERIKSARODADANBOLT_R').prop('checked', true);
                    }else if(res.detail.I33 === "TA"){
                        $('#PERIKSARODADANBOLT_TA').prop('checked', true);
                    }

                    if(res.detail.I34 === "A"){
                        $('#PERIKSAKACACABINPINTU_A').prop('checked', true);
                    }else if(res.detail.I34 === "B"){
                        $('#PERIKSAKACACABINPINTU_B').prop('checked', true);
                    }else if(res.detail.I34 === "R"){
                        $('#PERIKSAKACACABINPINTU_R').prop('checked', true);
                    }else if(res.detail.I34 === "TA"){
                        $('#PERIKSAKACACABINPINTU_TA').prop('checked', true);
                    }

                    $('#LEVELAIRRADIATOR_A').attr('data-id', id);
                    $('#LEVELAIRRADIATOR_B').attr('data-id', id);
                    $('#LEVELAIRRADIATOR_R').attr('data-id', id);
                    $('#LEVELAIRRADIATOR_TA').attr('data-id', id);

                    $('#TUTUPRADIATOR_A').attr('data-id', id);
                    $('#TUTUPRADIATOR_B').attr('data-id', id);
                    $('#TUTUPRADIATOR_R').attr('data-id', id);
                    $('#TUTUPRADIATOR_TA').attr('data-id', id);

                    $('#KEKENCANGANFANBELT_A').attr('data-id', id);
                    $('#KEKENCANGANFANBELT_B').attr('data-id', id);
                    $('#KEKENCANGANFANBELT_R').attr('data-id', id);
                    $('#KEKENCANGANFANBELT_TA').attr('data-id', id);

                    $('#PERIKSASARINGANUDARA_A').attr('data-id', id);
                    $('#PERIKSASARINGANUDARA_B').attr('data-id', id);
                    $('#PERIKSASARINGANUDARA_R').attr('data-id', id);
                    $('#PERIKSASARINGANUDARA_TA').attr('data-id', id);

                    $('#PERIKSALEVELOILENGINE_A').attr('data-id', id);
                    $('#PERIKSALEVELOILENGINE_B').attr('data-id', id);
                    $('#PERIKSALEVELOILENGINE_R').attr('data-id', id);
                    $('#PERIKSALEVELOILENGINE_TA').attr('data-id', id);

                    $('#TUTUPFUELTANK_A').attr('data-id', id);
                    $('#TUTUPFUELTANK_B').attr('data-id', id);
                    $('#TUTUPFUELTANK_R').attr('data-id', id);
                    $('#TUTUPFUELTANK_TA').attr('data-id', id);

                    $('#PERIKSACOMPRESSORANGIN_A').attr('data-id', id);
                    $('#PERIKSACOMPRESSORANGIN_B').attr('data-id', id);
                    $('#PERIKSACOMPRESSORANGIN_R').attr('data-id', id);
                    $('#PERIKSACOMPRESSORANGIN_TA').attr('data-id', id);

                    $('#PERIKSATANGKIANGIN_A').attr('data-id', id);
                    $('#PERIKSATANGKIANGIN_B').attr('data-id', id);
                    $('#PERIKSATANGKIANGIN_R').attr('data-id', id);
                    $('#PERIKSATANGKIANGIN_TA').attr('data-id', id);

                    $('#PERIKSABATERAI_A').attr('data-id', id);
                    $('#PERIKSABATERAI_B').attr('data-id', id);
                    $('#PERIKSABATERAI_R').attr('data-id', id);
                    $('#PERIKSABATERAI_TA').attr('data-id', id);

                    $('#PERIKSABELTALTERNATOR_A').attr('data-id', id);
                    $('#PERIKSABELTALTERNATOR_B').attr('data-id', id);
                    $('#PERIKSABELTALTERNATOR_R').attr('data-id', id);
                    $('#PERIKSABELTALTERNATOR_TA').attr('data-id', id);

                    $('#PERIKSAMONITORPANEL_A').attr('data-id', id);
                    $('#PERIKSAMONITORPANEL_B').attr('data-id', id);
                    $('#PERIKSAMONITORPANEL_R').attr('data-id', id);
                    $('#PERIKSAMONITORPANEL_TA').attr('data-id', id);

                    $('#PERIKSABATTERYINDICATOR_A').attr('data-id', id);
                    $('#PERIKSABATTERYINDICATOR_B').attr('data-id', id);
                    $('#PERIKSABATTERYINDICATOR_R').attr('data-id', id);
                    $('#PERIKSABATTERYINDICATO_TA').attr('data-id', id);

                    $('#PERIKSATACHOMETER_A').attr('data-id', id);
                    $('#PERIKSATACHOMETER_B').attr('data-id', id);
                    $('#PERIKSATACHOMETER_R').attr('data-id', id);
                    $('#PERIKSATACHOMETER_TA').attr('data-id', id);

                    $('#PERIKSAENGINEPRESSURE_A').attr('data-id', id);
                    $('#PERIKSAENGINEPRESSURE_B').attr('data-id', id);
                    $('#PERIKSAENGINEPRESSURE_R').attr('data-id', id);
                    $('#PERIKSAENGINEPRESSURE_TA').attr('data-id', id);

                    $('#PERIKSAWATERTEMPERATURE_A').attr('data-id', id);
                    $('#PERIKSAWATERTEMPERATURE_B').attr('data-id', id);
                    $('#PERIKSAWATERTEMPERATURE_R').attr('data-id', id);
                    $('#PERIKSAWATERTEMPERATURE_TA').attr('data-id', id);

                    $('#PERIKSATMTEMPERATURE_A').attr('data-id', id);
                    $('#PERIKSATMTEMPERATURE_B').attr('data-id', id);
                    $('#PERIKSATMTEMPERATURE_R').attr('data-id', id);
                    $('#PERIKSATMTEMPERATURE_TA').attr('data-id', id);

                    $('#PERIKSAAIRPRESSURE_A').attr('data-id', id);
                    $('#PERIKSAAIRPRESSURE_B').attr('data-id', id);
                    $('#PERIKSAAIRPRESSURE_R').attr('data-id', id);
                    $('#PERIKSAAIRPRESSURE_TA').attr('data-id', id);

                    $('#PERIKSAKLAKSON_A').attr('data-id', id);
                    $('#PERIKSAKLAKSON_B').attr('data-id', id);
                    $('#PERIKSAKLAKSON_R').attr('data-id', id);
                    $('#PERIKSAKLAKSON_TA').attr('data-id', id);

                    $('#PERIKSAWIPPER_A').attr('data-id', id);
                    $('#PERIKSAWIPPER_B').attr('data-id', id);
                    $('#PERIKSAWIPPER_R').attr('data-id', id);
                    $('#PERIKSAWIPPER_TA').attr('data-id', id);

                    $('#PERIKSALAMPUCABIN_A').attr('data-id', id);
                    $('#PERIKSALAMPUCABIN_B').attr('data-id', id);
                    $('#PERIKSALAMPUCABIN_R').attr('data-id', id);
                    $('#PERIKSALAMPUCABIN_TA').attr('data-id', id);

                    $('#PERIKSALAMPUKERJA_A').attr('data-id', id);
                    $('#PERIKSALAMPUKERJA_B').attr('data-id', id);
                    $('#PERIKSALAMPUKERJA_R').attr('data-id', id);
                    $('#PERIKSALAMPUKERJA_TA').attr('data-id', id);

                    $('#PERIKSAROTARI_A').attr('data-id', id);
                    $('#PERIKSAROTARI_B').attr('data-id', id);
                    $('#PERIKSAROTARI_R').attr('data-id', id);
                    $('#PERIKSAROTARI_TA').attr('data-id', id);

                    $('#PERIKSAHAZARDDANSEIN_A').attr('data-id', id);
                    $('#PERIKSAHAZARDDANSEIN_B').attr('data-id', id);
                    $('#PERIKSAHAZARDDANSEIN_R').attr('data-id', id);
                    $('#PERIKSAHAZARDDANSEIN_TA').attr('data-id', id);

                    $('#PERIKSABACKBUZZER_A').attr('data-id', id);
                    $('#PERIKSABACKBUZZER_B').attr('data-id', id);
                    $('#PERIKSABACKBUZZER_R').attr('data-id', id);
                    $('#PERIKSABACKBUZZER_TA').attr('data-id', id);

                    $('#PERIKSALEVELOILHYDRAULIC_A').attr('data-id', id);
                    $('#PERIKSALEVELOILHYDRAULIC_B').attr('data-id', id);
                    $('#PERIKSALEVELOILHYDRAULIC_R').attr('data-id', id);
                    $('#PERIKSALEVELOILHYDRAULIC_TA').attr('data-id', id);

                    $('#PERIKSAHYDRAULICTANK_A').attr('data-id', id);
                    $('#PERIKSAHYDRAULICTANK_B').attr('data-id', id);
                    $('#PERIKSAHYDRAULICTANK_R').attr('data-id', id);
                    $('#PERIKSAHYDRAULICTANK_TA').attr('data-id', id);

                    $('#PERIKSAHOSEPIPAHYDRAULIC_A').attr('data-id', id);
                    $('#PERIKSAHOSEPIPAHYDRAULIC_B').attr('data-id', id);
                    $('#PERIKSAHOSEPIPAHYDRAULIC_R').attr('data-id', id);
                    $('#PERIKSAHOSEPIPAHYDRAULIC_TA').attr('data-id', id);

                    $('#PERIKSAOILTRANSMISI_A').attr('data-id', id);
                    $('#PERIKSAOILTRANSMISI_B').attr('data-id', id);
                    $('#PERIKSAOILTRANSMISI_R').attr('data-id', id);
                    $('#PERIKSAOILTRANSMISI_TA').attr('data-id', id);

                    $('#PERIKSAOILBRAKE_A').attr('data-id', id);
                    $('#PERIKSAOILBRAKE_B').attr('data-id', id);
                    $('#PERIKSAOILBRAKE_R').attr('data-id', id);
                    $('#PERIKSAOILBRAKE_TA').attr('data-id', id);

                    $('#PERIKSAPARKINGBRAKE_A').attr('data-id', id);
                    $('#PERIKSAPARKINGBRAKE_B').attr('data-id', id);
                    $('#PERIKSAPARKINGBRAKE_R').attr('data-id', id);
                    $('#PERIKSAPARKINGBRAKE_TA').attr('data-id', id);

                    $('#PERIKSAALATKEMUDISTIR_A').attr('data-id', id);
                    $('#PERIKSAALATKEMUDISTIR_B').attr('data-id', id);
                    $('#PERIKSAALATKEMUDISTIR_R').attr('data-id', id);
                    $('#PERIKSAALATKEMUDISTIR_TA').attr('data-id', id);

                    $('#PERIKSAMAINSWITCH_A').attr('data-id', id);
                    $('#PERIKSAMAINSWITCH_B').attr('data-id', id);
                    $('#PERIKSAMAINSWITCH_R').attr('data-id', id);
                    $('#PERIKSAMAINSWITCH_TA').attr('data-id', id);

                    $('#PERIKSARODADANBOLT_A').attr('data-id', id);
                    $('#PERIKSARODADANBOLT_B').attr('data-id', id);
                    $('#PERIKSARODADANBOLT_R').attr('data-id', id);
                    $('#PERIKSARODADANBOLT_TA').attr('data-id', id);

                    $('#PERIKSAKACACABINPINTU_A').attr('data-id', id);
                    $('#PERIKSAKACACABINPINTU_B').attr('data-id', id);
                    $('#PERIKSAKACACABINPINTU_R').attr('data-id', id);
                    $('#PERIKSAKACACABINPINTU_TA').attr('data-id', id);


                    $('#LEVELAIRRADIATOR_A').attr('data-tipe', jenisKend);
                    $('#LEVELAIRRADIATOR_B').attr('data-tipe', jenisKend);
                    $('#LEVELAIRRADIATOR_R').attr('data-tipe', jenisKend);
                    $('#LEVELAIRRADIATOR_TA').attr('data-tipe', jenisKend);

                    $('#TUTUPRADIATOR_A').attr('data-tipe', jenisKend);
                    $('#TUTUPRADIATOR_B').attr('data-tipe', jenisKend);
                    $('#TUTUPRADIATOR_R').attr('data-tipe', jenisKend);
                    $('#TUTUPRADIATOR_TA').attr('data-tipe', jenisKend);

                    $('#KEKENCANGANFANBELT_A').attr('data-tipe', jenisKend);
                    $('#KEKENCANGANFANBELT_B').attr('data-tipe', jenisKend);
                    $('#KEKENCANGANFANBELT_R').attr('data-tipe', jenisKend);
                    $('#KEKENCANGANFANBELT_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSASARINGANUDARA_A').attr('data-tipe', jenisKend);
                    $('#PERIKSASARINGANUDARA_B').attr('data-tipe', jenisKend);
                    $('#PERIKSASARINGANUDARA_R').attr('data-tipe', jenisKend);
                    $('#PERIKSASARINGANUDARA_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSALEVELOILENGINE_A').attr('data-tipe', jenisKend);
                    $('#PERIKSALEVELOILENGINE_B').attr('data-tipe', jenisKend);
                    $('#PERIKSALEVELOILENGINE_R').attr('data-tipe', jenisKend);
                    $('#PERIKSALEVELOILENGINE_TA').attr('data-tipe', jenisKend);

                    $('#TUTUPFUELTANK_A').attr('data-tipe', jenisKend);
                    $('#TUTUPFUELTANK_B').attr('data-tipe', jenisKend);
                    $('#TUTUPFUELTANK_R').attr('data-tipe', jenisKend);
                    $('#TUTUPFUELTANK_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSACOMPRESSORANGIN_A').attr('data-tipe', jenisKend);
                    $('#PERIKSACOMPRESSORANGIN_B').attr('data-tipe', jenisKend);
                    $('#PERIKSACOMPRESSORANGIN_R').attr('data-tipe', jenisKend);
                    $('#PERIKSACOMPRESSORANGIN_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSATANGKIANGIN_A').attr('data-tipe', jenisKend);
                    $('#PERIKSATANGKIANGIN_B').attr('data-tipe', jenisKend);
                    $('#PERIKSATANGKIANGIN_R').attr('data-tipe', jenisKend);
                    $('#PERIKSATANGKIANGIN_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSABATERAI_A').attr('data-tipe', jenisKend);
                    $('#PERIKSABATERAI_B').attr('data-tipe', jenisKend);
                    $('#PERIKSABATERAI_R').attr('data-tipe', jenisKend);
                    $('#PERIKSABATERAI_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSABELTALTERNATOR_A').attr('data-tipe', jenisKend);
                    $('#PERIKSABELTALTERNATOR_B').attr('data-tipe', jenisKend);
                    $('#PERIKSABELTALTERNATOR_R').attr('data-tipe', jenisKend);
                    $('#PERIKSABELTALTERNATOR_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAMONITORPANEL_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAMONITORPANEL_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAMONITORPANEL_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAMONITORPANEL_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSABATTERYINDICATOR_A').attr('data-tipe', jenisKend);
                    $('#PERIKSABATTERYINDICATOR_B').attr('data-tipe', jenisKend);
                    $('#PERIKSABATTERYINDICATOR_R').attr('data-tipe', jenisKend);
                    $('#PERIKSABATTERYINDICATO_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSATACHOMETER_A').attr('data-tipe', jenisKend);
                    $('#PERIKSATACHOMETER_B').attr('data-tipe', jenisKend);
                    $('#PERIKSATACHOMETER_R').attr('data-tipe', jenisKend);
                    $('#PERIKSATACHOMETER_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAENGINEPRESSURE_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAENGINEPRESSURE_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAENGINEPRESSURE_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAENGINEPRESSURE_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAWATERTEMPERATURE_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAWATERTEMPERATURE_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAWATERTEMPERATURE_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAWATERTEMPERATURE_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSATMTEMPERATURE_A').attr('data-tipe', jenisKend);
                    $('#PERIKSATMTEMPERATURE_B').attr('data-tipe', jenisKend);
                    $('#PERIKSATMTEMPERATURE_R').attr('data-tipe', jenisKend);
                    $('#PERIKSATMTEMPERATURE_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAAIRPRESSURE_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAAIRPRESSURE_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAAIRPRESSURE_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAAIRPRESSURE_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAKLAKSON_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAKLAKSON_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAKLAKSON_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAKLAKSON_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAWIPPER_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAWIPPER_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAWIPPER_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAWIPPER_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSALAMPUCABIN_A').attr('data-tipe', jenisKend);
                    $('#PERIKSALAMPUCABIN_B').attr('data-tipe', jenisKend);
                    $('#PERIKSALAMPUCABIN_R').attr('data-tipe', jenisKend);
                    $('#PERIKSALAMPUCABIN_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSALAMPUKERJA_A').attr('data-tipe', jenisKend);
                    $('#PERIKSALAMPUKERJA_B').attr('data-tipe', jenisKend);
                    $('#PERIKSALAMPUKERJA_R').attr('data-tipe', jenisKend);
                    $('#PERIKSALAMPUKERJA_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAROTARI_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAROTARI_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAROTARI_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAROTARI_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAHAZARDDANSEIN_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAHAZARDDANSEIN_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAHAZARDDANSEIN_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAHAZARDDANSEIN_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSABACKBUZZER_A').attr('data-tipe', jenisKend);
                    $('#PERIKSABACKBUZZER_B').attr('data-tipe', jenisKend);
                    $('#PERIKSABACKBUZZER_R').attr('data-tipe', jenisKend);
                    $('#PERIKSABACKBUZZER_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSALEVELOILHYDRAULIC_A').attr('data-tipe', jenisKend);
                    $('#PERIKSALEVELOILHYDRAULIC_B').attr('data-tipe', jenisKend);
                    $('#PERIKSALEVELOILHYDRAULIC_R').attr('data-tipe', jenisKend);
                    $('#PERIKSALEVELOILHYDRAULIC_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAHYDRAULICTANK_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAHYDRAULICTANK_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAHYDRAULICTANK_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAHYDRAULICTANK_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAHOSEPIPAHYDRAULIC_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAHOSEPIPAHYDRAULIC_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAHOSEPIPAHYDRAULIC_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAHOSEPIPAHYDRAULIC_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAOILTRANSMISI_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAOILTRANSMISI_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAOILTRANSMISI_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAOILTRANSMISI_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAOILBRAKE_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAOILBRAKE_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAOILBRAKE_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAOILBRAKE_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAPARKINGBRAKE_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAPARKINGBRAKE_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAPARKINGBRAKE_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAPARKINGBRAKE_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAALATKEMUDISTIR_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAALATKEMUDISTIR_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAALATKEMUDISTIR_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAALATKEMUDISTIR_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAMAINSWITCH_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAMAINSWITCH_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAMAINSWITCH_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAMAINSWITCH_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSARODADANBOLT_A').attr('data-tipe', jenisKend);
                    $('#PERIKSARODADANBOLT_B').attr('data-tipe', jenisKend);
                    $('#PERIKSARODADANBOLT_R').attr('data-tipe', jenisKend);
                    $('#PERIKSARODADANBOLT_TA').attr('data-tipe', jenisKend);

                    $('#PERIKSAKACACABINPINTU_A').attr('data-tipe', jenisKend);
                    $('#PERIKSAKACACABINPINTU_B').attr('data-tipe', jenisKend);
                    $('#PERIKSAKACACABINPINTU_R').attr('data-tipe', jenisKend);
                    $('#PERIKSAKACACABINPINTU_TA').attr('data-tipe', jenisKend);

                    $('#btnSimpanKet').attr('data-id', id);
                    $('#keterangan').val(res.master.KETERANGAN);

                    if(res.master.TTDPEMBUAT === null){
                        let html = `<a id="btnSignaturePembuat" data-id="PEMBUAT" data-idcheck="${id}" class="btn btn-soft-primary waves-effect waves-light d-print-none btnSignaturePembuat"><i class="bx bxs-pen"></i> Tanda Tangan</a>`;
                        $('#ttd_pembuat').prepend(html);
                    }else{
                        let html = `<img src="${res.master.TTDPEMBUAT}" alt="" width="130">`;
                        $('#ttd_pembuat').prepend(html);
                    }

                    if(res.master.TTDSUPIR === null){
                        let html = `<a id="btnSignatureSupir" data-id="SUPIR" data-idcheck="${id}" class="btn btn-soft-primary waves-effect waves-light d-print-none btnSignatureSupir"><i class="bx bxs-pen"></i> Tanda Tangan</a>`;
                        $('#ttd_supir').prepend(html);
                    }else{
                        let html = `<img src="${res.master.TTDSUPIR}" alt="" width="130">`;
                        $('#ttd_supir').prepend(html);
                    }

                    if(res.master.TTDMEKANIK === null){
                        let html = `<a id="btnSignatureMekanik" data-id="MEKANIK" data-idcheck="${id}" class="btn btn-soft-primary waves-effect waves-light d-print-none btnSignatureMekanik"><i class="bx bxs-pen"></i> Tanda Tangan</a>`;
                        $('#ttd_mekanik').prepend(html);
                    }else{
                        let html = `<img src="${res.master.TTDMEKANIK}" alt="" width="130">`;
                        $('#ttd_mekanik').prepend(html);
                    }

                    if(res.master.TTDATASAN === null){
                        let html = `<a id="btnSignatureAtasan" data-id="ATASAN" data-idcheck="${id}" class="btn btn-soft-primary waves-effect waves-light d-print-none btnSignatureAtasan"><i class="bx bxs-pen"></i> Tanda Tangan</a>`;
                        $('#ttd_atasan').prepend(html);
                    }else{
                        let html = `<img src="${res.master.TTDATASAN}" alt="" width="130">`;
                        $('#ttd_atasan').prepend(html);
                    }

                    $('#checkModal').modal('show');

                }else if(jenisKend === "OPERASIONAL"){

                    $('#jenisForm').val("OPERASIONAL");
                    $('#tanggal_operasional').html(tanggal);
                    $('#nomobil_operasional').html(nomobil);
                    $('#jenisKend_operasional').html(jenisKend);
                    
                    if(res.detail.I1 === "A"){
                        $('#STNK_A').prop('checked', true);
                    }else if(res.detail.I1 === "B"){
                        $('#STNK_B').prop('checked', true);
                    }else if(res.detail.I1 === "R"){
                        $('#STNK_R').prop('checked', true);
                    }else if(res.detail.I1 === "TA"){
                        $('#STNK_TA').prop('checked', true);
                    }

                    if(res.detail.I2 === "A"){
                        $('#KIR_A').prop('checked', true);
                    }else if(res.detail.I2 === "B"){
                        $('#KIR_B').prop('checked', true);
                    }else if(res.detail.I2 === "R"){
                        $('#KIR_R').prop('checked', true);
                    }else if(res.detail.I2 === "TA"){
                        $('#KIR_TA').prop('checked', true);
                    }
                        
                    if(res.detail.I3 === "A"){
                        $('#AIRRADIATOR_A').prop('checked', true);
                    }else if(res.detail.I3 === "B"){
                        $('#AIRRADIATOR_A').prop('checked', true);
                    }else if(res.detail.I3 === "R"){
                        $('#AIRRADIATOR_A').prop('checked', true);
                    }else if(res.detail.I3 === "TA"){
                        $('#AIRRADIATOR_A').prop('checked', true);
                    }

                    

                    if(res.detail.I4 === "A"){
                        $('#AIRAKI_A').prop('checked', true);
                    }
                    if(res.detail.I4 === "B"){
                        $('#AIRAKI_B').prop('checked', true);
                    }
                    if(res.detail.I4 === "R"){
                        $('#AIRAKI_R').prop('checked', true);
                    }
                    if(res.detail.I4 === "TA"){
                        $('#AIRAKI_TA').prop('checked', true);
                    }

                    if(res.detail.I5 === "A"){
                        $('#AIRWIPER_A').prop('checked', true);
                    }
                    if(res.detail.I5 === "B"){
                        $('#AIRWIPER_B').prop('checked', true);
                    }
                    if(res.detail.I5 === "R"){
                        $('#AIRWIPER_R').prop('checked', true);
                    }
                    if(res.detail.I5 === "TA"){
                        $('#AIRWIPER_TA').prop('checked', true);
                    }

                    if(res.detail.I6 === "A"){
                        $('#KIPASMESIN_A').prop('checked', true);
                    }else if(res.detail.I6 === "B"){
                        $('#KIPASMESIN_B').prop('checked', true);
                    }else if(res.detail.I6 === "R"){
                        $('#KIPASMESIN_R').prop('checked', true);
                    }else if(res.detail.I6 === "TA"){
                        $('#KIPASMESIN_TA').prop('checked', true);
                    }

                    if(res.detail.I7 === "A"){
                        $('#KONDISIAKI_A').prop('checked', true);
                    }else if(res.detail.I7 === "B"){
                        $('#KONDISIAKI_B').prop('checked', true);
                    }else if(res.detail.I7 === "R"){
                        $('#KONDISIAKI_R').prop('checked', true);
                    }else if(res.detail.I7 === "TA"){
                        $('#KONDISIAKI_TA').prop('checked', true);
                    }

                    if(res.detail.I8 === "A"){
                        $('#KONDISIREM_A').prop('checked', true);
                    }else if(res.detail.I8 === "B"){
                        $('#KONDISIREM_B').prop('checked', true);
                    }else if(res.detail.I8 === "R"){
                        $('#KONDISIREM_R').prop('checked', true);
                    }else if(res.detail.I8 === "TA"){
                        $('#KONDISIREM_TA').prop('checked', true);
                    }

                    if(res.detail.I9 === "A"){
                        $('#KONDISIKOPLING_A').prop('checked', true);
                    }else if(res.detail.I9 === "B"){
                        $('#KONDISIKOPLING_B').prop('checked', true);
                    }else if(res.detail.I9 === "R"){
                        $('#KONDISIKOPLING_R').prop('checked', true);
                    }else if(res.detail.I9 === "TA"){
                        $('#KONDISIKOPLING_TA').prop('checked', true);
                    }

                    if(res.detail.I10 === "A"){
                        $('#KONDISIBANDEPAN_A').prop('checked', true);
                    }else if(res.detail.I10 === "B"){
                        $('#KONDISIBANDEPAN_B').prop('checked', true);
                    }else if(res.detail.I10 === "R"){
                        $('#KONDISIBANDEPAN_R').prop('checked', true);
                    }else if(res.detail.I10 === "TA"){
                        $('#KONDISIBANDEPAN_TA').prop('checked', true);
                    }

                    if(res.detail.I11 === "A"){
                        $('#KONDISIBANBELAKANG_A').prop('checked', true);
                    }else if(res.detail.I11 === "B"){
                        $('#KONDISIBANBELAKANG_B').prop('checked', true);
                    }else if(res.detail.I11 === "R"){
                        $('#KONDISIBANBELAKANG_R').prop('checked', true);
                    }else if(res.detail.I11 === "TA"){
                        $('#KONDISIBANBELAKANG_TA').prop('checked', true);
                    }
                    
                    if(res.detail.I12 === "A"){
                        $('#KONDISIKAKIKAKI_A').prop('checked', true);
                    }else if(res.detail.I12 === "B"){
                        $('#KONDISIKAKIKAKI_B').prop('checked', true);
                    }else if(res.detail.I12 === "R"){
                        $('#KONDISIKAKIKAKI_R').prop('checked', true);
                    }else if(res.detail.I12 === "TA"){
                        $('#KONDISIKAKIKAKI_TA').prop('checked', true);
                    }

                    if(res.detail.I13 === 'A'){
                        $('#BANSEREP_A').prop('checked', true);
                    }else if(res.detail.I13 === 'B'){
                        $('#BANSEREP_B').prop('checked', true);
                    }else if(res.detail.I13 === 'R'){
                        $('#BANSEREP_R').prop('checked', true);
                    }else if(res.detail.I13 === 'TA'){
                        $('#BANSEREP_TA').prop('checked', true);
                    }

                    if(res.detail.I14 === "A"){
                        $('#KUNCIRODA_A').prop('checked', true);
                    }else if(res.detail.I14 === "B"){
                        $('#KUNCIRODA_B').prop('checked', true);
                    }else if(res.detail.I14 === "R"){
                        $('#KUNCIRODA_R').prop('checked', true);
                    }else if(res.detail.I14 === "TA"){
                        $('#KUNCIRODA_TA').prop('checked', true);
                    }

                    if(res.detail.I15 === "A"){
                        $('#KUNCIPAS_A').prop('checked', true);
                    }else if(res.detail.I15 === "B"){
                        $('#KUNCIPAS_B').prop('checked', true);
                    }else if(res.detail.I15 === "R"){
                        $('#KUNCIPAS_R').prop('checked', true);
                    }else if(res.detail.I15 === "TA"){
                        $('#KUNCIPAS_TA').prop('checked', true);
                    }

                    if(res.detail.I16 === "A"){
                        $('#KUNCIRING_A').prop('checked', true);
                    }else if(res.detail.I16 === "B"){
                        $('#KUNCIRING_B').prop('checked', true);
                    }else if(res.detail.I16 === "R"){
                        $('#KUNCIRING_R').prop('checked', true);
                    }else if(res.detail.I16 === "TA"){
                        $('#KUNCIRING_TA').prop('checked', true);
                    }

                    if(res.detail.I17 === "A"){
                        $('#KUNCIINGGRIS_A').prop('checked', true);
                    }else if(res.detail.I17 === "B"){
                        $('#KUNCIINGGRIS_B').prop('checked', true);
                    }else if(res.detail.I17 === "R"){
                        $('#KUNCIINGGRIS_R').prop('checked', true);
                    }else if(res.detail.I17 === "TA"){
                        $('#KUNCIINGGRIS_TA').prop('checked', true);
                    }

                    if(res.detail.I18 === "A"){
                        $('#KUNCIBUSI_A').prop('checked', true);
                    }else if(res.detail.I18 === "B"){
                        $('#KUNCIBUSI_B').prop('checked', true);
                    }else if(res.detail.I18 === "R"){
                        $('#KUNCIBUSI_R').prop('checked', true);
                    }else if(res.detail.I18 === "TA"){
                        $('#KUNCIBUSI_TA').prop('checked', true);
                    }

                    if(res.detail.I19 === "A"){
                        $('#OBENG_A').prop('checked', true);
                    }else if(res.detail.I19 === "B"){
                        $('#OBENG_B').prop('checked', true);
                    }else if(res.detail.I19 === "R"){
                        $('#OBENG_R').prop('checked', true);
                    }else if(res.detail.I19 === "TA"){
                        $('#OBENG_TA').prop('checked', true);
                    }

                    if(res.detail.I20 === "A"){
                        $('#TANG_A').prop('checked', true);
                    }else if(res.detail.I20 === "B"){
                        $('#TANG_B').prop('checked', true);
                    }else if(res.detail.I20 === "R"){
                        $('#TANG_R').prop('checked', true);
                    }else if(res.detail.I20 === "TA"){
                        $('#TANG_TA').prop('checked', true);
                    }

                    if(res.detail.I21 === "A"){
                        $('#DONGKRAK_A').prop('checked', true);
                    }else if(res.detail.I21 === "B"){
                        $('#DONGKRAK_B').prop('checked', true);
                    }else if(res.detail.I21 === "R"){
                        $('#DONGKRAK_R').prop('checked', true);
                    }else if(res.detail.I21 === "TA"){
                        $('#DONGKRAK_TA').prop('checked', true);
                    }

                    if(res.detail.I22 === "A"){
                        $('#STANGDONGKRAK_A').prop('checked', true);
                    }else if(res.detail.I22 === "B"){
                        $('#STANGDONGKRAK_B').prop('checked', true);
                    }else if(res.detail.I22 === "R"){
                        $('#STANGDONGKRAK_R').prop('checked', true);
                    }else if(res.detail.I22 === "TA"){
                        $('#STANGDONGKRAK_TA').prop('checked', true);
                    }

                    if(res.detail.I23 === "A"){
                        $('#SEGITIGAPENGAMAN_A').prop('checked', true);
                    }else if(res.detail.I23 === "B"){
                        $('#SEGITIGAPENGAMAN_B').prop('checked', true);
                    }else if(res.detail.I23 === "R"){
                        $('#SEGITIGAPENGAMAN_R').prop('checked', true);
                    }else if(res.detail.I23 === "TA"){
                        $('#SEGITIGAPENGAMAN_TA').prop('checked', true);
                    }

                    if(res.detail.I24 === "A"){
                        $('#SPIONLUAR_A').prop('checked', true);
                    }else if(res.detail.I24 === "B"){
                        $('#SPIONLUAR_B').prop('checked', true);
                    }else if(res.detail.I24 === "R"){
                        $('#SPIONLUAR_R').prop('checked', true);
                    }else if(res.detail.I24 === "TA"){
                        $('#SPIONLUAR_TA').prop('checked', true);
                    }

                    if(res.detail.I25 === "A"){
                        $('#SPIONDALAM_A').prop('checked', true);
                    }else if(res.detail.I25 === "B"){
                        $('#SPIONDALAM_B').prop('checked', true);
                    }else if(res.detail.I25 === "R"){
                        $('#SPIONDALAM_R').prop('checked', true);
                    }else if(res.detail.I25 === "TA"){
                        $('#SPIONDALAM_TA').prop('checked', true);
                    }

                    if(res.detail.I26 === "A"){
                        $('#TUTUPBENSIN_A').prop('checked', true);
                    }else if(res.detail.I26 === "B"){
                        $('#TUTUPBENSIN_B').prop('checked', true);
                    }else if(res.detail.I26 === "R"){
                        $('#TUTUPBENSIN_R').prop('checked', true);
                    }else if(res.detail.I26 === "TA"){
                        $('#TUTUPBENSIN_TA').prop('checked', true);
                    }

                    if(res.detail.I27 === "A"){
                        $('#SAFETYBELT_A').prop('checked', true);
                    }else if(res.detail.I27 === "B"){
                        $('#SAFETYBELT_B').prop('checked', true);
                    }else if(res.detail.I27 === "R"){
                        $('#SAFETYBELT_R').prop('checked', true);
                    }else if(res.detail.I27 === "TA"){
                        $('#SAFETYBELT_TA').prop('checked', true);
                    }

                    if(res.detail.I28 === "A"){
                        $('#OBATP3K_A').prop('checked', true);
                    }else if(res.detail.I28 === "B"){
                        $('#OBATP3K_B').prop('checked', true);
                    }else if(res.detail.I28 === "R"){
                        $('#OBATP3K_R').prop('checked', true);
                    }else if(res.detail.I28 === "TA"){
                        $('#OBATP3K_TA').prop('checked', true);
                    }

                    if(res.detail.I29 === "A"){
                        $('#LAMPUPLAFON_A').prop('checked', true);
                    }else if(res.detail.I29 === "B"){
                        $('#LAMPUPLAFON_B').prop('checked', true);
                    }else if(res.detail.I29 === "R"){
                        $('#LAMPUPLAFON_R').prop('checked', true);
                    }else if(res.detail.I29 === "TA"){
                        $('#LAMPUPLAFON_TA').prop('checked', true);
                    }

                    if(res.detail.I30 === "A"){
                        $('#LAMPUJAUH_A').prop('checked', true);
                    }else if(res.detail.I30 === "B"){
                        $('#LAMPUJAUH_B').prop('checked', true);
                    }else if(res.detail.I30 === "R"){
                        $('#LAMPUJAUH_R').prop('checked', true);
                    }else if(res.detail.I30 === "TA"){
                        $('#LAMPUJAUH_TA').prop('checked', true);
                    }

                    if(res.detail.I31 === "A"){
                        $('#LAMPUDEKAT_A').prop('checked', true);
                    }else if(res.detail.I31 === "B"){
                        $('#LAMPUDEKAT_B').prop('checked', true);
                    }else if(res.detail.I31 === "R"){
                        $('#LAMPUDEKAT_R').prop('checked', true);
                    }else if(res.detail.I31 === "TA"){
                        $('#LAMPUDEKAT_TA').prop('checked', true);
                    }

                    if(res.detail.I32 === "A"){
                        $('#LAMPUMUNDUR_A').prop('checked', true);
                    }else if(res.detail.I32 === "B"){
                        $('#LAMPUMUNDUR_B').prop('checked', true);
                    }else if(res.detail.I32 === "R"){
                        $('#LAMPUMUNDUR_R').prop('checked', true);
                    }else if(res.detail.I32 === "TA"){
                        $('#LAMPUMUNDUR_TA').prop('checked', true);
                    }

                    if(res.detail.I33 === "A"){
                        $('#LAMPUREM_A').prop('checked', true);
                    }else if(res.detail.I33 === "B"){
                        $('#LAMPUREM_B').prop('checked', true);
                    }else if(res.detail.I33 === "R"){
                        $('#LAMPUREM_R').prop('checked', true);
                    }else if(res.detail.I33 === "TA"){
                        $('#LAMPUREM_TA').prop('checked', true);
                    }

                    if(res.detail.I34 === "A"){
                        $('#LAMPUKABUT_A').prop('checked', true);
                    }else if(res.detail.I34 === "B"){
                        $('#LAMPUKABUT_B').prop('checked', true);
                    }else if(res.detail.I34 === "R"){
                        $('#LAMPUKABUT_R').prop('checked', true);
                    }else if(res.detail.I34 === "TA"){
                        $('#LAMPUKABUT_TA').prop('checked', true);
                    }

                    if(res.detail.I35 === "A"){
                        $('#LAMPUKUNING_A').prop('checked', true);
                    }else if(res.detail.I35 === "B"){
                        $('#LAMPUKUNING_B').prop('checked', true);
                    }else if(res.detail.I35 === "R"){
                        $('#LAMPUKUNING_R').prop('checked', true);
                    }else if(res.detail.I35 === "TA"){
                        $('#LAMPUKUNING_TA').prop('checked', true);
                    }

                    if(res.detail.I36 === "A"){
                        $('#LAMPUSEIN_A').prop('checked', true);
                    }else if(res.detail.I36 === "B"){
                        $('#LAMPUSEIN_B').prop('checked', true);
                    }else if(res.detail.I36 === "R"){
                        $('#LAMPUSEIN_R').prop('checked', true);
                    }else if(res.detail.I36 === "TA"){
                        $('#LAMPUSEIN_TA').prop('checked', true);
                    }

                    if(res.detail.I37 === "A"){
                        $('#LAPCHAMOIS_A').prop('checked', true);
                    }else if(res.detail.I37 === "B"){
                        $('#LAPCHAMOIS_B').prop('checked', true);
                    }else if(res.detail.I37 === "R"){
                        $('#LAPCHAMOIS_R').prop('checked', true);
                    }else if(res.detail.I37 === "TA"){
                        $('#LAPCHAMOIS_TA').prop('checked', true);
                    }

                    if(res.detail.I38 === "A"){
                        $('#WIPER_A').prop('checked', true);
                    }else if(res.detail.I38 === "B"){
                        $('#WIPER_B').prop('checked', true);
                    }else if(res.detail.I38 === "R"){
                        $('#WIPER_R').prop('checked', true);
                    }else if(res.detail.I38 === "TA"){
                        $('#WIPER_TA').prop('checked', true);
                    }

                    if(res.detail.I39 === "A"){
                        $('#KLAKSON_A').prop('checked', true);
                    }else if(res.detail.I39 === "B"){
                        $('#KLAKSON_B').prop('checked', true);
                    }else if(res.detail.I39 === "R"){
                        $('#KLAKSON_R').prop('checked', true);
                    }else if(res.detail.I39 === "TA"){
                        $('#KLAKSON_TA').prop('checked', true);
                    }

                    if(res.detail.I40 === "A"){
                        $('#INDIKATORMOBIL_A').prop('checked', true);
                    }else if(res.detail.I40 === "B"){
                        $('#INDIKATORMOBIL_B').prop('checked', true);
                    }else if(res.detail.I40 === "R"){
                        $('#INDIKATORMOBIL_R').prop('checked', true);
                    }else if(res.detail.I40 === "TA"){
                        $('#INDIKATORMOBIL_TA').prop('checked', true);
                    }

                    $('#STNK_A').attr('data-id', id);
                    $('#STNK_B').attr('data-id', id);
                    $('#STNK_R').attr('data-id', id);
                    $('#STNK_TA').attr('data-id', id);

                    $('#KIR_A').attr('data-id', id);
                    $('#KIR_B').attr('data-id', id);
                    $('#KIR_R').attr('data-id', id);
                    $('#KIR_TA').attr('data-id', id);

                    $('#AIRRADIATOR_A').attr('data-id', id);
                    $('#AIRRADIATOR_B').attr('data-id', id);
                    $('#AIRRADIATOR_R').attr('data-id', id);
                    $('#AIRRADIATOR_TA').attr('data-id', id);

                    $('#AIRAKI_A').attr('data-id', id);
                    $('#AIRAKI_B').attr('data-id', id);
                    $('#AIRAKI_R').attr('data-id', id);
                    $('#AIRAKI_TA').attr('data-id', id);

                    $('#AIRWIPER_A').attr('data-id', id);
                    $('#AIRWIPER_B').attr('data-id', id);
                    $('#AIRWIPER_R').attr('data-id', id);
                    $('#AIRWIPER_TA').attr('data-id', id);

                    $('#KIPASMESIN_A').attr('data-id', id);
                    $('#KIPASMESIN_B').attr('data-id', id);
                    $('#KIPASMESIN_R').attr('data-id', id);
                    $('#KIPASMESIN_TA').attr('data-id', id);

                    $('#KONDISIAKI_A').attr('data-id', id);
                    $('#KONDISIAKI_B').attr('data-id', id);
                    $('#KONDISIAKI_R').attr('data-id', id);
                    $('#KONDISIAKI_TA').attr('data-id', id);

                    $('#KONDISIREM_A').attr('data-id', id);
                    $('#KONDISIREM_B').attr('data-id', id);
                    $('#KONDISIREM_R').attr('data-id', id);
                    $('#KONDISIREM_TA').attr('data-id', id);

                    $('#KONDISIKOPLING_A').attr('data-id', id);
                    $('#KONDISIKOPLING_B').attr('data-id', id);
                    $('#KONDISIKOPLING_R').attr('data-id', id);
                    $('#KONDISIKOPLING_TA').attr('data-id', id);

                    $('#KONDISIBANDEPAN_A').attr('data-id', id);
                    $('#KONDISIBANDEPAN_B').attr('data-id', id);
                    $('#KONDISIBANDEPAN_R').attr('data-id', id);
                    $('#KONDISIBANDEPAN_TA').attr('data-id', id);

                    $('#KONDISIBANBELAKANG_A').attr('data-id', id);
                    $('#KONDISIBANBELAKANG_B').attr('data-id', id);
                    $('#KONDISIBANBELAKANG_R').attr('data-id', id);
                    $('#KONDISIBANBELAKANG_TA').attr('data-id', id);

                    $('#KONDISIKAKIKAKI_A').attr('data-id', id);
                    $('#KONDISIKAKIKAKI_B').attr('data-id', id);
                    $('#KONDISIKAKIKAKI_R').attr('data-id', id);
                    $('#KONDISIKAKIKAKI_TA').attr('data-id', id);

                    $('#BANSEREP_A').attr('data-id', id);
                    $('#BANSEREP_B').attr('data-id', id);
                    $('#BANSEREP_R').attr('data-id', id);
                    $('#BANSEREP_TA').attr('data-id', id);

                    $('#KUNCIRODA_A').attr('data-id', id);
                    $('#KUNCIRODA_B').attr('data-id', id);
                    $('#KUNCIRODA_R').attr('data-id', id);
                    $('#KUNCIRODA_TA').attr('data-id', id);

                    $('#KUNCIPAS_A').attr('data-id', id);
                    $('#KUNCIPAS_B').attr('data-id', id);
                    $('#KUNCIPAS_R').attr('data-id', id);
                    $('#KUNCIPAS_TA').attr('data-id', id);

                    $('#KUNCIRING_A').attr('data-id', id);
                    $('#KUNCIRING_B').attr('data-id', id);
                    $('#KUNCIRING_R').attr('data-id', id);
                    $('#KUNCIRING_TA').attr('data-id', id);

                    $('#KUNCIINGGRIS_A').attr('data-id', id);
                    $('#KUNCIINGGRIS_B').attr('data-id', id);
                    $('#KUNCIINGGRIS_R').attr('data-id', id);
                    $('#KUNCIINGGRIS_TA').attr('data-id', id);

                    $('#KUNCIBUSI_A').attr('data-id', id);
                    $('#KUNCIBUSI_B').attr('data-id', id);
                    $('#KUNCIBUSI_R').attr('data-id', id);
                    $('#KUNCIBUSI_TA').attr('data-id', id);

                    $('#OBENG_A').attr('data-id', id);
                    $('#OBENG_B').attr('data-id', id);
                    $('#OBENG_R').attr('data-id', id);
                    $('#OBENG_TA').attr('data-id', id);

                    $('#TANG_A').attr('data-id', id);
                    $('#TANG_B').attr('data-id', id);
                    $('#TANG_R').attr('data-id', id);
                    $('#TANG_TA').attr('data-id', id);

                    $('#DONGKRAK_A').attr('data-id', id);
                    $('#DONGKRAK_B').attr('data-id', id);
                    $('#DONGKRAK_R').attr('data-id', id);
                    $('#DONGKRAK_TA').attr('data-id', id);

                    $('#STANGDONGKRAK_A').attr('data-id', id);
                    $('#STANGDONGKRAK_B').attr('data-id', id);
                    $('#STANGDONGKRAK_R').attr('data-id', id);
                    $('#STANGDONGKRAK_TA').attr('data-id', id);

                    $('#SEGITIGAPENGAMAN_A').attr('data-id', id);
                    $('#SEGITIGAPENGAMAN_B').attr('data-id', id);
                    $('#SEGITIGAPENGAMAN_R').attr('data-id', id);
                    $('#SEGITIGAPENGAMAN_TA').attr('data-id', id);

                    $('#SPIONLUAR_A').attr('data-id', id);
                    $('#SPIONLUAR_B').attr('data-id', id);
                    $('#SPIONLUAR_R').attr('data-id', id);
                    $('#SPIONLUAR_TA').attr('data-id', id);

                    $('#SPIONDALAM_A').attr('data-id', id);
                    $('#SPIONDALAM_B').attr('data-id', id);
                    $('#SPIONDALAM_R').attr('data-id', id);
                    $('#SPIONDALAM_TA').attr('data-id', id);

                    $('#TUTUPBENSIN_A').attr('data-id', id);
                    $('#TUTUPBENSIN_B').attr('data-id', id);
                    $('#TUTUPBENSIN_R').attr('data-id', id);
                    $('#TUTUPBENSIN_TA').attr('data-id', id);

                    $('#SAFETYBELT_A').attr('data-id', id);
                    $('#SAFETYBELT_B').attr('data-id', id);
                    $('#SAFETYBELT_R').attr('data-id', id);
                    $('#SAFETYBELT_TA').attr('data-id', id);

                    $('#OBATP3K_A').attr('data-id', id);
                    $('#OBATP3K_B').attr('data-id', id);
                    $('#OBATP3K_R').attr('data-id', id);
                    $('#OBATP3K_TA').attr('data-id', id);

                    $('#LAMPUPLAFON_A').attr('data-id', id);
                    $('#LAMPUPLAFON_B').attr('data-id', id);
                    $('#LAMPUPLAFON_R').attr('data-id', id);
                    $('#LAMPUPLAFON_TA').attr('data-id', id);

                    $('#LAMPUJAUH_A').attr('data-id', id);
                    $('#LAMPUJAUH_B').attr('data-id', id);
                    $('#LAMPUJAUH_R').attr('data-id', id);
                    $('#LAMPUJAUH_TA').attr('data-id', id);

                    $('#LAMPUDEKAT_A').attr('data-id', id);
                    $('#LAMPUDEKAT_B').attr('data-id', id);
                    $('#LAMPUDEKAT_R').attr('data-id', id);
                    $('#LAMPUDEKAT_TA').attr('data-id', id);

                    $('#LAMPUMUNDUR_A').attr('data-id', id);
                    $('#LAMPUMUNDUR_B').attr('data-id', id);
                    $('#LAMPUMUNDUR_R').attr('data-id', id);
                    $('#LAMPUMUNDUR_TA').attr('data-id', id);

                    $('#LAMPUREM_A').attr('data-id', id);
                    $('#LAMPUREM_B').attr('data-id', id);
                    $('#LAMPUREM_R').attr('data-id', id);
                    $('#LAMPUREM_TA').attr('data-id', id);

                    $('#LAMPUKABUT_A').attr('data-id', id);
                    $('#LAMPUKABUT_B').attr('data-id', id);
                    $('#LAMPUKABUT_R').attr('data-id', id);
                    $('#LAMPUKABUT_TA').attr('data-id', id);

                    $('#LAMPUKUNING_A').attr('data-id', id);
                    $('#LAMPUKUNING_B').attr('data-id', id);
                    $('#LAMPUKUNING_R').attr('data-id', id);
                    $('#LAMPUKUNING_TA').attr('data-id', id);

                    $('#LAMPUSEIN_A').attr('data-id', id);
                    $('#LAMPUSEIN_B').attr('data-id', id);
                    $('#LAMPUSEIN_R').attr('data-id', id);
                    $('#LAMPUSEIN_TA').attr('data-id', id);

                    $('#LAMPUKABUT_A').attr('data-id', id);
                    $('#LAMPUKABUT_B').attr('data-id', id);
                    $('#LAMPUKABUT_R').attr('data-id', id);
                    $('#LAMPUKABUT_TA').attr('data-id', id);

                    $('#LAMPUKUNING_A').attr('data-id', id);
                    $('#LAMPUKUNING_B').attr('data-id', id);
                    $('#LAMPUKUNING_R').attr('data-id', id);
                    $('#LAMPUKUNING_TA').attr('data-id', id);

                    $('#LAMPUSEIN_A').attr('data-id', id);
                    $('#LAMPUSEIN_B').attr('data-id', id);
                    $('#LAMPUSEIN_R').attr('data-id', id);
                    $('#LAMPUSEIN_TA').attr('data-id', id);

                    $('#LAPCHAMOIS_A').attr('data-id', id);
                    $('#LAPCHAMOIS_B').attr('data-id', id);
                    $('#LAPCHAMOIS_R').attr('data-id', id);
                    $('#LAPCHAMOIS_TA').attr('data-id', id);

                    $('#WIPER_A').attr('data-id', id);
                    $('#WIPER_B').attr('data-id', id);
                    $('#WIPER_R').attr('data-id', id);
                    $('#WIPER_TA').attr('data-id', id);

                    $('#KLAKSON_A').attr('data-id', id);
                    $('#KLAKSON_B').attr('data-id', id);
                    $('#KLAKSON_R').attr('data-id', id);
                    $('#KLAKSON_TA').attr('data-id', id);

                    $('#INDIKATORMOBIL_A').attr('data-id', id);
                    $('#INDIKATORMOBIL_B').attr('data-id', id);
                    $('#INDIKATORMOBIL_R').attr('data-id', id);
                    $('#INDIKATORMOBIL_TA').attr('data-id', id);

                    $('#btnSimpanKet_operasional').attr('data-id', id);
                    $('#keterangan_operasional').val(res.master.KETERANGAN);

                    if(res.master.TTDPEMBUAT === null){
                        let html = `<a id="btnSignaturePembuat_operasional" data-id="PEMBUAT" data-idcheck="${id}" class="btn btn-soft-primary waves-effect waves-light d-print-none btnSignaturePembuat_operasional"><i class="bx bxs-pen"></i> Tanda Tangan</a>`;
                        $('#ttd_pembuat_operasional').prepend(html);
                    }else{
                        let html = `<img src="${res.master.TTDPEMBUAT}" alt="" width="130">`;
                        $('#ttd_pembuat_operasional').prepend(html);
                    }

                    if(res.master.TTDSUPIR === null){
                        let html = `<a id="btnSignatureSupir_operasional" data-id="SUPIR" data-idcheck="${id}" class="btn btn-soft-primary waves-effect waves-light d-print-none btnSignatureSupir_operasional"><i class="bx bxs-pen"></i> Tanda Tangan</a>`;
                        $('#ttd_supir_operasional').prepend(html);
                    }else{
                        let html = `<img src="${res.master.TTDSUPIR}" alt="" width="130">`;
                        $('#ttd_supir_operasional').prepend(html);
                    }

                    if(res.master.TTDMEKANIK === null){
                        let html = `<a id="btnSignatureMekanik_operasional" data-id="MEKANIK" data-idcheck="${id}" class="btn btn-soft-primary waves-effect waves-light d-print-none btnSignatureMekanik_operasional"><i class="bx bxs-pen"></i> Tanda Tangan</a>`;
                        $('#ttd_mekanik_operasional').prepend(html);
                    }else{
                        let html = `<img src="${res.master.TTDMEKANIK}" alt="" width="130">`;
                        $('#ttd_mekanik_operasional').prepend(html);
                    }

                    if(res.master.TTDATASAN === null){
                        let html = `<a id="btnSignatureAtasan_operasional" data-id="ATASAN" data-idcheck="${id}" class="btn btn-soft-primary waves-effect waves-light d-print-none btnSignatureAtasan_operasional"><i class="bx bxs-pen"></i> Tanda Tangan</a>`;
                        $('#ttd_atasan_operasional').prepend(html);
                    }else{
                        let html = `<img src="${res.master.TTDATASAN}" alt="" width="130">`;
                        $('#ttd_atasan_operasional').prepend(html);
                    }

                    $('#checkModal_operasional').modal('show');

                }
                
        });
    });

    pageBody.on('click', '.btnSignaturePembuat', function(e){
        const dataId = $(this).data('id');
        const idcheck = $(this).data('idcheck');
        $('#dataId').val(dataId);
        $('#idcheck').val(idcheck);
        $('#checkModal').modal('hide');
        $('#signatureModal').modal('show');
    });

    pageBody.on('click', '.btnSignatureSupir', function(e){
        const dataId = $(this).data('id');
        const idcheck = $(this).data('idcheck');
        $('#dataId').val(dataId);
        $('#idcheck').val(idcheck);
        $('#checkModal').modal('hide');
        $('#signatureModal').modal('show');
    });

    pageBody.on('click', '.btnSignatureMekanik', function(e){
        const dataId = $(this).data('id');
        const idcheck = $(this).data('idcheck');
        $('#dataId').val(dataId);
        $('#idcheck').val(idcheck);
        $('#checkModal').modal('hide');
        $('#signatureModal').modal('show');
    });

    pageBody.on('click', '.btnSignatureAtasan', function(e){
        const dataId = $(this).data('id');
        const idcheck = $(this).data('idcheck');
        $('#dataId').val(dataId);
        $('#idcheck').val(idcheck);
        $('#checkModal').modal('hide');
        $('#signatureModal').modal('show');
    });

    pageBody.on('click', '.btnSignaturePembuat_operasional', function(e){
        const dataId = $(this).data('id');
        const idcheck = $(this).data('idcheck');
        $('#dataId').val(dataId);
        $('#idcheck').val(idcheck);
        checkModal_operasional.modal('hide');
        $('#signatureModal').modal('show');
    });

    pageBody.on('click', '.btnSignatureSupir_operasional', function(e){
        const dataId = $(this).data('id');
        const idcheck = $(this).data('idcheck');
        $('#dataId').val(dataId);
        $('#idcheck').val(idcheck);
        checkModal_operasional.modal('hide');
        $('#signatureModal').modal('show');
    });

    pageBody.on('click', '.btnSignatureMekanik_operasional', function(e){
        const dataId = $(this).data('id');
        const idcheck = $(this).data('idcheck');
        $('#dataId').val(dataId);
        $('#idcheck').val(idcheck);
        checkModal_operasional.modal('hide');
        $('#signatureModal').modal('show');
    });

    pageBody.on('click', '.btnSignatureAtasan_operasional', function(e){
        const dataId = $(this).data('id');
        const idcheck = $(this).data('idcheck');
        $('#dataId').val(dataId);
        $('#idcheck').val(idcheck);
        checkModal_operasional.modal('hide');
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
        const idcheck = $('#idcheck').val();

        let jenisForm = $('#jenisForm').val();
        // const id = $(this).data('id');
        if(jenisForm === "LOADER"){
            $.ajax({
                url: '<?= base_url('CheckUnit/update_ttd_check') ?>',
                method: 'POST',
                data: {idcheck,dataSign,dataId},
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
                signaturePad.clear();
                $('#signatureModal').modal('hide');
                if(dataId === "PEMBUAT"){
                    let html = ``;
                    $('#ttd_pembuat').html(html);
                    html = `<img src="${dataSign}" alt="" width="130">`;
                    $('#ttd_pembuat').prepend(html);
                    $('#checkModal').modal('show');
                    checkModal.animate({
                        scrollTop: 1000
                    }, "slow");
                }else if(dataId === "SUPIR"){
                    let html = ``;
                    $('#ttd_supir').html(html);
                    html = `<img src="${dataSign}" alt="" width="130">`;
                    $('#ttd_supir').prepend(html);
                    $('#checkModal').modal('show');
                    checkModal.animate({
                        scrollTop: 1000
                    }, "slow");
                }else if(dataId === "MEKANIK"){
                    let html = ``;
                    $('#ttd_mekanik').html(html);
                    html = `<img src="${dataSign}" alt="" width="130">`;
                    $('#ttd_mekanik').prepend(html);
                    $('#checkModal').modal('show');
                    checkModal.animate({
                        scrollTop: 1000
                    }, "slow");
                }else if(dataId === "ATASAN"){
                    let html = ``;
                    $('#ttd_atasan').html(html);
                    html = `<img src="${dataSign}" alt="" width="130">`;
                    $('#ttd_atasan').prepend(html);
                    $('#checkModal').modal('show');
                    checkModal.animate({
                        scrollTop: 1000
                    }, "slow");
                }
                // location.reload();

                saveDraw.empty();
                saveDraw.prop('disabled', false);
                saveDraw.text("SIMPAN");
                        
            });
        }else if(jenisForm === "OPERASIONAL"){
            $.ajax({
                url: '<?= base_url('CheckUnit/update_ttd_check') ?>',
                method: 'POST',
                data: {idcheck,dataSign,dataId},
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
                signaturePad.clear();
                $('#signatureModal').modal('hide');
                if(dataId === "PEMBUAT"){
                    let html = ``;
                    $('#ttd_pembuat_operasional').html(html);
                    html = `<img src="${dataSign}" alt="" width="130">`;
                    $('#ttd_pembuat_operasional').prepend(html);
                    $('#checkModal_operasional').modal('show');
                    checkModal.animate({
                        scrollTop: 1000
                    }, "slow");
                }else if(dataId === "SUPIR"){
                    let html = ``;
                    $('#ttd_supir_operasional').html(html);
                    html = `<img src="${dataSign}" alt="" width="130">`;
                    $('#ttd_supir_operasional').prepend(html);
                    $('#checkModal_operasional').modal('show');
                    checkModal.animate({
                        scrollTop: 1000
                    }, "slow");
                }else if(dataId === "MEKANIK"){
                    let html = ``;
                    $('#ttd_mekanik_operasional').html(html);
                    html = `<img src="${dataSign}" alt="" width="130">`;
                    $('#ttd_mekanik_operasional').prepend(html);
                    $('#checkModal_operasional').modal('show');
                    checkModal.animate({
                        scrollTop: 1000
                    }, "slow");
                }else if(dataId === "ATASAN"){
                    let html = ``;
                    $('#ttd_atasan_operasional').html(html);
                    html = `<img src="${dataSign}" alt="" width="130">`;
                    $('#ttd_atasan_operasional').prepend(html);
                    $('#checkModal_operasional').modal('show');
                    checkModal.animate({
                        scrollTop: 1000
                    }, "slow");
                }
                // location.reload();

                saveDraw.empty();
                saveDraw.prop('disabled', false);
                saveDraw.text("SIMPAN");
                        
            });
        }
        // console.log(dataSign, spjbId, dataId);

        
    });

    signatureCancelDraw.click(function(e){
        e.preventDefault();
        let jenisForm = $('#jenisForm').val();
        // const id = $(this).data('id');
        if(jenisForm === "LOADER"){
            signaturePad.clear();
            $('#signatureModal').modal('hide');
            $('#checkModal').modal('show');
        }else if(jenisForm === "OPERASIONAL"){
            signaturePad.clear();
            $('#signatureModal').modal('hide');
            $('#checkModal_operasional').modal('show');
        }
        
    });


</script>