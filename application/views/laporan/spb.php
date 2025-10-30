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
                            <input type="text" class="form-control" value="NOMOR PENYERAHAN" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <button id="btnCari1" class="btn disabled" style="color:white">CARI</button>
                        </div>
                        <div id="containerSearch" class="input-group">
                            <input type="text" id="tgl_awal" name="tgl_awal" class="form-control">
                            <input type="text" id="tgl_akhir" name="tgl_akhir" class="form-control">
                            <select name="stats" id="stats" class="form-select" >
                                <option value="">SEMUA</option>
                                <option value="PENDING">PENDING</option>
                                <option value="DILAKSANAKAN">DILAKSANAKAN</option>
                                <option value="DITOLAK">DITOLAK</option>
                            </select>
                            <input id="txSearch" name="txSearch" type="text" class="form-control" placeholder="CARI">
                            <button id="btnCari" class="btn btn-primary btn-waves waves-light">CARI</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body px-0">
                <div class="table-responsive px-3" data-simplebar style="max-height: 600px;height:600px;">
                    <div id="containerLaporanSPB" class="row table-responsive">
                    </div>
                </div>                 
            </div>                     
        </div>                       
    </div>                       
</div>

<div id="DetailBarangViewModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalViewTitle" class="modal-title text-muted"></h5>
                <button id="modalCloseDetailBarangView" type="button" class="btn-close"></button>
            </div>
            <div class="modal-body">
                <div id="showDataDetailBarangView">         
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
    const loadData = () => {
        let txSearch = $('#txSearch').val();
        let dateAwal = $('#tgl_awal').val();
        let dateAkhir = $('#tgl_akhir').val();
        let stats = $('#stats').val();
        $.ajax({
            url: '<?= base_url('laporan/data_spb') ?>',
            method: 'GET',
            data: {txSearch, dateAwal, dateAkhir, stats},
            // dataType: 'JSON',
            beforeSend: function(){
                $('#containerLaporanSPB').html(loader);
            },
        }).done(res => {
            $('#containerLaporanSPB').html(res);
            // console.log(res);
        });
    }
    loadData();
    $('#btnCari').click(function(e){
        e.preventDefault();
        loadData();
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
    $('#txSearch').keyup(function(e){
        if (globalTimeout != null) {
            clearTimeout(globalTimeout);
        }
        globalTimeout = setTimeout(function() {
            globalTimeout = null;  

            loadData();

        }, 200);    
    });
    pageBody.on('click', '.btnViewDetail', function(e){
        e.preventDefault();

        let html = "";

        let currRow = $(this).closest('tr');
        let nomorSPB = currRow.find('td:eq(2)').text();
        let stats = currRow.find('td:eq(4)').text();
        let tanggal = currRow.find('td:eq(1)').text();
        let pill = '';
        if(stats === "PENDING"){
            pill = '<span class="badge bg-warning rounded-pill">PENDING</span>';
        }else if(stats === "DILAKSANAKAN"){
            pill = '<span class="badge bg-success rounded-pill">DILAKSANAKAN</span>';
        }else if(stats === "DITOLAK"){
            pill = '<span class="badge bg-danger rounded-pill">DITOLAK</span>';
        }
        
        $.ajax({
            url: '<?= base_url('Laporan/get_detail_barang') ?>',
            method: 'GET',
            data: {nomorSPB},
            dataType: 'JSON',
            beforeSend: function(){
                $('#showDataDetailBarangView').html(loader);
            },
        }).done(res => {
            // $('#EditMemoModal').modal('show');
            $('#modalViewTitle').text('DETAIL SPB');

            html += 
            `
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-12">
                                <div class="card-body">
    			                    <table>
                                        <tr>
                                            <td style="width:200px;"><span class="fw-bold text-muted">NOMOR PENYERAHAN</span></td>
                                            <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                                            <td><span class="text-muted">${nomorSPB}</span></td>
                                        </tr>
                                        <tr>
                                            <td style="width:200px;"><span class="fw-bold text-muted">TANGGAL</span></td>
                                            <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                                            <td><span class="text-muted">${tanggal}</span></td>
                                        </tr>
                                        <tr>
                                            <td style="width:200px;"><span class="fw-bold text-muted">STATUS</span></td>
                                            <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                                            <td><span class="text-muted">${pill}</span></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row mb-3 mt-3">
                <div class="col-sm-12">
                    <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-bookmark-star fs-5 text-success"></i> DATA BARANG <i class="bx bxs-bookmark-star fs-5 text-success"></i></p>
                </div>
            </div>
            <div class="row mb-0">
                <div class="col-sm-12 table-responsive">
                    <table class="table table-bordered dt-responsive align-middle table-nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 600px;">NAMA BARANG</th>
                                <th class="text-center">QTY</th>
                                <th class="text-center">SATUAN</th>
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
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.QTY}</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.SATUAN}</p></td>
                    </tr>
                    `;
                });
            }else{
                html +=
                `
                <tr>
                    <td colspan="5" class="text-center">TIDAK ADA BARANG</td>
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
            $('#showDataDetailBarangView').html(html);
            $('#DetailBarangViewModal').modal('show');
        });   
    });
    $('#modalCloseDetailBarangView').click(function(e){
        e.preventDefault();

        if($('#showDataDetailBarangView').children().length > 0){
            $('#showDataDetailBarangView').children().remove();
        }

        $('#DetailBarangViewModal').modal('hide');
    });
    $('#btnCancelSPB').click(function(e){
        e.preventDefault();
        $('#modalCloseEditSPB').click();
    });
</script>