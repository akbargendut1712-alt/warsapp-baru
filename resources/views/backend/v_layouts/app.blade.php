<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('image/warso.jpeg') }}">
    <title>tokoonline</title>
    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/extra-libs/multicheck/multicheck.css') }}">
    <link href="{{ asset('backend/libs/datatables.net-bs4/css/dataTables.bootstrap4.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/dist/css/style.min.css') }}" rel="stylesheet">
    <style>
        body {
            background: #e7dfd3;
            font-family: 'Nunito', 'Poppins', sans-serif !important;
        }

        .topbar {
            background: linear-gradient(135deg, #7c58b2 0%, #c49ce7 100%) !important;
            box-shadow: 0 18px 50px rgba(124, 88, 178, 0.16) !important;
        }

        .topbar .navbar-nav .nav-item .nav-link,
        .topbar .navbar-header .navbar-brand,
        .topbar .navbar-header .navbar-brand .logo-text img {
            color: #fff !important;
        }

        .page-wrapper {
            background: #f0e8df !important;
        }

        .left-sidebar {
            background: #f8f1e8 !important;
            border-right: 1px solid rgba(91, 91, 91, 0.12) !important;
        }

        .sidebar-nav {
            padding-top: 16px !important;
        }

        .left-sidebar .sidebar-nav .sidebar-item {
            margin-bottom: 0 !important;
        }

        .left-sidebar .sidebar-nav .sidebar-item > .sidebar-link {
            color: #2f2f2f !important;
            font-weight: 700 !important;
            border-radius: 20px !important;
            padding: 14px 20px !important;
            margin: 6px 12px !important;
            border-left: 4px solid transparent !important;
            background: transparent !important;
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            transition: background 0.25s ease, border-color 0.25s ease, color 0.25s ease, transform 0.2s ease;
            box-shadow: none !important;
        }

        .left-sidebar .sidebar-nav .sidebar-item > .sidebar-link:hover,
        .left-sidebar .sidebar-nav .sidebar-item > .sidebar-link.active,
        .left-sidebar .sidebar-nav .sidebar-item > .sidebar-link:focus {
            background: rgba(124, 88, 178, 0.12) !important;
            color: #2f2f2f !important;
            border-left-color: #7c58b2 !important;
            transform: translateX(2px);
            box-shadow: none !important;
        }

        .left-sidebar .sidebar-nav .sidebar-item > .sidebar-link.active {
            background: rgba(124, 88, 178, 0.16) !important;
        }

        .left-sidebar .sidebar-nav .sidebar-item > .sidebar-link .mdi,
        .left-sidebar .sidebar-nav .sidebar-item > .sidebar-link .fa,
        .left-sidebar .sidebar-nav .sidebar-item > .sidebar-link .ti {
            color: #2f2f2f !important;
        }

        .left-sidebar .sidebar-nav .sidebar-item > .sidebar-link.has-arrow::after {
            color: #2f2f2f !important;
        }

        .card,
        .card .card-body,
        .card-body,
        .widget {
            background: linear-gradient(135deg, #f7effe 0%, #f3e6ff 100%) !important;
            border-radius: 18px !important;
            border: none !important;
            box-shadow: 0 18px 40px rgba(120, 81, 170, 0.08) !important;
            color: #ffffff !important;
        }

        .card .card-title,
        .page-title,
        .breadcrumb,
        .page-breadcrumb,
        .breadcrumb-item a,
        .text-muted,
        .sidebar-item .hide-menu {
            color: #ffffff !important;
        }

        .card .card-body,
        .widget {
            color: #ffffff !important;
        }

        .card .mdi,
        .card .ti,
        .card .fa,
        .widget .mdi,
        .widget .ti,
        .widget .fa {
            color: #ffffff !important;
        }

        .breadcrumb,
        .page-breadcrumb {
            background: rgba(255, 255, 255, 0.85) !important;
            border-radius: 18px !important;
        }

        .user-dd {
            border-radius: 20px !important;
            box-shadow: 0 12px 30px rgba(110, 64, 164, 0.12) !important;
        }

        .btn,
        .btn-primary,
        .btn-light,
        .btn-secondary {
            border-radius: 16px !important;
            box-shadow: 0 10px 22px rgba(127, 91, 179, 0.12) !important;
        }

        .btn-primary {
            background-color: #9463d9 !important;
            border-color: #8b5fd6 !important;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #7e4bc7 !important;
            border-color: #7e4bc7 !important;
        }

        .form-control,
        .form-select,
        .custom-select {
            border-radius: 14px !important;
            border: 1px solid rgba(145, 108, 187, 0.28) !important;
        }

        .left-sidebar .sidebar-nav .sidebar-item {
            margin-bottom: 8px !important;
        }

        #main-wrapper .left-sidebar[data-sidebarbg="skin5"],
        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] ul {
            background: #f8f1e8 !important;
            box-shadow: none !important;
        }

        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] {
            border-right: 1px solid rgba(91, 91, 91, 0.12) !important;
        }

        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] .scroll-sidebar,
        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] .sidebar-nav ul {
            background: transparent !important;
        }

        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] .sidebar-nav ul .sidebar-item .sidebar-link {
            color: #2f2f2f !important;
            font-weight: 700 !important;
            border-radius: 20px !important;
            padding: 14px 20px !important;
            margin: 6px 12px !important;
            border-left: 4px solid transparent !important;
            background: rgba(255, 255, 255, 0.92) !important;
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            transition: background 0.25s ease, border-color 0.25s ease, color 0.25s ease, transform 0.2s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06) !important;
            opacity: 1 !important;
        }

        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] .sidebar-nav ul .sidebar-item .sidebar-link:hover,
        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] .sidebar-nav ul .sidebar-item .sidebar-link.active,
        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] .sidebar-nav ul .sidebar-item .sidebar-link:focus {
            background: rgba(124, 88, 178, 0.12) !important;
            color: #2f2f2f !important;
            border-left-color: #7c58b2 !important;
            transform: translateX(2px);
            box-shadow: none !important;
        }

        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] .sidebar-nav ul .sidebar-item .sidebar-link.active {
            background: rgba(124, 88, 178, 0.16) !important;
        }

        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] .sidebar-nav ul .sidebar-item .sidebar-link i,
        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] .sidebar-nav ul .sidebar-item .sidebar-link .mdi,
        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] .sidebar-nav ul .sidebar-item .sidebar-link .fa,
        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] .sidebar-nav ul .sidebar-item .sidebar-link .ti {
            color: #2f2f2f !important;
        }

        #main-wrapper .left-sidebar[data-sidebarbg="skin5"] .sidebar-nav .has-arrow::after {
            border-color: #2f2f2f !important;
        }

        .navbar-brand .logo-icon img,
        .navbar-brand .logo-text img {
            filter: drop-shadow(0 18px 30px rgba(126, 76, 190, 0.18));
        }
    </style>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin5">
                    <!-- This is for the sidebar toggle which is visible on mobile only -->
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i class="ti-menu ti-close"></i></a>
                    <!-- ============================================================== -->
                    <!-- Logo -->
                    <!-- ============================================================== -->
                    <a class="navbar-brand" href="index.html">
                        <!-- Logo icon -->
                        <b class="logo-icon p-l-10">
                            <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                            <!-- Dark Logo icon -->
                            <img src="{{ asset('image/icon_univ_bsi.png') }}" alt="homepage" class="light-logo" />

                        </b>
                        <!--End Logo icon -->
                        <!-- Logo text -->
                        <span class="logo-text">
                            <!-- dark Logo text -->
                            <img src="{{ asset('image/logo_text.png') }}" alt="homepage" class="light-logo" />

                        </span>
                        <!-- Logo icon -->
                        <!-- <b class="logo-icon"> -->
                        <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                        <!-- Dark Logo icon -->
                        <!-- <img src="assets/images/logo-text.png" alt="homepage" class="light-logo" /> -->

                        <!-- </b> -->
                        <!--End Logo icon -->
                    </a>
                    <!-- ============================================================== -->
                    <!-- End Logo -->
                    <!-- ============================================================== -->
                    <!-- ============================================================== -->
                    <!-- Toggle which is visible on mobile only -->
                    <!-- ============================================================== -->
                    <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><i class="ti-more"></i></a>
                </div>
                <!-- ============================================================== -->
                <!-- End Logo -->
                <!-- ============================================================== -->
                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
                    <!-- ============================================================== -->
                    <!-- toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav float-left mr-auto">
                        <li class="nav-item d-none d-md-block"><a class="nav-link sidebartoggler waves-effect waves-light" href="javascript:void(0)" data-sidebartype="mini-sidebar"><i class="mdi mdi-menu font-24"></i></a></li>
                        <!-- ============================================================== -->
                        <!-- create new -->
                        <!-- ============================================================== -->

                        <!-- ============================================================== -->
                        <!-- Search -->
                        <!-- ============================================================== -->

                    </ul>
                    <!-- ============================================================== -->
                    <!-- Right side toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav float-right">
                        <!-- ============================================================== -->
                        <!-- Comment -->
                        <!-- ============================================================== -->

                        <!-- ============================================================== -->
                        <!-- End Comment -->
                        <!-- ============================================================== -->
                        <!-- ============================================================== -->
                        <!-- Messages -->
                        <!-- ============================================================== -->

                        <!-- ============================================================== -->
                        <!-- End Messages -->
                        <!-- ============================================================== -->

                        <!-- ============================================================== -->
                        <!-- User profile and search -->
                        <!-- ============================================================== -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href="javascript:void(0)" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                @if (Auth::user()->foto)
                                <img src="{{ asset('storage/img-user/' . Auth::user()->foto) }}" alt="user" class="rounded-circle" width="31">
                                @else
                                <img src="{{ asset('storage/img-user/img-default.jpg') }}" alt="user" class="rounded-circle" width="31">
                                @endif
                            </a>
                            <div class="dropdown-menu dropdown-menu-right user-dd animated">
                                <a class="dropdown-item" href="{{ route('backend.user.edit', Auth::user()->id) }}"><i class="ti-user m-r-5 m-l-5"></i> Profil Saya</a>
                                <a class="dropdown-item" href="javascript:void(0)" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();"><i class="fa fa-power-off m-r-5 m-l-5"></i> Keluar</a>
                                <div class="dropdown-divider"></div>

                            </div>
                        </li>

                        <!-- ============================================================== -->
                        <!-- User profile and search -->
                        <!-- ============================================================== -->
                    </ul>
                </div>
            </nav>
        </header>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <aside class="left-sidebar" data-sidebarbg="skin5">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav" class="p-t-30">
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('backend.beranda') }} " aria-expanded="false"><i class="mdi mdi-view-dashboard"></i><span class="hide-menu">Beranda</span></a>
                        </li>
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('backend.customer.index') }}" aria-expanded="false"><i class="mdi mdi-account-multiple"></i><span class="hide-menu">Customer</span></a>
                        </li>
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('backend.user.index') }}" aria-expanded="false"><i class="mdi mdi-account"></i><span class="hide-menu">User</span></a>
                        </li>

                        <li class="sidebar-item"> <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-basket"></i><span class="hide-menu">Produk </span></a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                <li class="sidebar-item"><a href="{{ route('backend.kategori.index') }}" class="sidebar-link"><i class="mdi mdi-chevron-right"></i><span class="hide-menu"> Kategori </span></a>
                                </li>
                                <li class="sidebar-item"><a href="{{ route('backend.produk.index') }}" class="sidebar-link"><i class="mdi mdi-chevron-right"></i><span class="hide-menu"> Produk </span></a>
                                </li>
                            </ul>
                        </li>
                        <li class="sidebar-item"> <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-receipt"></i><span class="hide-menu">Laporan </span></a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                <li class="sidebar-item"><a href="{{ route('backend.laporan.formuser') }}" class="sidebar-link"><i class="mdi mdi-chevron-right"></i><span class="hide-menu"> User </span></a></li>
                                <li class="sidebar-item"><a href="{{ route('backend.laporan.formproduk') }}" class="sidebar-link"><i class="mdi mdi-chevron-right"></i><span class="hide-menu"> Produk </span></a></li>

                            </ul>
                        </li>


                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->

                <!-- @yieldAwal -->
                @yield('content')
                <!-- @yieldAkhir-->

                <!-- ============================================================== -->
                <!-- End PAge Content -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Right sidebar -->
                <!-- ============================================================== -->
                <!-- .right-sidebar -->
                <!-- ============================================================== -->
                <!-- End Right sidebar -->
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <footer class="footer text-center">
                Web Programming. Studi Kasus Toko Online <a href="https://bsi.ac.id/">Kuliah..? BSI Aja !!!</a>
            </footer>

            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="{{ asset('backend/libs/jquery/dist/jquery.min.js') }}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{ asset('backend/libs/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('backend/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{ asset('backend/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('backend/extra-libs/sparkline/sparkline.js') }}"></script>
    <!--Wave Effects -->
    <script src="{{ asset('backend/dist/js/waves.js') }}"></script>
    <!--Menu sidebar -->
    <script src="{{ asset('backend/dist/js/sidebarmenu.js') }}"></script>
    <!--Custom JavaScript -->
    <script src="{{ asset('backend/dist/js/custom.min.js') }}"></script>
    <!-- this page js -->
    <script src="{{ asset('backend/extra-libs/multicheck/datatable-checkbox-init.js') }}"></script>
    <script src="{{ asset('backend/extra-libs/multicheck/jquery.multicheck.js') }}"></script>
    <script src="{{ asset('backend/extra-libs/DataTables/datatables.min.js') }}"></script>
    <script>
        /****************************************
         *       Basic Table                   *
         ****************************************/
        $('#zero_config').DataTable();
    </script>

    <!-- tambahan -->
    <!-- keluarApp -->
    <form id="keluar-app" action="{{ route('backend.logout') }}" method="POST" class="d-none">
        @csrf
    </form>
    <!-- keluarAppEnd -->
    <!-- sweetalert -->
    <script src="{{ asset('sweetalert/sweetalert2.all.min.js') }}"></script>
    <!-- sweetalert End -->
    <!-- konfirmasi success-->
    @if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}"
        });
    </script>
    @endif
    <!-- konfirmasi success End-->
    <script type="text/javascript">
        //Konfirmasi delete
        $('.show_confirm').click(function(event) {
            var form = $(this).closest("form");
            var konfdelete = $(this).data("konf-delete");
            event.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Hapus Data?',
                html: "Data yang dihapus <strong>" + konfdelete + "</strong> tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, dihapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success')
                        .then(() => {
                            form.submit();
                        });
                }
            });
        });
    </script>

    <script>
        // previewFoto
        function previewFoto() {
            const foto = document.querySelector('input[name="foto"]');
            const fotoPreview = document.querySelector('.foto-preview');
            fotoPreview.style.display = 'block';
            const fotoReader = new FileReader();
            fotoReader.readAsDataURL(foto.files[0]);
            fotoReader.onload = function(fotoEvent) {
                fotoPreview.src = fotoEvent.target.result;
                fotoPreview.style.width = '100%';
            }
        }
    </script>
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <!-- <script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script> -->
    <script>
        ClassicEditor
            .create(document.querySelector('#ckeditor'))
            .catch(error => {
                console.error(error);
            });
    </script>


</body>

</html>