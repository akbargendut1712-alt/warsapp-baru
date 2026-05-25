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
            <div id="product-main-view">
                <div class="product-view">
                    <img src="{{ asset('storage/img-produk/thumb_lg_' . optional($row)->foto) }}" alt="">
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
                    <img src="{{ asset('storage/img-produk/thumb_sm_' . optional($row)->foto) }}" alt="">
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
                        <button type="button" class="primary-btn add-to-cart" onclick="event.preventDefault(); window.location.href='{{ route('order.addToCart.get', optional($row)->id) }}';"><i
                                class="fa fa-shopping-cart"></i> Pesan</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- /Product Details -->

<!-- end template-->
@endsection