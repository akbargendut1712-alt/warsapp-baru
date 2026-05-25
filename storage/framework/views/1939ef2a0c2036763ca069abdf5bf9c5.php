<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo e(asset('image/warso.jpeg')); ?>">
    <title>Warso Farm | Restoran Bakar Nusantara</title>

    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Hind:400,700" rel="stylesheet">

    <!-- Bootstrap -->
    <link type="text/css" rel="stylesheet" href="<?php echo e(asset('frontend/css/bootstrap.min.css')); ?>">

    <!-- Slick -->
    <link type="text/css" rel="stylesheet" href="<?php echo e(asset('frontend/css/slick.css')); ?>">
    <link type="text/css" rel="stylesheet" href="<?php echo e(asset('frontend/css/slick-theme.css')); ?>">

    <!-- nouislider -->
    <link type="text/css" rel="stylesheet" href="<?php echo e(asset('frontend/css/nouislider.min.css')); ?>">

    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/font-awesome.min.css')); ?>">

    <!-- Leaflet map CSS (used for branch hero map) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-sA+e2mGkM7kq5uZsQmN8t+3fQb3mZ2w5xX1Zp2G7J1k=" crossorigin=""/>

    <!-- Custom stlylesheet (cache-busted by filemtime) -->
    <link type="text/css" rel="stylesheet" href="<?php echo e(asset('frontend/css/style.css')); ?>?v=<?php echo e(filemtime(public_path('frontend/css/style.css'))); ?>">
    <style>
        #header {
            padding-top: 42px !important;
            padding-bottom: 20px !important;
        }

        .header-logo {
            margin-right: 20px !important;
        }

        .header-logo .logo img {
            max-height: 96px !important;
            width: auto !important;
        }

        .header-btns>li {
            padding: 18px 0 !important;
        }

        .header-btns .header-btns-icon {
            width: 72px !important;
            height: 72px !important;
            line-height: 72px !important;
            border-radius: 18px !important;
        }

        .header-btns .header-btns-icon i {
            font-size: 30px !important;
        }

        .header-btns .header-btns-icon .user-avatar {
            border-radius: 20px !important;
        }
    </style>

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
		  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
		  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
		<![endif]-->
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="<?php echo e(config('midtrans.client_key')); ?>">
    </script>

    

</head>

