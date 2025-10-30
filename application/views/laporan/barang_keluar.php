<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <div class="col-12">
                    <div class="col-xl-10 col-md-12 col-sm-12">
                        <div id="containerSearch" class="input-group">
                            <input type="text" id="tgl_awal1" name="tgl_awal1" class="form-control" value="TANGGAL AWAL" style="border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <input type="text" id="tgl_akhir1" name="tgl_akhir1" class="form-control" value="TANGGAL AKHIR" style="border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <input type="text" name="nama_barang1" id="nama_barang1" class="form-control" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" value="NAMA BARANG" disabled></select>
                            <input id="txSearch1" name="txSearch1" type="text" class="form-control" style="border:1px white solid;font-weight: bold;background-color: white" disabled>
                            <button id="btnCari1" class="btn disabled" style="color:white">CARI</button>
                        </div>
                        <div id="containerSearch" class="input-group">
                            <input type="text" id="tgl_awal" name="tgl_awal" class="form-control">
                            <input type="text" id="tgl_akhir" name="tgl_akhir" class="form-control">
                            <select name="nama_barang" id="nama_barang" class="form-select"></select>
                            <input id="txSearch" name="txSearch" type="text" class="form-control" placeholder="CARI">
                            <button id="btnCari" class="btn btn-primary btn-waves waves-light">CARI</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body px-0">
                <div class="table-responsive px-3" data-simplebar style="max-height: 600px;height:600px;">
                    <div id="containerLaporanPB" class="row table-responsive">
                    </div>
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

    const getNamaBarang = () =>{
        let html = '';
        $.ajax({
            url: '<?= base_url('laporan/get_namabarang') ?>',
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
                    html += `<option value="${v.NAMABARANG}">${v.NAMABARANG}</option>`;
                });
            }

            $('#nama_barang').html(html);
            loadData();
        });
    }
    
    
    getNamaBarang();

    const loadData = () => {
        let txSearch = $('#txSearch').val();
        let dateAwal = $('#tgl_awal').val();
        let dateAkhir = $('#tgl_akhir').val();
        let statusBarang = $('#status_barang').val();
        let namaBarang = $('#nama_barang').val();
        // console.log(namaBarang);
        $.ajax({
            url: '<?= base_url('laporan/data_barang_keluar') ?>',
            method: 'GET',
            data: {txSearch, dateAwal, dateAkhir, statusBarang, namaBarang},
            // dataType: 'JSON',
            beforeSend: function(){
                $('#containerLaporanPB').html(loader);
            },
        }).done(res => {
            $('#containerLaporanPB').html(res);
            // console.log(res);
        });
    }

    // loadData();

    $('#btnCari').click(function(e){
        e.preventDefault();
        // let namaBarang = $('#nama_barang').val();
        // console.log(namaBarang);
        loadData();
    });

    $('#txSearch').keyup(function(e){
        if (globalTimeout != null) {
            clearTimeout(globalTimeout);
        }
        globalTimeout = setTimeout(function() {
            globalTimeout = null;  

            loadData();

        }, 200);    
    });

    $('#status_barang').change(function(e){
        loadData();
    });
    $('#nama_barang').change(function(e){
        loadData();
    });
    $('#tgl_awal').change(function(e){
        loadData();
    });
    $('#tgl_akhir').change(function(e){
        loadData();
    });
</script>