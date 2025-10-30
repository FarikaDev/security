<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <div class="col-12">
                    <div class="col-xl-4 col-md-12 col-sm-12">
                        <div id="containerSearch" class="input-group">
                            <input id="txSearch" name="txSearch" type="text" class="form-control" placeholder="CARI">
                        </div>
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
<div id="EditMemoModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static"> 
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalEditMemoTitle" class="modal-title text-muted"></h5>
                <button id="modalCloseEditMemo" type="button" class="btn-close"></button>
            </div>
            <div class="modal-body">
                <div id="showDataModalEditMemo">
                </div>
            </div>

            <div class="modal-footer">
                <button id="btnUpdateMemo" type="button" class="btn btn-primary waves-effect waves-light">UPDATE</button>
                <button id="btnCancelMemo" type="button" class="btn btn-light">BATAL</button>
            </div>

        </div>
    </div>
</div>
<div id="EditJKModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static"> 
    <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalEditJK" class="modal-title text-muted"></h5>
                <button id="modalCloseEditJK" type="button" class="btn-close"></button>
            </div>

            <div class="modal-body">

                <div id="showDataModalEditJK">
                </div>

            </div>

            <div class="modal-footer" style="align:center">
                <button id="btnUpdateJK" type="button" class="btn btn-primary waves-effect waves-light">YA</button>
                <button id="btnCancelJK" type="button" class="btn btn-danger">TIDAK</button>
            </div>

        </div>
    </div>
</div>
<div id="EditJMModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static"> 
    <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalEditJM" class="modal-title text-muted"></h5>
                <button id="modalCloseEditJM" type="button" class="btn-close"></button>
            </div>

            <div class="modal-body">

                <div id="showDataModalEditJM">
                </div>

            </div>

            <div class="modal-footer" style="align:center">
                <button id="btnUpdateJM" type="button" class="btn btn-primary waves-effect waves-light">YA</button>
                <button id="btnCancelJM" type="button" class="btn btn-danger">TIDAK</button>
            </div>

        </div>
    </div>
</div>

