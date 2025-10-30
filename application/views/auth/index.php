

    <!-- <body data-layout="horizontal"> -->

        <div class="my-5 pt-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center mb-5">
                            <!-- <h1 class="display-1 fw-semibold">4<span class="text-primary mx-2">0</span>4</h1> -->
                            <!-- <img src="<?= base_url('assets/images/logo_frp_Indonesia.png') ?>" alt="" height="100"> <span class="logo-txt"></span> -->
                            <!-- <h4 class="text-uppercase">Sorry, page not found</h4> -->
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <!-- <div class="col-md-10 col-xl-8"> -->
                        <!-- <div>
                            <img src="assets/images/error-img.png" alt="" class="img-fluid">
                        </div> -->
                    <!-- </div> -->

                    <div class="col-xl-4 col-md-4 col-sm-12" style="min-width:350px;max-width:350px;">
                        
                        <div class="card shadow">
                            <!-- <div class="card-header"> -->
                                <div class="text-center mt-3 pt-3">
                                    <img src="<?= base_url('assets/images/logo_frp_Indonesia.png') ?>" alt="" height="90">

                                </div>
                                
                            <!-- </div> -->
                            <div class="card-body">

                                <p class="card-text placeholder-glow"></p>

                                <div class="mb-3">
                                    <label class="form-label">Nama Pengguna</label>
                                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan nama pengguna anda">
                                    <span id="usernameErr" class="text-danger"></span>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kata Sandi</label>
                                    <input type="password" class="form-control" id="password" placeholder="Masukkan kata sandi anda">
                                    <span id="passwordErr" class="text-danger"></span>
                                </div>

                                <div class="mb-3 pt-3 text-center">
                                    <button id="btnLogin" class="btn btn-primary">Masuk</button>
                                </div>

                                

                            </div>
   
                        </div>
                    </div>

                    <!-- end row -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end content -->

        <!-- JAVASCRIPT -->
        <script src="<?= base_url('assets/libs/jquery/jquery.min.js'); ?>"></script>
        <script src="<?= base_url('assets/libs/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
        <script src="<?= base_url('assets/libs/metismenu/metisMenu.min.js'); ?>"></script>
        <script src="<?= base_url('assets/libs/simplebar/simplebar.min.js'); ?>"></script>
        <script src="<?= base_url('assets/libs/node-waves/waves.min.js'); ?>"></script>
        <script src="<?= base_url('assets/libs/feather-icons/feather.min.js'); ?>"></script>
        <script src="<?= base_url('assets/js/pages/pass-addon.init.js'); ?>"></script>
        <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>


        <script type="text/javascript">

            const iconLoad = '<i id="iconLoad" class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i>';
            const btnLogin = $('#btnLogin');
            $('#username').val('');
            $('#password').val('');
            

            const prosesLogin = () => {

                // console.log(txUsername);
            }


            function validations(){
                let txUsername = $('#username').val();
                let txPassword = $('#password').val();

                if(!txUsername){
                    $('#usernameErr').text('Nama pengguna tidak boleh kosong');
                    return false;
                }else{
                    $('#usernameErr').text('');
                }

                if(!txPassword){
                    $('#passwordErr').text('Kata sandi tidak boleh kosong');
                    return false;
                }else{
                    $('#passwordErr').text('');
                }

                return true;
            }



            btnLogin.click(function(e){
                e.preventDefault();

                let validation = validations();
                let txUsername = $('#username').val();
                let txPassword = $('#password').val();
                let btn = $(this);

                if(!validation){
                    return;
                }

                $.ajax({
                    url: '<?= base_url('auth/proses_login') ?>',
                    method: 'POST',
                    data: {txUsername,txPassword},
                    dataType: 'JSON',
                    beforeSend: function(){
                        btn.text('memproses');
                        btn.prepend(iconLoad);
                        btn.prop('disabled', true);
                    },
                }).done(res => {
					
					console.log(res);

                    if(!res.status){

                        Swal.fire({
                            title: 'Gagal!',
                            text: res.message,
                            width: '24em',
                            icon: 'error',
                            showConfirmButton: false,
                            timer: 2000
                        });
                        btn.empty();
                        btn.text('Masuk');
                        btn.prop('disabled', false);
                        return;
                    }

                    btn.empty();
                    btn.text('Masuk');
                    btn.prop('disabled', false);
                    window.location.href = res.redirect;
                    $('#username').val('');
                    $('#password').val('');

                });
                
            });

        </script>


    </body>
</html>