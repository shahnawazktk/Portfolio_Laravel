@extends('layouts.app')

@section('title', 'Contact | Shah Nawaz')

@section('content')
<section class="contact-page py-5">
    <div class="container py-4 py-lg-5">
        <div class="row g-4 g-lg-5 align-items-stretch">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="contact-page-info h-100">
                    <span class="badge bg-light text-primary mb-3">Let us connect</span>
                    <h1 class="h2 fw-bold mb-3">Project discussion and collaboration</h1>
                    <p class="mb-4 text-secondary">
                        Share your requirements, timeline, and budget. I will reply with a practical technical plan and delivery scope.
                    </p>

                    <ul class="list-unstyled mb-4 contact-list">
                        <li><i class="fas fa-envelope"></i> shahnawazktk713@gmail.com</li>
                        <li><i class="fas fa-phone"></i> +92 349 9088073</li>
                        <li><i class="fas fa-location-dot"></i> Pakistan (Remote Available)</li>
                    </ul>

                    <div class="contact-trust d-grid gap-2">
                        <div class="contact-trust-item">
                            <i class="fas fa-clock"></i>
                            <span>Typical response time: under 24 hours</span>
                        </div>
                        <div class="contact-trust-item">
                            <i class="fas fa-shield-halved"></i>
                            <span>NDA-friendly and confidential discussions</span>
                        </div>
                        <div class="contact-trust-item">
                            <i class="fas fa-list-check"></i>
                            <span>Clear scope, milestones, and technical roadmap</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="contact-page-form h-100">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            Please fix the highlighted fields and submit again.
                        </div>
                    @endif

                    <div id="formAlert" class="alert d-none" role="alert"></div>

                    <form id="contactForm" action="{{ route('contact.send') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label" for="name">Your Name</label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="project_type">Project Type</label>
                            <select id="project_type" name="project_type" class="form-select @error('project_type') is-invalid @enderror">
                                <option value="">Select project type</option>
                                <option value="new-build" @selected(old('project_type') === 'new-build')>New Build</option>
                                <option value="existing-product" @selected(old('project_type') === 'existing-product')>Existing Product Improvement</option>
                                <option value="maintenance" @selected(old('project_type') === 'maintenance')>Maintenance and Support</option>
                            </select>
                            @error('project_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="budget_range">Budget Range</label>
                            <select id="budget_range" name="budget_range" class="form-select @error('budget_range') is-invalid @enderror">
                                <option value="">Select budget range</option>
                                <option value="under-2k" @selected(old('budget_range') === 'under-2k')>Under $2,000</option>
                                <option value="2k-5k" @selected(old('budget_range') === '2k-5k')>$2,000 - $5,000</option>
                                <option value="5k-10k" @selected(old('budget_range') === '5k-10k')>$5,000 - $10,000</option>
                                <option value="10k-plus" @selected(old('budget_range') === '10k-plus')>$10,000+</option>
                            </select>
                            @error('budget_range')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="timeline">Expected Timeline</label>
                            <select id="timeline" name="timeline" class="form-select @error('timeline') is-invalid @enderror">
                                <option value="">Select timeline</option>
                                <option value="asap" @selected(old('timeline') === 'asap')>ASAP</option>
                                <option value="2-4-weeks" @selected(old('timeline') === '2-4-weeks')>2 to 4 weeks</option>
                                <option value="1-3-months" @selected(old('timeline') === '1-3-months')>1 to 3 months</option>
                                <option value="flexible" @selected(old('timeline') === 'flexible')>Flexible</option>
                            </select>
                            @error('timeline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="message">Project Details</label>
                            <textarea id="message" name="message" rows="6" maxlength="1200" class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                            <div class="form-text text-end"><span id="messageCount">0</span>/1200</div>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input @error('nda_required') is-invalid @enderror" type="checkbox" value="1" id="nda_required" name="nda_required" @checked(old('nda_required'))>
                                <label class="form-check-label" for="nda_required">
                                    NDA required before detailed discussion
                                </label>
                                @error('nda_required')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-lg w-100 submit-btn">
                                <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
                                <span class="btn-label">Send Project Brief</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/contact-page.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/contact.js') }}"></script>
@endpush
