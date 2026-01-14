<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Futsal - Pesan Lapangan Mudah & Cepat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        .feature-card {
            transition: transform 0.3s;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
        .cta-section {
            background: #f8f9fa;
            padding: 80px 0;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-futbol"></i> Futsal Arena
            </a>
            <div class="ms-auto">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-light">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-light">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">Booking Lapangan Futsal</h1>
            <p class="lead mb-5">Pesan lapangan futsal favoritmu dengan mudah, cepat, dan real-time!</p>
            @guest
            <a href="{{ route('register') }}" class="btn btn-light btn-lg me-3">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
            @else
            <a href="{{ route('booking.create') }}" class="btn btn-light btn-lg">
                <i class="fas fa-calendar-plus"></i> Booking Sekarang
            </a>
            @endguest
        </div>
    </section>

    <!-- Features -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Kenapa Pilih Kami?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                            <h5>Real-Time Booking</h5>
                            <p class="text-muted">Lihat ketersediaan lapangan secara langsung dan booking tanpa antri</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                            <h5>Pembayaran Aman</h5>
                            <p class="text-muted">Berbagai metode pembayaran yang aman dan terpercaya</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-headset fa-3x text-info mb-3"></i>
                            <h5>Customer Support</h5>
                            <p class="text-muted">Tim support siap membantu Anda 24/7</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section text-center">
        <div class="container">
            <h2 class="mb-4">Siap Bermain Futsal?</h2>
            <p class="lead mb-4">Jangan sampai kehabisan slot! Booking sekarang juga.</p>
            @guest
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-rocket"></i> Mulai Booking
            </a>
            @else
            <a href="{{ route('booking.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-calendar-check"></i> Lihat Jadwal
            </a>
            @endguest
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Futsal Arena. All rights reserved.</p>
            <p class="mb-0">
                <i class="fas fa-phone"></i> 081234567890 |
                <i class="fas fa-envelope"></i> info@futsalarena.com
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
