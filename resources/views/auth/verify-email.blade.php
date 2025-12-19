<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Tosca Bimbel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; min-height: 100vh; display: flex; align-items: center; }
        .verify-card { max-width: 500px; margin: 0 auto; padding: 40px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container">
        <div class="verify-card text-center">
            <i class="fas fa-envelope fa-4x text-primary mb-4"></i>
            <h2>Verifikasi Email</h2>
            <p class="mb-4">Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi email Anda dengan mengklik link yang kami kirim.</p>
            
            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success">
                    Link verifikasi baru telah dikirim ke email Anda.
                </div>
            @endif
            
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Kirim Ulang Email Verifikasi</button>
            </form>
            
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-link text-decoration-none">Logout</button>
            </form>
        </div>
    </div>
</body>
</html>