<script type="text/javascript">

    let globalTimeout = null;

    const loadData = () => {

        let txSearch = $('#txSearch').val();
        
        $.ajax({
            url: '<?= base_url('memo/get_all_record') ?>',
            method: 'GET',
            data: {txSearch},
            beforeSend: function(){
                $('#containerMemo').html(loader);
            }
        }).done(res => {
            $('#containerMemo').html(res);
        });
    }

    loadData();

    $('#txSearch').keyup(function(e){
        if (globalTimeout != null) {
            clearTimeout(globalTimeout);
        }
        globalTimeout = setTimeout(function() {
            globalTimeout = null;  

            loadData();

        }, 200);    
    });
    pageBody.on('click', '.btnEditMemo', function(e){
        e.preventDefault();

        let html = "";

        let currRow = $(this).closest('tr');
        let nomorMemo = currRow.find('td:eq(3)').text();
        let keterangan = currRow.find('td:eq(10)').text();
        let stats = currRow.find('td:eq(9)').text();
        let noSPB = currRow.find('td:eq(11)').text();
        let isimemo = currRow.find('td:eq(7)').text();
        let jamPelaksanaan = new Date().toLocaleTimeString();
        // let jamMasuk = new Date().toLocaleTimeString();
        
        $.ajax({
            url: '<?= base_url('memo/get_detail_barang') ?>',
            method: 'GET',
            data: {nomorMemo},
            dataType: 'JSON',
            beforeSend: function(){
                $('#showDataModalEditMemo').html(loader);
            },
        }).done(res => {
            // $('#EditMemoModal').modal('show');
            $('#modalEditMemoTitle').text('FORM EDIT MEMO');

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
                                        <input type="hidden" class="form-control" id="nomorMemo" name="nomorMemo" value="${nomorMemo}">
                                        <label for="jamKeluar" class="col-sm-3 col-form-label">JAM PELAKSANAAN</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="jamKeluar" name="jamKeluar" readonly style="background-color: #f9f9f9;cursor:pointer;" value="${jamPelaksanaan}">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="noSPB" class="col-sm-3 col-form-label">KETERANGAN</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="ket_memo" name="ket_memo" value="${keterangan}">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <span class="col-sm-3"></span>
                                            <div class="col-auto me-1">
                                                <input class="form-check-input" type="radio" id="rd_pending" name="rd_status" style="cursor:pointer" value="PENDING">
                                                <label for="rd_pending" class="form-check-label">PENDING</label>
                                            </div>
                                            <div class="col-auto me-1">
                                                <input class="form-check-input" type="radio" id="rd_tolak" name="rd_status" value="DITOLAK" style="cursor:pointer">
                                                <label for="rd_tolak" class="form-check-label">DITOLAK</label>
                                            </div>
                                            <div class="col-auto me-1">
                                                <input class="form-check-input" type="radio" id="rd_laksanakan" name="rd_status" value="DILAKSANAKAN" style="cursor:pointer">
                                                <label for="rd_laksanakan" class="form-check-label">DILAKSANAKAN</label>
                                            </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="noSPB" class="col-sm-3 col-form-label">NO SPB</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="noSPB" name="noSPB" value="${noSPB}">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="alamat_domisili" class="col-form-label col-sm-3">ISI MEMO</label>
                                        <div class="col-sm-9">
                                            <textarea style="resize: none;" name="isi_memo" id="isi_memo" rows="4" class="form-control" readonly>${isimemo}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row mb-3 mt-3">
                <div class="col-sm-12">
                    <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-bookmark-star fs-5 text-success"></i> DATA BARANG YANG KELUAR/MASUK DAN WAJIB KEMBALI <i class="bx bxs-bookmark-star fs-5 text-success"></i></p>
                </div>
            </div>
            <div class="row mb-0">
                <div class="col-sm-12 table-responsive">
                    <table class="table table-bordered dt-responsive align-middle table-nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 600px;">NAMA BARANG</th>
                                <th class="text-center">JUMLAH</th>
                                <th class="text-center">FOTO</th>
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
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.QTYKELUAR}</p></td>
                        <td class="text-center"><img class="card-img img-fluid" src="${v.FOTO}" style="width:120px;height:66px"></td>
                    </tr>
                    `;
                });
            }else{
                html +=
                `
                <tr>
                    <td colspan="5" class="text-center">TIDAK ADA BARANG YANG WAJIB KEMBALI</td>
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


            $('#showDataModalEditMemo').html(html);

            if(stats === "PENDING"){
                $('#rd_pending').prop('checked', true);
            }
            if(stats === "DITOLAK"){
                $('#rd_tolak').prop('checked', true);
            }
            if(stats === "DILAKSANAKAN"){
                $('#rd_laksanakan').prop('checked', true);
            }

            $('#EditMemoModal').modal('show');
        });   
    });
    pageBody.on('click', '.btnEditJK', function(e){
        e.preventDefault();

        let html = "";

        let currRow = $(this).closest('tr');
        let idTRANS = currRow.find('td:eq(19)').text();
        
        $('#modalEditJK').text('');

        html += 
        `
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="row g-0 align-items-center">
                        <div class="col-md-12">
                            <div class="card-body" style="text-align:center">
                                <h5 class="card-title">APAKAH ANDA YAKIN UNTUK MENGUPDATE JAM KELUAR?</h5>
                                <input type="hidden" class="form-control" id="idTrans" name="idTrans" value="${idTRANS}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        `;


        $('#showDataModalEditJK').html(html);

        $('#EditJKModal').modal('show');

    });
    pageBody.on('click', '.btnEditJM', function(e){
        e.preventDefault();

        let html = "";

        let currRow = $(this).closest('tr');
        let idTRANS = currRow.find('td:eq(19)').text();
        
        $('#modalEditJM').text('');

        html += 
        `
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="row g-0 align-items-center">
                        <div class="col-md-12">
                            <div class="card-body">
                                <h5 class="card-title">APAKAH ANDA YAKIN UNTUK MENGUPDATE JAM MASUK?</h5>
                                <input type="hidden" class="form-control" id="idTrans" name="idTrans" value="${idTRANS}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        `;


        $('#showDataModalEditJM').html(html);

        $('#EditJMModal').modal('show');

    });
    $('#btnUpdateMemo').click(function(e){
        e.preventDefault();
        let nomorMemo = $('#nomorMemo').val();
        let jamKeluar = $('#jamKeluar').val();
        let ket_memo = $('#ket_memo').val();
        let status = $("input[name='rd_status']:checked").val();
        let noSPB = $('#noSPB').val();
        const btn = $(this);

        $.ajax({
            url: '<?= base_url('memo/simpan_memo') ?>',
            method: 'POST',
            data: {nomorMemo, jamKeluar, ket_memo, status,noSPB},
            dataType: 'JSON',
            beforeSend: function(){
                btn.text('memproses');
                btn.prepend(iconLoad);
                btn.prop('disabled', true);
            },
        }).done(res => {

            console.log(res);

            btn.empty();
            btn.text('UPDATE');
            btn.prop('disabled', false);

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

            $('#modalCloseEditMemo').click();
            loadData();
        });
        console.log('update');
    });
    $('#btnUpdateJK').click(function(e){
        e.preventDefault();
        let idTrans = $('#idTrans').val();
        const btn = $(this);

        $.ajax({
            url: '<?= base_url('memo/simpan_JK') ?>',
            method: 'POST',
            data: {idTrans},
            dataType: 'JSON',
            beforeSend: function(){
                btn.text('memproses');
                btn.prepend(iconLoad);
                btn.prop('disabled', true);
            },
        }).done(res => {

            console.log(res);

            btn.empty();
            btn.text('YA');
            btn.prop('disabled', false);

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

            $('#modalCloseEditJK').click();
            loadData();
        });
        console.log('update');
    });
    $('#btnUpdateJM').click(function(e){
        e.preventDefault();
        let idTrans = $('#idTrans').val();
        const btn = $(this);

        $.ajax({
            url: '<?= base_url('memo/simpan_JM') ?>',
            method: 'POST',
            data: {idTrans},
            dataType: 'JSON',
            beforeSend: function(){
                btn.text('memproses');
                btn.prepend(iconLoad);
                btn.prop('disabled', true);
            },
        }).done(res => {

            console.log(res);

            btn.empty();
            btn.text('YA');
            btn.prop('disabled', false);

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

            $('#modalCloseEditJM').click();
            loadData();
        });
        console.log('update');
    });
    $('#modalCloseEditMemo').click(function(e){
        e.preventDefault();

        if($('#showDataModalEditMemo').children().length > 0){
            $('#showDataModalEditMemo').children().remove();
        }

        $('#EditMemoModal').modal('hide');
    });
    $('#modalCloseEditJK').click(function(e){
        e.preventDefault();

        if($('#showDataModalEditJK').children().length > 0){
            $('#showDataModalEditJK').children().remove();
        }

        $('#EditJKModal').modal('hide');
    });
    $('#modalCloseEditJM').click(function(e){
        e.preventDefault();

        if($('#showDataModalEditJM').children().length > 0){
            $('#showDataModalEditJM').children().remove();
        }

        $('#EditJMModal').modal('hide');
    });
    $('#btnCancelMemo').click(function(e){
        e.preventDefault();
        $('#modalCloseEditMemo').click();
    });
    $('#btnCancelJK').click(function(e){
        e.preventDefault();
        $('#modalCloseEditJK').click();
    });
    $('#btnCancelJM').click(function(e){
        e.preventDefault();
        $('#modalCloseEditJM').click();
    });
</script>
