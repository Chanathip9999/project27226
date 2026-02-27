<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="Content-Language" content="th">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'โรงแรมของเรา - จองห้องพักออนไลน์')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Custom CSS for animations -->
    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fade-in-up {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        
        .animate-fade-in {
            animation: fade-in 0.8s ease-out;
        }
        
        .animate-fade-in-up {
            animation: fade-in-up 0.8s ease-out 0.3s;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1553115310-52544c79b9de.webp') center/cover;
            background-size: cover;
            opacity: 0.3;
            z-index: 0;
        }
        
        .backdrop-blur-sm {
            backdrop-filter: blur(8px);
        }
        
        .text-shadow {
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1.125rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .btn-lg:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .form-control-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1.125rem;
            border-radius: 0.5rem;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .form-control-lg:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        
        .text-gray-700 {
            color: #374151;
        }
        
        .text-gray-800 {
            color: #1f2937;
        }
        
        .shadow-2xl {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .shadow-lg {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.06);
        }
        
        /* Thai Font Support - FORCE THAI FONT */
        * {
            font-family: 'Kanit', sans-serif !important;
        }
        
        html, body {
            font-family: 'Kanit', sans-serif !important;
        }
        
        body {
            font-family: 'Kanit', sans-serif !important;
        }
        
        .thai-text {
            font-family: 'Kanit', sans-serif !important;
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Kanit', sans-serif !important;
            font-weight: 600;
        }
        
        .navbar-brand {
            font-family: 'Kanit', sans-serif !important;
            font-weight: 700;
        }
        
        .form-control, .form-select {
            font-family: 'Kanit', sans-serif !important;
        }
        
        .btn {
            font-family: 'Kanit', sans-serif !important;
        }
        
        .card, .alert, .badge {
            font-family: 'Kanit', sans-serif !important;
        }
        
        .dropdown-item, .nav-link {
            font-family: 'Kanit', sans-serif !important;
        }
        
        /* Additional Thai font fixes */
        .text-thai {
            font-family: 'Kanit', sans-serif !important;
            font-weight: 500;
        }
        
        .hero-section h1 {
            font-family: 'Kanit', sans-serif !important;
            font-weight: 700;
            font-size: 3.5rem;
        }
        
        .hero-section p {
            font-family: 'Kanit', sans-serif !important;
            font-weight: 400;
            font-size: 1.25rem;
        }
        
        .form-label {
            font-family: 'Kanit', sans-serif !important;
            font-weight: 500;
        }
        
        .btn-lg {
            font-family: 'Kanit', sans-serif !important;
            font-weight: 600;
        }
        
        /* Override Bootstrap */
        .navbar {
            font-family: 'Kanit', sans-serif !important;
        }
        
        .container {
            font-family: 'Kanit', sans-serif !important;
        }
        
        .row {
            font-family: 'Kanit', sans-serif !important;
        }
        
        .col-md-1, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-md-8, .col-md-9, .col-md-10, .col-md-11, .col-md-12 {
            font-family: 'Kanit', sans-serif !important;
        }
        
        .table {
            font-family: 'Kanit', sans-serif !important;
        }
        
        .table th, .table td {
            font-family: 'Kanit', sans-serif !important;
        }
        
        /* Custom colors for admin button */
        .bg-red-600 {
            background-color: #dc2626 !important;
        }
        
        .text-yellow-300 {
            color: #fde047 !important;
        }
        
        .text-danger {
            color: #dc2626 !important;
        }
        
        .shadow-lg {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.06) !important;
        }
    </style>
</head>

<body class="bg-light thai-text">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="bi bi-building me-2"></i>โรงแรมของเรา
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            <i class="bi bi-house me-1"></i>หน้าแรก
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/customer/rooms">
                            <i class="bi bi-door-open me-1"></i>ห้องพัก
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/customer/calendar">
                            <i class="bi bi-calendar-week me-1"></i>ปฏิทิน
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/customer/my-bookings">
                            <i class="bi bi-calendar-check me-1"></i>การจองของฉัน
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person me-1"></i>บัญชี
                        </a>
                        <ul class="dropdown-menu">
                            @guest
                                <li><a class="dropdown-item" href="/login">เข้าสู่ระบบ</a></li>
                                <li><a class="dropdown-item" href="/register">สมัครสมาชิก</a></li>
                            @else
                                <li><a class="dropdown-item" href="/dashboard">แผงควบคุม</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/admin" target="_blank">
                                    <i class="bi bi-gear me-2"></i>เข้าสู่ระบบแอดมิน
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/logout">ออกจากระบบ</a></li>
                            @endguest
                        </ul>
                    </li>
                </ul>
                
                <!-- ปุ่มแอดมินขวาสุด -->
                <div class="d-flex">
                    <a class="btn btn-danger btn-sm" href="/admin" target="_blank" title="เข้าสู่ระบบแอดมิน">
                        <i class="bi bi-shield-lock me-1"></i>แอดมิน
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    @yield('hero')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="bi bi-building me-2"></i>โรงแรมของเรา</h5>
                    <p class="text-muted">จองห้องพักออนไลน์ได้อย่างสะดวกสบาย พร้อมบริการคุณภาพ</p>
                    <p class="small text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        หน้านี้สำหรับลูกค้าทั่วไป | 
                        <a href="/admin" class="text-white" target="_blank">เข้าสู่ระบบแอดมิน</a>
                    </p>
                </div>
                <div class="col-md-3">
                    <h6>เมนูลัด</h6>
                    <ul class="list-unstyled">
                        <li><a href="/" class="text-muted text-decoration-none">หน้าแรก</a></li>
                        <li><a href="/customer/rooms" class="text-muted text-decoration-none">ห้องพัก</a></li>
                        <li><a href="/customer/calendar" class="text-muted text-decoration-none">ปฏิทิน</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>ติดต่อเรา</h6>
                    <p class="text-muted">
                        <i class="bi bi-telephone me-2"></i>02-123-4567<br>
                        <i class="bi bi-envelope me-2"></i>info@hotel.com<br>
                        <i class="bi bi-geo-alt me-2"></i>กรุงเทพฯ
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center text-muted">
                <small>&copy; 2026 โรงแรมของเรา. สงวนลิขสิทธิ์. | 
                    <i class="bi bi-shield-lock me-1"></i>สำหรับลูกค้า | 
                    <a href="/admin" class="text-muted" target="_blank">แอดมินเข้าที่นี่</a>
                </small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
