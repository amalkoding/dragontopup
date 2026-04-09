<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dragon Topup - Isi Saldo</title>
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
            padding: 40px 0;
        }

        .header-brand {
            text-align: center;
            margin-bottom: 3rem;
        }

        .app-name {
            font-weight: 800;
            font-size: 3rem;
            letter-spacing: 3px;
            margin-bottom: 0.5rem;
            background: linear-gradient(to right, #f8b803, #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 30px;
            margin-bottom: 2rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #fff !important;
            padding: 15px;
            height: auto;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #f8b803;
            box-shadow: 0 0 15px rgba(248, 184, 3, 0.2);
        }

        .warning-note {
            background: rgba(255, 193, 7, 0.1);
            border: 1px dashed #ffc107;
            border-radius: 12px;
            padding: 15px;
            color: #ffc107;
            font-size: 0.9rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
        }

        .section-title {
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        .section-title i {
            color: #f8b803;
            margin-right: 12px;
        }

        .package-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 15px;
            margin-bottom: 3rem;
        }

        .package-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .package-card:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(248, 184, 3, 0.5);
            transform: translateY(-5px);
        }

        .package-card.selected {
            background: rgba(248, 184, 3, 0.15);
            border-color: #f8b803;
            box-shadow: 0 0 20px rgba(248, 184, 3, 0.2);
        }

        .package-card.selected::after {
            content: '\f058';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            top: 10px;
            right: 10px;
            color: #f8b803;
            font-size: 1.2rem;
        }

        /* Payment Method Styles */
        .payment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 12px;
            margin-bottom: 2rem;
        }

        .payment-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 12px;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
        }

        .payment-card:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(248, 184, 3, 0.5);
        }

        .payment-card.selected {
            background: rgba(248, 184, 3, 0.15);
            border-color: #f8b803;
            box-shadow: 0 0 15px rgba(248, 184, 3, 0.2);
        }

        .payment-card img {
            width: 100%;
            height: 35px;
            object-fit: contain;
            margin-bottom: 8px;
            filter: brightness(1);
        }

        .payment-name {
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .payment-fee {
            font-size: 0.7rem;
            color: #f8b803;
        }

        .package-card img {
            width: 50px;
            height: 50px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .package-name {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .package-chips {
            font-size: 0.8rem;
            color: #f8b803;
            margin-bottom: 4px;
        }

        .package-price {
            font-weight: 700;
            font-size: 1rem;
        }

        .btn-submit {
            background: linear-gradient(45deg, #f8b803, #e68a00);
            border: none;
            border-radius: 50px;
            padding: 18px;
            font-weight: 800;
            font-size: 1.2rem;
            color: #000;
            width: 100%;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 2rem;
        }

        .btn-submit:hover:not(:disabled) {
            transform: scale(1.02);
            box-shadow: 0 10px 30px rgba(248, 184, 3, 0.4);
            color: #000;
        }

        .btn-submit:disabled {
            opacity: 0.5;
            filter: grayscale(1);
            cursor: not-allowed;
        }

        @media (max-width: 576px) {
            .app-name { font-size: 2.2rem; }
            .package-grid { grid-template-columns: repeat(2, 1fr); }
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
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <!-- App Name -->
                <div class="header-brand">
                    <h1 class="app-name">Dragon Topup</h1>
                    <p class="text-white-50">Solusi Top-up Game Tercepat & Aman</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 rounded shadow mb-4 pl-4" style="background: linear-gradient(45deg, #28a745, #1e7e34); color: #fff;">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                        <button type="button" class="close text-white" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 rounded shadow mb-4 pl-4" style="background: linear-gradient(45deg, #dc3545, #bd2130); color: #fff;">
                        <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
                        <button type="button" class="close text-white" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                <form action="{{ route('topup.store') }}" method="POST" id="topupForm">
                    @csrf
                    <input type="hidden" name="topup_package_id" id="selected_package_id">
                    <input type="hidden" name="payment_method" id="selected_payment_method">

                    <!-- Data User Card -->
                    <div class="form-card">
                        <div class="section-title">
                            <i class="fas fa-id-card"></i> 1. Masukkan Data Pemain
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="small text-white-50">ID Pemain / Player ID</label>
                                <input type="text" name="player_id" class="form-control" placeholder="Masukkan ID Game" value="{{ old('player_id') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small text-white-50">Nomor WhatsApp</label>
                                <input type="text" name="wa_number" class="form-control" placeholder="08XXXXXXXXXX" value="{{ old('wa_number') }}" required>
                            </div>
                        </div>
                        
                        <!-- Warning Note -->
                        <div class="warning-note">
                            <i class="fas fa-exclamation-triangle mr-3 fa-2x"></i>
                            <div>
                                <strong>PENTING:</strong> Pastikan ID Pemain dan Nomor WhatsApp yang Anda masukkan sudah benar. Kami tidak bertanggung jawab atas kesalahan pengisian data.
                            </div>
                        </div>
                    </div>

                    <!-- Package Selection -->
                    <div class="form-card p-0 mb-5" style="background: transparent; border: none; box-shadow: none;">
                        <div class="section-title">
                            <i class="fas fa-box-open"></i> 2. Pilih Nominal Topup
                        </div>
                        <div class="package-grid">
                            @foreach($packages as $package)
                                <div class="package-card" onclick="selectPackage({{ $package->id }}, this)">
                                    @if($package->image)
                                        <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($package->name) }}&background=f8b803&color=000" alt="Package">
                                    @endif
                                    <div class="package-name">{{ $package->name }}</div>
                                    <div class="package-chips">{{ number_format($package->chip_amount, 0, ',', '.') }} Chips</div>
                                    <div class="package-price">Rp {{ number_format($package->price, 0, ',', '.') }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Payment Method Selection -->
                    <div class="form-card p-0" style="background: transparent; border: none; box-shadow: none;">
                        <div class="section-title">
                            <i class="fas fa-credit-card"></i> 3. Pilih Metode Pembayaran
                        </div>
                        <div class="payment-grid">
                            @forelse($paymentMethods as $method)
                                <div class="payment-card" onclick="selectPayment('{{ $method['code'] }}', this)">
                                    <img src="{{ $method['image'] }}" alt="{{ $method['name'] }}">
                                    <div class="payment-name" title="{{ $method['name'] }}">{{ $method['name'] }}</div>
                                    <div class="payment-fee">+ Rp {{ number_format($method['fee'], 0, ',', '.') }} fee</div>
                                </div>
                            @empty
                                <div class="col-12 text-center text-white-50">
                                    <p>Metode pembayaran tidak tersedia saat ini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit" id="submitBtn" disabled>
                        TOPUP SEKARANG
                    </button>
                    
                    <div class="text-center mt-4">
                        <a href="{{ route('home') }}" class="text-white-50 small">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Menu Utama
                        </a>
                    </div>
                </form>
            </div>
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
    
    <script>
        function selectPackage(id, element) {
            $('.package-card').removeClass('selected');
            $(element).addClass('selected');
            $('#selected_package_id').val(id);
            checkSelections();

            // Smooth scroll to payment methods
            $('html, body').animate({
                scrollTop: $(".payment-grid").offset().top - 200
            }, 500);
        }

        function selectPayment(code, element) {
            $('.payment-card').removeClass('selected');
            $(element).addClass('selected');
            $('#selected_payment_method').val(code);
            checkSelections();
        }

        function checkSelections() {
            const packageId = $('#selected_package_id').val();
            const paymentMethod = $('#selected_payment_method').val();
            
            if (packageId && paymentMethod) {
                $('#submitBtn').prop('disabled', false);
            } else {
                $('#submitBtn').prop('disabled', true);
            }
        }
    </script>
</body>
</html>
