<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <div class="col-12">
                    <div class="col-xl-10 col-md-12 col-sm-12">
                        <div id="containerSearch" class="input-group">
                            <input type="text" class="form-control" value="TANGGAL AWAL" style="border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <input type="text" class="form-control" value="TANGGAL AKHIR" style="border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <input type="text" class="form-control" value="STATUS" style="border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <input type="text" class="form-control" value="LOKASI" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <input type="text" class="form-control" value="NOMOR MEMO" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <button id="btnCari1" class="btn disabled" style="color:white">CARI</button>
                        </div>
                        <div id="containerSearch" class="input-group">
                            <input type="text" id="tgl_awal" name="tgl_awal" class="form-control">
                            <input type="text" id="tgl_akhir" name="tgl_akhir" class="form-control">
                            <select name="stats" id="stats" class="form-select" >
                                <option value="">SEMUA</option>
                                <option value="PENDING">BELUM</option>
                                <option value="DILAKSANAKAN">DILAKSANAKAN</option>
                                <option value="DITOLAK">DITOLAK</option>
                            </select>
                            <select name="lokasi" id="lokasi" class="form-select" >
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
<div id="ViewIsiModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static"> 
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalViewMemoTitle" class="modal-title text-muted">VIEW ISI MEMO</h5>
                <button id="modalCloseViewMemo" type="button" class="btn-close"></button>
            </div>
            <div class="modal-body">
                <div id="showDataModalViewMemo">
                </div>
            </div>
            <div class="modal-footer">
                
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


    const loadData = () => {
        let txSearch = $('#txSearch').val();
        let dateAwal = $('#tgl_awal').val();
        let dateAkhir = $('#tgl_akhir').val();
        let stats = $('#stats').val();
        let lokasi = $('#lokasi').val();
        $.ajax({
            url: '<?= base_url('laporan/data_laporan_memo') ?>',
            method: 'GET',
            data: {txSearch, dateAwal, dateAkhir, stats, lokasi},
            // dataType: 'JSON',
            beforeSend: function(){
                $('#containerLaporanPB').html(loader);
            },
        }).done(res => {
            $('#containerLaporanPB').html(res);
            // console.log(res);
        });
    }
    const getLokasi = () =>{
        let html = '';
        $.ajax({
            url: '<?= base_url('Laporan/get_lokasi') ?>',
            method: 'GET',
            dataType: 'JSON',
            beforeSend: function(){
                $('#btnCari').prop('disabled', true);
            }
        }).done(res => {
            $('#btnCari').prop('disabled', false);
            html += `<option value="">SEMUA</option>`;
            if(res){
                $.each(res, (i, v) => {
                    html += `<option value="${v.NAMALOKASI}">${v.NAMALOKASI}</option>`;
                });
            }

            $('#lokasi').html(html);
            loadData();
        });
    }
	getLokasi();
    loadData();
    $('#modalCloseViewMemo').click(function(e){
        e.preventDefault();

        $('#ViewIsiModal').modal('hide');
    });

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

    $('#tgl_awal').change(function(e){
        loadData();
    });
    $('#tgl_akhir').change(function(e){
        loadData();
    });
    $('#stats').change(function(e){
        loadData();
    });
    $('#lokasi').change(function(e){
        loadData();
    });

    pageBody.on('click', '.btnView', function(e){
        e.preventDefault();

        let html = "";

        let currRow = $(this).closest('tr');
        let nomorMemo = currRow.find('td:eq(2)').text();
        let isiMemo = currRow.find('td:eq(3)').text();
        
            html += 
            `
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-12">
                                <div class="card-body">
                                    <h5 class="card-title">NOMOR MEMO : ${nomorMemo}</h5>
                                    <br/>
                                    <div class="row mb-3">
                                        <label for="alamat_domisili" class="col-form-label col-sm-3">ISI MEMO</label>
                                        <div class="col-sm-9">
                                            <textarea style="resize: none;" name="isi_memo" id="isi_memo" rows="9" class="form-control" readonly>${isiMemo}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;


            $('#showDataModalViewMemo').html(html);

            $('#ViewIsiModal').modal('show');
           
    });
</script>