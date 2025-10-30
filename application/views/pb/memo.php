<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <div class="col-12">
                    <div class="col-xl-4 col-md-12 col-sm-12">
                        <div id="containerSearch" class="input-group">
                            <input id="txSearch" name="txSearch" type="text" class="form-control" placeholder="CARI NOMOR MEMO">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body px-0">
                <div class="table-responsive px-3" data-simplebar style="max-height: 600px;height:600px;">
                    <div id="containerBarangKembali" class="row table-responsive">
                    </div>
                </div>                 
            </div>                     
        </div>                       
    </div>                       
</div>


<!-- modal spb -->
<div id="pengembalianBarangModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static"> 
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalPengembalianBarangTitle" class="modal-title text-muted"></h5>
                <button id="modalClosePengembalianBarang" type="button" class="btn-close"></button>
            </div>

            <div class="modal-body">

                <div id="showDataModalpengembalianBarang">

                    

                </div>

            </div>

            <div class="modal-footer">
                <button id="btnUpdateSPB" type="button" class="btn btn-primary waves-effect waves-light">UPDATE</button>
                <button id="btnCancelSPB" type="button" class="btn btn-light">BATAL</button>
            </div>

        </div>
    </div>
</div>
<!-- end modal spb -->

<!-- modal cari -->
    <div id="detailJadwalCariModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="modalDetailJadwalTitle" class="modal-title">FORM PENCARIAN <span class="text-primary" id="tipeCari"></span></h5>
                    <button id="modalCloseDetailJadwalMasterCari" type="button" class="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <input type="text" id="txCari" name="txCari" class="form-control" placeholder="KETIK DISINI UNTUK MENCARI" />
                        </div>
                    </div>
                    <div id="showDataJadwalMasterCari" class="table-responsive" style="max-height: 375px;height:375px;">
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- end modal view -->



