<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ClinicMS – Book your doctor appointment easily</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #fff; color: #1e293b; overflow-x: hidden; }
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #dbeafe;
            --secondary: #0f973d;
            --secondary-light: #dcfce7;
            --accent: #f59e0b;
            --dark: #0f172a;
            --gray: #64748b;
            --light-bg: #f8fafc;
        }
        h1, h2, h3, h4, h5, h6 { font-weight: 700; }
        .text-primary { color: var(--primary) !important; }
        .text-secondary { color: var(--secondary) !important; }
        .bg-primary { background: var(--primary) !important; }
        .bg-secondary { background: var(--secondary) !important; }
        .btn-primary-custom {
            background: var(--primary); color: #fff; border: none; padding: 12px 32px;
            border-radius: 50px; font-weight: 600; font-size: 0.95rem;
            transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(37,99,235,0.3);
        }
        .btn-primary-custom:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 8px 25px rgba(37,99,235,0.4); color: #fff; }
        .btn-outline-custom {
            background: transparent; color: var(--primary); border: 2px solid var(--primary);
            padding: 12px 32px; border-radius: 50px; font-weight: 600; font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .btn-outline-custom:hover { background: var(--primary); color: #fff; transform: translateY(-2px); }
        .section-title { font-size: 2.5rem; font-weight: 800; letter-spacing: -0.5px; }
        .section-subtitle { color: var(--gray); font-size: 1.1rem; max-width: 600px; }

        /* Navbar */
        .navbar-premium {
            background: rgba(255,255,255,0.95); backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0,0,0,0.05); padding: 16px 0;
            transition: all 0.3s ease;
        }
        .navbar-premium .brand { font-size: 1.5rem; font-weight: 800; color: var(--dark); }
        .navbar-premium .brand span { color: var(--primary); }
        .navbar-premium .nav-link { font-weight: 500; color: var(--gray); padding: 8px 16px !important; border-radius: 8px; transition: all 0.2s; }
        .navbar-premium .nav-link:hover { color: var(--primary); background: var(--primary-light); }

        /* Hero */
        .hero-section {
            min-height: 100vh; display: flex; align-items: center;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #fef9c3 100%);
            position: relative; overflow: hidden;
        }
        .hero-bg-shape {
            position: absolute; border-radius: 50%; opacity: 0.15;
            animation: float 6s ease-in-out infinite;
        }
        .hero-bg-shape:nth-child(1) { width: 600px; height: 600px; background: var(--primary); top: -200px; right: -200px; animation-delay: 0s; }
        .hero-bg-shape:nth-child(2) { width: 400px; height: 400px; background: var(--secondary); bottom: -100px; left: -100px; animation-delay: 2s; }
        .hero-bg-shape:nth-child(3) { width: 200px; height: 200px; background: var(--accent); top: 40%; left: 10%; animation-delay: 4s; }
        @keyframes float { 0%,100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-30px) rotate(3deg); } }
        .hero-title { font-size: 3.5rem; font-weight: 900; line-height: 1.1; letter-spacing: -1px; }
        .hero-title span { color: var(--primary); }
        .hero-text { font-size: 1.1rem; color: var(--gray); line-height: 1.7; }
        .hero-image-wrapper { position: relative; }
        .hero-image-wrapper img { border-radius: 24px; box-shadow: 0 30px 60px rgba(0,0,0,0.12); transform: perspective(1000px) rotateY(-5deg); transition: transform 0.5s ease; }
        .hero-image-wrapper img:hover { transform: perspective(1000px) rotateY(0deg); }
        .floating-badge {
            position: absolute; background: #fff; border-radius: 16px; padding: 16px 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1); animation: float 5s ease-in-out infinite;
            display: flex; align-items: center; gap: 12px;
        }
        .floating-badge i { font-size: 1.5rem; }
        .floating-badge:nth-child(2) { top: 10%; right: -10%; animation-delay: 1s; }
        .floating-badge:nth-child(3) { bottom: 15%; left: -10%; animation-delay: 3s; }

        /* Features */
        .feature-card {
            background: #fff; border-radius: 20px; padding: 32px 24px;
            border: 1px solid #e2e8f0; transition: all 0.4s ease;
            position: relative; overflow: hidden;
        }
        .feature-card::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px;
            background: var(--primary); transform: scaleX(0); transform-origin: left;
            transition: transform 0.4s ease;
        }
        .feature-card:hover::before { transform: scaleX(1); }
        .feature-card:hover { transform: translateY(-8px); box-shadow: 0 20px 60px rgba(0,0,0,0.08); }
        .feature-icon {
            width: 64px; height: 64px; border-radius: 16px; display: flex;
            align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 20px;
        }

        /* Statistics */
        .stats-section { background: linear-gradient(135deg, var(--dark) 0%, #1e293b 100%); position: relative; overflow: hidden; }
        .stats-section::before {
            content: ''; position: absolute; width: 300px; height: 300px; border-radius: 50%;
            background: rgba(37,99,235,0.1); top: -100px; right: -100px;
        }
        .stat-item { text-align: center; padding: 20px; }
        .stat-number { font-size: 3rem; font-weight: 900; color: #fff; letter-spacing: -1px; }
        .stat-label { color: rgba(255,255,255,0.6); font-size: 1rem; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; }

        /* Doctors */
        .doctor-card {
            background: #fff; border-radius: 20px; overflow: hidden;
            border: 1px solid #e2e8f0; transition: all 0.4s ease;
        }
        .doctor-card:hover { transform: translateY(-8px); box-shadow: 0 20px 60px rgba(0,0,0,0.08); }
        .doctor-card .img-wrapper {
            height: 200px; background: linear-gradient(135deg, var(--primary-light), #e0f2fe);
            display: flex; align-items: center; justify-content: center;
        }
        .doctor-card .img-wrapper .avatar-lg {
            width: 100px; height: 100px; border-radius: 50%; background: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; font-weight: 700; color: var(--primary); box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }
        .doctor-card .card-body { padding: 24px; }
        .doctor-card .rating { color: var(--accent); font-size: 0.85rem; }
        .doctor-card .specialty { color: var(--gray); font-size: 0.9rem; }

        /* Services */
        .service-card {
            background: #fff; border-radius: 20px; padding: 32px 24px; text-align: center;
            border: 1px solid #e2e8f0; transition: all 0.4s ease; cursor: default;
        }
        .service-card:hover { transform: translateY(-8px); box-shadow: 0 20px 60px rgba(0,0,0,0.08); }
        .service-card .icon {
            width: 80px; height: 80px; border-radius: 20px; display: flex;
            align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 20px;
        }

        /* Testimonials */
        .testimonial-card {
            background: #fff; border-radius: 20px; padding: 32px;
            border: 1px solid #e2e8f0; transition: all 0.4s ease;
        }
        .testimonial-card:hover { transform: translateY(-4px); box-shadow: 0 15px 50px rgba(0,0,0,0.06); }
        .testimonial-card .stars { color: var(--accent); font-size: 0.9rem; }
        .testimonial-card .quote { font-style: italic; color: var(--gray); line-height: 1.7; }

        /* FAQ */
        .accordion-item { border: 1px solid #e2e8f0; border-radius: 12px !important; margin-bottom: 12px; overflow: hidden; }
        .accordion-button { font-weight: 600; color: var(--dark); padding: 20px 24px; background: #fff; box-shadow: none !important; }
        .accordion-button:not(.collapsed) { background: var(--primary-light); color: var(--primary); }
        .accordion-button::after { background-size: 16px; }
        .accordion-body { padding: 0 24px 20px; color: var(--gray); }

        /* Contact */
        .contact-section { background: var(--light-bg); }
        .contact-card { background: #fff; border-radius: 20px; padding: 32px; border: 1px solid #e2e8f0; transition: all 0.3s; }
        .contact-card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .contact-card i { font-size: 1.5rem; color: var(--primary); }

        /* Footer */
        .footer { background: var(--dark); color: rgba(255,255,255,0.6); }
        .footer h5 { color: #fff; font-weight: 700; }
        .footer a { color: rgba(255,255,255,0.6); text-decoration: none; transition: color 0.2s; }
        .footer a:hover { color: #fff; }
        .footer .social a {
            width: 40px; height: 40px; border-radius: 10px; background: rgba(255,255,255,0.05);
            display: inline-flex; align-items: center; justify-content: center;
            transition: all 0.3s; font-size: 1rem;
        }
        .footer .social a:hover { background: var(--primary); color: #fff; transform: translateY(-3px); }
        .footer-divider { border-color: rgba(255,255,255,0.08); }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title { font-size: 2.2rem; }
            .section-title { font-size: 1.8rem; }
            .stat-number { font-size: 2rem; }
            .floating-badge { display: none; }
            .hero-section { padding: 80px 0 !important; }
        }
        .rounded-2xl { border-radius: 16px; }
        .shadow-premium { box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-premium fixed-top">
    <div class="container">
        <a class="navbar-brand brand" href="#">Clinic<span>MS</span></a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="fas fa-bars" style="font-size: 1.25rem;"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#doctors">Doctors</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
                <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
            <div class="d-flex gap-2">
                @auth
                @php
                    $user = auth()->user();
                    $dashRoute = 'login';
                    if ($user->hasRole('Admin')) $dashRoute = 'admin.dashboard';
                    elseif ($user->hasRole('Doctor')) $dashRoute = 'doctor.dashboard';
                    elseif ($user->hasRole('Patient')) $dashRoute = 'patient.dashboard';
                @endphp
                <a href="{{ route($dashRoute) }}" class="btn btn-primary-custom btn-sm px-4 py-2" style="font-size: 0.85rem;"><i class="fas fa-th-large me-1"></i> Dashboard</a>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();" class="btn btn-outline-custom btn-sm px-4 py-2" style="font-size: 0.85rem;">Logout</a>
                <form id="logoutForm" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
                @else
                <a href="{{ route('login') }}" class="btn btn-outline-custom btn-sm px-4 py-2" style="font-size: 0.85rem;">Sign In</a>
                <a href="{{ route('register') }}" class="btn btn-primary-custom btn-sm px-4 py-2" style="font-size: 0.85rem;">Get Started</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero-section" style="padding: 120px 0 80px;">
    <div class="hero-bg-shape"></div>
    <div class="hero-bg-shape"></div>
    <div class="hero-bg-shape"></div>
    <div class="container position-relative" style="z-index: 1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-up" data-aos-duration="1000">
                <span class="badge bg-primary-subtle text-primary-emphasis px-4 py-2 rounded-pill mb-3 fw-medium" style="font-size: 0.85rem;">
                    <i class="fas fa-heartbeat me-2"></i> Trusted Healthcare Platform
                </span>
                <h1 class="hero-title mb-4">Book your <span>doctor</span> appointment <span>easily</span></h1>
                <p class="hero-text mb-4">Schedule appointments with trusted doctors in minutes. No more waiting rooms or phone calls — your health journey starts here.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ auth()->check() ? route('patient.appointments.create') : route('register') }}" class="btn btn-primary-custom"><i class="fas fa-calendar-check me-2"></i> Book Appointment</a>
                    <a href="#doctors" class="btn btn-outline-custom"><i class="fas fa-user-md me-2"></i> Find Doctors</a>
                </div>
                <div class="d-flex gap-4 mt-5">
                    <div><h4 class="fw-bold mb-0">10K+</h4><small class="text-muted">Happy Patients</small></div>
                    <div><h4 class="fw-bold mb-0">500+</h4><small class="text-muted">Expert Doctors</small></div>
                    <div><h4 class="fw-bold mb-0">98%</h4><small class="text-muted">Satisfaction</small></div>
                </div>
            </div>
            <div class="col-lg-6 text-center" data-aos="fade-left" data-aos-duration="1000">
                <div class="hero-image-wrapper position-relative d-inline-block">
                    <div class="floating-badge" style="background: #dbeafe;">
                        <div class="avatar-circle bg-primary text-white" style="width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-check-circle" style="font-size: 1.5rem;"></i></div>
                        <div><small class="text-muted">Easy Booking</small><h6 class="mb-0 fw-bold">1-Click Schedule</h6></div>
                    </div>
                    <div class="floating-badge" style="background: #dcfce7;">
                        <div class="avatar-circle bg-secondary text-white" style="width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-user-md" style="font-size: 1.5rem;"></i></div>
                        <div><small class="text-muted">Trusted</small><h6 class="mb-0 fw-bold">Verified Doctors</h6></div>
                    </div>
                    <div style="width: 500px; height: 500px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-light), #e0f2fe); display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="fas fa-stethoscope" style="font-size: 8rem; color: var(--primary); opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section id="features" style="padding: 100px 0; background: #fff;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2 rounded-pill mb-3">Why Choose Us</span>
            <h2 class="section-title">Everything you need for <span class="text-primary">better health</span></h2>
            <p class="section-subtitle mx-auto">We make healthcare accessible, convenient, and secure for everyone.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="0">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto" style="background: #dbeafe; color: #2563eb;"><i class="fas fa-calendar-check"></i></div>
                    <h5 class="fw-bold mb-2">Easy Booking</h5>
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">Book appointments in seconds with our smart scheduling system.</p>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto" style="background: #dcfce7; color: #16a34a;"><i class="fas fa-user-md"></i></div>
                    <h5 class="fw-bold mb-2">Trusted Doctors</h5>
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">All verified professionals with proven credentials and reviews.</p>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto" style="background: #fef3c7; color: #d97706;"><i class="fas fa-shield-alt"></i></div>
                    <h5 class="fw-bold mb-2">Secure Records</h5>
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">Your medical data is encrypted and protected with enterprise security.</p>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto" style="background: #fce7f3; color: #db2777;"><i class="fas fa-headset"></i></div>
                    <h5 class="fw-bold mb-2">24/7 Support</h5>
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">Round-the-clock support team to help you whenever you need.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="stats-section" style="padding: 80px 0;">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="stat-item"><div class="stat-number"><span class="counter" data-target="{{ $stats['doctors'] }}">0</span>+</div><div class="stat-label">Expert Doctors</div></div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-item"><div class="stat-number"><span class="counter" data-target="{{ $stats['patients'] }}">0</span>+</div><div class="stat-label">Happy Patients</div></div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-item"><div class="stat-number"><span class="counter" data-target="{{ $stats['appointments'] }}">0</span>+</div><div class="stat-label">Appointments Done</div></div>
            </div>
        </div>
    </div>
</section>

<!-- Doctors -->
<section id="doctors" style="padding: 100px 0; background: var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2 rounded-pill mb-3">Our Team</span>
            <h2 class="section-title">Meet our <span class="text-primary">expert doctors</span></h2>
            <p class="section-subtitle mx-auto">Highly qualified professionals dedicated to your well-being.</p>
        </div>
        <div class="row g-4">
            @forelse($doctors->take(4) as $doctor)
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="doctor-card">
                    <div class="img-wrapper">
                        <div class="avatar-lg">{{ substr($doctor->user->name ?? 'D', 0, 1) }}</div>
                    </div>
                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1">{{ $doctor->user->name ?? 'Dr. Name' }}</h5>
                        <p class="specialty mb-2">{{ $doctor->specialty ?? 'General' }}</p>
                        <div class="rating mb-3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i> <span class="text-muted" style="font-size: 0.85rem;">4.8</span></div>
                        <a href="{{ auth()->check() ? route('patient.appointments.create') : route('register') }}" class="btn btn-primary-custom btn-sm w-100"><i class="fas fa-calendar-check me-1"></i> Book Now</a>
                    </div>
                </div>
            </div>
            @empty
            @for($i = 0; $i < 4; $i++)
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                <div class="doctor-card">
                    <div class="img-wrapper"><div class="avatar-lg"><i class="fas fa-user-md" style="font-size: 2.5rem; color: var(--primary);"></i></div></div>
                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1">Dr. Specialist</h5>
                        <p class="specialty mb-2">Cardiology</p>
                        <div class="rating mb-3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i> <span class="text-muted" style="font-size: 0.85rem;">5.0</span></div>
                        <a href="{{ auth()->check() ? route('patient.appointments.create') : route('register') }}" class="btn btn-primary-custom btn-sm w-100"><i class="fas fa-calendar-check me-1"></i> Book Now</a>
                    </div>
                </div>
            </div>
            @endfor
            @endforelse
        </div>
    </div>
</section>

<!-- Services -->
<section id="services" style="padding: 100px 0; background: #fff;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2 rounded-pill mb-3">Our Services</span>
            <h2 class="section-title">Comprehensive <span class="text-primary">medical services</span></h2>
            <p class="section-subtitle mx-auto">From routine checkups to specialized treatments, we've got you covered.</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['icon' => 'fa-heart', 'color' => '#dc2626', 'bg' => '#fee2e2', 'title' => 'Cardiology', 'desc' => 'Heart health assessments, ECG, and cardiac care by expert cardiologists.'],
                ['icon' => 'fa-hand-holding-heart', 'color' => '#2563eb', 'bg' => '#dbeafe', 'title' => 'Dermatology', 'desc' => 'Skin care treatments, acne management, and dermatological surgery.'],
                ['icon' => 'fa-tooth', 'color' => '#16a34a', 'bg' => '#dcfce7', 'title' => 'Dental', 'desc' => 'Complete dental care including cleaning, fillings, and orthodontics.'],
                ['icon' => 'fa-child', 'color' => '#d97706', 'bg' => '#fef3c7', 'title' => 'Pediatrics', 'desc' => 'Child healthcare from infancy through adolescence with compassion.'],
                ['icon' => 'fa-brain', 'color' => '#7c3aed', 'bg' => '#ede9fe', 'title' => 'Neurology', 'desc' => 'Brain and nervous system disorders diagnosis and treatment.'],
                ['icon' => 'fa-eye', 'color' => '#0891b2', 'bg' => '#cffafe', 'title' => 'Ophthalmology', 'desc' => 'Eye examinations, vision correction, and surgical procedures.'],
                ['icon' => 'fa-bone', 'color' => '#dc2626', 'bg' => '#fee2e2', 'title' => 'Orthopedics', 'desc' => 'Bone, joint, and muscle treatments with advanced techniques.'],
                ['icon' => 'fa-lungs', 'color' => '#2563eb', 'bg' => '#dbeafe', 'title' => 'Pulmonology', 'desc' => 'Respiratory system care for asthma, COPD, and lung conditions.'],
            ] as $service)
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                <div class="service-card">
                    <div class="icon" style="background: {{ $service['bg'] }}; color: {{ $service['color'] }};"><i class="fas {{ $service['icon'] }}"></i></div>
                    <h5 class="fw-bold mb-2">{{ $service['title'] }}</h5>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">{{ $service['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials -->
<section id="testimonials" style="padding: 100px 0; background: var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2 rounded-pill mb-3">Testimonials</span>
            <h2 class="section-title">What our <span class="text-primary">patients say</span></h2>
            <p class="section-subtitle mx-auto">Real experiences from people who trust us with their health.</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['name' => 'Sarah Johnson', 'role' => 'Patient', 'text' => 'The online booking system saved me so much time. I was seen within minutes of arriving. Highly recommend!', 'avatar' => 'SJ'],
                ['name' => 'Michael Chen', 'role' => 'Patient', 'text' => 'Finding a specialist was so easy. The doctor was incredibly thorough and compassionate. Five stars!', 'avatar' => 'MC'],
                ['name' => 'Emily Rodriguez', 'role' => 'Patient', 'text' => 'I love being able to see my medical records online. The platform is intuitive and secure.', 'avatar' => 'ER'],
            ] as $testimonial)
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="testimonial-card h-100">
                    <div class="stars mb-3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="quote mb-4">"{{ $testimonial['text'] }}"</p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle bg-primary text-white" style="width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">{{ $testimonial['avatar'] }}</div>
                        <div><h6 class="fw-bold mb-0">{{ $testimonial['name'] }}</h6><small class="text-muted">{{ $testimonial['role'] }}</small></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FAQ -->
<section id="faq" style="padding: 100px 0; background: #fff;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2 rounded-pill mb-3">FAQ</span>
            <h2 class="section-title">Frequently asked <span class="text-primary">questions</span></h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="accordion" id="faqAccordion">
                    @foreach([
                        ['q' => 'How do I book an appointment?', 'a' => 'Simply create an account, choose a specialty and doctor, select your preferred date and time, and confirm your booking. You\'ll receive instant confirmation.'],
                        ['q' => 'Can I cancel or reschedule?', 'a' => 'Yes, you can cancel or reschedule appointments from your patient dashboard. Please provide at least 24 hours notice for cancellations.'],
                        ['q' => 'Are my medical records secure?', 'a' => 'Absolutely. We use enterprise-grade encryption and follow HIPAA guidelines to ensure your medical data remains private and secure at all times.'],
                        ['q' => 'How do I pay for my visit?', 'a' => 'We accept multiple payment methods including cash, card, bank transfer, and insurance. Invoices are generated after your appointment.'],
                        ['q' => 'What if I need to see a specialist?', 'a' => 'You can browse specialists by category on our platform. Each doctor\'s profile shows their specialty, qualifications, and available time slots.'],
                    ] as $i => $faq)
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">
                                {{ $faq['q'] }}
                            </button>
                        </h2>
                        <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">{{ $faq['a'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact -->
<section id="contact" class="contact-section" style="padding: 100px 0;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2 rounded-pill mb-3">Contact Us</span>
            <h2 class="section-title">Get in <span class="text-primary">touch</span></h2>
            <p class="section-subtitle mx-auto">We're here to help. Reach out anytime.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="contact-card d-flex align-items-center gap-3">
                    <i class="fas fa-phone"></i>
                    <div><h6 class="fw-bold mb-1">Phone</h6><p class="mb-0 text-muted">+1 (555) 123-4567</p></div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-card d-flex align-items-center gap-3">
                    <i class="fas fa-envelope"></i>
                    <div><h6 class="fw-bold mb-1">Email</h6><p class="mb-0 text-muted">hello@clinicms.com</p></div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="contact-card d-flex align-items-center gap-3">
                    <i class="fas fa-map-marker-alt"></i>
                    <div><h6 class="fw-bold mb-1">Location</h6><p class="mb-0 text-muted">123 Health Ave, Medical City</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer" style="padding: 60px 0 30px;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h3 class="fw-bold mb-3" style="color: #fff;">Clinic<span class="text-primary">MS</span></h3>
                <p style="font-size: 0.9rem;">Modern healthcare management platform connecting patients with trusted doctors. Book appointments, manage records, and take control of your health.</p>
                <div class="social d-flex gap-2 mt-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-4">
                <h5 class="mb-3">Quick Links</h5>
                <div class="d-flex flex-column gap-2" style="font-size: 0.9rem;">
                    <a href="#features">Features</a>
                    <a href="#doctors">Doctors</a>
                    <a href="#services">Services</a>
                    <a href="#faq">FAQ</a>
                </div>
            </div>
            <div class="col-lg-2 col-md-4">
                <h5 class="mb-3">For Patients</h5>
                <div class="d-flex flex-column gap-2" style="font-size: 0.9rem;">
                    <a href="{{ route('register') }}">Register</a>
                    <a href="{{ route('login') }}">Sign In</a>
                    <a href="#">Book Appointment</a>
                    <a href="#">Medical Records</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-4">
                <h5 class="mb-3">Newsletter</h5>
                <p style="font-size: 0.9rem;">Stay updated with health tips and news.</p>
                <div class="input-group">
                    <input type="email" class="form-control" placeholder="Your email" style="border-radius: 10px 0 0 10px; border: none; padding: 12px;">
                    <button class="btn btn-primary-custom" style="border-radius: 0 10px 10px 0; padding: 12px 20px;">Subscribe</button>
                </div>
            </div>
        </div>
        <hr class="footer-divider my-4">
        <div class="row">
            <div class="col text-center">
                <p class="mb-0" style="font-size: 0.85rem;">&copy; {{ date('Y') }} ClinicMS. All rights reserved. Made with <i class="fas fa-heart text-danger"></i> for better healthcare.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ once: true, offset: 50 });

    // Animated counters
    function animateCounters() {
        document.querySelectorAll('.counter').forEach(el => {
            const target = parseInt(el.dataset.target);
            if (!target) { el.textContent = '0'; return; }
            let current = 0;
            const increment = Math.ceil(target / 60);
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) { el.textContent = target; clearInterval(timer); }
                else el.textContent = current;
            }, 25);
        });
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) { animateCounters(); observer.unobserve(entry.target); }
        });
    });
    document.querySelector('.stats-section') && observer.observe(document.querySelector('.stats-section'));

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
</script>
</body>
</html>
