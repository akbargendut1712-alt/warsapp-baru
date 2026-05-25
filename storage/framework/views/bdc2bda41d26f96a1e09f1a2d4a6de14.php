
<?php $__env->startSection('content'); ?>
<div class="section paketan-section">
    <style>
    /* Buat keseluruhan area paket menjadi satu card latar */
    .paketan-row {
        gap: 24px;
        background: #ffffff;
        border-radius: 18px;
        padding: 26px;
        box-shadow: 0 14px 40px rgba(16,24,40,0.06);
        align-items: center;
    }

    .paketan-images { display:flex; align-items:center; gap:20px; flex-wrap:wrap; }
    .paketan-item {
        width: 220px;
        height: 220px;
        background: transparent;
        border-radius: 12px;
        box-shadow: none;
        display:flex;
        align-items:center;
        justify-content:center;
        overflow:hidden;
        padding:0;
    }
    .paketan-item img { width:100%; height:100%; object-fit:cover; display:block; border-radius:12px; }
    .paketan-plus { font-size:2.2rem; color:#6b6b6b; display:flex; align-items:center; justify-content:center; }

    .paketan-meta { margin-top:18px; }
    .paketan-title { font-size:1.85rem; margin:0 0 8px 0; font-weight:600; }
    .paketan-actions { display:flex; align-items:center; gap:16px; margin-top:12px; }
    /* buat elemen tombol sejajar: beri tinggi sama dan center alignment */
    .paketan-price,
    .paketan-add { display:inline-flex; align-items:center; height:56px; }
    .paketan-price { padding:0 20px !important; font-size:1.6rem !important; line-height:1 !important; background:transparent; border-radius:12px; box-shadow:none; border:1px solid rgba(16,24,40,0.04); }
    .paketan-add { padding-left:0; }
    .paketan-add .paketan-cart {
        height:56px;
        padding:0 36px;
        display:inline-flex !important;
        align-items:center !important;
        justify-content:center !important;
        font-size:1.125rem !important;
        border-radius:12px;
    }

    /* Hapus card internal untuk deskripsi agar menyatu dengan card utama */
    .paketan-right .paketan-desc {
        background: transparent;
        border-radius: 0;
        padding: 12px 16px; /* beri padding agar teks tidak mepet */
        box-shadow: none;
        min-height: auto;
        width: 100%;
    }
    .paketan-desc p {
        font-size:2.0rem !important; /* diperbesar */
        margin:0;
        color:#222;
        line-height:1.45;
        white-space:normal;
        word-break:break-word;
    }

    /* Responsif: tumpuk kolom pada layar kecil dan kecilkan padding card */
    @media (max-width: 991px) {
        .paketan-row { padding:18px; }
        .paketan-item { width:160px; height:160px; }
    }
    @media (max-width: 767px) {
        .paketan-row { padding:14px; }
        .paketan-images { justify-content:flex-start; }
        .paketan-item { width:120px; height:120px; }
        .paketan-title { font-size:1.5rem; }
        .paketan-desc p { font-size:1.25rem !important; }
        .paketan-right .paketan-desc { margin-top:12px; }
    }
    </style>
    <div class="container">
        <?php $__currentLoopData = $pakets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="row paketan-row" style="margin-bottom:28px;">
            <div class="col-md-8 paketan-left">
                <div class="paketan-images">
                    <?php $__currentLoopData = $paket['images']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="paketan-item">
                        <?php $imgPath = public_path('storage/img-produk/' . $img); ?>
                        <img src="<?php echo e(asset('storage/img-produk/' . $img)); ?><?php echo e(file_exists($imgPath) ? '?v=' . filemtime($imgPath) : ''); ?>" alt="" />
                    </div>
                    <?php if(!$loop->last): ?>
                    <div class="paketan-plus">+</div>
                    <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="paketan-meta">
                    <h3 class="paketan-title"><?php echo e($paket['nama']); ?></h3>
                    <div class="paketan-actions">
                        <div class="paketan-price">Rp <?php echo e(number_format($paket['harga'],0,',','.')); ?></div>
                        <?php if(!empty($paket['id'])): ?>
                            <form action="<?php echo e(route('order.addToCart', $paket['id'])); ?>" method="post" class="paketan-add">
                                <?php echo csrf_field(); ?>
                                <button type="button" class="primary-btn paketan-cart" onclick="event.preventDefault(); window.location.href='<?php echo e(route('order.addToCart.get', $paket['id'])); ?>';">Pesan</button>
                            </form>
                        <?php else: ?>
                            <button type="button" class="primary-btn paketan-cart" disabled>Pesan</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4 paketan-right">
                <div class="paketan-desc">
                    <p><?php echo e($paket['keterangan']); ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\mencoba\resources\views/v_produk/paketan.blade.php ENDPATH**/ ?>