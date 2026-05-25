
<?php $__env->startSection('content'); ?>
<!-- template -->

<style>
    .cart-row {
        display: flex;
        flex-direction: column;
        gap: 30px;
        align-items: stretch;
    }
    .cart-products {
        width: 100%;
    }
    .cart-summary {
        width: 100%;
        max-width: 100%;
        margin-left: 0;
    }
    .cart-summary-card {
        background: #ffffff;
        border: 1px solid #ececec;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.06);
    }
    .cart-summary-card h4 {
        margin: 0 0 18px;
        font-size: 1.8rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #4d4d4d;
    }
    .cart-summary-card table th,
    .cart-summary-card table td {
        border-top: none;
        padding: 16px 0;
        vertical-align: middle;
        font-size: 1.8rem;
        font-weight: 700;
    }
    .cart-summary-card table tr:last-child th,
    .cart-summary-card table tr:last-child td {
        font-size: 2.2rem;
        font-weight: 800;
    }
    .cart-summary-card .summary-button {
        margin-top: 22px;
        text-align: right;
    }
    .cart-summary-card .summary-button a {
        font-size: 1.8rem;
        padding: 18px 26px;
    }
    .shopping-cart-table.table {
        border-collapse: separate;
        border-spacing: 0 16px;
    }
    .shopping-cart-table.table thead th {
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 14px;
        color: #5e5e5e;
        font-weight: 700;
        background: transparent;
    }
    .shopping-cart-table.table tbody tr {
        background: #ffffff;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.03);
        border-radius: 14px;
    }
    .shopping-cart-table.table td {
        border: none;
        padding: 18px 12px;
        vertical-align: middle;
    }
    .shopping-cart-table.table .thumb img {
        width: 85px;
        height: 85px;
        object-fit: cover;
        border-radius: 14px;
    }
    .shopping-cart-table.table .details a {
        display: block;
        font-size: 1.03rem;
        font-weight: 700;
        margin-bottom: 6px;
        color: #52321d;
    }
    .shopping-cart-table.table .details ul {
        margin: 0;
        padding: 0;
        list-style: none;
    }
    .shopping-cart-table.table .details li {
        font-size: 0.92rem;
        color: #7a7a7a;
        line-height: 1.45;
    }
    .shopping-cart-table.table .qty form {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .shopping-cart-table.table .qty input {
        width: 66px;
        padding: 8px 10px;
        border: 1px solid #d3d3d3;
        border-radius: 8px;
        text-align: center;
        background: #fafafa;
    }
    .shopping-cart-table.table .btn-warning {
        padding: 8px 12px;
        font-size: 0.85rem;
    }
    .shopping-cart-table.table .main-btn.icon-btn {
        background: #fff;
        border: 1px solid #e2e2e2;
        color: #a85c45;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .shopping-cart-table.table .main-btn.icon-btn i {
        font-size: 14px;
    }
    @media (max-width: 1200px) {
        .cart-row {
            grid-template-columns: 1fr;
        }
        .cart-summary {
            width: 100%;
        }
    }
</style>

<div class="col-md-12">
    <div class="order-summary clearfix">
        <div class="section-title">
            <p>KERANJANG</p>
            <h3 class="title">Keranjang Belanja</h3>
        </div>
        <!-- msgSuccess -->
        <?php if(session()->has('success')): ?>
        <div class="alert alert-success alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <strong><?php echo e(session('success')); ?></strong>
        </div>
        <?php endif; ?>
        <!-- end msgSuccess -->
        <!-- msgError -->
        <?php if(session()->has('error')): ?>
        <div class="alert alert-danger alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <strong><?php echo e(session('error')); ?></strong>
        </div>
        <?php endif; ?>
        <!-- end msgError -->
        <?php if($order && $order->orderItems->count() > 0): ?>
        <div class="cart-row">
            <div class="cart-products">
                <table class="shopping-cart-table table" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th></th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Total</th>
                            <th class="text-right"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $totalHarga = 0;
                        $totalBerat = 0;
                        ?>
                        <?php $__currentLoopData = $order->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                        $totalHarga += $item->harga * $item->quantity;
                        $totalBerat += $item->produk->berat * $item->quantity;
                        ?>
                        <tr>
                            <td class="thumb"><img src="<?php echo e(asset('storage/img-produk/thumb_sm_' . $item->produk->foto)); ?>" alt=""></td>
                            <td class="details">
                                <a><?php echo e($item->produk->nama_produk); ?></a>
                                <ul>
                                    <li><span>Berat: <?php echo e($item->produk->berat); ?> Gram</span></li>
                                </ul>
                                <ul>
                                    <li><span>Stok: <?php echo e($item->produk->stok); ?> Gram</span></li>
                                </ul>
                            </td>
                            <td class="price text-center"><strong>Rp. <?php echo e(number_format($item->harga, 0, ',', '.')); ?></strong></td>
                            <td class="qty text-center">
                                <form action="<?php echo e(route('order.updateCart', $item->id)); ?>" method="post">
                                    <?php echo csrf_field(); ?>
                                    <input type="number" name="quantity" value="<?php echo e($item->quantity); ?>" min="1" style="width: 60px;">
                                    <button type="submit" class="btn btn-sm btn-warning">Update</button>
                                </form>
                            </td>
                            <td class="total text-center"><strong class="primary-color">Rp. <?php echo e(number_format($item->harga * $item->quantity, 0, ',', '.')); ?></strong></td>
                            <td class="text-right">
                                <form action="<?php echo e(route('order.remove', $item->produk->id)); ?>" method="post">
                                    <?php echo csrf_field(); ?>
                                    <button class="main-btn icon-btn"><i class="fa fa-close"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <?php
                $tax = round($totalHarga * 0.1);
                $shipping = 0;
                $totalBayar = $totalHarga + $tax + $shipping;
            ?>

            <div class="cart-summary">
                <div class="cart-summary-card">
                    <h4>Ringkasan Harga</h4>
                    <table class="shopping-cart-table table" style="width:100%; margin-bottom:0;">
                        <tbody>
                            <tr>
                                <th style="border-top:none;">SUBTOTAL</th>
                                <td class="text-right" style="border-top:none;">Rp. <?php echo e(number_format($totalHarga, 0, ',', '.')); ?></td>
                            </tr>
                            <tr>
                                <th>Pajak (10%)</th>
                                <td class="text-right">Rp. <?php echo e(number_format($tax, 0, ',', '.')); ?></td>
                            </tr>
                            <tr>
                                <th>Ongkos Kirim</th>
                                <td class="text-right">Rp. <?php echo e(number_format($shipping, 0, ',', '.')); ?></td>
                            </tr>
                            <tr>
                                <th style="font-weight:700;">Total Bayar</th>
                                <td class="text-right" style="font-weight:700;">Rp. <?php echo e(number_format($totalBayar, 0, ',', '.')); ?></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="summary-button">
                        <button type="button" class="primary-btn" id="pay-now">Lanjut Pembayaran</button>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <p>Keranjang belanja kosong.</p>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var payButton = document.getElementById('pay-now');
        if (!payButton) {
            return;
        }

        payButton.addEventListener('click', function() {
            payButton.disabled = true;
            payButton.textContent = 'Memproses...';

            fetch('<?php echo e(route('order.payment.token')); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({})
            })
            .then(function(response) {
                if (!response.ok) {
                    return response.text().then(function(text) {
                        try {
                            var data = JSON.parse(text);
                            throw new Error(data.error || 'Gagal membuat token pembayaran (Status: ' + response.status + ')');
                        } catch (e) {
                            console.error('Invalid server error response:', {
                                status: response.status,
                                statusText: response.statusText,
                                body: text
                            });
                            throw new Error('Terjadi kesalahan di server. Silakan hubungi administrator.');
                        }
                    });
                }
                return response.text().then(function(text) {
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Invalid server JSON response:', {
                            status: response.status,
                            statusText: response.statusText,
                            body: text
                        });
                        throw new Error('Respons dari server tidak valid. Silakan coba lagi.');
                    }
                });
            })
            .then(function(data) {
                if (data.error) {
                    throw new Error(data.error);
                }
                if (!data.snapToken) {
                    throw new Error('Token pembayaran tidak diterima. Silakan coba lagi.');
                }
                window.snap.pay(data.snapToken, {
                    onSuccess: function(result) {
                        alert('Pembayaran berhasil!');
                        window.location.href = '<?php echo e(route('order.complete')); ?>';
                    },
                    onPending: function(result) {
                        alert('Menunggu pembayaran. Silakan selesaikan pembayaran melalui metode yang dipilih.');
                        console.log(result);
                    },
                    onError: function(result) {
                        alert('Pembayaran gagal. Silakan coba lagi.');
                        console.log(result);
                    },
                    onClose: function() {
                        alert('Popup pembayaran ditutup. Silakan klik lagi untuk memilih metode pembayaran.');
                    }
                });
            })
            .catch(function(error) {
                alert(error.message || 'Terjadi kesalahan. Silakan coba lagi.');
                console.error('Payment Error:', error);
            })
            .finally(function() {
                payButton.disabled = false;
                payButton.textContent = 'Lanjut Pembayaran';
            });
        });
    });
</script>

<!-- end template-->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\mencoba\resources\views/v_order/cart.blade.php ENDPATH**/ ?>