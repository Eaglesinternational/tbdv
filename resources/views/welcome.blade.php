@extends('layouts.app')
@section('title', 'Tonybede Destiny Builders Venture — Expert Tutoring for Your Child')

@push('head')
<meta name="description" content="Tonybede Destiny Builders Venture connects African parents and diaspora families with qualified tutors for live, personalised tutoring sessions.">
<meta property="og:title" content="Tonybede Destiny Builders Venture">
<meta property="og:description" content="Expert tutoring for your child — live sessions, progress tracking, and secure payments.">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ config('app.url') }}">
<style>
    /* ── Reset container for full-width sections ── */
    .welcome-wrap { margin-left: -1.5rem; margin-right: -1.5rem; }

    /* ── Hero Carousel ── */
    .hero-carousel .carousel-item {
        min-height: 520px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 80px 24px;
        position: relative;
        overflow: hidden;
    }
    .hero-carousel .carousel-item::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(10, 25, 55, 0.65);
        z-index: 1;
    }
    .hero-carousel .carousel-item .hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        transform: scale(1.05);
        transition: transform 8s ease;
        z-index: 0;
    }
    .hero-carousel .carousel-item.active .hero-bg { transform: scale(1); }
    .hero-carousel .hero-content {
        position: absolute;
        inset: 0;
        z-index: 10;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
        padding: 24px;
        pointer-events: none;
    }
    .hero-carousel .hero-content a,
    .hero-carousel .hero-content button {
        pointer-events: all;
    }
    .hero-carousel .hero-content .hero-badge {
        display: inline-block;
        background: rgba(245,158,11,.25);
        color: #fcd34d;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 5px 16px;
        border-radius: 999px;
        margin-bottom: 18px;
        border: 1px solid rgba(245,158,11,.3);
    }
    .hero-carousel .hero-content h1 {
        font-size: clamp(1.6rem, 3.5vw, 2.6rem);
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -.5px;
        text-shadow: 0 2px 16px rgba(0,0,0,.5);
        margin: 0 auto 28px;
        white-space: nowrap;
    }
    .hero-carousel .hero-content p {
        font-size: .95rem;
        line-height: 1.7;
        opacity: .85;
        max-width: 480px;
        margin: 0 auto 28px;
    }
    .hero-carousel .carousel-control-prev,
    .hero-carousel .carousel-control-next {
        width: 44px;
        height: 44px;
        background: rgba(255,255,255,.12);
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255,255,255,.2);
    }
    .hero-carousel .carousel-indicators [data-bs-target] {
        width: 8px; height: 8px;
        border-radius: 50%;
        background: rgba(255,255,255,.4);
        border: none;
        transition: background .3s;
    }
    .hero-carousel .carousel-indicators .active { background: #f59e0b; width: 24px; border-radius: 4px; }

    /* ── Stats bar ── */
    .stats-bar { background: #1a3c6e; color: #fff; padding: 20px 0; }
    .stats-bar .stat-item { text-align: center; padding: 0 24px; }
    .stats-bar .stat-num { font-size: 2rem; font-weight: 800; color: #f59e0b; line-height: 1; transition: color .3s; }
    .stats-bar .stat-label { font-size: .8rem; opacity: .8; text-transform: uppercase; letter-spacing: .5px; }

    /* ── Section titles ── */
    .section-title { font-size: 1.75rem; font-weight: 800; color: #0f172a; }
    .section-subtitle { color: #64748b; font-size: 1rem; }
    .section-pill {
        display: inline-block;
        background: #eff6ff;
        color: #1a3c6e;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        padding: 4px 14px;
        border-radius: 999px;
        margin-bottom: 10px;
    }

    /* ── Feature cards ── */
    .feature-card {
        border: none;
        border-radius: 16px;
        transition: transform .25s, box-shadow .25s;
        overflow: hidden;
    }
    .feature-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,.1) !important; }
    .feature-card .icon-wrap {
        width: 64px; height: 64px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem;
        margin: 0 auto 16px;
    }

    /* ── How it works ── */
    .step-card { border: none; border-radius: 16px; background: #f8fafc; }
    .step-num {
        width: 52px; height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1a3c6e, #2563eb);
        color: #fff;
        font-size: 1.2rem;
        font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 14px;
        box-shadow: 0 4px 14px rgba(26,60,110,.35);
    }
    .step-connector {
        position: absolute;
        top: 26px; left: calc(50% + 26px);
        width: calc(100% - 52px);
        height: 2px;
        background: linear-gradient(90deg, #1a3c6e, #2563eb);
        opacity: .2;
    }

    /* ── Pricing ── */
    .pricing-card { border-radius: 16px; transition: transform .25s, box-shadow .25s; }
    .pricing-card:hover { transform: translateY(-4px); box-shadow: 0 16px 36px rgba(0,0,0,.1) !important; }
    .pricing-card.featured { border: 2px solid #1a3c6e !important; }
    .pricing-badge {
        background: #1a3c6e; color: #fff;
        font-size: .7rem; font-weight: 700;
        letter-spacing: .5px; text-transform: uppercase;
        padding: 4px 12px; border-radius: 999px;
    }

    /* ── Testimonials ── */
    .testimonial-carousel .carousel-item { padding: 0 40px; }
    .testimonial-card {
        border-radius: 20px;
        border: none;
        background: #fff;
        box-shadow: 0 8px 32px rgba(0,0,0,.08);
        max-width: 680px;
        margin: 0 auto;
    }
    .testimonial-avatar {
        width: 56px; height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1a3c6e, #2563eb);
        color: #fff;
        font-size: 1.4rem;
        font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 12px;
    }
    .testimonial-carousel .carousel-control-prev,
    .testimonial-carousel .carousel-control-next {
        width: 40px; height: 40px;
        background: #1a3c6e;
        border-radius: 50%;
        top: 50%; transform: translateY(-50%);
        opacity: 1;
    }
    .testimonial-carousel .carousel-indicators [data-bs-target] {
        width: 8px; height: 8px;
        border-radius: 50%;
        background: #cbd5e1;
        border: none;
    }
    .testimonial-carousel .carousel-indicators .active { background: #1a3c6e; }

    /* ── CTA ── */
    .cta-section {
        background: linear-gradient(135deg, #0f172a, #1a3c6e);
        border-radius: 20px;
        color: #fff;
        padding: 60px 40px;
    }

    /* ── Trust logos ── */
    .trust-bar { background: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; }

    @media (max-width: 767px) {
        .hero-carousel .carousel-item { min-height: 380px; padding: 60px 16px; }
        .stats-bar .stat-item { padding: 8px 12px; }
        .step-connector { display: none; }
        .testimonial-carousel .carousel-item { padding: 0 16px; }
        .cta-section { padding: 40px 20px; }
    }
</style>
@endpush

@section('content')
<div class="welcome-wrap">

    {{-- ═══════════════════════════════════════════
         HERO CAROUSEL
    ═══════════════════════════════════════════ --}}
    <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="hero-bg" style="background-image: url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1400&q=80');"></div>
            </div>
            <div class="carousel-item">
                <div class="hero-bg" style="background-image: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1400&q=80');"></div>
            </div>
            <div class="carousel-item">
                <div class="hero-bg" style="background-image: url('https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=1400&q=80');"></div>
            </div>
        </div>
        {{-- Overlay content sits outside carousel-inner so it never duplicates --}}
        <div class="hero-content">
            <h1>Unlock Your Child&#8217;s Potential</h1>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-5 fw-bold">Sign Up Free</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">Sign In</a>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    {{-- ═══════════════════════════════════════════
         STATS BAR
    ═══════════════════════════════════════════ --}}
    <div class="stats-bar">
        <div class="container">
            <div class="d-flex justify-content-center flex-wrap gap-2">
                <div class="stat-item">
                    <div class="stat-num" data-target="500" data-suffix="+">0+</div>
                    <div class="stat-label">Students Taught</div>
                </div>
                <div class="stat-item" style="border-left:1px solid rgba(255,255,255,.15); border-right:1px solid rgba(255,255,255,.15);">
                    <div class="stat-num" data-target="120" data-suffix="+">0+</div>
                    <div class="stat-label">Verified Tutors</div>
                </div>
                <div class="stat-item" style="border-right:1px solid rgba(255,255,255,.15);">
                    <div class="stat-num" data-target="98" data-suffix="%">0%</div>
                    <div class="stat-label">Satisfaction Rate</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num" data-target="15" data-suffix="+">0+</div>
                    <div class="stat-label">Countries Served</div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5">

        {{-- ═══════════════════════════════════════════
             WHO IS IT FOR
        ═══════════════════════════════════════════ --}}
        <div class="text-center mb-5">
            <span class="section-pill">What We Offer</span>
            <h2 class="section-title">Everything You Need in One Platform</h2>
            <p class="section-subtitle">Built for parents, teachers, and students — seamlessly connected.</p>
        </div>
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrap" style="background:#eff6ff;">👨‍👩‍👧</div>
                        <h5 class="fw-bold mb-2">For Parents</h5>
                        <p class="text-muted small mb-3">Submit tutor requests, track your child's quiz scores and assignments, and communicate directly with assigned teachers — all in one place.</p>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-outline-primary px-4" style="border-color:#1a3c6e; color:#1a3c6e;">Get Started →</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card shadow h-100" style="background:linear-gradient(135deg,#1a3c6e,#2563eb); color:#fff;">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrap" style="background:rgba(255,255,255,.15);">👩‍🏫</div>
                        <h5 class="fw-bold mb-2">For Teachers</h5>
                        <p class="small mb-3" style="opacity:.85;">Register your profile, get matched with students, conduct live classes, upload materials, set quizzes, and receive secure payouts.</p>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-warning px-4 fw-bold">Join as Teacher →</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrap" style="background:#f0fdf4;">🖥️</div>
                        <h5 class="fw-bold mb-2">Live Classes</h5>
                        <p class="text-muted small mb-3">Attend live sessions directly in the app with real-time video, attendance tracking, quizzes, and downloadable materials.</p>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-outline-primary px-4" style="border-color:#1a3c6e; color:#1a3c6e;">Learn More →</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════
             TRUST / FEATURES STRIP
        ═══════════════════════════════════════════ --}}
        <div class="row g-3 mb-5 text-center">
            @foreach([
                ['🔒', 'Secure Payments', 'Flutterwave & Paystack'],
                ['✅', 'Verified Tutors', 'Admin-approved only'],
                ['📊', 'Progress Reports', 'Track every session'],
                ['🌍', 'Global Access', 'Diaspora-friendly'],
                ['🤖', 'AI Assistant', 'Built-in research tool'],
                ['📄', 'Signed Contracts', 'Full transparency'],
            ] as [$icon, $title, $sub])
            <div class="col-6 col-md-2">
                <div class="p-3 rounded-3" style="background:#f8fafc;">
                    <div class="fs-3 mb-1">{{ $icon }}</div>
                    <div class="fw-semibold small" style="color:#0f172a;">{{ $title }}</div>
                    <div class="text-muted" style="font-size:11px;">{{ $sub }}</div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- ═══════════════════════════════════════════
             HOW IT WORKS
        ═══════════════════════════════════════════ --}}
        <div class="text-center mb-4">
            <span class="section-pill">Simple Process</span>
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">From sign-up to live session in just a few steps.</p>
        </div>
        <div class="row g-4 mb-5 text-center position-relative">
            @foreach([
                ['1', '📝', 'Sign Up', 'Create your account as a parent or teacher in under 2 minutes.'],
                ['2', '📋', 'Submit Request', 'Parents submit tutor requests; teachers complete their profiles.'],
                ['3', '🤝', 'Admin Matches', 'Our admin reviews and assigns the best verified teacher.'],
                ['4', '🚀', 'Learn & Grow', 'Live sessions with full tracking, quizzes, and progress reports.'],
            ] as [$num, $icon, $title, $desc])
            <div class="col-md-3 position-relative">
                @if(!$loop->last)
                <div class="step-connector d-none d-md-block"></div>
                @endif
                <div class="card step-card shadow-sm h-100 p-3">
                    <div class="card-body">
                        <div class="step-num">{{ $num }}</div>
                        <div class="fs-2 mb-2">{{ $icon }}</div>
                        <h6 class="fw-bold">{{ $title }}</h6>
                        <p class="text-muted small mb-0">{{ $desc }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- ═══════════════════════════════════════════
             PRICING
        ═══════════════════════════════════════════ --}}
        <div class="text-center mb-4">
            <span class="section-pill">Pricing</span>
            <h2 class="section-title">Simple, Transparent Pricing</h2>
            <p class="section-subtitle">No hidden fees. You agree the rate with the admin before any payment.</p>
        </div>
        <div class="row g-4 justify-content-center mb-5">
            <div class="col-md-4">
                <div class="card pricing-card border-0 shadow-sm h-100 text-center">
                    <div class="card-body p-4">
                        <div class="fs-1 mb-3">📅</div>
                        <h5 class="fw-bold">Per Session</h5>
                        <p class="text-muted small">Pay only for each session completed. Great for flexible schedules.</p>
                        <div class="fw-bold fs-4 mt-3" style="color:#1a3c6e;">Custom Rate</div>
                        <div class="text-muted small mb-3">agreed with admin</div>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary w-100" style="border-color:#1a3c6e; color:#1a3c6e;">Get Started</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card pricing-card featured shadow h-100 text-center">
                    <div class="card-body p-4">
                        <span class="pricing-badge mb-3 d-inline-block">⭐ Most Popular</span>
                        <div class="fs-1 mb-3">📆</div>
                        <h5 class="fw-bold">Per Month</h5>
                        <p class="text-muted small">Fixed monthly rate for consistent, scheduled tutoring. Best value.</p>
                        <div class="fw-bold fs-4 mt-3" style="color:#1a3c6e;">Custom Rate</div>
                        <div class="text-muted small mb-3">agreed with admin</div>
                        <a href="{{ route('register') }}" class="btn w-100 text-white fw-bold" style="background:#1a3c6e;">Get Started</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card pricing-card border-0 shadow-sm h-100 text-center">
                    <div class="card-body p-4">
                        <div class="fs-1 mb-3">📚</div>
                        <h5 class="fw-bold">Per Subject</h5>
                        <p class="text-muted small">One flat rate per subject for the term. Ideal for exam preparation.</p>
                        <div class="fw-bold fs-4 mt-3" style="color:#1a3c6e;">Custom Rate</div>
                        <div class="text-muted small mb-3">agreed with admin</div>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary w-100" style="border-color:#1a3c6e; color:#1a3c6e;">Get Started</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════
             TESTIMONIALS
        ═══════════════════════════════════════════ --}}
        <div class="text-center mb-4">
            <span class="section-pill">Testimonials</span>
            <h2 class="section-title">What Parents & Teachers Say</h2>
            <p class="section-subtitle">Real stories from families and educators on our platform.</p>
        </div>
        @php
            $testimonials = [
                ['A', 'Mrs. Adaeze O.', 'Parent, London', 'My daughter went from failing Maths to scoring 87% in her GCSE mock. The teacher is patient, consistent, and the live sessions are so easy to join.'],
                ['C', 'Mr. Chukwuemeka T.', 'Teacher, Lagos', 'The platform is professional and the admin team is responsive. I get paid on time and the session approval system keeps everything organised.'],
                ['F', 'Mrs. Folake B.', 'Parent, Houston TX', 'As a diaspora parent it was hard to find a trusted tutor back home. TDB matched us with an excellent teacher within days. Highly recommend!'],
                ['E', 'Mr. Emeka D.', 'Teacher, Abuja', 'I love how structured everything is. From contract signing to session scheduling — it is all handled professionally. My students are thriving.'],
            ];
        @endphp
        <div id="testimonialsCarousel" class="carousel slide testimonial-carousel mb-5" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-inner py-3">
                @foreach($testimonials as $i => [$initial, $name, $role, $quote])
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                    <div class="testimonial-card p-4 p-md-5">
                        <div class="testimonial-avatar">{{ $initial }}</div>
                        <div class="text-warning mb-3" style="font-size:1.1rem;">⭐⭐⭐⭐⭐</div>
                        <p class="fst-italic text-muted mb-4" style="font-size:1.05rem; line-height:1.7;">"{{ $quote }}"</p>
                        <div class="fw-bold" style="color:#0f172a;">{{ $name }}</div>
                        <div class="text-muted small">{{ $role }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
            <div class="carousel-indicators position-relative mt-4" style="bottom:unset;">
                @foreach($testimonials as $i => $_)
                <button type="button" data-bs-target="#testimonialsCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}"></button>
                @endforeach
            </div>
        </div>

        {{-- ═══════════════════════════════════════════
             CTA
        ═══════════════════════════════════════════ --}}
        <div class="cta-section text-center">
            <span class="section-pill" style="background:rgba(255,255,255,.1); color:#f59e0b;">Join Today</span>
            <h2 class="fw-bold mt-2 mb-3" style="color:#fff; font-size:2rem;">Ready to Transform Your Child&#8217;s Education?</h2>
            <p style="color:rgba(255,255,255,.75); max-width:520px; margin:0 auto 28px;">Join hundreds of families already learning with Tonybede Destiny Builders Venture. It&#8217;s free to get started.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-5 fw-bold shadow">Create Free Account</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-5">Sign In</a>
            </div>
        </div>

    </div>{{-- /container --}}
</div>{{-- /welcome-wrap --}}
@endsection

@push('scripts')
<script>
(function () {
    var animated = false;
    function countUp() {
        if (animated) return;
        animated = true;
        document.querySelectorAll('.stat-num[data-target]').forEach(function (el) {
            var target = +el.dataset.target;
            var suffix = el.dataset.suffix || '';
            var duration = 1800;
            var start = performance.now();
            function step(now) {
                var progress = Math.min((now - start) / duration, 1);
                var ease = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(ease * target) + suffix;
                if (progress < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        });
    }
    var bar = document.querySelector('.stats-bar');
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries, obs) {
            if (entries[0].isIntersecting) { countUp(); obs.disconnect(); }
        }, { threshold: 0.4 }).observe(bar);
    } else {
        countUp();
    }
})();
</script>
@endpush
