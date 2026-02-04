<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: #FFFBF7; min-height: 100vh; display: flex; align-items: center; padding: 20px; }
        .container-center { max-width: 450px; margin: auto; }
        .card { border: none; border-radius: 16px; box-shadow: 0 20px 60px rgba(139, 111, 71, 0.15); border-left: 5px solid #8B6F47; }
        .card-header { background: #1a1a1a; color: white; border: none; padding: 30px 20px; text-align: center; border-radius: 16px 16px 0 0; border-top: 4px solid #8B6F47; }
        .card-header h3 { margin: 0; font-weight: 700; }
        .text-muted { font-size: 0.95rem; }
        .btn-primary { background: #8B6F47; border: none; border-radius: 10px; font-weight: 700; transition: all 0.3s ease; }
        .btn-primary:hover { background: #7a5f3f; transform: translateY(-4px); box-shadow: 0 12px 30px rgba(139, 111, 71, 0.3); }
        .btn-secondary { background-color: #999; border: none; border-radius: 10px; font-weight: 700; transition: all 0.3s ease; color: white; }
        .btn-secondary:hover { background-color: #777; transform: translateY(-4px); }
        .alert { border-radius: 8px; border: none; }
    </style>
</head>
<body>
    <div class="container-center">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-envelope me-2"></i>Verify Email</h3>
            </div>
            <div class="card-body p-4">
                <p class="text-muted mb-4 text-center">Terima kasih telah mendaftar! Silakan verifikasi email Anda dengan mengklik link yang telah kami kirimkan. Jika Anda tidak menerima email, kami akan dengan senang hati mengirimkannya kembali.</p>
                
                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Link verifikasi baru telah dikirim ke email Anda.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('verification.send') }}" class="mb-2">
                    @csrf
                    <button type="submit" class="btn btn-primary w-100">Resend Verification Email</button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="mb-2">
                    @csrf
                    <button type="submit" class="btn btn-secondary w-100">Log Out</button>
                </form>

                <div class="text-center">
                    <a href="{{ route('profile.show') }}" class="text-decoration-none" style="color: #8B6F47; font-size: 0.95rem;">Edit Profile</a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
