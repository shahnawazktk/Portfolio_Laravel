@extends('layouts.app')

@section('title', 'About | Shah Nawaz')

@section('content')
<section class="inner-page about-page py-5">
    <div class="container py-5">
        <div class="row align-items-center g-4 about-hero">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="inner-kicker">About Me</span>
                <h1 class="fw-bold mb-3">Junior Laravel Developer focused on business outcomes</h1>
                <p class="text-muted">
                    I build maintainable web products with Laravel, modern frontend stacks, and scalable architecture.
                    My approach aligns engineering quality with delivery speed so your product keeps shipping safely.
                </p>
                <p class="text-muted mb-4">
                    I work with startups and growing businesses to convert product ideas into secure, high-performing apps
                    with clear milestones and measurable impact.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('projects') }}" class="btn btn-primary px-4">View Case Studies</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-primary px-4">Book Strategy Call</a>
                    <a href="{{ route('cv.customize') }}" class="btn btn-outline-light px-4">Customize and Download CV</a>
                </div>
            </div>
            <div class="col-lg-5" data-aos="fade-left">
                <div class="inner-card about-highlight h-100">
                    <h2 class="h5 mb-3">Core strengths</h2>
                    <ul class="list-unstyled feature-list mb-4">
                        <li><i class="fas fa-check-circle"></i> Domain-driven Laravel architecture and APIs</li>
                        <li><i class="fas fa-check-circle"></i> Query optimization and performance budgets</li>
                        <li><i class="fas fa-check-circle"></i> Testable code, CI checks, and release discipline</li>
                        <li><i class="fas fa-check-circle"></i> Product-focused collaboration with stakeholders</li>
                    </ul>
                    <div class="about-availability d-flex align-items-center gap-2">
                        <span class="about-dot"></span>
                        <span>Available for contract and long-term product roles</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-4" data-aos="fade-up">
            <div class="col-6 col-md-3">
                <article class="inner-card about-metric h-100 text-center">
                    <div class="about-metric-value" data-counter="25">0</div>
                    <p class="mb-0 small text-muted">Projects Delivered</p>
                </article>
            </div>
            <div class="col-6 col-md-3">
                <article class="inner-card about-metric h-100 text-center">
                    <div class="about-metric-value" data-counter="2">0</div>
                    <p class="mb-0 small text-muted">Years Experience</p>
                </article>
            </div>
            <div class="col-6 col-md-3">
                <article class="inner-card about-metric h-100 text-center">
                    <div class="about-metric-value" data-counter="15">0</div>
                    <p class="mb-0 small text-muted">Average Ship Cycles</p>
                </article>
            </div>
            <div class="col-6 col-md-3">
                <article class="inner-card about-metric h-100 text-center">
                    <div class="about-metric-value" data-counter="98">0</div>
                    <p class="mb-0 small text-muted">Client Satisfaction</p>
                </article>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-lg-6" data-aos="fade-up">
                <article class="inner-card h-100">
                    <h2 class="h5 mb-4">Delivery Workflow</h2>
                    <div class="about-timeline">
                        <div class="about-timeline-item">
                            <h3 class="h6 mb-1">Discovery and architecture planning</h3>
                            <p class="small text-muted mb-0">Clarify goals, map data model, and define system boundaries.</p>
                        </div>
                        <div class="about-timeline-item">
                            <h3 class="h6 mb-1">MVP implementation with quality gates</h3>
                            <p class="small text-muted mb-0">Ship iteratively with tests, code reviews, and risk controls.</p>
                        </div>
                        <div class="about-timeline-item">
                            <h3 class="h6 mb-1">Performance and security hardening</h3>
                            <p class="small text-muted mb-0">Optimize SQL, caching, queues, and production reliability.</p>
                        </div>
                        <div class="about-timeline-item">
                            <h3 class="h6 mb-1">Scale and maintenance roadmap</h3>
                            <p class="small text-muted mb-0">Introduce observability, CI/CD, and predictable delivery cadence.</p>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <article class="inner-card h-100">
                    <h2 class="h5 mb-3">Architecture Toolkit</h2>
                    <p class="text-muted small mb-3">Switch categories to review my implementation focus.</p>
                    <div class="d-flex flex-wrap gap-2 about-tabs mb-3" role="tablist" aria-label="Toolkit categories">
                        <button class="about-tab is-active" type="button" data-about-tab="backend">Backend</button>
                        <button class="about-tab" type="button" data-about-tab="frontend">Frontend</button>
                        <button class="about-tab" type="button" data-about-tab="infra">Infra</button>
                    </div>
                    <div class="about-tab-panel is-active" data-about-panel="backend">
                        <div class="d-flex flex-wrap gap-2">
                            <span class="small-tag">Laravel 10/11</span>
                            <span class="small-tag">REST APIs</span>
                            <span class="small-tag">Service Layer</span>
                            <span class="small-tag">Queue Jobs</span>
                            <span class="small-tag">Auth and Policies</span>
                            <span class="small-tag">PHPUnit</span>
                        </div>
                    </div>
                    <div class="about-tab-panel" data-about-panel="frontend">
                        <div class="d-flex flex-wrap gap-2">
                            <span class="small-tag">Blade Components</span>
                            <span class="small-tag">Bootstrap 5</span>
                            <span class="small-tag">Livewire</span>
                            <span class="small-tag">Vue.js</span>
                            <span class="small-tag">A11y Patterns</span>
                            <span class="small-tag">AOS Motion</span>
                        </div>
                    </div>
                    <div class="about-tab-panel" data-about-panel="infra">
                        <div class="d-flex flex-wrap gap-2">
                            <span class="small-tag">MySQL Tuning</span>
                            <span class="small-tag">Redis Cache</span>
                            <span class="small-tag">Docker</span>
                            <span class="small-tag">CI/CD Pipelines</span>
                            <span class="small-tag">Sentry Logs</span>
                            <span class="small-tag">AWS Deployments</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-lg-6" data-aos="fade-up">
                <article class="inner-card h-100">
                    <h2 class="h5 mb-3">Recent Delivery KPIs</h2>
                    <p class="text-muted small mb-4">Typical improvements delivered after architecture cleanup and performance tuning.</p>
                    <div class="about-kpi-list d-grid gap-3">
                        <div class="about-kpi-item">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>API Response Time Improvement</span>
                                <strong>-42%</strong>
                            </div>
                            <div class="progress about-kpi-progress">
                                <div class="progress-bar" role="progressbar" style="width: 42%" aria-valuenow="42" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="about-kpi-item">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Deployment Failure Reduction</span>
                                <strong>-63%</strong>
                            </div>
                            <div class="progress about-kpi-progress">
                                <div class="progress-bar" role="progressbar" style="width: 63%" aria-valuenow="63" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="about-kpi-item">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Feature Delivery Speed Increase</span>
                                <strong>+35%</strong>
                            </div>
                            <div class="progress about-kpi-progress">
                                <div class="progress-bar" role="progressbar" style="width: 35%" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <article class="inner-card h-100">
                    <h2 class="h5 mb-3">Client Feedback</h2>
                    <div id="aboutTestimonials" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <blockquote class="about-quote mb-0">
                                    <p class="mb-3">
                                        "Code quality improved immediately. We moved from delayed releases to a stable weekly shipping rhythm."
                                    </p>
                                    <footer class="small text-muted">Product Manager, SaaS Startup</footer>
                                </blockquote>
                            </div>
                            <div class="carousel-item">
                                <blockquote class="about-quote mb-0">
                                    <p class="mb-3">
                                        "He redesigned our API layer and reduced key endpoint latency significantly without blocking roadmap delivery."
                                    </p>
                                    <footer class="small text-muted">CTO, Health Platform</footer>
                                </blockquote>
                            </div>
                            <div class="carousel-item">
                                <blockquote class="about-quote mb-0">
                                    <p class="mb-3">
                                        "Strong ownership, clean architecture decisions, and clear communication with both technical and business teams."
                                    </p>
                                    <footer class="small text-muted">Founder, B2B Operations Tool</footer>
                                </blockquote>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-sm btn-outline-light" type="button" data-bs-target="#aboutTestimonials" data-bs-slide="prev">Prev</button>
                            <button class="btn btn-sm btn-outline-light" type="button" data-bs-target="#aboutTestimonials" data-bs-slide="next">Next</button>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-lg-7" data-aos="fade-up">
                <article class="inner-card h-100">
                    <h2 class="h5 mb-3">Trusted by Product Teams</h2>
                    <p class="small text-muted mb-4">Representative industries and teams I have supported in delivery and scaling.</p>
                    <div class="about-logos-grid">
                        <div class="about-logo-chip">FinTech Ops</div>
                        <div class="about-logo-chip">Health Cloud</div>
                        <div class="about-logo-chip">Retail Suite</div>
                        <div class="about-logo-chip">SaaS Metrics</div>
                        <div class="about-logo-chip">Logistics Pro</div>
                        <div class="about-logo-chip">EdTech Flow</div>
                    </div>
                </article>
            </div>
            <div class="col-lg-5" data-aos="fade-up" data-aos-delay="80">
                <article class="inner-card h-100">
                    <h2 class="h5 mb-3">Verified Achievements</h2>
                    <div class="about-badge-list d-grid gap-2">
                        <div class="about-badge-item">
                            <i class="fas fa-shield-halved"></i>
                            <span>Production-grade security practices</span>
                        </div>
                        <div class="about-badge-item">
                            <i class="fas fa-flask"></i>
                            <span>Test-driven delivery for critical flows</span>
                        </div>
                        <div class="about-badge-item">
                            <i class="fas fa-gauge-high"></i>
                            <span>Performance optimization with measurable KPIs</span>
                        </div>
                        <div class="about-badge-item">
                            <i class="fas fa-code-branch"></i>
                            <span>Reliable CI/CD and rollback-safe releases</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <div class="inner-card about-cta mt-4 text-center" data-aos="zoom-in">
            <h2 class="h4 mb-2">Need a Laravel engineer who can lead delivery?</h2>
            <p class="text-muted mb-4">Share your product goal and I will propose a practical roadmap with milestones.</p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="{{ route('contact') }}" class="btn btn-primary px-4">Start a Project</a>
                <a href="{{ route('projects') }}" class="btn btn-outline-primary px-4">Review Recent Work</a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/about.js') }}"></script>
@endpush
