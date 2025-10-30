<div class="row">
	<div class="col-xl-12">
		<div class="card">
			<div class="card-body px-0">
                <div class="table-responsive px-3" data-simplebar style="max-height: 600px;">
                    <div id="containerJadwal" class="row table-responsive">
                    </div>
                </div>                 
            </div>
		</div>
	</div>
</div>


<script type="text/javascript">

    const loadData = () => {
        $.ajax({
            url: '<?= base_url('jadwal/fetch_jadwal') ?>',
            method: 'GET',
            beforeSend: function(){
                $('#containerJadwal').html(loader);
            },
        }).done(res => {
            $('#containerJadwal').html(res);
        })
    }

    $(document).ready(function(){
        loadData();
    });


    pageBody.on('click', '.btnJamKeluar', function(e){
        e.preventDefault();

        const dataId = $(this).data('id');
        const btn = $(this);

        if(dataId){
            Swal.fire({
                title: 'Apakah anda yakin?',
                width: '26em',
                text: "Kamu yakin untuk mengupdate jam keluar?!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#5156be',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, update!'
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        url: '<?= base_url('jadwal/update_jamkeluar') ?>',
                        method: 'POST',
                        data: {dataId},
                        dataType: 'JSON',
                        beforeSend: function(){
                            btn.text('memproses');
                            btn.prepend(iconLoad);
                            btn.prop('disabled', true);
                        },
                    }).done(res => {

                        btn.empty();
                        btn.text('Update');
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

                        loadData();

                    })

                }
            });
        }

        
    });

    pageBody.on('click', '.btnJamMasuk', function(e){
        e.preventDefault();

        const dataId = $(this).data('id');
        const btn = $(this);

        if(dataId){
            Swal.fire({
                title: 'Apakah anda yakin?',
                width: '26em',
                text: "Kamu yakin untuk mengupdate jam masuk?!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#5156be',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, update!'
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        url: '<?= base_url('jadwal/update_jammasuk') ?>',
                        method: 'POST',
                        data: {dataId},
                        dataType: 'JSON',
                        beforeSend: function(){
                            btn.text('memproses');
                            btn.prepend(iconLoad);
                            btn.prop('disabled', true);
                        },
                    }).done(res => {

                        btn.empty();
                        btn.text('Update');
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

                        loadData();

                    })

                }
            });
        }

        
    });


    // pageBody.on('click', '.btnDetail', function(e){
    //     e.preventDefault();

    //     const dataId = $(this).data('id');

    //     if(dataId){
    //         $.ajax({
    //             url: '<?= base_url('jadwal/detail_jadwal_by_id') ?>',
    //             method: 'GET',
    //             data: {dataId},
    //             dataType: 'JSON',
    //             beforeSend: function(){},
    //         }).done(res => {
    //             console.log(res);
    //         })
    //     }

    //     console.log(dataId);
    // });


    
</script>