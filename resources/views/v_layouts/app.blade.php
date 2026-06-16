<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('image/warso.jpeg') }}">
    <title>Warso Farm | Restoran Bakar Nusantara</title>

    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Hind:400,700" rel="stylesheet">

    <!-- Bootstrap -->
    <link type="text/css" rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">

    <!-- Slick -->
    <link type="text/css" rel="stylesheet" href="{{ asset('frontend/css/slick.css') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('frontend/css/slick-theme.css') }}">

    <!-- nouislider -->
    <link type="text/css" rel="stylesheet" href="{{ asset('frontend/css/nouislider.min.css') }}">

    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css') }}">

    <!-- Leaflet map CSS (used for branch hero map) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-sA+e2mGkM7kq5uZsQmN8t+3fQb3mZ2w5xX1Zp2G7J1k=" crossorigin=""/>

    <!-- Custom stlylesheet (cache-busted by filemtime) -->
    <link type="text/css" rel="stylesheet" href="{{ asset('frontend/css/style.css') }}?v={{ filemtime(public_path('frontend/css/style.css')) }}">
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
        data-client-key="{{ config('midtrans.client_key') }}">
    </script>

    

</head>

<body>
    <!-- NAVIGATION -->
    <div id="navigation">
        <div class="container nav-layout">
            <div class="nav-left">
                <div class="header-logo">
                    <a class="logo" href="{{ route('beranda') }}">
                        <img src="{{ asset('image/warso.jpeg') }}" alt="WarsoFarm Logo">
                    </a>
                </div>
            </div>

            <div class="nav-card">
                <div id="responsive-nav">
                    <div class="navigation-center">
                        @php
                        $kategori = DB::table('kategori')
                            ->orderBy('nama_kategori', 'asc')
                            ->get();
                        @endphp
                        @if (request()->segment(1) == '' || request()->segment(1) == 'beranda')
                        <div class="category-nav">
                            <input type="checkbox" id="category-toggle" class="category-toggle-checkbox" hidden>
                            <label for="category-toggle" class="category-header">Kategori <i class="fa fa-list"></i></label>
                            <ul class="category-list">
                                @foreach ($kategori as $row)
                                <li><a href="{{ route('produk.kategori', $row->id) }}">{{ $row->nama_kategori }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        @else
                        <div class="category-nav show-on-click">
                            <input type="checkbox" id="category-toggle" class="category-toggle-checkbox" hidden>
                            <label for="category-toggle" class="category-header">Kategori <i class="fa fa-list"></i></label>
                            <ul class="category-list">
                                @foreach ($kategori as $row)
                                <li><a href="{{ route('produk.kategori', $row->id) }}">{{ $row->nama_kategori }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <div class="menu-nav">
                            <span class="menu-header">Menu <i class="fa fa-bars"></i></span>
                            <ul class="menu-list">
                                <li><a href="{{ route('beranda') }}"><i class="fa fa-home"></i>Beranda</a></li>
                                <li><a href="{{ route('produk.all') }}"><i class="fa fa-cutlery"></i>Menu</a></li>
                                <li><a href="{{ route('paketan') }}"><i class="fa fa-th-large"></i>Paketan</a></li>
                                <li><a href="{{ route('lokasi') }}"><i class="fa fa-map-marker"></i>Lokasi</a></li>
                                <li><a href="{{ route('hubungi') }}"><i class="fa fa-phone"></i>Hubungi Kami</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nav-right">
                <ul class="header-btns">
                    @php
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
                    @endphp
                    <li class="header-cart">
                        <a href="{{ route('order.cart') }}">
                            <div class="header-btns-icon">
                                <i class="fa fa-shopping-cart"></i>
                                <span class="qty">{{ $cartCount }}</span>
                            </div>
                            <strong class="text-uppercase">Keranjang</strong>
                        </a>
                    </li>
                    @if (Auth::check())
                    @php
                        $profileImage = asset('storage/img-user/img-default.jpg');
                        if (Auth::user()->foto) {
                            if (filter_var(Auth::user()->foto, FILTER_VALIDATE_URL)) {
                                $profileImage = Auth::user()->foto;
                            } else {
                                $userPath = public_path('storage/img-user/' . Auth::user()->foto);
                                $customerPath = public_path('storage/img-customer/' . Auth::user()->foto);
                                if (file_exists($userPath)) {
                                    $profileImage = asset('storage/img-user/' . Auth::user()->foto);
                                } elseif (file_exists($customerPath)) {
                                    $profileImage = asset('storage/img-customer/' . Auth::user()->foto);
                                }
                            }
                        }
                    @endphp
                    <li class="header-account dropdown default-dropdown" style="position: relative;">
                        <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                            <div class="header-btns-icon">
                                <img src="{{ $profileImage }}" alt="{{ Auth::user()->nama }}" class="user-avatar">
                            </div>
                            <strong class="text-uppercase">{{ Auth::user()->nama }}<i class="fa fa-caret-down"></i></strong>
                        </a>
                        <ul class="custom-menu">
                            <li><a href="{{ route('customer.akun', ['id' => Auth::user()->id]) }}"><i class="fa fa-user-o"></i> Akun Saya</a></li>
                            <li><a href="{{ route('order.history') }}"><i class="fa fa-check"></i> History</a></li>
                            <li>
                                <a href="javascript:void(0)" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();"><i class="fa fa-power-off"></i> Keluar</a>
                                <form id="keluar-app" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="header-account dropdown default-dropdown">
                        <a href="{{ route('auth.redirect') }}" class="main-btn">Login</a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
        <!-- /container -->
    </div>
    <!-- /NAVIGATION -->
    @if (request()->segment(1) == 'lokasi')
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
                        <a href="{{ route('produk.all') }}" class="branch-btn">Lihat Menu</a>
                        <a href="{{ route('hubungi') }}" class="branch-btn-outline">Hubungi Kami</a>
                    </div>
                </div>
                <div class="branch-hero-image" aria-hidden="true" style="min-height:240px;overflow:hidden;border-radius:12px;box-shadow:0 12px 36px rgba(80,50,30,0.04);background-image:url('{{ asset('image/warso bagian depan.jpeg') }}');background-size:cover;background-position:center;background-repeat:no-repeat;">
                    <span class="sr-only">Foto lokasi Warso Farm Bogor</span>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if (request()->segment(1) == '' || request()->segment(1) == 'beranda')
    <section id="hero-promo-banner" class="hero-promo-banner" style="position:relative; overflow:hidden;">
        <div id="hero-video-banner" style="position:absolute; inset:0; overflow:hidden; z-index:0;">
            <video id="hero-banner-video" autoplay muted loop playsinline style="width:100%; height:100%; object-fit:cover;">
                <source src="{{ asset('videos/test.mp4') }}" type="video/mp4">
            </video>
        </div>
        <div id="hero-image-banner" class="hero-promo-bg" style="background-image:url('{{ asset('image/kolam_ikan.jpg') }}'); position:absolute; inset:0; z-index:0; display:none;"></div>
        <div class="hero-promo-overlay" style="position:absolute; inset:0; z-index:1;"></div>
        <div class="container hero-promo-inner" style="position:relative; z-index:2;">
            <div class="hero-promo-copy">
                <span class="hero-promo-label">Promo Baru</span>
                <h1>Warso Farm Spesial: Paket Bakar + Minuman Segar</h1>
                <p>Dapatkan hidangan bakar pilihan dengan minuman segar dan harga spesial. Ayo pesan sekarang, sebelum kehabisan!</p>
                <a href="{{ route('produk.all') }}" class="btn btn-primary hero-promo-btn">Pesan Sekarang</a>
                <button id="hero-restore-button" type="button" class="btn btn-secondary hero-promo-btn" style="margin-left:10px;">Kembali ke Semula</button>
            </div>
        </div>
    </section>

    <section class="promo-image-row">
        <div class="container">
            <div class="promo-image-cards">
                <article class="promo-image-card">
                    <div class="promo-image-card-thumb">
                        <img src="{{ asset('frontend/banner/Gurame Bakar(banner04).png') }}" alt="Paket Gurame Bakar Spesial">
                    </div>
                    <div class="promo-image-card-body">
                        <h3>Paket Gurame Bakar Spesial</h3>
                        <p>Rasakan cita rasa ikan gurame bakar dengan sambal khas nusantara.</p>
                    </div>
                </article>
                <article class="promo-image-card">
                    <div class="promo-image-card-thumb">
                        <img src="{{ asset('frontend/banner/Ayam Bakar(banner01).jpg') }}" alt="Ayam Bakar Pedas Mantap">
                    </div>
                    <div class="promo-image-card-body">
                        <h3>Ayam Bakar Pedas Mantap</h3>
                        <p>Menu ayam bakar terbaik dengan bumbu pekat dan sambal lezat.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>
    @endif

    <!-- section -->
    <div class="section {{ (request()->segment(1) == '' || request()->segment(1) == 'beranda') ? 'section-home' : '' }}">
        <!-- container -->
        <div class="container">
            <!-- row -->
            <div class="row">
                <!-- MAIN -->
                <div id="main" class="col-md-9">
                    <!-- store top filter -->
                    <!-- /store top filter -->

                    <!-- @yieldAwal -->
                    @yield('content')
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
                        @php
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
                        @endphp

                        <div class="recommend-widget">
                            <div class="recommend-widget-images">
                                <div class="recommend-card card-left">
                                    <img src="{{ asset('frontend/banner/Gurame Bakar(banner04).png') }}" alt="Gurame Bakar">
                                </div>
                                <div class="recommend-card card-right">
                                    <img src="{{ asset('frontend/banner/Ayam Bakar(banner01).jpg') }}" alt="Ayam Bakar">
                                </div>
                            </div>
                            <div class="recommend-widget-content">
                                <span class="recommend-tag">Restoran Warso</span>
                                <h4>Rasakan Sajian Pilihan Warso</h4>
                                <p>Menu restoran Warso dengan hidangan khas dan kualitas terbaik untuk setiap momen makan Anda.</p>
                                <a href="{{ route('produk.all') }}" class="recommend-btn">Lihat Menu</a>
                            </div>
                        </div>
                    </div>
                    <!-- /aside widget -->
                    <!-- aside widget -->
                    <div class="aside">
                        <h3 class="aside-title">Kategori Menu</h3>
                        <div class="category-pill-grid">
                            @foreach ($kategori as $row)
                            <a href="{{ route('produk.kategori', $row->id) }}" class="category-pill">{{ $row->nama_kategori }}</a>
                            @endforeach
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
                            <a class="logo" href="{{ route('beranda') }}">
                                <img src="{{ asset('image/warso.jpeg') }}" alt="WarsoFarm Logo">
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
                            <li>@if(Auth::check())<a href="{{ route('customer.akun', ['id' => Auth::user()->id]) }}">My Account</a>@else<a href="{{ route('auth.redirect') }}">My Account</a>@endif</li>
                            <li><a href="{{ route('produk.all') }}">My Wishlist</a></li>
                            <li><a href="{{ route('produk.all') }}">Compare</a></li>
                            <li><a href="{{ route('order.cart') }}">Checkout</a></li>
                            <li><a href="{{ route('auth.redirect') }}">Login</a></li>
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
                            <li><a href="{{ route('hubungi') }}">About Us</a></li>
                            <li><a href="{{ route('hubungi') }}">Shiping & Return</a></li>
                            <li><a href="{{ route('hubungi') }}">Shiping Guide</a></li>
                            <li><a href="{{ route('hubungi') }}">FAQ</a></li>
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
    <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/js/slick.min.js') }}"></script>
    <script src="{{ asset('frontend/js/nouislider.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.zoom.min.js') }}"></script>
    <!-- Leaflet JS for branch hero map -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-o8U2N1fYx8k6D6H8z3gWlXq2mY1z3s2r3y4v5w6z7a8=" crossorigin=""></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>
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

            var heroRestoreBtn = document.getElementById('hero-restore-button');
            var heroVideoBanner = document.getElementById('hero-video-banner');
            var heroImageBanner = document.getElementById('hero-image-banner');
            var heroBannerVideo = document.getElementById('hero-banner-video');

            if (heroRestoreBtn && heroVideoBanner && heroImageBanner) {
                heroRestoreBtn.addEventListener('click', function() {
                    heroVideoBanner.style.display = 'none';
                    heroImageBanner.style.display = 'block';
                    if (heroBannerVideo) {
                        heroBannerVideo.pause();
                    }
                });
            }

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

</html>