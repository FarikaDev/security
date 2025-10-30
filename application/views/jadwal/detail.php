<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div id="containerDetail">
            </div>
        </div>
    </div>
</div>

<!-- modal spb -->
<form id="formDetailJadwal">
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
                <div class="modal-footer">
                    <button id="btnSimpanSPB" type="button" class="btn btn-primary waves-effect waves-light">SIMPAN</button>
                    <button id="btnCancelSPB" type="button" class="btn btn-light">BATAL</button>
                </div>

            </div>
        </div>
    </div>
</form>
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
        const dataId = '<?= $id ?>';
        $.ajax({
            url: '<?= base_url('jadwal/get_detail_by_id') ?>',
            method: 'GET',
            data: {dataId},
            beforeSend: function(){
                $('#containerDetail').html(loader);
            },
        }).done(res => {
            $('#containerDetail').html(res);
        })
    }

    $(document).ready(function(){
        loadData();
    });

    pageBody.on('click', '.btnSPB', function(e){
        e.preventDefault();

        let html = '';

        const dataId = $(this).data('id');

        if(!dataId){
            return;
        }

        $.ajax({
            url: '<?= base_url('jadwal/detail_jadwal') ?>',
            method: 'GET',
            dataType: 'JSON',
            data: {dataId},
            beforeSend: function(){
                $('#showDataModaldetailJadwal').html(loader);
            },
        }).done(res => {
			
            if(!res){
                return;
            }

            $('#modalDetailJadwalTitle').text(`FORM SPB JADWAL ${res[0].KODEJADWAL}`);

            html += 
            `
            <div class="row mb-3">
                <label for="nospb" class="col-form-label text-muted col-sm-4">NOMOR SPB</label>
                <div class="col-sm-8">
                    <input type="hidden" id="kodejadwal" name="kodejadwal" value="${dataId}">
                    <input type="text" id="nospb" name="nospb" class="form-control">
                    <span id="nospbErr" class="text-danger"></span>
                </div>
            </div>
            <div class="row mb-3">
                <label for="nopolisi" class="col-form-label text-muted col-sm-4">NO. POLISI</label>
                <div class="col-sm-8">
                    <input type="text" id="no_polisi" name="no_polisi" class="form-control" readonly style="background-color: #f9f9f9; cursor:pointer;" placeholder="CARI NOMOR POLISI">
                    <span id="no_polisiErr" class="text-danger"></span>
                </div>
            </div>
            <div class="row mt-5 mb-3">
                <div class="col-sm-12">
                    <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-bookmark-star fs-5 text-primary"></i> DATA BARANG <i class="bx bxs-bookmark-star fs-5 text-primary"></i></p>
                </div>
            </div>
            `;

            html += '<div class="row mb-3">';

            $.each(res, (i, v) => {

                let qtySisa = (parseFloat(v.QTY)-parseFloat(v.QTYKELUAR));

                html += 
                `
                <div class="col-lg-6">
                    <div class="card">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">${v.NAMABARANG}</h5>
                                    <p class="card-text"><input type="text" id="qtyawal" name="qtyawal[]" class="form-control mb-1" readonly style="background-color: #f9f9f9;" value="${Number(qtySisa).toFixed(1)}"></p>
                                    <p class="card-text">
                                        <input type="hidden" id="namabarang" name="namabarang[]" value="${v.NAMABARANG}">
                                        <input type="text" id="qtykeluar" name="qtykeluar[]" class="form-control" onkeypress='return event.charCode >= 46 && event.charCode <= 57 && event.charCode != 47' maxlength="10" placeholder="QTY KELUAR">
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <img class="card-img img-fluid" src="<?= base_url('assets/images/barang/') ?>${v.NAMABARANG.replace(/\s/g, '')}.jpg" alt="Card image">
                            </div>
                        </div>
                    </div>
                </div>
                `;
            });

            html += '</div>';
            

            $('#showDataModaldetailJadwal').html(html);
            $('#detailJadwalModal').modal('show');
            // console.log(res);
        })


        // let currRow = $(this).closest('tr');
        // let colKodejadwal = currRow.find('td:eq(1)').text();
        // let colNama = currRow.find('td:eq(3)').text();
        // $('#modalSpbTitle').text("SPB FORM");
        

        // html += 
        // `
        // <div class="ro"><>
        // `;

        // $('#spbModal').modal('show');

        // console.log(colKodejadwal);
    });

    $('#detailJadwalCariModal').on('show.bs.modal', function (e) {
        modalCari();
    });

    const modalCari = () => {
        txCari = $('#txCari').val();
        tipeCari = $('#tipeCari').text();

        $.ajax({
            url: '<?= base_url('jadwal/modal_cari') ?>',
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
        $('#detailJadwalModal').modal('hide');
        $('#tipeCari').text('KENDARAAN');
        $('#detailJadwalCariModal').modal('show');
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
        $('#detailJadwalModal').modal('show');
    });

    $('#modalCloseDetailJadwal').click(function(e){
        if($('#showDataModaldetailJadwal').children().length > 0){
            $('#showDataModaldetailJadwal').children().remove();
        }
        $('#modalDetailJadwalTitle').text('');
        $('#detailJadwalModal').modal('hide');
    });

    $('#btnCancelSPB').click(function(e){
        $('#modalCloseDetailJadwal').click();
    });

    $('#btnSimpanSPB').click(function(e){
        e.preventDefault();

        const btn = $(this);

        // console.log($('#namabarang').val());

        // const dataForm = {
        //     kodeJadwal : $('#kodejadwal').val(),
        //     noSpb : $('#nospb').val(),
        //     noPolisi : $('#no_polisi').val(),
        //     namaBarang : $('#namabarang').val(),
        //     qtyKeluar : $('#qtykeluar').val(),
        // }

        if(!$('#nospb').val()){
            $('#nospbErr').text('NO SPB TIDAK BOLEH KOSONG');
            return;
        }else{
            $('#nospbErr').text('');
        }
        if(!$('#no_polisi').val()){
            $('#no_polisiErr').text('NO POLISI TIDAK BOLEH KOSONG');
            return;
        }else{
            $('#no_polisiErr').text('');
        }

        $.ajax({
            url: '<?= base_url('jadwal/simpan_spb') ?>',
            method: 'POST',
            data: $('#formDetailJadwal').serialize(),
            dataType: 'JSON',
            beforeSend: function(){
                btn.text('memproses');
                btn.prepend(iconLoad);
                btn.prop('disabled', true);
            },
        }).done(res => {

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

            $('#modalCloseDetailJadwal').click();
            loadData();
            // console.log(res);
        });
        
    });

    $('#modalCloseDetailJadwalMasterCari').click(function(e){
        e.preventDefault();

        $('#detailJadwalCariModal').modal('hide');
        if($('#showDataJadwalMasterCari').children().length > 0){
            $('#showDataJadwalMasterCari').children().remove();
        }
        $('#tipeCari').text('');
        $('#txCari').val('');
        $('#detailJadwalModal').modal('show');
    });

    

</script>
