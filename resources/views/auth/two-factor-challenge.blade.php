<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two Factor Challenge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: #FFFBF7; min-height: 100vh; display: flex; align-items: center; padding: 20px; }
        .container-center { max-width: 450px; margin: auto; }
        .card { border: none; border-radius: 16px; box-shadow: 0 20px 60px rgba(139, 111, 71, 0.15); border-left: 5px solid #8B6F47; }
        .card-header { background: #1a1a1a; color: white; border: none; padding: 30px 20px; text-align: center; border-radius: 16px 16px 0 0; border-top: 4px solid #8B6F47; }
        .card-header h3 { margin: 0; font-weight: 700; }
        .form-label { color: #1a1a1a; font-weight: 700; }
        .form-control { border: 2px solid #F5E6D3; border-radius: 10px; padding: 12px 15px; transition: all 0.3s ease; font-size: 1.2rem; letter-spacing: 2px; text-align: center; background: #FFFBF7; }
        .form-control:focus { border-color: #8B6F47; box-shadow: 0 0 0 0 rgba(139, 111, 71, 0.1); background: white; }
        .btn-primary { background: #8B6F47; border: none; border-radius: 10px; padding: 12px 20px; font-weight: 700; transition: all 0.3s ease; }
        .btn-primary:hover { background: #7a5f3f; transform: translateY(-4px); box-shadow: 0 12px 30px rgba(139, 111, 71, 0.3); }
        .text-muted { font-size: 0.95rem; }
        .alert { border-radius: 8px; border: none; }
        .toggle-link { color: #8B6F47; cursor: pointer; text-decoration: underline; }
        .toggle-link:hover { color: #6b5a3c; }
    </style>
</head>
<body>
    <div class="container-center">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-shield-alt me-2"></i>Two Factor Authentication</h3>
            </div>
            <div class="card-body p-4" x-data="{ recovery: false }">
                <div x-show="!recovery">
                    <p class="text-muted mb-4 text-center">Masukkan kode autentikasi dari aplikasi authenticator Anda.</p>
                </div>
                <div x-show="recovery">
                    <p class="text-muted mb-4 text-center">Masukkan salah satu kode pemulihan darurat Anda.</p>
                </div>
                
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Kesalahan!</strong>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('two-factor.login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" x-text="recovery ? 'Recovery Code' : 'Authentication Code'"></label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror @error('recovery_code') is-invalid @enderror" id="code" name="code" x-ref="code" x-show="!recovery" inputmode="numeric" required autofocus>
                        <input type="text" class="form-control @error('recovery_code') is-invalid @enderror" id="recovery_code" name="recovery_code" x-ref="recovery_code" x-show="recovery" required>
                        @error('code')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        @error('recovery_code')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mb-2">Log in</button>
                </form>

                <div class="text-center">
                    <button type="button" class="toggle-link" @click="recovery = !recovery; $nextTick(() => { recovery ? $refs.recovery_code.focus() : $refs.code.focus() })">
                        <span x-text="recovery ? 'Use authentication code' : 'Use recovery code'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
