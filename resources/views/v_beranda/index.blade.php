@extends('v_layouts.app')
@section('content')
<!-- template -->

<!-- STORE -->
<div id="store">
    <!-- row -->
    <div class="row">
        @php
            $menuImages = [
                'frontend/img/product01.jpg',
                'frontend/img/product02.jpg',
                'frontend/img/product03.jpg',
                'frontend/img/product04.jpg',
                'frontend/img/product05.jpg',
                'frontend/img/product06.jpg',
                'frontend/img/product07.jpg',
                'frontend/img/product08.jpg',
            ];

            $productImageMap = [];
            $baseImageDir = public_path('frontend/img_produk_baru/Foto Produk');
            foreach (glob($baseImageDir . '/*/*.*') as $file) {
                $name = pathinfo($file, PATHINFO_FILENAME);
                $productImageMap[$name] = 'frontend/img_produk_baru/Foto Produk/' . basename(dirname($file)) . '/' . basename($file);
            }
        @endphp
        @foreach ($produk as $row)
        <!-- Product Single -->
        <div class="col-md-4 col-sm-6 col-xs-6">
            <div class="product product-single">
                <div class="product-thumb">
                    <div class="product-label">
                        <span>Kategori</span>
                        <span class="sale">{{ $row->kategori->nama_kategori ?? 'Lainnya' }}</span>
                    </div>

                    <a href="{{ route('produk.detail', $row->id) }}">
                        <button class="main-btn quick-view"><i class="fa fa-search-plus"></i> Detail Produk</button>
                    </a>
                    @php
                        $imagePath = $productImageMap[$row->nama_produk] ?? $menuImages[$loop->index % count($menuImages)];
                    @endphp
                    <img src="{{ asset($imagePath) }}" alt="{{ $row->nama_produk }}">
                </div>
                <div class="product-body">
                    <h3 class="product-price"> Rp. {{ number_format($row->harga, 0, ',', '.') }} <span class="product-old-price">{{ $row->kategori->nama_kategori ?? 'Lainnya' }}</span></h3>

                    <h2 class="product-name"><a href="#">{{ $row->nama_produk }}</a></h2>
                    <div class="product-btns">
                        <a href="{{ route('produk.detail', $row->id) }}" title="Detail Produk">
                            <button class="main-btn icon-btn"><i class="fa fa-search-plus"></i></button>
                        </a>
                        <form action="{{ route('order.addToCart', $row->id) }}" method="post"
                            style="display: inline-block;" title="Pesan Ke Aplikasi">
                            @csrf
                            <button type="button" class="primary-btn add-to-cart" onclick="event.preventDefault(); window.location.href='{{ route('order.addToCart.get', $row->id) }}';"><i
                                    class="fa fa-shopping-cart"></i> Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Product Single -->
        @endforeach
        <div class="clearfix visible-md visible-lg visible-sm visible-xs"></div>
    </div>
    <!-- /row -->
</div>
<!-- /STORE -->

<!-- end template-->
@endsection