<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul ?? 'QR tidak dapat digunakan' }} – Asa Jaya Playground</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --bg-canvas: #EFE1D1;
            --brand-navy: #2d4059;
            --brand-primary: #5B6D92;
        }

        body {
            background-color: var(--bg-canvas);
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="86" height="86" viewBox="0 0 86 86"><rect width="86" height="86" fill="%23EFE1D1"/><g transform="translate(6, 3) rotate(35)"><rect x="-6" y="-2.5" width="12" height="5" rx="2.5" fill="%23EF9B88"/></g><g transform="translate(92, 3) rotate(35)"><rect x="-6" y="-2.5" width="12" height="5" rx="2.5" fill="%23EF9B88"/></g><g transform="translate(6, 89) rotate(35)"><rect x="-6" y="-2.5" width="12" height="5" rx="2.5" fill="%23EF9B88"/></g><g transform="translate(92, 89) rotate(35)"><rect x="-6" y="-2.5" width="12" height="5" rx="2.5" fill="%23EF9B88"/></g><circle cx="47" cy="6" r="3.8" fill="%2384A8E8"/><circle cx="47" cy="92" r="3.8" fill="%2384A8E8"/><circle cx="33" cy="45" r="3.5" fill="%23F3D063"/><rect x="-6" y="62.5" width="12" height="5" rx="2.5" fill="%23C58DE8"/><rect x="80" y="62.5" width="12" height="5" rx="2.5" fill="%23C58DE8"/></svg>');
            background-repeat: repeat;
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .error-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.10);
            padding: 44px 36px 36px;
            max-width: 420px;
            width: 100%;
            text-align: center;
        }

        .error-icon-wrap {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #fef2f2;
            border: 3px solid #fecaca;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            color: #dc2626;
            margin-bottom: 24px;
        }

        .error-title {
            font-weight: 800;
            font-size: 1.3rem;
            color: #1e293b;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .error-desc {
            font-size: 0.95rem;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 32px;
        }

        .brand-footer {
            margin-top: 32px;
            font-size: 0.8rem;
            color: #94a3b8;
            font-weight: 600;
        }

        .brand-footer span {
            color: var(--brand-primary);
            font-weight: 700;
        }

        @media (max-width: 414px) {
            .error-card {
                padding: 36px 24px 28px;
                border-radius: 20px;
            }

            .error-icon-wrap {
                width: 68px;
                height: 68px;
                font-size: 1.9rem;
                margin-bottom: 20px;
            }

            .error-title {
                font-size: 1.15rem;
            }

            .error-desc {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon-wrap">
            <i class="fa-solid fa-qrcode"></i>
        </div>

        <h1 class="error-title">{{ $judul ?? 'QR tidak dapat digunakan' }}</h1>

        <p class="error-desc">
            {{ $pesan ?? 'Meja ini tidak ditemukan atau sedang tidak melayani. Silakan hubungi petugas.' }}
        </p>
    </div>

    <div class="brand-footer">
        <span>Asa Jaya Playground</span>
    </div>
</body>
</html>
