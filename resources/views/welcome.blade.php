<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dragon Topup - Solusi Top-up Tercepat</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 450px;
            text-align: center;
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid #f8b803;
            box-shadow: 0 0 20px rgba(248, 184, 3, 0.4);
            margin-bottom: 1.5rem;
            object-fit: cover;
        }

        .app-name {
            font-weight: 800;
            font-size: 2.2rem;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
            background: linear-gradient(to right, #f8b803, #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
        }

        .tagline {
            font-weight: 300;
            color: #ccc;
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        .link-tree-btn {
            display: block;
            width: 100%;
            padding: 16px;
            margin-bottom: 15px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none !important;
        }

        .link-tree-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
            border-color: #f8b803;
            color: #f8b803;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .link-tree-btn i {
            margin-right: 10px;
        }

        .link-tree-btn.primary {
            background: linear-gradient(45deg, #f8b803, #e68a00);
            border: none;
            color: #000;
        }

        .link-tree-btn.primary:hover {
            box-shadow: 0 10px 20px rgba(248, 184, 3, 0.4);
            color: #000;
            transform: scale(1.05);
        }

        .footer {
            margin-top: 3rem;
            font-size: 0.9rem;
            color: #888;
        }

        .social-icons a {
            color: #fff;
            font-size: 1.5rem;
            margin: 0 10px;
            transition: color 0.3s;
        }

        .social-icons a:hover {
            color: #f8b803;
        }

        /* Floating Button */
        .fab-container {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 999;
        }

        .fab-button {
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, #f8b803, #e68a00);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000;
            font-size: 1.5rem;
            box-shadow: 0 10px 25px rgba(248, 184, 3, 0.4);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none !important;
        }

        .fab-button:hover {
            transform: scale(1.1) rotate(15deg);
            color: #000;
            box-shadow: 0 15px 30px rgba(248, 184, 3, 0.6);
        }

        .fab-label {
            position: absolute;
            right: 75px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.8);
            color: #fff;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 0.85rem;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }

        .fab-container:hover .fab-label {
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Placeholder Image using UI Avatars for consistent "Dragon" branding -->
        <img src="https://ui-avatars.com/api/?name=Dragon+Topup&background=f8b803&color=000&size=200" alt="Dragon Topup Logo" class="profile-img">
        
        <h1 class="app-name">Dragon Topup</h1>
        <p class="tagline">Tempat Top-up Terpercaya & Instan</p>

        <div class="links mt-4">
            <a href="{{ route('topup') }}" class="link-tree-btn primary">
                <i class="fas fa-gamepad"></i> Topup Sekarang
            </a>
            
            <a href="https://wa.me/6283176377697" target="_blank" class="link-tree-btn">
                <i class="fab fa-whatsapp"></i> Bongkar Chip
            </a>

            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="mt-4 d-inline-block text-white-50" style="font-size: 0.85rem">
                    <i class="fas fa-user-lock"></i> Staff Login
                </a>
            @endif
        </div>

        <div class="footer">
            &copy; 2026 Dragon Topup. Powered by IGO.
        </div>
    </div>

    <!-- Floating status button -->
    <div class="fab-container">
        <span class="fab-label">Cek Status Pesanan</span>
        <a href="{{ route('status') }}" class="fab-button">
            <i class="fas fa-history"></i>
        </a>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
