@extends('layouts.app')

@section('title', 'Shah Nawaz | Laravel Developer Portfolio')

@section('content')
<div class="home-page">
    <section class="hero-v3 position-relative overflow-hidden" id="home">
        <div class="hero-bg-shape hero-bg-shape-a"></div>
        <div class="hero-bg-shape hero-bg-shape-b"></div>
        <div class="container hero-shell">
            <div class="row align-items-center g-5 hero-grid">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="badge hero-pill mb-3">Available for Freelance Work</span>
                    <h1 class="display-4 fw-bold text-white mb-3">I Build Fast, Secure, and Modern Laravel Products</h1>
                    <p class="hero-copy mb-4">
                        Hi, I am <strong>Shah Nawaz</strong>. I help startups and businesses launch scalable web apps
                        with clean architecture, polished UI, and maintainable code.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4 justify-content-center justify-content-lg-start">
                        <a href="{{ route('projects') }}" class="btn btn-primary btn-lg px-4 hero-btn">View Projects</a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-4 hero-btn">Book a Call</a>
                    </div>
                    <div class="row g-3 text-center text-lg-start">
                        <div class="col-4">
                            <div class="hero-stat">
                                <div class="hero-stat-value" data-counter="25">0</div>
                                <small>Projects</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="hero-stat">
                                <div class="hero-stat-value" data-counter="2">0</div>
                                <small>Years Exp.</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="hero-stat">
                                <div class="hero-stat-value" data-counter="98">0</div>
                                <small>Client Satisfaction</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="hero-card glass-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small text-uppercase text-secondary">Current Stack</span>
                            <span class="badge text-bg-success">Production Ready</span>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <span class="stack-pill">Laravel</span>
                            <span class="stack-pill">PHP</span>
                            <span class="stack-pill">Livewire</span>
                            <span class="stack-pill">Vue</span>
                            <span class="stack-pill">MySQL</span>
                            <span class="stack-pill">Docker</span>
                            <span class="stack-pill">AWS</span>
                        </div>
                        <pre class="hero-code mb-0"><code>Route::middleware('auth')
    ->prefix('admin')
    ->group(function () {
        Route::resource('projects', ProjectController::class);
    });</code></pre>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-soft home-section">
        <div class="container">
            <div class="text-center section-head" data-aos="fade-up">
                <span class="section-kicker">Quick Access</span>
                <h2 class="fw-bold">Explore Portfolio Pages</h2>
                <p class="text-muted mb-0">Use dedicated pages for detailed information.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-xl-3" data-aos="zoom-in">
                    <a href="{{ route('about') }}" class="text-decoration-none">
                        <article class="skill-card h-100 text-center">
                            <i class="fas fa-user-tie skill-icon mb-3"></i>
                            <h3 class="h5 text-dark">About</h3>
                            <p class="text-muted mb-0">Professional background and approach.</p>
                        </article>
                    </a>
                </div>
                <div class="col-md-6 col-xl-3" data-aos="zoom-in" data-aos-delay="80">
                    <a href="{{ route('skills') }}" class="text-decoration-none">
                        <article class="skill-card h-100 text-center">
                            <i class="fas fa-screwdriver-wrench skill-icon mb-3"></i>
                            <h3 class="h5 text-dark">Skills</h3>
                            <p class="text-muted mb-0">Technical capabilities and proficiency.</p>
                        </article>
                    </a>
                </div>
                <div class="col-md-6 col-xl-3" data-aos="zoom-in" data-aos-delay="160">
                    <a href="{{ route('projects') }}" class="text-decoration-none">
                        <article class="skill-card h-100 text-center">
                            <i class="fas fa-laptop-code skill-icon mb-3"></i>
                            <h3 class="h5 text-dark">Projects</h3>
                            <p class="text-muted mb-0">Case studies and delivered products.</p>
                        </article>
                    </a>
                </div>
                <div class="col-md-6 col-xl-3" data-aos="zoom-in" data-aos-delay="240">
                    <a href="{{ route('contact') }}" class="text-decoration-none">
                        <article class="skill-card h-100 text-center">
                            <i class="fas fa-paper-plane skill-icon mb-3"></i>
                            <h3 class="h5 text-dark">Contact</h3>
                            <p class="text-muted mb-0">Send message and start collaboration.</p>
                        </article>
                    </a>
                </div>
            </div>
            <div class="mt-5 d-flex flex-column flex-sm-row justify-content-center gap-3" data-aos="fade-up">
                <a href="{{ route('projects') }}" class="btn btn-primary btn-lg px-4">View Full Projects</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-lg px-4">Get In Touch</a>
            </div>
        </div>
    </section>

    <section class="home-section home-section-compact">
        <div class="container">
            <div class="inner-card text-center" data-aos="fade-up">
                <h2 class="fw-bold mb-3">Landing Page Simplified</h2>
                <p class="text-muted mb-0">
                    Home page now acts as a clean entry point. Detailed content is available on dedicated pages.
                </p>
            </div>
        </div>
    </section>

    <section class="home-section home-section-mini">
        <div class="container">
            <div class="text-center small text-muted">
                Navigate using top menu: About, Skills, Projects, Contact.
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home-v3.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/home-v3.js') }}"></script>
@endpush
