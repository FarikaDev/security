<header id="page-topbar">
    <div class="navbar-header">
        <div class="d-flex">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <a href="<?= base_url('beranda') ?>" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="<?= base_url('assets/images/logo-frp-Indonesia.svg') ?>" alt="" height="24">
                    </span>
                    <span class="logo-lg">
                        <img src="<?= base_url('assets/images/logo-frp-Indonesia.svg') ?>" alt="" height="24"> <span class="logo-txt">PT. FARIKA RIAU PERKASA</span>
                    </span>
                </a>

                <a href="<?= base_url('beranda') ?>" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="<?= base_url('assets/images/logo-frp-Indonesia.svg') ?>" alt="" height="24">
                    </span>
                    <span class="logo-lg">
                        <img src="<?= base_url('assets/images/logo-frp-Indonesia.svg') ?>" alt="" height="24"> <span class="logo-txt">PT. FARIKA RIAU PERKASA</span>
                    </span>
                </a>
            </div>

            <button type="button" class="btn btn-sm px-3 font-size-16 d-lg-none header-item waves-effect waves-light" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                <i class="fa fa-fw fa-bars"></i>
            </button>

        </div>

        <div class="d-flex">
			<div class="dropdown d-none d-sm-inline-block">
                <button type="button" class="btn header-item">
                    <div id="containerClock" class="fw-bold"></div>
                </button>
            </div>

            <div class="dropdown d-none d-sm-inline-block me-2">
                <button type="button" class="btn header-item" id="mode-setting-btn">
                    <i data-feather="moon" class="icon-lg layout-mode-dark"></i>
                    <i data-feather="sun" class="icon-lg layout-mode-light"></i>
                </button>
            </div>

            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item bg-soft-light border-start border-end" id="page-header-user-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="rounded-circle header-profile-user" src="<?= base_url('assets/images/users/default.png') ?>"
                                    alt="Header Avatar">
                    <span class="d-none d-xl-inline-block ms-1 fw-medium"><?= $this->session->userdata('nama') ?></span>
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="<?= base_url('auth/logout') ?>"><i class="mdi mdi-logout font-size-16 align-middle me-1"></i> Keluar</a>
                </div>
            </div>
            
        </div>
    </div>
</header>