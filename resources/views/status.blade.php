<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dragon Topup - Cek Status Pesanan</title>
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
            margin-bottom: 2rem;
        }

        .app-name {
            font-weight: 800;
            font-size: 2.5rem;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
            background: linear-gradient(to right, #f8b803, #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
        }

        .status-card {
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
            border-radius: 50px;
            color: #fff !important;
            padding: 15px 25px;
            height: auto;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #f8b803;
            box-shadow: 0 0 15px rgba(248, 184, 3, 0.2);
        }

        .btn-search {
            background: linear-gradient(45deg, #f8b803, #e68a00);
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 800;
            color: #000;
            transition: all 0.3s;
        }

        .btn-search:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(248, 184, 3, 0.3);
            color: #000;
        }

        .history-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 12px;
            transition: all 0.2s;
        }

        .history-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(248, 184, 3, 0.3);
        }

        .badge-status {
            padding: 8px 15px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-pending { background: rgba(255, 193, 7, 0.2); color: #ffc107; border: 1px solid #ffc107; }
        .badge-success { background: rgba(40, 167, 69, 0.2); color: #28a745; border: 1px solid #28a745; }
        .badge-failed { background: rgba(220, 53, 69, 0.2); color: #dc3545; border: 1px solid #dc3545; }

        @media (max-width: 576px) {
            .app-name { font-size: 1.8rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-7">
                <!-- App Name -->
                <div class="header-brand">
                    <h1 class="app-name">Dragon Topup</h1>
                    <p class="text-white-50">Lacak Status Pesanan Anda</p>
                </div>

                <!-- Search Card -->
                <div class="status-card">
                    <form action="{{ route('status') }}" method="GET">
                        <div class="form-group mb-0">
                            <label class="small text-white-50 ml-2 mb-2">ID Pemain / Player ID</label>
                            <div class="input-group">
                                <input type="text" name="player_id" class="form-control" placeholder="Masukkan ID Game Anda" value="{{ request('player_id') }}" required>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-search ml-2">
                                        <i class="fas fa-search"></i> CARI
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                @if(request()->has('player_id'))
                    <div class="results-section">
                        <h5 class="mb-4 font-weight-bold ml-1">
                            <i class="fas fa-history mr-2 text-warning"></i> Riwayat Pesanan
                        </h5>

                        @if($histories && count($histories) > 0)
                            @foreach($histories as $history)
                                <div class="history-item">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <div class="font-weight-bold mb-1">
                                                {{ $history->package ? $history->package->name : 'Paket Tidak Diketahui' }}
                                            </div>
                                            <div class="small text-white-50">
                                                <i class="far fa-clock mr-1"></i> {{ $history->created_at->format('d M Y, H:i') }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <span class="badge-status badge-{{ $history->status }}">
                                                {{ ucfirst($history->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-5 status-card">
                                <i class="fas fa-search fa-3x mb-3 text-white-50"></i>
                                <p class="text-white-50">Tidak ada riwayat pesanan untuk ID: <strong>{{ request('player_id') }}</strong></p>
                            </div>
                        @endif
                    </div>
                @endif
                
                <div class="text-center mt-4">
                    <a href="{{ route('home') }}" class="text-white-50 small">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
