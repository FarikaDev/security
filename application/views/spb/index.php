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
                    <div id="containerSPB" class="row table-responsive">
                    </div>
                </div>                 
            </div>                     
        </div>                       
    </div>                       
</div>
<div id="EditSPBModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static"> 
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalEditSPBTitle" class="modal-title text-muted"></h5>
                <button id="modalCloseEditSPB" type="button" class="btn-close"></button>
            </div>
            <div class="modal-body">
                <div id="showDataModalEditSPB">
                </div>
            </div>

            <div class="modal-footer">
                <button id="btnUpdateSPB" type="button" class="btn btn-primary waves-effect waves-light">UPDATE</button>
                <button id="btnCancelSPB" type="button" class="btn btn-light">BATAL</button>
            </div>

        </div>
    </div>
</div>
<script type="text/javascript">

    let globalTimeout = null;

    const loadData = () => {

        let txSearch = $('#txSearch').val();
        
        $.ajax({
            url: '<?= base_url('spb/get_all_record') ?>',
            method: 'GET',
            data: {txSearch},
            beforeSend: function(){
                $('#containerSPB').html(loader);
            }
        }).done(res => {
            $('#containerSPB').html(res);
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
    pageBody.on('click', '.btnEditSPB', function(e){
        e.preventDefault();

        let html = "";

        let currRow = $(this).closest('tr');
        let nomorSPB = currRow.find('td:eq(3)').text();
        let stats = currRow.find('td:eq(5)').text();
        let ketSPB = currRow.find('td:eq(9)').text();
        
        $.ajax({
            url: '<?= base_url('spb/get_detail_barang') ?>',
            method: 'GET',
            data: {nomorSPB},
            dataType: 'JSON',
            beforeSend: function(){
                $('#showDataModalEditSPB').html(loader);
            },
        }).done(res => {
            // $('#EditMemoModal').modal('show');
            $('#modalEditSPBTitle').text('FORM EDIT SPB');

            html += 
            `
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-12">
                                <div class="card-body">
                                	<h5 class="card-title">NOMOR PENYERAHAN : ${nomorSPB}</h5>
                                	<br/>
    			                    <div class="row mb-3">
    			                        <label for="noSPB" class="col-sm-3 col-form-label">KETERANGAN</label>
    			                        <div class="col-sm-9">
    			                            <input type="text" class="form-control" id="ket_spb" name="ket_spb" value="${ketSPB}">
                                            <input type="hidden" class="form-control" id="noSPB" name="noSPB" value="${nomorSPB}">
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


            $('#showDataModalEditSPB').html(html);
            if(stats === "PENDING"){
                $('#rd_pending').prop('checked', true);
            }
            if(stats === "DITOLAK"){
                $('#rd_tolak').prop('checked', true);
            }
            if(stats === "DILAKSANAKAN"){
                $('#rd_laksanakan').prop('checked', true);
            }

            $('#EditSPBModal').modal('show');
        });   
    });
    $('#modalCloseEditSPB').click(function(e){
        e.preventDefault();

        if($('#showDataModalEditSPB').children().length > 0){
            $('#showDataModalEditSPB').children().remove();
        }

        $('#EditSPBModal').modal('hide');
    });
    $('#btnCancelSPB').click(function(e){
        e.preventDefault();
        $('#modalCloseEditSPB').click();
    });
    $('#btnUpdateSPB').click(function(e){
        e.preventDefault();
        let noSPB = $('#noSPB').val();
        let ketSPB = $('#ket_spb').val();
        let status = $("input[name='rd_status']:checked").val();
        const btn = $(this);

        $.ajax({
            url: '<?= base_url('spb/simpan_spb') ?>',
            method: 'POST',
            data: {noSPB, ketSPB, status},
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

            $('#modalCloseEditSPB').click();
            loadData();
        });
        console.log('update');
    });
</script>