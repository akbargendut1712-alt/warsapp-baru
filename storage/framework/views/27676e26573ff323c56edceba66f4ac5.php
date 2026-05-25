

<?php $__env->startSection('content'); ?>
<div class="contact-page">
    <div class="contact-intro">
        <span class="section-tag">Hubungi Kami</span>
        <h2>Hai! Ada yang bisa kami bantu?</h2>
        <p>Silakan hubungi kami kapan saja untuk pesanan, reservasi, atau pertanyaan tentang menu dan layanan Warso Farm.</p>
    </div>

    <div class="contact-grid">
        <div class="contact-card contact-info">
            <h3>Info Kontak</h3>
            <p>Restoran Warso Farm Bogor hadir untuk memberi suasana nyaman dan rasa hangat dalam setiap hidangan.</p>
            <ul>
            <li><strong>Telepon:</strong> <a href="tel:+6281367787355">+62 813-6778-7355</a></li>
            <li><strong>Email:</strong> <a href="mailto:warsofarm@gmail.com">warsofarm@gmail.com</a></li>
            <li><strong>Alamat:</strong> Jl. K.H. Halimi, Cipelang, Kec. Cijeruk, Kabupaten Bogor, Jawa Barat 16740</li>
            </ul>
            <div class="contact-badges">
                <span>Pesan Antar</span>
                <span>Reservasi</span>
                <span>Customer Support</span>
            </div>
        </div>

        <div class="contact-card contact-form">
            <h3>Kirim Pesan</h3>
            <p>Isi detail pesan Anda dan kami akan membalas secepatnya.</p>
            <form action="mailto:halo@warsofarm.com" method="post" enctype="text/plain">
                <input type="text" name="Nama" placeholder="Nama Anda" required>
                <input type="email" name="Email" placeholder="Email Anda" required>
                <input type="text" name="Subjek" placeholder="Subjek" required>
                <textarea name="Pesan" placeholder="Tulis pesan Anda di sini..." required></textarea>
                <button type="submit">Kirim Pesan</button>
            </form>
            <p class="contact-note">Atau gunakan tombol di bawah jika ingin langsung menelpon atau mengirim email.</p>
            <a href="mailto:halo@warsofarm.com" class="secondary-btn">Kirim Email</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\mencoba\resources\views/contact.blade.php ENDPATH**/ ?>