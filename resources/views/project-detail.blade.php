@extends('layouts.app')

@section('title', $project['title'] . ' | Project Detail')

@section('content')
<section class="inner-page py-5">
    <div class="container py-5">
        <div class="mb-4">
            <a href="{{ route('projects') }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back to Projects
            </a>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-7" data-aos="fade-right">
                <img src="{{ $project['image'] }}" class="project-detail-image" alt="{{ $project['title'] }}">
            </div>
            <div class="col-lg-5" data-aos="fade-left">
                <div class="inner-card">
                    <span class="badge bg-light text-dark mb-2">{{ $project['category'] }}</span>
                    <h1 class="h3 fw-bold">{{ $project['title'] }}</h1>
                    <p class="text-muted">{{ $project['description'] }}</p>
                    <h2 class="h6 mb-2">Tech Stack</h2>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($project['technologies'] as $tech)
                            <span class="small-tag">{{ $tech }}</span>
                        @endforeach
                    </div>
                    <div class="project-detail-metrics d-grid gap-2 mb-3">
                        <div class="project-detail-metric-item">
                            <span>Delivery Cycle</span>
                            <strong>8-10 weeks</strong>
                        </div>
                        <div class="project-detail-metric-item">
                            <span>Production Readiness</span>
                            <strong>High</strong>
                        </div>
                        <div class="project-detail-metric-item">
                            <span>Scalability Focus</span>
                            <strong>Multi-module</strong>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('contact') }}" class="btn btn-primary">Discuss Similar Project</a>
                        <a href="{{ route('projects') }}" class="btn btn-outline-light">Explore More Case Studies</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-lg-6" data-aos="fade-up">
                <article class="inner-card h-100">
                    <h2 class="h5 mb-3">Implementation Highlights</h2>
                    <ul class="list-unstyled feature-list mb-0">
                        <li><i class="fas fa-check-circle"></i> Modular code structure for rapid iteration</li>
                        <li><i class="fas fa-check-circle"></i> Optimized database and query patterns</li>
                        <li><i class="fas fa-check-circle"></i> Secure role and permission workflows</li>
                        <li><i class="fas fa-check-circle"></i> Deployment-ready production setup</li>
                    </ul>
                </article>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
                <article class="inner-card h-100">
                    <h2 class="h5 mb-3">Business Impact Snapshot</h2>
                    <div class="project-impact-list d-grid gap-2">
                        <div class="project-impact-item">
                            <span>Operational efficiency gain</span>
                            <strong>+31%</strong>
                        </div>
                        <div class="project-impact-item">
                            <span>Issue response turnaround</span>
                            <strong>-45%</strong>
                        </div>
                        <div class="project-impact-item">
                            <span>System reliability confidence</span>
                            <strong>98%</strong>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush
