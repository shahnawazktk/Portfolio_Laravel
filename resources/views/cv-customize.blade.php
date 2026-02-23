@extends('layouts.app')

@section('title', 'Customize CV | Shah Nawaz')

@section('content')
<section class="inner-page cv-page py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="inner-kicker">ATS CV Builder</span>
            <h1 class="fw-bold mb-3">Customize CV and Download PDF</h1>
            <p class="text-muted mb-0">Fill details below. System will generate a clean ATS-friendly PDF CV.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="inner-card">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            Please fix the highlighted fields and try again.
                        </div>
                    @endif

                    <form action="{{ route('cv.download') }}" method="POST" class="row g-3" id="cvBuilderForm" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-4">
                            <label for="template_key" class="form-label">CV Template</label>
                            <select id="template_key" name="template_key" class="form-control @error('template_key') is-invalid @enderror">
                                <option value="laravel" @selected(old('template_key', 'laravel') === 'laravel')>Laravel</option>
                                <option value="php" @selected(old('template_key') === 'php')>PHP Developer</option>
                                <option value="fullstack" @selected(old('template_key') === 'fullstack')>Full Stack</option>
                                <option value="classic_shah" @selected(old('template_key') === 'classic_shah')>Classic ATS (Image Style)</option>
                            </select>
                            @error('template_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="cv_format" class="form-label">PDF Format</label>
                            <select id="cv_format" name="cv_format" class="form-control @error('cv_format') is-invalid @enderror">
                                <option value="ats" @selected(old('cv_format', 'ats') === 'ats')>ATS Strict</option>
                                <option value="modern" @selected(old('cv_format') === 'modern')>Modern Clean</option>
                            </select>
                            @error('cv_format')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Saved Profile</label>
                            <div class="d-flex gap-2 cv-preset-actions">
                                <button type="button" class="btn btn-outline-light btn-sm" id="saveCvPreset">Save</button>
                                <button type="button" class="btn btn-outline-light btn-sm" id="loadCvPreset">Load</button>
                                <button type="button" class="btn btn-outline-light btn-sm" id="clearCvPreset">Clear</button>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="cv-profile-card h-100">
                                        <label for="full_name" class="form-label">Full Name</label>
                                        <input type="text" id="full_name" name="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name', 'Shah Nawaz') }}" required>
                                        @error('full_name')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror

                                        <label for="headline" class="form-label mt-3">Professional Headline</label>
                                        <input type="text" id="headline" name="headline" class="form-control @error('headline') is-invalid @enderror" value="{{ old('headline', 'Laravel Developer') }}" required>
                                        @error('headline')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="cv-profile-card h-100">
                                        <label for="profile_image" class="form-label">Profile Image (optional, JPG/JPEG)</label>
                                        <input type="file" id="profile_image" name="profile_image" class="form-control @error('profile_image') is-invalid @enderror" accept=".jpg,.jpeg,image/jpeg">
                                        @error('profile_image')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror

                                        <div class="cv-image-preview-wrap mt-3">
                                            <img id="profileImagePreview" class="cv-image-preview d-none" alt="Profile preview">
                                            <div id="profileImageHint" class="small text-muted">No image selected</div>
                                            <div class="small text-muted">Image upload par header left + contact section below automatically adjust hoga.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', 'shahnawaz@example.com') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', '+92 300 1234567') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" id="location" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', 'Pakistan') }}">
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="linkedin" class="form-label">LinkedIn URL</label>
                            <input type="url" id="linkedin" name="linkedin" class="form-control @error('linkedin') is-invalid @enderror" value="{{ old('linkedin') }}">
                            @error('linkedin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="portfolio" class="form-label">Portfolio URL</label>
                            <input type="url" id="portfolio" name="portfolio" class="form-control @error('portfolio') is-invalid @enderror" value="{{ old('portfolio', url('/')) }}">
                            @error('portfolio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="summary" class="form-label">Professional Summary</label>
                            <textarea id="summary" name="summary" rows="4" class="form-control @error('summary') is-invalid @enderror" required>{{ old('summary', 'Laravel developer focused on secure, scalable, and maintainable product delivery.') }}</textarea>
                            @error('summary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="skillsInput" class="form-label">Core Skills</label>
                            <div class="cv-skill-builder @error('skills') is-invalid @enderror">
                                <div class="cv-skill-input-row">
                                    <input type="text" id="skillsInput" class="form-control" placeholder="Type a skill and press Enter">
                                    <button type="button" class="btn btn-outline-light btn-sm" id="addSkillBtn">Add Skill</button>
                                </div>
                                <div class="cv-skill-suggested mt-2">
                                    <button type="button" class="cv-skill-pill-btn" data-skill="Laravel">Laravel</button>
                                    <button type="button" class="cv-skill-pill-btn" data-skill="PHP">PHP</button>
                                    <button type="button" class="cv-skill-pill-btn" data-skill="REST APIs">REST APIs</button>
                                    <button type="button" class="cv-skill-pill-btn" data-skill="MySQL">MySQL</button>
                                    <button type="button" class="cv-skill-pill-btn" data-skill="Docker">Docker</button>
                                    <button type="button" class="cv-skill-pill-btn" data-skill="CI/CD">CI/CD</button>
                                    <button type="button" class="cv-skill-pill-btn" data-skill="Vue.js">Vue.js</button>
                                    <button type="button" class="cv-skill-pill-btn" data-skill="Livewire">Livewire</button>
                                </div>
                                <div class="cv-skill-tags mt-3" id="skillsTags"></div>
                                <div class="small text-muted mt-2">Click suggested skill or add your own. Duplicate skills auto-ignore honge.</div>
                            </div>
                            <textarea id="skills" name="skills" rows="3" class="d-none @error('skills') is-invalid @enderror" required>{{ old('skills', 'Laravel, PHP, REST APIs, MySQL, Redis, Docker, CI/CD, Bootstrap, Vue.js') }}</textarea>
                            @error('skills')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">Experience Highlights Builder</label>
                                <button type="button" class="btn btn-outline-light btn-sm" id="addExperienceItem">+ Add Experience</button>
                            </div>
                            <div id="experienceItems" data-old-experience="{{ old('experience') }}"></div>
                            <textarea id="experience" name="experience" class="d-none @error('experience') is-invalid @enderror" required>{{ old('experience') }}</textarea>
                            @error('experience')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">Projects Builder</label>
                                <button type="button" class="btn btn-outline-light btn-sm" id="addProjectItem">+ Add Project</button>
                            </div>
                            <div id="projectItems" data-old-projects="{{ old('projects') }}"></div>
                            <textarea id="projects" name="projects" class="d-none @error('projects') is-invalid @enderror">{{ old('projects') }}</textarea>
                            @error('projects')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">Education Builder</label>
                                <button type="button" class="btn btn-outline-light btn-sm" id="addEducationItem">+ Add Education</button>
                            </div>
                            <div id="educationItems" data-old-education="{{ old('education') }}"></div>
                            <textarea id="education" name="education" class="d-none @error('education') is-invalid @enderror">{{ old('education') }}</textarea>
                            @error('education')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">Certification Builder</label>
                                <button type="button" class="btn btn-outline-light btn-sm" id="addCertificationItem">+ Add Certification</button>
                            </div>
                            <div id="certificationItems" data-old-certifications="{{ old('certifications') }}"></div>
                            <textarea id="certifications" name="certifications" class="d-none @error('certifications') is-invalid @enderror">{{ old('certifications') }}</textarea>
                            @error('certifications')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 d-flex flex-column flex-sm-row gap-3">
                            <button type="submit" class="btn btn-primary btn-lg px-4">Generate ATS PDF</button>
                            <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg px-4">Back to About</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/cv-customize.js') }}"></script>
@endpush
