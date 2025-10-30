<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <div class="col-12">
                    <div class="col-xl-10 col-md-12 col-sm-12">
                        <div id="containerSearch" class="input-group">
                            <input type="text" class="form-control" value="TANGGAL AWAL" style="border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <input type="text" class="form-control" value="TANGGAL AKHIR" style="border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <input type="text" class="form-control" value="NAMA BARANG" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <input id="txSearch1" name="txSearch1" type="text" class="form-control" style="border:1px white solid;font-weight: bold;background-color: white" disabled>
                            <button id="btnCari1" class="btn disabled" style="color:white">CARI</button>
                        </div>
                        <div id="containerSearch" class="input-group">
                            <input type="text" id="tgl_awal" name="tgl_awal" class="form-control">
                            <input type="text" id="tgl_akhir" name="tgl_akhir" class="form-control">
                            <select name="nama_barang" id="nama_barang" class="form-select" ></select>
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

<div id="DetailKembaliViewModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalViewTitle" class="modal-title text-muted"></h5>
                <button id="modalCloseDetailKembaliView" type="button" class="btn-close"></button>
            </div>

            <div class="modal-body">

                <div id="showDataDetailKembaliView">
                            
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
            url: '<?= base_url('laporan/data_pengembalian_barang') ?>',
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

    $('#nama_barang').change(function(e){
        loadData();
    });
    $('#tgl_awal').change(function(e){
        loadData();
    });
    $('#tgl_akhir').change(function(e){
        loadData();
    });
    pageBody.on('click', '.btnViewDetail', function(e){
        e.preventDefault();

        let html = '';
        let currRow = $(this).closest('tr');
        let nomorJadwal = currRow.find('td:eq(1)').text();
        let nomorSpb = currRow.find('td:eq(2)').text();
        let namaBarang = currRow.find('td:eq(4)').text();
        let qtyawal = currRow.find('td:eq(8)').text();
        let qtysisa = currRow.find('td:eq(9)').text();
        let qtykembali = currRow.find('td:eq(10)').text();
        let pill = '';
        if(qtysisa > 0){
            pill = '<span class="badge bg-warning rounded-pill">PENDING</span>';
        }else{
            pill = '<span class="badge bg-success rounded-pill">SELESAI</span>';
        }

        $.ajax({
            url: '<?= base_url('Laporan/get_detail_pengembalian') ?>',
            method: 'GET',
            data: {nomorJadwal, namaBarang},
            dataType: 'JSON',
            beforeSend: function(){
                $('#showDataDetailKembaliView').html(loader);
            },
        }).done(res => {
            // console.log(res);

            $('#DetailKembaliViewModal').modal('show');
            $('#modalViewTitle').text(`DETAIL PENGEMBALIAN BARANG`);

            html += 
            `
            <div class="row mb-3">
                <div class="col-sm-12">
                    <table>
                        <tr>
                            <td style="width:200px;"><span class="fw-bold text-muted">NOMOR JADWAL</span></td>
                            <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                            <td><span class="text-muted">${nomorJadwal}</span></td>
                        </tr>
                        <tr>
                            <td style="width:200px;"><span class="fw-bold text-muted">NOMOR SPB</span></td>
                            <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                            <td><span class="text-muted">${nomorSpb}</span></td>
                        </tr>
                        <tr>
                            <td style="width:200px;"><span class="fw-bold text-muted">NAMA BARANG</span></td>
                            <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                            <td><span class="text-muted">${namaBarang}</span></td>
                        </tr>
                        <tr>
                            <td style="width:200px;"><span class="fw-bold text-muted">JUMLAH KELUAR</span></td>
                            <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                            <td><span class="text-muted">${qtyawal}</span></td>
                        </tr>
                         <tr>
                            <td style="width:200px;"><span class="fw-bold text-muted">STATUS</span></td>
                            <td style="width:20px;"><span class="fw-bold text-muted"> : </span></td>
                            <td>${pill}</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <hr>
            
            <div class="row mb-3 mt-3">
                <div class="col-sm-12">
                    <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-bookmark-star fs-5 text-success"></i> HISTORY PENGEMBALIAN BARANG <i class="bx bxs-bookmark-star fs-5 text-success"></i></p>
                </div>
            </div>
            <div class="row mb-0">
                <div class="col-sm-12 table-responsive">
                    <table class="table table-bordered dt-responsive align-middle table-nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">TANGGAL</th>
                                <th class="text-center">JAM</th>
                                <th class="text-center">NO. POLISI</th>
                                <th class="text-center">OPERATOR</th>
                                <th class="text-center">QTY KEMBALI</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            // console.log(res.dataProduk.length > current1Produk.length);

            // radiobutton jika penawaran sudah di acc
            if(res.tes.length > 0 ){
                $.each(res.tes, (i, v) => {
                    html += 
                    `
                    <tr>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.TANGGAL}</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.JAM}</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.NOPOLISI}</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.OPERATOR}</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.QTY}</p></td>
                    </tr>
                    `;
                });
                html +=
                `
                <tr>
                    <td colspan="4" class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">TOTAL</p></td>
                    <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${qtykembali}</p></td>
                </tr>
                `;
            }else{
                html +=
                `
                <tr>
                    <td colspan="5" class="text-center">BELUM ADA PENGEMBALIAN BARANG</td>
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
            
            html += `<hr>`;

            $('#showDataDetailKembaliView').html(html);

        });
        
    });

    $('#modalCloseDetailKembaliView').click(function(e){
        e.preventDefault();

        if($('#showDataDetailKembaliView').children().length > 0){
            $('#showDataDetailKembaliView').children().remove();
        }

        $('#DetailKembaliViewModal').modal('hide');
    });
</script>