@extends('layouts.app')

@section('title', 'Skills | Shah Nawaz')

@section('content')
<section class="inner-page skills-page py-5">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="inner-kicker">Skills</span>
            <h1 class="fw-bold mb-3">Technical Capability Stack</h1>
            <p class="text-muted mb-3">Tools and practices I use to deliver secure, scalable, and maintainable products.</p>
            <div class="skills-filter d-flex flex-wrap justify-content-center gap-2" role="tablist" aria-label="Skill categories">
                <button type="button" class="skills-filter-btn is-active" data-skill-filter="all">All</button>
                <button type="button" class="skills-filter-btn" data-skill-filter="backend">Backend</button>
                <button type="button" class="skills-filter-btn" data-skill-filter="frontend">Frontend</button>
                <button type="button" class="skills-filter-btn" data-skill-filter="infra">Infra</button>
            </div>
        </div>

        <div class="row g-4 mb-4" data-aos="fade-up">
            <div class="col-6 col-lg-3">
                <article class="inner-card skills-stat h-100 text-center">
                    <div class="skills-stat-value" data-skill-counter="6">0</div>
                    <p class="small text-muted mb-0">Core Domains</p>
                </article>
            </div>
            <div class="col-6 col-lg-3">
                <article class="inner-card skills-stat h-100 text-center">
                    <div class="skills-stat-value" data-skill-counter="90">0</div>
                    <p class="small text-muted mb-0">Average Proficiency</p>
                </article>
            </div>
            <div class="col-6 col-lg-3">
                <article class="inner-card skills-stat h-100 text-center">
                    <div class="skills-stat-value" data-skill-counter="25">0</div>
                    <p class="small text-muted mb-0">Delivered Modules</p>
                </article>
            </div>
            <div class="col-6 col-lg-3">
                <article class="inner-card skills-stat h-100 text-center">
                    <div class="skills-stat-value" data-skill-counter="98">0</div>
                    <p class="small text-muted mb-0">Client Satisfaction</p>
                </article>
            </div>
        </div>

        <div class="row g-4 skills-grid">
            @foreach($skills as $skill)
                @php
                    $category = 'backend';
                    if (str_contains($skill['name'], 'Vue') || str_contains($skill['name'], 'UI')) {
                        $category = 'frontend';
                    }
                    if (str_contains($skill['name'], 'DevOps') || str_contains($skill['name'], 'Database')) {
                        $category = 'infra';
                    }
                @endphp
                <div class="col-md-6 col-xl-4 skill-item" data-skill-category="{{ $category }}" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 70 }}">
                    <article class="inner-card skill-panel h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="skills-icon-wrap">
                                <i class="{{ $skill['icon'] }}"></i>
                            </div>
                            <span class="skills-level">{{ $skill['level'] }}%</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h2 class="h5 mb-0">{{ $skill['name'] }}</h2>
                            <span class="small-tag">{{ ucfirst($category) }}</span>
                        </div>
                        <p class="text-muted mb-3">{{ $skill['description'] }}</p>
                        <div class="progress skills-progress" role="progressbar" aria-valuenow="{{ $skill['level'] }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" data-skill-width="{{ $skill['level'] }}" style="width: 0%"></div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-7" data-aos="fade-up">
                <article class="inner-card h-100">
                    <h2 class="h5 mb-3">How I Apply These Skills</h2>
                    <div class="skills-workflow d-grid gap-2">
                        <div class="skills-workflow-item">
                            <strong>Architecture First:</strong> clear boundaries, service layer, and scalable module design.
                        </div>
                        <div class="skills-workflow-item">
                            <strong>Quality Gates:</strong> testing, code reviews, and safe deployment sequencing.
                        </div>
                        <div class="skills-workflow-item">
                            <strong>Performance Mindset:</strong> profiling, caching strategy, and database tuning.
                        </div>
                        <div class="skills-workflow-item">
                            <strong>Business Alignment:</strong> delivery milestones mapped to measurable outcomes.
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-lg-5" data-aos="fade-up" data-aos-delay="80">
                <article class="inner-card skills-cta h-100">
                    <h2 class="h5 mb-2">Need a specific stack?</h2>
                    <p class="text-muted mb-4">I can propose the right Laravel-centric architecture for your product stage and team size.</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('projects') }}" class="btn btn-primary">See Implemented Work</a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-primary">Discuss Your Requirements</a>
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

@push('scripts')
<script src="{{ asset('js/skills.js') }}"></script>
@endpush
