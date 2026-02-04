<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi - Aplikasi Peminjaman Alat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            padding-top: 30px;
            padding-bottom: 30px;
        }
        .policy-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 60px 40px;
            max-width: 800px;
            margin: 0 auto;
        }
        .policy-header {
            background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%);
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #8B6F47;
        }
        .policy-header h1 {
            color: #F5E6D3;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .policy-header p {
            color: #F5E6D3;
            font-size: 0.9rem;
        }
        .policy-content h2 {
            color: #8B6F47;
            font-weight: 700;
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }
        .policy-content p {
            color: #2c3e50;
            line-height: 1.8;
            margin-bottom: 15px;
        }
        .policy-content ul, .policy-content ol {
            color: #2c3e50;
            margin-left: 20px;
            margin-bottom: 15px;
            line-height: 1.8;
        }
        .back-button {
            display: inline-block;
            background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 30px;
        }
        .back-button:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        @media (max-width: 768px) {
            .policy-container {
                padding: 30px 20px;
            }
            .policy-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="policy-container">
        <div class="policy-header">
            <h1>Kebijakan Privasi</h1>
            <p>Aplikasi Peminjaman Alat</p>
        </div>
        <div class="policy-content">
            {!! $policy !!}
        </div>
        <a href="/" class="back-button">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
