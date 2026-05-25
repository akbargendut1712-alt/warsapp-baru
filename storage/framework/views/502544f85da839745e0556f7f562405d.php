
<?php $__env->startSection('content'); ?>
<!-- template -->

<!-- row -->
<div class="row">
    <div class="col-md-12">
        <div class="billing-details">
            <div class="section-title">
                <h3 class="title"><?php echo e($judul); ?> </h3>
            </div>
        </div>
    </div>
    <!--  Product Details -->
    <div class="product product-details clearfix">
        <div class="col-md-6">
            <div id="product-main-view">
                <div class="product-view">
                    <img src="<?php echo e(asset('storage/img-produk/thumb_lg_' . optional($row)->foto)); ?>" alt="">
                </div>
                <?php $__currentLoopData = $fotoProdukTambahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="product-view">
                    <?php if(optional($item)->produk_id == optional($row)->id): ?>
                        <img src="<?php echo e(asset('storage/img-produk/' . optional($item)->foto)); ?>" alt="">
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div id="product-view">
                    <div class="product-view">
                    <img src="<?php echo e(asset('storage/img-produk/thumb_sm_' . optional($row)->foto)); ?>" alt="">
                </div>
                <?php $__currentLoopData = $fotoProdukTambahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="product-view">
                    <?php if(optional($item)->produk_id == optional($row)->id): ?>
                        <img src="<?php echo e(asset('storage/img-produk/' . optional($item)->foto)); ?>" alt="">
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="product-body">
                <div class="product-label">
                    <span>Kategori</span>
                    <span class="sale"><?php echo e(optional(optional($row)->kategori)->nama_kategori); ?></span>
                </div>
                <h2 class="product-name"><?php echo e(optional($row)->nama_produk); ?></h2>
                <h3 class="product-price">Rp. <?php echo e(number_format(optional($row)->harga ?? 0, 0, ',', '.')); ?> </h3>
                <p>
                    <?php echo optional($row)->detail; ?>

                </p>
                <div class="product-options">
                    <ul class="size-option">
                        <li><span class="text-uppercase">Berat:</span></li>
                        <?php echo e(optional($row)->berat ?? 0); ?> Gram
                    </ul>
                    <ul class="size-option">
                        <li><span class="text-uppercase">Stok:</span></li>
                        <?php echo e(optional($row)->stok ?? 0); ?>

                    </ul>
                </div>

                <div class="product-btns">
                    <form action="<?php echo e(route('order.addToCart', optional($row)->id)); ?>" method="post"
                        style="display: inline-block;" title="Pesan Ke Aplikasi">
                        <?php echo csrf_field(); ?>
                        <button type="button" class="primary-btn add-to-cart" onclick="event.preventDefault(); window.location.href='<?php echo e(route('order.addToCart.get', optional($row)->id)); ?>';"><i
                                class="fa fa-shopping-cart"></i> Pesan</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- /Product Details -->

<!-- end template-->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\mencoba\resources\views/v_produk/detail.blade.php ENDPATH**/ ?>