<body>
    <!-- HEADER -->
    <header>
        <!-- top Header -->
        <div id="top-header">
            <div class="container">
                <div class="pull-left">
                    <span>Selamat datang di Warso Farm — Pesan menu bakar dan minuman segar sekarang!</span>
                </div>
            </div>
        </div>
        <!-- /top Header -->

        <!-- promo banner -->
        <div id="promo-banner">
            <div class="container promo-content">
                <div class="promo-copy">
                    <span>Promo Baru</span>
                    <h2>Warso Farm Spesial: Paket Bakar + Minuman Segar</h2>
                    <p>Dapatkan hidangan bakar pilihan dengan minuman segar dan harga spesial. Ayo pesan sekarang, sebelum kehabisan!</p>
                </div>
                <a href="<?php echo e(route('produk.all')); ?>" class="promo-btn">Pesan Sekarang</a>
            </div>
        </div>
        <!-- /promo banner -->

        <!-- header -->
        <div id="header">
            <div class="container">
                <div class="pull-left">
                    <!-- Logo -->
                    <div class="header-logo">
                        <a class="logo" href="<?php echo e(route('beranda')); ?>">
                            <img src="<?php echo e(asset('image/warso.jpeg')); ?>" alt="WarsoFarm Logo">
                        </a>
                    </div>
                    <!-- /Logo -->
                </div>
                <div class="pull-right">
                    <ul class="header-btns">
                        <!-- Cart -->
                        <?php
                            $cartCount = 0;
                            if (Auth::check()) {
                                $customer = \App\Models\Customer::where('user_id', Auth::id())->first();
                                if ($customer) {
                                    $pendingOrder = \App\Models\Order::where('customer_id', $customer->id)
                                        ->where('status', 'pending')
                                        ->first();
                                    if ($pendingOrder) {
                                        $cartCount = $pendingOrder->orderItems()->sum('quantity');
                                    }
                                }
                            }
                        ?>
                        <li class="header-cart">
                            <a href="<?php echo e(route('order.cart')); ?>">
                                <div class="header-btns-icon">
                                    <i class="fa fa-shopping-cart"></i>
                                    <span class="qty"><?php echo e($cartCount); ?></span>
                                </div>
                                <strong class="text-uppercase">Keranjang</strong>

                            </a>
                        </li>
                        <!-- /Cart -->

                        <!-- Account -->
                        <?php if(Auth::check()): ?>
                        <?php
                            $profileImage = asset('storage/img-user/img-default.jpg');
                            if (Auth::user()->foto) {
                                if (filter_var(Auth::user()->foto, FILTER_VALIDATE_URL)) {
                                    // Foto disimpan sebagai URL eksternal
                                    $profileImage = Auth::user()->foto;
                                } else {
                                    // Cek lokasi file lokal: coba folder img-user dulu, lalu img-customer
                                    $userPath = public_path('storage/img-user/' . Auth::user()->foto);
                                    $customerPath = public_path('storage/img-customer/' . Auth::user()->foto);
                                    if (file_exists($userPath)) {
                                        $profileImage = asset('storage/img-user/' . Auth::user()->foto);
                                    } elseif (file_exists($customerPath)) {
                                        $profileImage = asset('storage/img-customer/' . Auth::user()->foto);
                                    } else {
                                        // Jika file tidak ditemukan di kedua lokasi, biarkan tetap default
                                        $profileImage = asset('storage/img-user/img-default.jpg');
                                    }
                                }
                            }
                        ?>
                        <li class="header-account dropdown default-dropdown" style="position: relative;">
                            <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                <div class="header-btns-icon">
                                    <img src="<?php echo e($profileImage); ?>" alt="<?php echo e(Auth::user()->nama); ?>" class="user-avatar">
                                </div>
                                <strong class="text-uppercase"><?php echo e(Auth::user()->nama); ?><i class="fa fa-caret-down"></i></strong>
                            </a>
                            <ul class="custom-menu">
                                <li><a href="<?php echo e(route('customer.akun', ['id' => Auth::user()->id])); ?>"><i class="fa fa-user-o"></i> Akun Saya</a></li>
                                <li><a href="<?php echo e(route('order.history')); ?>"><i class="fa fa-check"></i> History</a></li>
                                <li>
                                    <a href="javascript:void(0)" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();"><i class="fa fa-power-off"></i> Keluar</a>
                                    <!-- form keluar app -->
                                    <form id="keluar-app" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                        <?php echo csrf_field(); ?>
                                    </form>
                                    <!-- form keluar app end -->
                                </li>
                            </ul>
                        </li>
                        <?php else: ?>
                        <li class="header-account dropdown default-dropdown">
                            <a href="<?php echo e(route('auth.redirect')); ?>" class="main-btn">Login</a>
                        </li>
                        <?php endif; ?>
                        <!-- /Account -->


                        <!-- Mobile nav toggle-->
                        <li class="nav-toggle">
                            <button class="nav-toggle-btn main-btn icon-btn"><i class="fa fa-bars"></i></button>
                        </li>
                        <!-- / Mobile nav toggle -->
                    </ul>
                </div>
            </div>
            <!-- header -->
        </div>
        <!-- container -->
    </header>
    <!-- /HEADER -->

    <!-- NAVIGATION -->
    <div id="navigation">
        <!-- container -->
        <div class="container">
            <div id="responsive-nav">
                <?php
                $kategori = DB::table('kategori')
                    ->orderBy('nama_kategori', 'asc')
                    ->get();
                ?>
                <?php if(request()->segment(1) == '' || request()->segment(1) == 'beranda'): ?>
                <!-- category nav -->
                <div class="category-nav">
                    <input type="checkbox" id="category-toggle" class="category-toggle-checkbox" hidden>
                    <label for="category-toggle" class="category-header">Kategori <i class="fa fa-list"></i></label>
                    <ul class="category-list">
                        <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a href="<?php echo e(route('produk.kategori', $row->id)); ?>"><?php echo e($row->nama_kategori); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <?php else: ?>
                <div class="category-nav show-on-click">
                    <input type="checkbox" id="category-toggle" class="category-toggle-checkbox" hidden>
                    <label for="category-toggle" class="category-header">Kategori <i class="fa fa-list"></i></label>
                    <ul class="category-list">
                        <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a href="<?php echo e(route('produk.kategori', $row->id)); ?>"><?php echo e($row->nama_kategori); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <!-- /category nav -->
                <?php endif; ?>

                <!-- menu nav -->
                <div class="menu-nav">
                    <span class="menu-header">Menu <i class="fa fa-bars"></i></span>
                    <ul class="menu-list">
                        <li><a href="<?php echo e(route('beranda')); ?>"><i class="fa fa-home"></i>Beranda</a></li>
                        <li><a href="<?php echo e(route('produk.all')); ?>"><i class="fa fa-cutlery"></i>Menu</a></li>
                        <li><a href="<?php echo e(route('paketan')); ?>"><i class="fa fa-th-large"></i>Paketan</a></li>
                        <li><a href="<?php echo e(route('lokasi')); ?>"><i class="fa fa-map-marker"></i>Lokasi</a></li>
                        <li><a href="<?php echo e(route('hubungi')); ?>"><i class="fa fa-phone"></i>Hubungi Kami</a></li>
                    </ul>
                </div>
                <!-- menu nav -->

            </div>
        </div>
        <!-- /container -->
    </div>
    <!-- /NAVIGATION -->
    <?php if(request()->segment(1) == 'lokasi'): ?>
    <!-- WARSO branch hero: modern restaurant hero section (shown only on lokasi page) -->
    <section id="warso-branch-hero" class="branch-hero">
        <div class="container">
            <div class="branch-hero-inner">
                <div class="branch-hero-content">
                    <h1 class="branch-title">WARSO FARM BOGOR</h1>
                    <p class="branch-desc">Nikmati hidangan bakar autentik, sambal khas nusantara, dan suasana nyaman untuk keluarga serta teman.</p>
                    <div class="branch-meta">
                        <div class="branch-item"><strong>Alamat:</strong> Jl. K.H. Halimi, Cipelang, Kec. Cijeruk, Kabupaten Bogor, Jawa Barat 16740</div>
                        <div class="branch-item"><strong>Jam Buka:</strong> 09.00 - 17.00 WIB Setiap Hari</div>
                    </div>
                    <div class="branch-actions">
                        <a href="<?php echo e(route('produk.all')); ?>" class="branch-btn">Lihat Menu</a>
                        <a href="<?php echo e(route('hubungi')); ?>" class="branch-btn-outline">Hubungi Kami</a>
                    </div>
                </div>
                <div class="branch-hero-image" aria-hidden="true" style="min-height:240px;overflow:hidden;border-radius:12px;box-shadow:0 12px 36px rgba(80,50,30,0.04);background-image:url('<?php echo e(asset('image/warso bagian depan.jpeg')); ?>');background-size:cover;background-position:center;background-repeat:no-repeat;">
                    <span class="sr-only">Foto lokasi Warso Farm Bogor</span>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if(request()->segment(1) == '' || request()->segment(1) == 'beranda'): ?>
    <div id="home" class="home-hero">
        <div class="container">
            <div class="hero-banner">
                    <div class="hero-banner-copy">
                        <span class="hero-tag">Warso Farm Favorites</span>
                        <h1>Paket Bakar Keluarga & Sajian Makanan</h1>
                        <p>Nikmati hidangan bakar otentik dengan sambal khas nusantara dan sajian makanan lezat untuk seluruh keluarga.</p>
                        <a href="<?php echo e(route('produk.all')); ?>" class="primary-btn">Pesan Sekarang</a>
                    </div>
                <div class="hero-banner-items">
                    <div class="hero-banner-item">Paket Nasi Bakar</div>
                    <div class="hero-banner-item">Menu Makanan</div>
                    <div class="hero-banner-item">Promo Harian</div>
                </div>
            </div>
            <div id="home-slick" class="home-slider">
                <div class="hero-slide">
                    <div class="hero-slide-image">
                        <img src="<?php echo e(asset('frontend/banner/Gurame Bakar(banner04).png')); ?>" alt="Gurame Bakar Spesial">
                    </div>
                    <div class="hero-slide-content">
                        <span class="hero-tag">Restoran Khas Bakar</span>
                        <h1>Santapan Bakar & Sambal Pilihan</h1>
                        <p>Rasakan suasana restoran kami dengan hidangan hangat dari dapur, tepat untuk makan bersama keluarga dan teman.</p>
                        <a href="<?php echo e(route('produk.all')); ?>" class="primary-btn">Lihat Menu</a>
                    </div>
                </div>
                <div class="hero-slide">
                    <div class="hero-slide-image">
                        <img src="<?php echo e(asset('frontend/banner/Ayam Bakar(banner01).jpg')); ?>" alt="Ayam Bakar">
                    </div>
                    <div class="hero-slide-content">
                        <span class="hero-tag">Menu Spesial Harian</span>
                        <h1>Ayam Bakar Pedas Mantap</h1>
                        <p>Menu ayam bakar terbaik dengan bumbu pekat, sempurna untuk penggemar pedas.</p>
                        <a href="<?php echo e(route('produk.all')); ?>" class="primary-btn">Lihat Menu</a>
                    </div>
                </div>
                <!-- removed: Ayam Bumbu Pecak slide (used only on lokasi page) -->
            </div>
            <div class="promo-section">
                <h2 class="promo-title">Promo Menarik</h2>
                <div class="promo-cards">
                    <div class="promo-card">
                        <div class="promo-image">
                            <img src="<?php echo e(asset('frontend/banner/Gurame Bakar(banner04).png')); ?>" alt="Promo 1">
                        </div>
                        <div class="promo-content">
                            <h3>Paket Gurame Bakar Spesial</h3>
                            <p>Rasakan cita rasa ikan gurame bakar dengan sambal khas nusantara.</p>
                        </div>
                    </div>
                    <div class="promo-card">
                        <div class="promo-image">
                            <img src="<?php echo e(asset('frontend/banner/Ayam Bakar(banner01).jpg')); ?>" alt="Promo 2">
                        </div>
                        <div class="promo-content">
                            <h3>Ayam Bakar Pedas Mantap</h3>
                            <p>Menu ayam bakar terbaik dengan bumbu pekat, sempurna untuk makan siang dan malam.</p>
                        </div>
                    </div>
                    <!-- removed promo card with banner02 (ke-2 image used only on lokasi page) -->
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- section -->
    <div class="section <?php echo e((request()->segment(1) == '' || request()->segment(1) == 'beranda') ? 'section-home' : ''); ?>">
        <!-- container -->
        <div class="container">
            <!-- row -->
            <div class="row">
                <!-- MAIN -->
                <div id="main" class="col-md-9">
                    <!-- store top filter -->
                    <!-- /store top filter -->

                    <!-- @yieldAwal -->
                    <?php echo $__env->yieldContent('content'); ?>
                    <!-- @yieldAkhir-->

                    <!-- store bottom filter -->

                    <!-- /store bottom filter -->
                </div>
                <!-- /MAIN -->

                <!-- ASIDE -->
                <div id="aside" class="col-md-3">
                    <!-- aside widget -->
                    <div class="aside">
                        <h3 class="aside-title">Restoran Warso</h3>
                        <?php
                            $recommended = \Illuminate\Support\Facades\DB::table('produk')
                                ->join('kategori', 'produk.kategori_id', '=', 'kategori.id')
                                ->select('produk.*', 'kategori.nama_kategori')
                                                        ->where('kategori.nama_kategori', 'not like', '%minum%')
                                                        ->where('kategori.nama_kategori', 'not like', '%drink%')
                                                        ->where('kategori.nama_kategori', 'not like', '%jus%')
                                ->where('produk.status', 1)
                                ->orderBy('produk.created_at', 'desc')
                                ->limit(2)
                                ->get();
                            $promoImages = $recommended->map(function($prod){
                                return asset('storage/' . ($prod->foto ?: 'frontend/img/thumb-product01.jpg'));
                            })->toArray();
                        ?>

                        <div class="recommend-widget">
                            <div class="recommend-widget-images">
                                <div class="recommend-card card-left">
                                    <img src="<?php echo e(asset('frontend/banner/Gurame Bakar(banner04).png')); ?>" alt="Gurame Bakar">
                                </div>
                                <div class="recommend-card card-right">
                                    <img src="<?php echo e(asset('frontend/banner/Ayam Bakar(banner01).jpg')); ?>" alt="Ayam Bakar">
                                </div>
                            </div>
                            <div class="recommend-widget-content">
                                <span class="recommend-tag">Restoran Warso</span>
                                <h4>Rasakan Sajian Pilihan Warso</h4>
                                <p>Menu restoran Warso dengan hidangan khas dan kualitas terbaik untuk setiap momen makan Anda.</p>
                                <a href="<?php echo e(route('produk.all')); ?>" class="recommend-btn">Lihat Menu</a>
                            </div>
                        </div>
                    </div>
                    <!-- /aside widget -->
                    <!-- aside widget -->
                    <div class="aside">
                        <h3 class="aside-title">Kategori Menu</h3>
                        <div class="category-pill-grid">
                            <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('produk.kategori', $row->id)); ?>" class="category-pill"><?php echo e($row->nama_kategori); ?></a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <!-- /aside widget -->
                </div>
                <!-- /ASIDE -->
            </div>
            <!-- /row -->
        </div>
        <!-- /container -->
    </div>
    <!-- /section -->

    <!-- FOOTER -->
    <footer id="footer" class="section section-grey">
        <!-- container -->
        <div class="container">
            <!-- row -->
            <div class="row">
                <!-- footer widget -->
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <div class="footer">
                        <!-- footer logo -->
                        <div class="footer-logo">
                            <a class="logo" href="<?php echo e(route('beranda')); ?>">
                                <img src="<?php echo e(asset('image/warso.jpeg')); ?>" alt="WarsoFarm Logo">
                            </a>
                        </div>
                        <!-- /footer logo -->

                        <p>Warsofarm Restaurant menyajikan hidangan lezat dengan bahan segar terbaik. Pengalaman kuliner autentik dalam suasana nyaman dan modern</p>

                        <!-- footer social -->
                        <ul class="footer-social">
                            <li><a href="javascript:void(0)"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="javascript:void(0)"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="javascript:void(0)"><i class="fa fa-instagram"></i></a></li>
                            <li><a href="javascript:void(0)"><i class="fa fa-google-plus"></i></a></li>
                            <li><a href="javascript:void(0)"><i class="fa fa-pinterest"></i></a></li>
                        </ul>
                        <!-- /footer social -->
                    </div>
                </div>
                <!-- /footer widget -->

                <!-- footer widget -->
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <div class="footer">
                        <h3 class="footer-header">My Account</h3>
                        <ul class="list-links">
                            <li><?php if(Auth::check()): ?><a href="<?php echo e(route('customer.akun', ['id' => Auth::user()->id])); ?>">My Account</a><?php else: ?><a href="<?php echo e(route('auth.redirect')); ?>">My Account</a><?php endif; ?></li>
                            <li><a href="<?php echo e(route('produk.all')); ?>">My Wishlist</a></li>
                            <li><a href="<?php echo e(route('produk.all')); ?>">Compare</a></li>
                            <li><a href="<?php echo e(route('order.cart')); ?>">Checkout</a></li>
                            <li><a href="<?php echo e(route('auth.redirect')); ?>">Login</a></li>
                        </ul>
                    </div>
                </div>
                <!-- /footer widget -->

                <div class="clearfix visible-sm visible-xs"></div>

                <!-- footer widget -->
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <div class="footer">
                        <h3 class="footer-header">Customer Service</h3>
                        <ul class="list-links">
                            <li><a href="<?php echo e(route('hubungi')); ?>">About Us</a></li>
                            <li><a href="<?php echo e(route('hubungi')); ?>">Shiping & Return</a></li>
                            <li><a href="<?php echo e(route('hubungi')); ?>">Shiping Guide</a></li>
                            <li><a href="<?php echo e(route('hubungi')); ?>">FAQ</a></li>
                        </ul>
                    </div>
                </div>
                <!-- /footer widget -->

                <!-- footer subscribe -->
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <div class="footer">
                        <h3 class="footer-header">Stay Connected</h3>
                        <p>Daftarkan email Anda untuk mendapatkan info promo, menu baru, dan event spesial dari Warsofarm.</p>
                        <form>
                            <div class="form-group">
                                <input class="input" placeholder="Enter Email Address">
                            </div>
                            <button class="primary-btn">Join Newslatter</button>
                        </form>
                    </div>
                </div>
                <!-- /footer subscribe -->
            </div>
            <!-- /row -->
            <hr>
            <!-- row -->
        <div class="row">
            <div class="col-md-8 col-md-offset-2 text-center">
                <!-- footer copyright -->
                <div class="footer-copyright">
                    Copyright &copy;<script>document.write(new Date().getFullYear());</script> 
                    Warsofarm Restaurant. All rights reserved.
                </div>
                <!-- /footer copyright -->
            </div>
        </div>
        <!-- /row -->
        </div>
        <!-- /container -->
    </footer>
    <!-- /FOOTER -->

    <!-- jQuery Plugins -->
    <script src="<?php echo e(asset('frontend/js/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/js/slick.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/js/nouislider.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/js/jquery.zoom.min.js')); ?>"></script>
    <!-- Leaflet JS for branch hero map -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-o8U2N1fYx8k6D6H8z3gWlXq2mY1z3s2r3y4v5w6z7a8=" crossorigin=""></script>
    <script src="<?php echo e(asset('frontend/js/main.js')); ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Add page-specific body class when on the store (menu) page
            if (document.querySelector('#store')) {
                document.body.classList.add('page-store');

            }

            // Initialize branch hero map if present
            if (document.getElementById('branch-map') && typeof L !== 'undefined') {
                try {
                    var branchMap = L.map('branch-map', { scrollWheelZoom: false }).setView([-6.597, 106.7914], 12);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(branchMap);
                    var marker = L.marker([-6.597, 106.7914]).addTo(branchMap);
                    marker.bindPopup('<strong>WARSO FARM BOGOR</strong><br/>Bogor Cihideung').openPopup();
                } catch(e) { console.error('branch map init failed', e); }
            }

            document.querySelectorAll('.product-scroll-row').forEach(function (slider) {
                // ensure slider starts scrolled to left (prevents initial empty left gap)
                try { slider.scrollLeft = 0; slider.scrollTo({ left: 0 }); } catch(e){}
                let isDown = false;
                let startX;
                let scrollLeft;

                slider.addEventListener('mousedown', function (e) {
                    isDown = true;
                    slider.classList.add('active');
                    startX = e.pageX - slider.offsetLeft;
                    scrollLeft = slider.scrollLeft;
                });

                slider.addEventListener('mouseleave', function () {
                    isDown = false;
                    slider.classList.remove('active');
                });

                slider.addEventListener('mouseup', function () {
                    isDown = false;
                    slider.classList.remove('active');
                });

                slider.addEventListener('mousemove', function (e) {
                    if (!isDown) return;
                    e.preventDefault();
                    const x = e.pageX - slider.offsetLeft;
                    const walk = (x - startX) * 1.5;
                    slider.scrollLeft = scrollLeft - walk;
                });

                slider.addEventListener('wheel', function (e) {
                    if (Math.abs(e.deltaY) > 0) {
                        e.preventDefault();
                        slider.scrollBy({ left: e.deltaY * 0.7, behavior: 'smooth' });
                    }
                }, { passive: false });
            });

            // As a fallback, reset sliders after a short delay (in case images change layout)
            setTimeout(function(){
                document.querySelectorAll('.product-scroll-row').forEach(function(s){ try { s.scrollLeft = 0; s.scrollTo({ left: 0 }); } catch(e){} });
            }, 200);

            document.querySelectorAll('.qty-btn').forEach(function(btn){
                btn.addEventListener('click', function(e){
                    e.preventDefault();
                    var container = btn.closest('.quantity-control');
                    if (!container) return;
                    var input = container.querySelector('.qty-input');
                    if (!input) return;
                    var current = parseInt(input.value, 10) || 1;
                    if (btn.classList.contains('qty-plus')) {
                        current++;
                    } else if (btn.classList.contains('qty-minus')) {
                        current = Math.max(1, current - 1);
                    }
                    input.value = current;
                });
            });

            // Handle account dropdown toggle
            var accountDropdown = document.querySelector('.header-account.dropdown');
            if (accountDropdown) {
                var dropdownToggle = accountDropdown.querySelector('.dropdown-toggle');
                var customMenu = accountDropdown.querySelector('.custom-menu');
                
                if (dropdownToggle && customMenu) {
                    // Toggle dropdown on click
                    dropdownToggle.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        accountDropdown.classList.toggle('open');
                    });

                    // Close dropdown when clicking outside
                    document.addEventListener('click', function(e) {
                        if (!accountDropdown.contains(e.target)) {
                            accountDropdown.classList.remove('open');
                        }
                    });

                    // Allow menu items to be clickable
                    var menuItems = customMenu.querySelectorAll('a');
                    menuItems.forEach(function(item) {
                        item.addEventListener('click', function(e) {
                            // Let the link navigate normally
                            // Only prevent default for special items like logout
                            if (item.getAttribute('onclick')) {
                                e.preventDefault();
                                item.onclick(e);
                            }
                        });
                    });
                }
            }
        });
    </script>

    

</body>

</html><?php /**PATH C:\mencoba\resources\views/v_layouts/app.blade.php ENDPATH**/ ?>