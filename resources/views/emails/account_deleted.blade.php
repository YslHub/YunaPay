<!DOCTYPE html>
<html>
<head>
    <title>Akun Dihapus</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;">
        <h2 style="color: #d9534f;">Akun Anda Telah Dihapus</h2>
        <p>Halo <strong>{{ $userName }}</strong>,</p>
        <p>Kami informasikan bahwa akun Anda di <strong>YunaPay</strong> telah dihapus permanen oleh Administrator.</p>

        <div style="background-color: #f9f9f9; padding: 15px; border-left: 4px solid #d9534f; margin: 20px 0;">
            <strong>Alasan Penghapusan:</strong><br>
            {{ $reason }}
        </div>

        <p>Jika Anda merasa ini adalah kesalahan, silakan hubungi support kami.</p>
        <p style="font-size: 12px; color: #888;">Terima kasih.<br>Admin YunaPay</p>
    </div>
</body>
</html>
