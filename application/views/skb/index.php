
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <div class="col-12">
                    <div class="col-xl-12 col-md-12 col-sm-12">
                        <div id="containerSearch" class="input-group">
                            <input type="text" class="form-control" value="STATUS DITERIMA" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <input type="text" class="form-control" value="LOKASI TUJUAN" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <input type="text" class="form-control" value="CARI NOMOR PENGANTAR" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                            <button id="btnCari1" class="btn disabled" style="color:white">CARI</button>
                        </div>
                        <div id="containerSearch" class="input-group">
                            <select name="stats" id="stats" class="form-select" >
                                <option value="SEMUA">SEMUA</option>
                                <option value="PENDING">PENDING</option>
                                <option value="DITERIMA">DITERIMA</option>
                            </select>
                            <select name="loc" id="loc" class="form-select" >
                            </select>
                            <input id="txSearch" name="txSearch" type="text" class="form-control" placeholder="CARI NOMOR PENGANTAR">
                            <button id="btnCari" class="btn btn-primary btn-waves waves-light">CARI </button>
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
            <!-- <div class="modal-footer">
                <button id="btnSimpanSPB" type="button" class="btn btn-primary waves-effect waves-light">SIMPAN</button>
                <button id="btnCancelSPB" type="button" class="btn btn-light">BATAL</button>
            </div> -->
        </div>
    </div>
</div>

<form id="signatureForm" method="post" action="" class="needs-validation">
<div class="modal fade" id="signatureModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="signatureModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="signatureModalLabel">UPLOAD FOTO</h5>
                    <button id="signatureCancelDraw" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div id="signatureData" class="modal-body">
                    <div class="row mb-3" style="border-color:white">
                        <div class="col-lg-3" style="border-color:white">
                            <div class="row g-0 align-items-center">
                                <div class="col-md-3 input-group">
                                    <div class="card-body align-items-center">
                                        <div id="containerSearch2" class="input-group">
                                            <input type="text" class="form-control" value="JENIS FOTO" style="width:43px;border:1px white solid;font-weight: bold;background-color: white;text-align:center" disabled>
                                        </div>
                                        <select name="jenis_foto" id="jenis_foto" class="form-select" >
                                            <?php
                                                if($this->session->userdata('lokasi') == 'KANTOR'){
                                                    echo 
                                                    '
                                                        <option value="BARANG">BARANG</option>
                                                        <option value="BON">BON</option>
                                                        <option value="SKB">SKB</option>
                                                    ';
                                                }else{
                                                    echo 
                                                    '
                                                        <option value="BARANG">BARANG</option>
                                                        <option value="SKB">SKB</option>
                                                    ';
                                                }
                                            ?>
                                            
                                        </select>
                                        <br>
                                        <p class="card-text">
                                            <input type="hidden" id="noPenCanvas" name="noPenCanvas">
                                            <input type="hidden" id="bukti_ACC" name="bukti_ACC">
                                            <input type="hidden" id="bukti_PHP" name="bukti_PHP">
                                            <img id="imgPreview" name="imgPreview" class="rounded" src="<?= base_url('assets/images/image_placeholder.png')?>" alt="gambar">
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>           

                <div class="modal-footer">
                    <input type="hidden" id="dataId" name="dataId">
                    <label class="btn btn-primary waves-effect waves-light" for="imgFileUp"><i class="bx bx-upload"></i> UPLOAD FOTO</label>
                    <input type="file" id="imgFileUp" name="imgFileUp" style="display: none;">
                    <button id="btnSimpanFoto" type="button" class="btn btn-success waves-effect waves-primary"><i class="bx bxs-save"></i> SIMPAN</button>
                </div>
            </div>
        </div>
    </form>
</div>


