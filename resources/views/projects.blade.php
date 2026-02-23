@extends('layouts.app')

@section('title', 'Projects | Shah Nawaz')

@section('content')
<section class="inner-page projects-page py-5">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="inner-kicker">Projects</span>
            <h1 class="fw-bold mb-3">Product Delivery Portfolio</h1>
            <p class="text-muted mb-3">A curated snapshot of Laravel-led products delivered across multiple business domains.</p>
            <div class="projects-controls d-flex flex-column flex-lg-row justify-content-center align-items-stretch gap-2">
                <input type="search" class="form-control projects-search" id="projectSearch" placeholder="Search by title or stack">
                <select class="form-select projects-sort" id="projectSort" aria-label="Sort projects">
                    <option value="default">Sort: Default</option>
                    <option value="high-level">Sort: High complexity first</option>
                    <option value="category">Sort: Category A-Z</option>
                </select>
            </div>
            <div class="projects-filter d-flex flex-wrap justify-content-center gap-2 mt-3">
                <button type="button" class="projects-filter-btn is-active" data-project-filter="all">All</button>
                @foreach(collect($projects)->pluck('category')->unique()->values() as $category)
                    <button type="button" class="projects-filter-btn" data-project-filter="{{ strtolower($category) }}">{{ $category }}</button>
                @endforeach
            </div>
        </div>

        <div class="row g-3 mb-4" data-aos="fade-up">
            <div class="col-6 col-lg-3">
                <article class="inner-card projects-stat h-100 text-center">
                    <div class="projects-stat-value" data-project-counter="{{ count($projects) }}">0</div>
                    <p class="small text-muted mb-0">Featured Projects</p>
                </article>
            </div>
            <div class="col-6 col-lg-3">
                <article class="inner-card projects-stat h-100 text-center">
                    <div class="projects-stat-value" data-project-counter="{{ collect($projects)->pluck('category')->unique()->count() }}">0</div>
                    <p class="small text-muted mb-0">Business Categories</p>
                </article>
            </div>
            <div class="col-6 col-lg-3">
                <article class="inner-card projects-stat h-100 text-center">
                    <div class="projects-stat-value" data-project-counter="8">0</div>
                    <p class="small text-muted mb-0">Average Delivery Weeks</p>
                </article>
            </div>
            <div class="col-6 col-lg-3">
                <article class="inner-card projects-stat h-100 text-center">
                    <div class="projects-stat-value" data-project-counter="98">0</div>
                    <p class="small text-muted mb-0">Satisfaction Score</p>
                </article>
            </div>
        </div>

        <div class="row g-4 projects-grid" id="projectsGrid">
            @foreach($projects as $index => $project)
                <div class="col-md-6 col-xl-4 project-item-card"
                    data-project-title="{{ strtolower($project['title']) }}"
                    data-project-stack="{{ strtolower(implode(' ', $project['technologies'])) }}"
                    data-project-category="{{ strtolower($project['category']) }}"
                    data-project-index="{{ $index + 1 }}"
                    data-project-complexity="{{ 100 - $loop->index * 10 }}"
                    data-aos="fade-up"
                    data-aos-delay="{{ $loop->index * 80 }}">
                    <article class="project-box h-100">
                        <img src="{{ $project['image'] }}" class="project-box-image" alt="{{ $project['title'] }}">
                        <div class="p-3 p-lg-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-light text-dark">{{ $project['category'] }}</span>
                                <span class="small text-muted">Complexity {{ 100 - $loop->index * 10 }}</span>
                            </div>
                            <h2 class="h5">{{ $project['title'] }}</h2>
                            <p class="text-muted">{{ $project['description'] }}</p>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @foreach($project['technologies'] as $tech)
                                    <span class="small-tag">{{ $tech }}</span>
                                @endforeach
                            </div>
                            <div class="d-flex gap-2">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-light flex-fill project-preview-btn"
                                    data-project-title="{{ $project['title'] }}"
                                    data-project-description="{{ $project['description'] }}"
                                    data-project-category="{{ $project['category'] }}"
                                    data-project-stack="{{ implode(', ', $project['technologies']) }}"
                                    data-project-image="{{ $project['image'] }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#projectPreviewModal"
                                >
                                    Quick Preview
                                </button>
                                <a href="{{ route('project.detail', $index + 1) }}" class="btn btn-sm btn-primary flex-fill">Case Study</a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <div class="inner-card projects-cta mt-4 text-center" data-aos="zoom-in">
            <h2 class="h4 mb-2">Want a similar product built for your business?</h2>
            <p class="text-muted mb-4">I can propose architecture, milestones, and execution plan based on your use case.</p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="{{ route('contact') }}" class="btn btn-primary px-4">Start a Project</a>
                <a href="{{ route('skills') }}" class="btn btn-outline-primary px-4">Review Tech Stack</a>
            </div>
        </div>
    </div>
</section>

<div class="modal fade project-preview-modal" id="projectPreviewModal" tabindex="-1" aria-labelledby="projectPreviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h3 class="modal-title h5 mb-0" id="projectPreviewTitle">Project Preview</h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img id="projectPreviewImage" src="" alt="" class="project-preview-image mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-light text-dark" id="projectPreviewCategory"></span>
                </div>
                <p class="mb-2" id="projectPreviewDescription"></p>
                <p class="small text-muted mb-0"><strong>Stack:</strong> <span id="projectPreviewStack"></span></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/projects.js') }}"></script>
@endpush
