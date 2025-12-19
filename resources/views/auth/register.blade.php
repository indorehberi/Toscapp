<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Tosca Bimbel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
        }
        .register-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo i {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 15px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            border-radius: 10px;
            margin-top: 20px;
        }
        .btn-register:hover {
            opacity: 0.9;
            color: white;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .role-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .badge-siswa {
            background-color: #e7f7ef;
            color: #198754;
            border: 2px solid #198754;
        }
        .badge-guru {
            background-color: #e7f1ff;
            color: #0d6efd;
            border: 2px solid #0d6efd;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="register-card">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
                <h2 class="fw-bold">Daftar Akun Baru</h2>
                <p class="text-muted">Pilih peran Anda dalam sistem</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap *</label>
                    <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                </div>

                <!-- Email Address -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email *</label>
                    <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    <small class="text-muted">Email akan digunakan sebagai username login</small>
                </div>

                <!-- Role Selection dengan visual better -->
                <div class="mb-4">
                    <label class="form-label mb-2">Daftar Sebagai *</label>
                    <div class="row">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="role" id="role_siswa" value="siswa" autocomplete="off" 
                                   {{ old('role') == 'siswa' ? 'checked' : '' }} required>
                            <label class="btn btn-outline-success w-100 py-3" for="role_siswa">
                                <i class="fas fa-user-graduate fa-2x mb-2"></i><br>
                                <span class="fw-bold">SISWA</span><br>
                                <small class="text-muted">Peserta Bimbel</small>
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="role" id="role_guru" value="guru" autocomplete="off"
                                   {{ old('role') == 'guru' ? 'checked' : '' }}>
                            <label class="btn btn-outline-primary w-100 py-3" for="role_guru">
                                <i class="fas fa-chalkboard-teacher fa-2x mb-2"></i><br>
                                <span class="fw-bold">GURU</span><br>
                                <small class="text-muted">Pengajar</small>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password *</label>
                    <input id="password" type="password" name="password" class="form-control" required>
                    <small class="text-muted">Minimal 8 karakter</small>
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password *</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                </div>

                <!-- Note -->
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <small>
                        <strong>Catatan:</strong> Akun harus diaktivasi oleh admin terlebih dahulu sebelum dapat digunakan.
                        Password akan dikirim ke email Anda setelah aktivasi.
                    </small>
                </div>

                <button type="submit" class="btn btn-register">
                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                </button>

                <div class="login-link mt-3">
                    <p class="mb-2">Sudah punya akun?</p>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-sign-in-alt me-2"></i>Login di sini
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