<script type="text/javascript">

    let globalTimeout = null;
    let saveImage = $('#btnSimpanFoto');

    const loadData = () => {
        let txSearch = $('#txSearch').val();
        let stats = $('#stats').val();
        let loc = $('#loc').val();
        
        $.ajax({
            url: '<?= base_url('SKB/list_SKB') ?>',
            method: 'POST',
            data: {txSearch, stats, loc},
            beforeSend: function(){
                $('#containerMemo').html(loader);
            }
        }).done(res => {
            $('#containerMemo').html(res);
        });
    }
    loadData();

    $('#txSearch').keyup(function(e){
        if (e.key === "Enter") {
            loadData();
        }
    });
    $('#stats').change(function(e){
        loadData();
    });
    $('#btnCari').click(function(e){
        loadData();
    });
    $('#loc').change(function(e){
        loadData();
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
            html += `<option value="">SEMUA</option>`;
            if(res){
                $.each(res, (i, v) => {
                    html += `<option value="${v.NAMALOKASI}">${v.NAMALOKASI}</option>`;
                });
            }

            $('#loc').html(html);
            // loadData();
        });
    }

    getLokasi();
    pageBody.on('click', '.detailProduk', function(e){
        e.preventDefault();

        let html = "";

        const noPen = $(this).data('no');
        // let jamMasuk = new Date().toLocaleTimeString();
        
        $.ajax({
            url: '<?= base_url('SKB/get_detail_barang') ?>',
            method: 'GET',
            data: {noPen},
            dataType: 'JSON',
            beforeSend: function(){
                $('#showDataModalView').html(loader);
            },
        }).done(res => {
            // $('#EditMemoModal').modal('show');
            $('#modalViewTitle').text('DETAIL BARANG');

            html += 
            `
            <h5 class="card-title">NOMOR PENGANTARAN : <a class="fw-bold text-primary">${noPen}</a></h5>
            <hr>
            <div class="row mb-3 mt-3">
                <div class="col-sm-12">
                    <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-archive-out fs-7 text-primary"></i> DATA BARANG <i class="bx bxs-archive-out fs-7 text-primary"></i></p>
                </div>
            </div>
            <div class="row mb-0">
                <div class="col-sm-12 table-responsive">
                    <table class="table table-bordered dt-responsive align-middle table-nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">KODE BARANG</th>
                                <th class="text-center">NAMA BARANG</th>
                                <th class="text-center">QTY</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            if(res.tes.length > 0 ){
                $.each(res.tes, (i, v) => {
                    html += 
                    `
                    <tr>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.KODEBARANG}</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.NAMABARANG}</p></td>
                        <td class="text-center"><p class="text-muted fw-bold mb-0 font-size-12">${v.QTY}</p></td>
                    </tr>
                    `;
                });
            }else{
                html +=
                `
                <tr>
                    <td colspan="5" class="text-center">TIDAK ADA BARANG </td>
                </tr>
                `;
            }
            

            html += 
            `
            </tbody>
            </table>
            </div>
            </div>
            <hr>
            `;
            $('#showDataModalView').html(html);
            $('#viewModal').modal('show');
        });   
    });
    $('#modalCloseView').click(function(e){
        e.preventDefault();

        if($('#showDataModalView').children().length > 0){
            $('#showDataModalView').children().remove();
        }

        $('#viewModal').modal('hide');
    });
    $('#modalCloseDetailJadwal').click(function(e){
        e.preventDefault();

        if($('#showDataModaldetailJadwal').children().length > 0){
            $('#showDataModaldetailJadwal').children().remove();
        }
        $('#detailJadwalModal').modal('hide');
    });
    
    $('#signatureCancelDraw').click(function(e){
        e.preventDefault();
        $('#bukti').val(null);
        $('#imgPreview').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
        $('#noPenCanvas').val('');
        $('#signatureModal').modal('hide');
        $('#detailJadwalModal').modal('show');
    });
    pageBody.on('click', '.fotoSPB', function(e){
        e.preventDefault();

        let html = '';

        const noPen = $(this).data('no');
        const status = $(this).data('terima');
        const lokasiUser = '<?=$this->session->userdata('lokasi')?>';
        console.log(noPen);
        console.log(status);
        if(status != "DITERIMA"){
            Swal.fire({
                title: 'Gagal!',
                text: 'STATUS PENERIMAAN MOBIL MASIH PENDING!',
                icon: 'error',
                showConfirmButton: false,
                timer: 2000
            });
        }else{
            $.ajax({
                url: '<?= base_url('SKB/fotoSKB') ?>',
                method: 'GET',
                dataType: 'JSON',
                data: {noPen, lokasiUser},
                beforeSend: function(){
                    $('#showDataModaldetailJadwal').html(loader);
                },
            }).done(res => {

                $('#modalDetailJadwalTitle').text(`NOMOR PENGANTARAN ${noPen}`);

                html += 
                `
                <div class="flex-shrink-0">
                    <a href="javascript:void(0)" class="btn btn-primary me-1 btnOpenCanvas" data-no="${noPen}"><i class="bx bxs-camera-plus"></i> UPLOAD FOTO</a>
                </div>
                <div class="row mt-6 mb-3">
                    <div class="col-sm-12">
                        <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-camera fs-5 text-primary"></i> DATA FOTO <i class="bx bxs-camera fs-5 text-primary"></i></p>
                    </div>
                </div>
                <hr>
                `;

                html += '<div class="row mb-3">';
                if(res.tes.length > 0 ){
                    $.each(res.tes, (i, v) => {
                        html += 
                        `
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="row g-0 align-items-center">
                                    <div class="col-md-8">
                                        <div class="card-body sm-3">
                                            <h5 class="card-title"><a class="fw-bold text-primary">${v.JENIS}</a></h5>
                                            <p class="card-text">
                                                <img id="PreviewImg" name="PreviewImg[]" class="rounded" src="${v.FOTO}" width="328" height="200" alt="gambar">
                                                <div class="row mb-3">
                                                    <div class="col-sm-12 custom-file">
                                                        <p class="mb-0 text-muted fw-bold">WAKTU UPLOAD : <h6 class="card-title"><a class="fw-bold text-primary">${v.TANGGALUPLOAD}</a></h6></p>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-sm-8 custom-file">
                                                        <a href="javascript:void(0)" class="btn btn-danger me-1 btnHapusFoto" data-no="${noPen}" data-id="${v.ID}"><i class="bx bxs-trash"></i> HAPUS</a>
                                                    </div>
                                                </div>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        `;
                    });
                }else{
                    html +=
                        `
                        <div class="col-lg-12">
                            <div class="card" style="border-color:white">
                                <div class="row g-0 align-items-center">
                                    <p class="mb-0 text-muted text-center fw-bold"> ----- TIDAK ADA DATA FOTO ----- </p>
                                </div>
                            </div>
                        </div>
                    `;
                }

                html += '</div>';
            
                $('#showDataModaldetailJadwal').html(html);
                $('#detailJadwalModal').modal('show');
                // console.log(res);
            })
        }
        
    });
    pageBody.on('click', '.btnOpenCanvas', function(e){
        e.preventDefault();

        const noPen = $(this).data('no');
        $('#noPenCanvas').val(noPen);
        $('#detailJadwalModal').modal('hide');
        $('#signatureModal').modal('show');

    });
    
    const imgToBase64 = (fileInput) => {
        let image_file = fileInput.files[0];
        let reader = new FileReader();
        reader.readAsDataURL(image_file);

        reader.onload = (event) => {
            let image_url = event.target.result;
            let image = $('#imgPreview')[0];
            // if(image.width > image.height){
            //     $('#imgPreview').attr('width', '420');
            //     $('#imgPreview').attr('height', '262.5');
            // }else{
            //     $('#imgPreview').attr('width', '262.5');
            //     $('#imgPreview').attr('height', '420');
            // }
            $('#imgPreview').attr('src', image_url);

            image.onload = (e) => {
                let canvas = document.createElement('canvas');

                if(image.width > image.height){
                    // image.width = 720;
                    // image.height = 480;
                    canvas.width = 420;
                    canvas.height = 262.5;
                }else{
                    // image.width = 480;
                    // image.height = 720;
                    canvas.width = 262.5;
                    canvas.height = 420;
                }
                // Set the canvas dimensions to the new dimensions
                // canvas.width = width;
                // canvas.height = height;
                const context = canvas.getContext("2d");
                context.drawImage(image, 0, 0, canvas.width, canvas.height);

                let new_image_url = context.canvas.toDataURL("image/jpeg", 90);
                imgContainer = new_image_url;
                $('#bukti_ACC').val(imgContainer);
                // console.log(imgContainer);
            }
        }
    }

    $('#imgFileUp').change(function(e){
        imgToBase64(this);
        // imgToBase64_PHP(this);
    });
    saveImage.click(function(e){
        e.preventDefault();

        if ($('#imgPreview').attr('src') == "<?= base_url('assets/images/image_placeholder.png')?>") {
            Swal.fire({
                title: 'Error!',
                text: 'ANDA BELUM MEMILIH GAMBAR',
                icon: 'error',
                showConfirmButton: false,
                timer: 2000
            });
            return;
        }
        // var dataSign = signaturePad.toDataURL('image/jpeg');
        const noPen = $('#noPenCanvas').val();
        const bukti_ACC = $('#bukti_ACC').val();
        // const bukti_PHP = $('#bukti_PHP').val();
        const jenis = $('#jenis_foto').val();

        // console.log(dataSign, spjbId, dataId);

        $.ajax({
            url: '<?= base_url('SKB/simpan_foto') ?>',
            method: 'POST',
            data: {noPen,bukti_ACC,jenis},
            dataType: 'JSON',
            beforeSend: function(){
                saveImage.text('MEMPROSES');
                saveImage.prepend(iconLoad);
                saveImage.prop('disabled', true);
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

                saveImage.empty();
                saveImage.prop('disabled', false);
                saveImage.text("SIMPAN");

                return;
            }

            Swal.fire({
                title: 'Success!',
                text: res.message,
                icon: 'success',
                showConfirmButton: false,
                timer: 2000
            });
            $('#signatureModal').modal('hide');
            $('#bukti').val('');
            $('#imgPreview').attr('src', '<?= base_url('assets/images/image_placeholder.png')?>');
            clickback(noPen);
            // location.reload();

            saveImage.empty();
            saveImage.prop('disabled', false);
            saveImage.text("SIMPAN");
                    
        });
    });
    pageBody.on('click', '.btnHapusFoto', function(e){
        e.preventDefault();
        // var dataSign = signaturePad.toDataURL('image/jpeg');
        const noPen = $(this).data('no');
        const id = $(this).data('id');

        $.ajax({
            url: '<?= base_url('SKB/hapus_foto') ?>',
            method: 'POST',
            data: {noPen,id},
            dataType: 'JSON',
            beforeSend: function(){
                $('#btnHapusFoto').text('MEMPROSES');
                $('#btnHapusFoto').prepend(iconLoad);
                $('#btnHapusFoto').prop('disabled', true);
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

                $('#btnHapusFoto').empty();
                $('#btnHapusFoto').prop('disabled', false);
                $('#btnHapusFoto').text("HAPUS");

                return;
            }

            Swal.fire({
                title: 'Success!',
                text: res.message,
                icon: 'success',
                showConfirmButton: false,
                timer: 2000
            });
            // $('#detailJadwalModal').modal('hide');
            if($('#showDataModaldetailJadwal').children().length > 0){
                $('#showDataModaldetailJadwal').children().remove();
            }
            clickback(noPen);

            $('#btnHapusFoto').empty();
            $('#btnHapusFoto').prop('disabled', false);
            $('#btnHapusFoto').text("HAPUS");
                    
        });

    });
    const clickback = (noPen) => {
        // e.preventDefault();

        let html = '';
        const lokasiUser = '<?=$this->session->userdata('lokasi')?>';

        $.ajax({
            url: '<?= base_url('SKB/fotoSKB') ?>',
            method: 'GET',
            dataType: 'JSON',
            data: {noPen,lokasiUser},
            beforeSend: function(){
                $('#showDataModaldetailJadwal').html(loader);
            },
        }).done(res => {

            $('#modalDetailJadwalTitle').text(`NOMOR PENGANTARAN ${noPen}`);

            html += 
            `
            <div class="flex-shrink-0">
                <a href="javascript:void(0)" class="btn btn-primary me-1 btnOpenCanvas" data-no="${noPen}"><i class="bx bxs-camera-plus"></i> UPLOAD FOTO</a>
            </div>
            <div class="row mt-6 mb-3">
                <div class="col-sm-12">
                    <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-camera fs-5 text-primary"></i> DATA FOTO <i class="bx bxs-camera fs-5 text-primary"></i></p>
                </div>
            </div>
            `;

            html += '<div class="row mb-3">';
            if(res.tes.length > 0 ){
                $.each(res.tes, (i, v) => {
                    html += 
                    `
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="row g-0 align-items-center">
                                <div class="col-md-8">
                                    <div class="card-body sm-3">
                                        <h5 class="card-title"><a class="fw-bold text-primary">${v.JENIS}</a></h5>
                                        <p class="card-text">
                                            <img id="PreviewImg" name="PreviewImg[]" class="rounded" src="${v.FOTO}" width="320" height="200" alt="gambar">
                                            <div class="row mb-3">
                                                <div class="col-sm-12 custom-file">
                                                    <p class="mb-0 text-muted fw-bold">WAKTU UPLOAD : <h6 class="card-title"><a class="fw-bold text-primary">${v.TANGGALUPLOAD}</a></h6></p>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-sm-8 custom-file">
                                                    <a href="javascript:void(0)" class="btn btn-danger me-1 btnHapusFoto" data-no="${noPen}" data-id="${v.ID}"><i class="bx bxs-trash"></i> HAPUS</a>
                                                </div>
                                            </div>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    `;
                });
            }else{
                 html +=
                    `
                    <div class="col-lg-12">
                        <div class="card" style="border-color:white">
                            <div class="row g-0 align-items-center">
                                <p class="mb-0 text-muted text-center fw-bold"> ----- TIDAK ADA DATA FOTO ----- </p>
                            </div>
                        </div>
                    </div>
                `;
            }

            html += '</div>';
        
            $('#showDataModaldetailJadwal').html(html);
            $('#detailJadwalModal').modal('show');
            // console.log(res);
        })
    }

</script>
