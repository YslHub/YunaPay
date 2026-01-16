<!DOCTYPE html>
<html>
<head>
    <title>Peringatan Toko</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">

    <div style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; padding: 20px; border-radius: 10px;">
        <h2 style="color: #d9534f;">⚠️ Peringatan: Toko Dibekukan</h2>

        <p>Halo <strong>{{ $shop->user->name }}</strong>,</p>

        <p>Kami memberitahukan bahwa toko Anda, <strong>{{ $shop->name }}</strong>, telah <span style="color: red; font-weight: bold;">DINONAKTIFKAN</span> sementara oleh Admin YunaPay.</p>

        <p><strong>Alasan umum pembekuan:</strong></p>
        <ul>
            <li>Indikasi penipuan transaksi.</li>
            <li>Melanggar syarat & ketentuan komunitas.</li>
            <li>Laporan dari pengguna lain.</li>
        </ul>

        <p>Segala produk Anda tidak akan muncul di pencarian selama masa hukuman ini.</p>

        <p style="margin-top: 30px;">Jika Anda merasa ini adalah kesalahan, silakan balas email ini atau hubungi Support.</p>

        <hr>
        <p style="font-size: 12px; color: #888;">Tim Keamanan YunaPay</p>
    </div>

</body>
</html>