<script type="text/javascript">

    let globalTimeout = null;

    const loadData = () => {

        let txSearch = $('#txSearch').val();
        
        $.ajax({
            url: '<?= base_url('pb/get_all_record_memo') ?>',
            method: 'GET',
            data: {txSearch},
            beforeSend: function(){
                $('#containerBarangKembali').html(loader);
            }
        }).done(res => {
            $('#containerBarangKembali').html(res);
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

    $('#detailJadwalCariModal').on('show.bs.modal', function (e) {
        modalCari();
    });

    const modalCari = () => {
        txCari = $('#txCari').val();
        tipeCari = $('#tipeCari').text();

        $.ajax({
            url: '<?= base_url('pb/modal_cari') ?>',
            method: 'GET',
            data: {txCari,tipeCari},
            beforeSend: function(){
                $('#showDataJadwalMasterCari').html(loader);
            },
        }).done(res => {
            console.log(res);
            $('#showDataJadwalMasterCari').html(res);
        });
    }

    pageBody.on('click', '#no_polisi', function(e){
        e.preventDefault();
        $('#pengembalianBarangModal').modal('hide');
        $('#tipeCari').text('KENDARAAN');
        $('#detailJadwalCariModal').modal('show');
    });

    pageBody.on('click', '.rowCari', function(e){
        e.preventDefault();

        let search = $(this).data('search');
        let title = $(this).data('title');
        let value = $(this).data('value');

        if(search === "KENDARAAN"){
            $('#no_polisi').val(title);
        }

        $('#detailJadwalCariModal').modal('hide');
        if($('#showDataJadwalMasterCari').children().length > 0){
            $('#showDataJadwalMasterCari').children().remove();
        }
        $('#tipeCari').text('');
        $('#txCari').val('');
        $('#pengembalianBarangModal').modal('show');
    });


    pageBody.on('click', '.btnBarangKembali', function(e){
        e.preventDefault();

        let html = "";

        let currRow = $(this).closest('tr');
        let noMemo = currRow.find('td:eq(2)').text();
        let namaBarang = currRow.find('td:eq(3)').text();
        let qty = currRow.find('td:eq(5)').text();
        let id = currRow.find('td:eq(7)').text();
        let qtyKembali = currRow.find('td:eq(6)').text();

        // console.log(namaBarang);return;

        let fixQty = parseFloat(qty);
        // if(parseFloat(qty) >= parseFloat(qtyKembali)){
        //     fixQty = parseFloat(qty)-parseFloat(qtyKembali);
        // }else if(parseFloat(qty) < parseFloat(qtyKembali)){
        //     fixQty = parseFloat(qtyKembali)-parseFloat(qty);
        // }

        $('#modalPengembalianBarangTitle').text(`NOMOR MEMO : ${noMemo} `);

        html += 
        `
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="row g-0 align-items-center">
                        <div class="col-md-12">
                            <div class="card-body">
                                <h4 class="card-title">NAMA BARANG : ${namaBarang}</h4>
                                <div class="row mb-3">
                                    <label for="noSPB" class="col-sm-3 col-form-label">QTY SISA</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="qtyawal" name="qtyawal" readonly value="${fixQty}">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="noSPB" class="col-sm-3 col-form-label">NOMOR POLISI</label>
                                    <div class="col-sm-9">
                                        <input type="text" id="no_polisi" name="no_polisi" class="form-control mb-1" readonly style="cursor:pointer;" placeholder="CARI NOMOR POLISI">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="noSPB" class="col-sm-3 col-form-label">QTY KEMBALI</label>
                                    <div class="col-sm-9">
                                        <input type="text" id="qtykembali" name="qtykembali" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="QTY KEMBALI">
                                    </div>
                                    <span id="qtykembaliErr" class="text-danger"></span>
                                </div>
                                <div class="row mb-3">
                                    <label for="noSPB" class="col-sm-3 col-form-label">KETERANGAN</label>
                                    <div class="col-sm-9">
                                        <input type="text" id="keterangan" name="keterangan" class="form-control" placeholder="KETERANGAN">
                                    </div>
                                    <span id="qtykembaliErr" class="text-danger"></span>
                                </div>
                                <input type="hidden" id="nomorMemo" name="nomorMemo" value="${noMemo}">
                                <input type="hidden" id="id_dtl" name="id_dtl" value="${id}">
                                <input type="hidden" id="namabarang" name="namabarang" value="${namaBarang}">
                                <input type="hidden" id="qty" name="qty" value="${qtyKembali}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        `;

        $('#showDataModalpengembalianBarang').html(html);

        $('#pengembalianBarangModal').modal('show');

    });

    $('#modalClosePengembalianBarang').click(function(e){
        e.preventDefault();

        if($('#showDataModalpengembalianBarang').children().length > 0){
            $('#showDataModalpengembalianBarang').children().remove();
        }

        $('#pengembalianBarangModal').modal('hide');
    });

    $('#btnUpdateSPB').click(function(e){
        e.preventDefault();
        let qtyAwal = Number($('#qtyawal').val());
        let qtyKembali = Number($('#qtykembali').val());
        let qty = Number($('#qty').val());
        let id = $('#id_dtl').val();
        let nomorMemo = $('#nomorMemo').val();
        let namaBarang = $('#namabarang').val();
        let noPolisi = $('#no_polisi').val();
        let keterangan = $('#keterangan').val();
        const btn = $(this);

        if(!noPolisi){
            $('#no_polisiErr').text('NOMOR POLISI TIDAK BOLEH KOSONG');
            return;
        }else{
            $('#no_polisiErr').text('');
        }

        if(!qtyKembali){
            $('#qtykembaliErr').text('QTY KEMBALI TIDAK BOLEH KOSONG');
            return;
        }else{
            $('#qtykembaliErr').text('');
        }

        if(qtyAwal < qtyKembali){
            $('#qtykembaliErr').text('QTY KEMBALI TIDAK BOLEH LEBIH BESAR DARI QTY');
            return;
        }else{
            $('#qtykembaliErr').text('');
        }

        $.ajax({
            url: '<?= base_url('pb/simpan_pb_memo') ?>',
            method: 'POST',
            data: {namaBarang, qtyKembali, noPolisi, nomorMemo, id, keterangan, qty},
            dataType: 'JSON',
            beforeSend: function(){
                btn.text('memproses');
                btn.prepend(iconLoad);
                btn.prop('disabled', true);
            },
        }).done(res => {

            console.log(res);

            btn.empty();
            btn.text('SIMPAN');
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

            $('#modalClosePengembalianBarang').click();
            loadData();
        });
        console.log('update');
    });

    $('#txCari').keyup(function(e){
        if (globalTimeout != null) {
            clearTimeout(globalTimeout);
        }
        globalTimeout = setTimeout(function() {
            globalTimeout = null;  

            modalCari();

        }, 200);
        
    });

    $('#btnCancelSPB').click(function(e){
        e.preventDefault();

        

        $('#modalClosePengembalianBarang').click();
    });
</script>