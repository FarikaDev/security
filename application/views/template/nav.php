<div class="topnav d-print-none">
    <div class="container-fluid">
        <nav class="navbar navbar-light navbar-expand-lg topnav-menu">

            <div class="collapse navbar-collapse" id="topnav-menu-content">
                <ul class="navbar-nav">
<?php
    if($this->session->userdata('jabatan') == "SECURITY"){
        if($this->session->userdata('lokasi') == "KANTOR"){
            echo 
            '
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('beranda') .'" id="topnav-dashboard" role="button">
                            <i data-feather="home"></i><span data-key="beranda">Beranda</span>
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('guest') .'" id="topnav-dashboard" role="button">
                        <i data-feather="user"></i><span data-key="jadwal">Guest</span>
                    </a>
                </li>
            ';
        }else{
            echo 
            '
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('beranda') .'" id="topnav-dashboard" role="button">
                            <i data-feather="home"></i><span data-key="beranda">Beranda</span>
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('jadwal') .'" id="topnav-dashboard" role="button">
                        <i data-feather="clipboard"></i><span data-key="jadwal">Jadwal</span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0)" id="topnav-pages" role="button">
                        <i data-feather="grid"></i><span data-key="t-apps">Memo</span> <div class="arrow-down"></div>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="topnav-pages">
                        <a href="'. base_url('memo') .'" class="dropdown-item" data-key="t-calendar">Memo Barang</a>
                        <a href="'. base_url('memo/mobil') .'" class="dropdown-item" data-key="t-calendar">Memo Mobil</a>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0)" id="topnav-pages" role="button">
                        <i data-feather="clipboard"></i><span data-key="t-apps">Laporan</span> <div class="arrow-down"></div>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="topnav-pages">
                        <a href="' . base_url('laporan') . '" class="dropdown-item" data-key="t-calendar">Barang Kembali</a>
                        <a href="' . base_url('laporan/keluar') . '" class="dropdown-item" data-key="t-calendar">Barang Keluar</a>
                        <a href="' . base_url('laporan/memo') . '" class="dropdown-item" data-key="t-calendar">Barang Memo</a>
                        <a href="' . base_url('laporan/all_memo') . '" class="dropdown-item" data-key="t-calendar">Memo</a>
                        <a href="' . base_url('SKB/laporan') . '" class="dropdown-item" data-key="t-calendar">Lap Status Upload SKB</a>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0)" id="topnav-pages" role="button">
                        <i data-feather="arrow-down-circle"></i><span data-key="t-apps">Barang Kembali</span> <div class="arrow-down"></div>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="topnav-pages">
                        <a href="'. base_url('pb') .'" class="dropdown-item" data-key="t-calendar">Jadwal</a>
                        <a href="'. base_url('pb/memo') .'" class="dropdown-item" data-key="t-calendar">Memo</a>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('SKB') .'" id="topnav-dashboard" role="button">
                        <i data-feather="mail"></i><span data-key="jadwal">SKB</span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('guest') .'" id="topnav-dashboard" role="button">
                        <i data-feather="user"></i><span data-key="jadwal">Guest</span>
                    </a>
                </li>
            ';
        }
        
        // if($this->session->userdata('lokasi') == "KANTOR"){
        // echo 
        //     '<li class="nav-item dropdown">
        //         <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0)" id="topnav-pages" role="button">
        //             <i data-feather="clipboard"></i><span data-key="t-apps">Laporan</span> <div class="arrow-down"></div>
        //         </a>
        //         <div class="dropdown-menu" aria-labelledby="topnav-pages">
        //             <a href="' . base_url('laporan') . '" class="dropdown-item" data-key="t-calendar">Barang Kembali</a>
        //             <a href="' . base_url('laporan/keluar') . '" class="dropdown-item" data-key="t-calendar">Barang Keluar</a>
        //             <a href="' . base_url('laporan/memo') . '" class="dropdown-item" data-key="t-calendar">Barang Memo</a>
        //             <a href="' . base_url('laporan/all_memo') . '" class="dropdown-item" data-key="t-calendar">Memo</a>
        //         </div>
        //     </li>';
        // }
    }else if($this->session->userdata('jabatan') == "ADMIN" || $this->session->userdata('jabatan') == "SUPERADMIN"){
        echo 
        '
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('beranda') .'" id="topnav-dashboard" role="button">
                        <i data-feather="home"></i><span data-key="beranda">Beranda</span>
                </a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('jadwal') .'" id="topnav-dashboard" role="button">
                    <i data-feather="clipboard"></i><span data-key="jadwal">Jadwal</span>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0)" id="topnav-pages" role="button">
                    <i data-feather="grid"></i><span data-key="t-apps">Memo</span> <div class="arrow-down"></div>
                </a>
                <div class="dropdown-menu" aria-labelledby="topnav-pages">
                    <a href="'. base_url('memo') .'" class="dropdown-item" data-key="t-calendar">Memo Barang</a>
                     <a href="'. base_url('memo/mobil') .'" class="dropdown-item" data-key="t-calendar">Memo Mobil</a>
                     <a href="'. base_url('spb') .'" class="dropdown-item" data-key="t-calendar">SPB</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0)" id="topnav-pages" role="button">
                    <i data-feather="arrow-down-circle"></i><span data-key="t-apps">Barang Kembali</span> <div class="arrow-down"></div>
                </a>
                <div class="dropdown-menu" aria-labelledby="topnav-pages">
                    <a href="'. base_url('pb') .'" class="dropdown-item" data-key="t-calendar">Jadwal</a>
                    <a href="'. base_url('pb/memo') .'" class="dropdown-item" data-key="t-calendar">Memo</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0)" id="topnav-pages" role="button">
                    <i data-feather="clipboard"></i><span data-key="t-apps">Laporan</span> <div class="arrow-down"></div>
                </a>
                <div class="dropdown-menu" aria-labelledby="topnav-pages">
                    <a href="' . base_url('laporan') . '" class="dropdown-item" data-key="t-calendar">Barang Kembali</a>
                    <a href="' . base_url('laporan/keluar') . '" class="dropdown-item" data-key="t-calendar">Barang Keluar</a>
                    <a href="' . base_url('laporan/memo') . '" class="dropdown-item" data-key="t-calendar">Barang Memo</a>
                    <a href="' . base_url('laporan/all_memo') . '" class="dropdown-item" data-key="t-calendar">Memo</a>
                    <a href="' . base_url('laporan/spb') . '" class="dropdown-item" data-key="t-calendar">SPB</a>
                    <a href="' . base_url('SKB/laporan') . '" class="dropdown-item" data-key="t-calendar">Lap Status Upload SKB</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('penyerahan') .'" id="topnav-dashboard" role="button">
                    <i data-feather="truck"></i><span data-key="jadwal">Penyerahan Mobil</span>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('SerahTerima') .'" id="topnav-dashboard" role="button">
                    <i data-feather="corner-down-left"></i><span data-key="jadwal">Serah-Terima Mobil</span>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('SKB') .'" id="topnav-dashboard" role="button">
                    <i data-feather="mail"></i><span data-key="jadwal">SKB</span>
                </a>
            </li>
        ';
        if($this->session->userdata('nama') == "MELNA" || $this->session->userdata('nama') == "helga" || $this->session->userdata('nama') == "abdi"){
            echo
            '
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('CheckUnit') .'" id="topnav-dashboard" role="button">
                        <i data-feather="check-square"></i><span data-key="jadwal">Check List Unit</span>
                    </a>
                </li>
            ';
            echo
            '
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('guest') .'" id="topnav-dashboard" role="button">
                        <i data-feather="user"></i><span data-key="jadwal">Guest</span>
                    </a>
                </li>
            ';
        }
    }
    else{
        echo 
        '
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('beranda') .'" id="topnav-dashboard" role="button">
                        <i data-feather="home"></i><span data-key="beranda">Beranda</span>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('penyerahan') .'" id="topnav-dashboard" role="button">
                    <i data-feather="truck"></i><span data-key="jadwal">Penyerahan Mobil</span>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('SerahTerima') .'" id="topnav-dashboard" role="button">
                    <i data-feather="corner-down-left"></i><span data-key="jadwal">Serah-Terima Mobil</span>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="javascript:void(0)" id="topnav-pages" role="button">
                    <i data-feather="clipboard"></i><span data-key="t-apps">Laporan</span> <div class="arrow-down"></div>
                </a>
                <div class="dropdown-menu" aria-labelledby="topnav-pages">
                    <a href="' . base_url('laporan') . '" class="dropdown-item" data-key="t-calendar">Barang Kembali</a>
                    <a href="' . base_url('laporan/keluar') . '" class="dropdown-item" data-key="t-calendar">Barang Keluar</a>
                    <a href="' . base_url('laporan/memo') . '" class="dropdown-item" data-key="t-calendar">Barang Memo</a>
                    <a href="' . base_url('SKB/laporan') . '" class="dropdown-item" data-key="t-calendar">Lap Status Upload SKB</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle arrow-none" href="'. base_url('SKB') .'" id="topnav-dashboard" role="button">
                    <i data-feather="mail"></i><span data-key="jadwal">SKB</span>
                </a>
            </li>
            '
            ;
    }
?>
                </ul>
            </div>
        </nav>
    </div>
</div>

<div class="main-content">

<div class="page-content ">
    <div class="container-fluid ">
        <div class="row d-print-none">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-16 text-muted"><?= $page; ?></h4>
                    <div class="flex-shrink-0">
                        <h4 class="mb-sm-0 font-size-16">
                            <?php 
                                $back = "";
                                $move = "";
                                $location = $this->uri->segment(1);
                                if($location !== "beranda"){
                                    $back = 
                                    '<a title="Kembali" class="text-muted me-2" href="javascript:void(0)" onclick="history.go(-1)">
                                        <i class="bx bx-left-arrow-circle fs-4 mt-1"></i> 
                                    </a>
                                    <a title="Maju" class="text-muted" href="javascript:void(0)" onclick="history.go(1)">
                                        <i class="bx bx-right-arrow-circle fs-4 mt-1"></i> 
                                    </a>
                                    ';
                                }
                                echo $back;
                            ?>
                        </h4>
                    </div>
                </div>
            </div>
        </div>