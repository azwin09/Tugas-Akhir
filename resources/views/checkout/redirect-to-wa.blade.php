<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="refresh" content="10;url={{ route('cart.order.confirmation') }}">
    <title>Mengalihkan ke WhatsApp...</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: #f7fafc;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .redirect-box {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            padding: 32px 24px;
            text-align: center;
            max-width: 350px;
        }
        .wa-icon {
            width: 64px;
            margin-bottom: 16px;
            animation: bounce 1.2s infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0);}
            50% { transform: translateY(-10px);}
        }
        .btn-wa {
            display: inline-block;
            margin-top: 18px;
            padding: 10px 24px;
            background: #25d366;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn-wa:hover {
            background: #128c7e;
        }
        .info {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
    <script>
        window.onload = function() {
            window.open("{{ $wa_url }}", "_blank");
        }
    </script>
</head>
<body>
    <div class="redirect-box">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" class="wa-icon">
        <h2>Mengalihkan ke WhatsApp...</h2>
        <div class="info">
            Anda akan diarahkan ke WhatsApp untuk konfirmasi pesanan.<br>
            Jika tidak otomatis, klik tombol di bawah ini.
        </div>
        <a href="{{ $wa_url }}" class="btn-wa" target="_blank">Buka WhatsApp</a>
        <div class="info" style="margin-top:18px;">
            Setelah konfirmasi di WhatsApp, Anda akan diarahkan ke halaman konfirmasi pesanan.
        </div>
    </div>
</body>
</html>