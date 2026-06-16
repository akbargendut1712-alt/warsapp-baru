@extends('v_layouts.app')
@section('content')
<!-- template -->

<!-- row -->
<div class="row">
    <div class="col-md-12">
        <div class="billing-details">
            <div class="section-title">
                <h3 class="title">{{ $judul }} </h3>
            </div>
        </div>
    </div>
    <!--  Product Details -->
    <div class="product product-details clearfix">
        <div class="col-md-6">
            @php
                use Illuminate\Support\Str;
                $productImageMap = [];
                $baseImageDir = public_path('frontend/img_produk_baru/Foto Produk');
                foreach (glob($baseImageDir . '/*/*.*') as $file) {
                    $name = pathinfo($file, PATHINFO_FILENAME);
                    $slug = Str::slug($name);
                    $productImageMap[$slug] = 'frontend/img_produk_baru/Foto Produk/' . basename(dirname($file)) . '/' . basename($file);
                }

                $slugName = Str::slug(optional($row)->nama_produk);
                $defaultPhoto = 'frontend/img/product01.jpg';
                $mainPhoto = null;
                $thumbPhoto = null;

                if (optional($row)->foto) {
                    $candidateMain = 'storage/img-produk/thumb_lg_' . optional($row)->foto;
                    $candidateThumb = 'storage/img-produk/thumb_sm_' . optional($row)->foto;

                    if (file_exists(public_path($candidateMain))) {
                        $mainPhoto = $candidateMain;
                    }
                    if (file_exists(public_path($candidateThumb))) {
                        $thumbPhoto = $candidateThumb;
                    }
                }

                if (!$mainPhoto) {
                    $mainPhoto = $productImageMap[$slugName] ?? $defaultPhoto;
                }
                if (!$thumbPhoto) {
                    $thumbPhoto = $productImageMap[$slugName] ?? $defaultPhoto;
                }
            @endphp
            <div id="product-main-view">
                <div class="product-view">
                    <img src="{{ asset($mainPhoto) }}" alt="{{ optional($row)->nama_produk }}">
                </div>
                @foreach ($fotoProdukTambahan as $item)
                <div class="product-view">
                    @if (optional($item)->produk_id == optional($row)->id)
                        <img src="{{ asset('storage/img-produk/' . optional($item)->foto) }}" alt="">
                    @endif
                </div>
                @endforeach
            </div>
            <div id="product-view">
                    <div class="product-view">
                    <img src="{{ asset($thumbPhoto) }}" alt="{{ optional($row)->nama_produk }}">
                </div>
                @foreach ($fotoProdukTambahan as $item)
                <div class="product-view">
                    @if (optional($item)->produk_id == optional($row)->id)
                        <img src="{{ asset('storage/img-produk/' . optional($item)->foto) }}" alt="">
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        <div class="col-md-6">
            <div class="product-body">
                <div class="product-label">
                    <span>Kategori</span>
                    <span class="sale">{{ optional(optional($row)->kategori)->nama_kategori }}</span>
                </div>
                <h2 class="product-name">{{ optional($row)->nama_produk }}</h2>
                <h3 class="product-price">Rp. {{ number_format(optional($row)->harga ?? 0, 0, ',', '.') }} </h3>
                <p>
                    {!! optional($row)->detail !!}
                </p>
                <div class="product-options">
                    <ul class="size-option">
                        <li><span class="text-uppercase">Berat:</span></li>
                        {{ optional($row)->berat ?? 0 }} Gram
                    </ul>
                    <ul class="size-option">
                        <li><span class="text-uppercase">Stok:</span></li>
                        {{ optional($row)->stok ?? 0 }}
                    </ul>
                </div>

                <div class="product-btns">
                    <form action="{{ route('order.addToCart', optional($row)->id) }}" method="post"
                        style="display: inline-block;" title="Pesan Ke Aplikasi">
                        @csrf
                        <button type="submit" class="primary-btn add-to-cart"><i class="fa fa-shopping-cart"></i> Pesan</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- /Product Details -->

<!-- end template-->
@endsection