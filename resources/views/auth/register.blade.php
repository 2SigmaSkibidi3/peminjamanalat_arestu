<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Aplikasi Peminjaman Alat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #FFFBF7;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }
        .auth-container {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
        }
        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(139, 111, 71, 0.15);
            overflow: hidden;
            border-left: 6px solid #8B6F47;
        }
        .auth-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }
        .auth-form {
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .auth-banner {
            background: #1a1a1a;
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .auth-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: #8B6F47;
        }
        .auth-banner h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .auth-banner p {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        .auth-title {
            font-size: 2.2rem;
            font-weight: 900;
            color: #1a1a1a;
            margin-bottom: 10px;
            font-family: 'Inter', sans-serif;
        }
        .auth-subtitle {
            color: #999;
            font-size: 0.95rem;
            margin-bottom: 30px;
            font-weight: 500;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 8px;
            display: block;
            font-size: 0.95rem;
            text-transform: capitalize;
        }
        .form-control {
            border: 2px solid #F5E6D3;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #FFFBF7;
        }
        .form-control:focus {
            border-color: #8B6F47;
            box-shadow: 0 0 0 0 rgba(139, 111, 71, 0.1);
            background: white;
        }
        .form-check-label {
            color: #666;
            font-size: 0.9rem;
        }
        .auth-button {
            background: #8B6F47;
            border: none;
            color: white;
            padding: 14px 20px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        .auth-button:hover {
            background: #7a5f3f;
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(139, 111, 71, 0.3);
            color: white;
            text-decoration: none;
        }
        .auth-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .auth-footer p {
            color: #666;
            font-size: 0.95rem;
            margin: 0;
        }
        .auth-link {
            color: #8B6F47;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .auth-link:hover {
            color: #1a1a1a;
            text-decoration: underline;
        }
        .validation-error {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .error-list {
            margin: 0;
            padding-left: 20px;
        }
        .error-list li {
            margin: 5px 0;
        }
        .scroll-form {
            max-height: 600px;
            overflow-y: auto;
        }
        .scroll-form::-webkit-scrollbar {
            width: 6px;
        }
        .scroll-form::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .scroll-form::-webkit-scrollbar-thumb {
            background: #8B6F47;
            border-radius: 10px;
        }
        @media (max-width: 768px) {
            .auth-row {
                grid-template-columns: 1fr;
            }
            .auth-banner {
                display: none;
            }
            .auth-form {
                padding: 40px 25px;
            }
            .scroll-form {
                max-height: none;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-row">
                <div class="auth-form">
                    <div class="scroll-form">
                        <h1 class="auth-title">Daftar</h1>
                        <p class="auth-subtitle">Buat akun baru untuk mulai meminjam alat</p>

                        @if ($errors->any())
                            <div class="validation-error">
                                <strong>Error:</strong>
                                <ul class="error-list">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="form-group">
                                <label class="form-label" for="nama">Nama Lengkap</label>
                                <input id="nama" class="form-control @error('nama') is-invalid @enderror" type="text" name="nama" value="{{ old('nama') }}" required autofocus>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="username">Username</label>
                                <input id="username" class="form-control @error('username') is-invalid @enderror" type="text" name="username" value="{{ old('username') }}" required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="email">Email</label>
                                <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="password">Password</label>
                                <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                                <input id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" type="password" name="password_confirmation" required>
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                                <div class="form-check" style="margin-bottom: 20px;">
                                    <input id="terms" name="terms" type="checkbox" class="form-check-input" required>
                                    <label class="form-check-label" for="terms">
                                        Saya setuju dengan <a href="{{ route('terms.show') }}" target="_blank" class="auth-link">Syarat Layanan</a> dan <a href="{{ route('policy.show') }}" target="_blank" class="auth-link">Kebijakan Privasi</a>
                                    </label>
                                </div>
                            @endif

                            <button type="submit" class="auth-button w-100">Daftar</button>
                        </form>

                        <div class="auth-footer">
                            <p>Sudah punya akun? <a class="auth-link" href="{{ route('login') }}">Masuk di sini</a></p>
                        </div>
                    </div>
                </div>
                <div class="auth-banner">
                    <h2>Aplikasi Peminjaman Alat</h2>
                    <p>Kelola peminjaman alat dengan mudah dan cepat</p>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
