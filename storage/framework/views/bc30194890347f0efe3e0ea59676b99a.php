
<?php $__env->startSection('content'); ?>
<!-- template -->

<!-- STORE -->
<div id="store">
    <!-- row -->
    <div class="product-scroll-row">
        <?php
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
        ?>
        <?php $__currentLoopData = $produk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <!-- Product Single -->
        <div class="product-scroll-card">
            <div class="product product-single">
                <div class="product-thumb">
                    <div class="product-label">
                        <span>Kategori</span>
                        <span class="sale">Makanan</span>
                    </div>
                    <?php
                        $imagePath = $productImageMap[$row->nama_produk] ?? $menuImages[$loop->index % count($menuImages)];
                    ?>
                    <img src="<?php echo e(asset($imagePath)); ?>" alt="<?php echo e($row->nama_produk); ?>">
                </div>
                <div class="product-body">
                    <h3 class="product-price"> Rp. <?php echo e(number_format($row->harga, 0, ',', '.')); ?> <span
                            class="product-old-price">Makanan</span></h3>

                    <h2 class="product-name"><a href="#"><?php echo e($row->nama_produk); ?></a></h2>
                    <form action="<?php echo e(route('order.addToCart', $row->id)); ?>" method="post" style="display: block;" title="Pesan Ke Aplikasi">
                        <?php echo csrf_field(); ?>
                        <div class="product-quantity">
                            <label for="quantity-<?php echo e($row->id); ?>">Qty</label>
                            <div class="quantity-control">
                                <button type="button" class="qty-btn qty-minus">−</button>
                                <input id="quantity-<?php echo e($row->id); ?>" name="quantity" class="qty-input" type="text" value="1" readonly>
                                <button type="button" class="qty-btn qty-plus">+</button>
                            </div>
                        </div>
                        <div class="product-btns">
                            <a href="<?php echo e(route('produk.detail', $row->id)); ?>" title="Detail Produk">
                                <button type="button" class="main-btn icon-btn"><i class="fa fa-search-plus"></i></button>
                            </a>
                            <button type="submit" class="primary-btn add-to-cart"><i
                                    class="fa fa-shopping-cart"></i> Pesan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Product Single -->
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <!-- /row -->
</div>
<!-- /STORE -->

<!-- end template-->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\mencoba\resources\views/v_produk/produkkategori.blade.php ENDPATH**/ ?>