
<?php $__env->startSection('content'); ?>

<style>
    .greeting-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }
    .greeting-card h3 {
        margin: 0 0 8px;
        font-size: 1.8rem;
        font-weight: 700;
    }
    .greeting-card p {
        margin: 0;
        opacity: 0.95;
        font-size: 0.95rem;
    }
    .stat-card {
        background: white;
        border: 1px solid #e8e8e8;
        padding: 24px;
        border-radius: 12px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }
    .stat-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }
    .stat-card .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 12px;
        line-height: 1;
    }
    .stat-card .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: #333;
        margin: 10px 0 5px;
    }
    .stat-card .stat-label {
        font-size: 0.9rem;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>

<div class="container-fluid">
    <!-- Greeting Card -->
    <div class="greeting-card">
        <h3>Selamat Datang, Administrator</h3>
        <p>Kelola Toko Online dengan efisien melalui dashboard manajemen yang komprehensif dan mudah digunakan</p>
    </div>

    <!-- Statistics Row -->
    <div class="row">
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-value">2540</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="stat-card">
                <div class="stat-icon">✨</div>
                <div class="stat-value">120</div>
                <div class="stat-label">New Users</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="stat-card">
                <div class="stat-icon">🛍️</div>
                <div class="stat-value">656</div>
                <div class="stat-label">Total Shop</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="stat-value">9540</div>
                <div class="stat-label">Total Orders</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <div class="stat-value">100</div>
                <div class="stat-label">Pending Orders</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="stat-card">
                <div class="stat-icon">🌐</div>
                <div class="stat-value">8540</div>
                <div class="stat-label">Online Orders</div>
            </div>
        </div>
    </div>

    <!-- Analytics Row -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Site Analysis</h5>
                    <p class="text-muted mb-3">Overview of Latest Month</p>
                    <div id="chart-container" style="width: 100%; height: 300px;">
                        <!-- Chart akan ditampilkan di sini -->
                        <p class="text-center text-muted mt-5">Chart Analytics</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\mencoba\resources\views/backend/v_beranda/index.blade.php ENDPATH**/ ?>