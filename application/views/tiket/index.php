<div class="row">
    <div class="col-xl-4 col-md-12 col-sm-12">
        <div class="card shadow" style="min-width:390px;min-height:80px">
            <div class="card-body">
                <p class="mb-0 text-muted"><span class="fw-bold me-2" style="font-size:25px;font-style:italic">SCAN TIKET UNTUK UPDATE JAM</span></p>
                <!-- <h1><div class="spinner-border text-primary m-1" role="status"><span class="sr-only"></span></div></h1>
                <p class="mb-0 text-muted"><span class="fw-bold me-2">NOMOR SERI TIKET : </span><span class="last-barcode"></span></p>
                <p class="mb-0 text-muted"><span class="fw-bold me-2">TANGGAL SCAN : </span><span class="date-barcode"></span></p> -->
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-12 col-sm-12">
        <div class="card shadow" style="min-width:390px;min-height:80px">
            <div class="card-body">
                <p class="mb-0 text-muted"><span class="fw-bold me-2" style="font-size:18px">NOMOR SERI TIKET : </span><span class="last-barcode"></span></p>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-12 col-sm-12">
        <div class="card shadow" style="min-width:390px;min-height:80px">
            <div class="card-body">
                <p class="mb-0 text-muted"><span class="fw-bold me-2" style="font-size:18px">TANGGAL SCAN : </span><span class="date-barcode"></span></p>
            </div>
        </div>
    </div>
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <div class="col-xl-10 col-md-12 col-sm-12">
                    <div id="containerSearch" class="input-group">
                        <h4 class="card-title mb-0 flex-grow-1" style="font-size:25px">DATA TIKET BELUM UPDATE</h4>
                    </div>
                    <p class="blockquote-footer mt-0 font-size-12">
                        SILAHKAN UPDATE TIKET SETELAH SERVER/JARINGAN KEMBALI NORMAL
                    </p>
                </div>
            </div>
            <div class="card-body px-0">
                <div class="table-responsive px-3" data-simplebar style="max-height: 600px;height:600px;">
                    <div id="showDataPenyerahan" class="row table-responsive">
                    </div>
                </div>                 
            </div>                     
        </div>                       
    </div>                       
</div>
<!-- end modal penyerahan -->
    <div id="prepareTesModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-m modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header" style="text-align:center">
                    <!-- <h5 id="modalViewTitle" class="modal-title text-muted" >MENUNGGU RESPON SERVER</h5> -->
                    <p class="mb-0 text-muted text-center fw-bold"><i class="bx bxs-bookmark-star fs-5 text-success"></i> HISTORY PENGEMBALIAN BARANG <i class="bx bxs-bookmark-star fs-5 text-success"></i></p>
                </div>
                <div class="modal-body">
                    <div id="prepareLoaderView">     
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- end modal cari -->
<script type="text/javascript">
    //def
    
    let globalTimeout = null;

    const loadData = () => {

        let txSearch = $('#txSearch').val();
        let stats = $('#stats').val();
        
        $.ajax({
            url: '<?= base_url('Tiket/get_all_record') ?>',
            method: 'GET',
            data: {txSearch,stats},
            beforeSend: function(){
                $('#showDataPenyerahan').html(loader);
            }
        }).done(res => {
            $('#showDataPenyerahan').html(res);
        });
    }

    loadData();

    let barcode = "";
    let interval;
    document.addEventListener('keydown', function(e){
        if(interval)
            clearInterval(interval);
        if(e.code == 'Enter') {
            if (barcode)
                handleBarcode(barcode);
            barcode = '';
            return;
        }
        if (e.code != 'Shift')
            barcode += e.key;
        interval = setInterval( () => barcode = '', 20);
    });

    function handleBarcode(scanned_barcode) {
        document.querySelector('.last-barcode').innerHTML = scanned_barcode;
        document.querySelector('.date-barcode').innerHTML = new Date().toLocaleString('en-GB');

        serialNumber = scanned_barcode;
        $.ajax({
            url: '<?= base_url('Tiket/UpdateTicket') ?>',
            method: 'POST',
            dataType: 'JSON',
            data: {
                action: 'barcode',
                serial: serialNumber
            },
            beforeSend: function () {
                // $('#prepareLoaderView').html(loader);
                // $('#prepareTesModal').modal('show');
            },
        }).done( function( res ) {
            
            console.log( res );
            if(!res.status){
                Swal.fire({
                    title: 'Warning!',
                    text: res.message,
                    icon: 'warning',
                    showConfirmButton: false,
                    timer: 3000
                });
                loadData();  
                return;
            }
            Swal.fire({
                title: 'Success!',
                text: res.message,
                icon: 'success',
                showConfirmButton: false,
                timer: 4000
            });
            // $('#prepareTesModal').modal('hide');
            loadData();
            
        });

        

    }
    pageBody.on('click', '.btnUpdate', function(e){
        e.preventDefault();

        // const kodeSPJB = $(this).data('no');
        let currRow = $(this).closest('tr');
        let id = currRow.find('td:eq(1)').text();
        let nomorSeri = currRow.find('td:eq(2)').text();
        let time = currRow.find('td:eq(4)').text();

        $.ajax({
            url: '<?= base_url('Tiket/UpdateTicket_Delay') ?>',
            method: 'POST',
            dataType: 'JSON',
            data: {
                id: id,
                nomorSeri: nomorSeri,
                time: time
            },
            beforeSend: function () {

            },
        }).done( function( res ) {

            console.log( res );
            if(!res.status){
                Swal.fire({
                    title: 'Gagal!',
                    text: res.message,
                    icon: 'warning',
                    showConfirmButton: false,
                    timer: 3000
                });     
                return;
            }
            Swal.fire({
                title: 'Berhasil!',
                text: res.message,
                icon: 'success',
                showConfirmButton: false,
                timer: 4000
            });
            loadData();
            
        });
    })
</script>