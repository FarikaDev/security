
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
                                <input type="text" class="form-control" value="LOKASI TUJUAN" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                                <input type="text" class="form-control" value="KELENGKAPAN FOTO" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                                <button id="btnCari1" class="btn disabled" style="color:white">CARI</button>
                            </div>
                            <div id="containerSearch" class="input-group">
                                <input type="text" id="tgl_awal" name="tgl_awal" class="form-control">
                                <input type="text" id="tgl_akhir" name="tgl_akhir" class="form-control">
                                <select name="lokasi" id="lokasi" class="form-select" >
                                </select>
                                <select name="kelengkapan" id="kelengkapan" class="form-select" >
                                    <option value="SEMUA">SEMUA</option>
                                    <option value="LENGKAP">LENGKAP</option>
                                    <option value="BELUM LENGKAP">BELUM LENGKAP</option>
                                </select>   
                                <button id="btnCari" class="btn btn-primary btn-waves waves-light">TAMPILKAN </button>
                            </div>
                            <br>
                            <button id="submit" class="btn btn-primary btn-waves waves-light">PREVIEW <i class="bx bxs-printer"></i></button>
                        </form>
                        <!-- <label for="cbx_tgl" class="col-auto me-3 mt-1"><input type="checkbox" id="cbx_tgl" name="cbx_tgl" class="form-check-input"> CARI BERDASARKAN TANGGAL/LOKASI</label> -->
                    </div>
                </div>
            </div>

            <div class="card-body px-0">
                <div class="table-responsive px-3" data-simplebar style="max-height: 600px;height:600px;">
                    <div id="containerMemo" class="row table-responsive">
                    </div>
                </div>                 
            </div>                     
        </div>                       
    </div>                       
</div>

<!-- modal view -->
<div id="viewModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalViewTitle" class="modal-title text-muted"></h5>
                <button id="modalCloseView" type="button" class="btn-close"></button>
            </div>
            <div class="modal-body">
                <div id="showDataModalView">
                    
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">

    let globalTimeout = null;

    let tglAwal = flatpickr('#tgl_awal', {
        defaultDate: new Date(),
        dateFormat: 'd-m-Y'
    });

    let tglAkhir = flatpickr('#tgl_akhir', {
        defaultDate: new Date(),
        dateFormat: 'd-m-Y'
    });

    const getLokasi = () =>{
        let html = '';
        $.ajax({
            url: '<?= base_url('SKB/get_lokasi') ?>',
            method: 'GET',
            dataType: 'JSON',
            beforeSend: function(){
                $('#btnCari').prop('disabled', true);
            }
        }).done(res => {
            $('#btnCari').prop('disabled', false);
            html += `<option value="SEMUA">SEMUA</option>`;
            if(res){
                $.each(res, (i, v) => {
                    html += `<option value="${v.NAMALOKASI}">${v.NAMALOKASI}</option>`;
                });
            }

            $('#lokasi').html(html);
            // loadData();
        });
    }
    
    const loadData = () => {
        let tgl_awal = $('#tgl_awal').val();
        let tgl_akhir = $('#tgl_akhir').val();
        let lokasi = $('#lokasi').val();
        let kelengkapan = $('#kelengkapan').val();
        
        $.ajax({
            url: '<?= base_url('SKB/data_laporan') ?>',
            method: 'POST',
            data: {tgl_awal, tgl_akhir, lokasi, kelengkapan},
            beforeSend: function(){
                $('#containerMemo').html(loader);
            }
        }).done(res => {
            $('#containerMemo').html(res);
        });
    }

    $('#btnCari').click(function(e){
        e.preventDefault();
        loadData();
    });

    getLokasi();

    pageBody.on('click', '.showLaporan', function(e){
        e.preventDefault();

        let tgl_awal = $('#tgl_awal').val();
        let tgl_akhir = $('#tgl_akhir').val();
        let lokasi = $('#lokasi').val();
        let kelengkapan = $('#kelengkapan').val();

        $.ajax({
            url: '<?= base_url('SKB/prepare_laporan') ?>',
            method: 'POST',
            data: {tgl_awal, tgl_akhir, lokasi, kelengkapan},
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
</script>
