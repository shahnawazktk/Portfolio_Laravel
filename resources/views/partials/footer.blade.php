<footer class="footer footer-v2">
    <div class="container">
        <div class="footer-v2-top">
            <div class="footer-v2-brand-col">
                <a href="{{ url('/') }}" class="footer-brand">Shah Nawaz</a>
                <p class="footer-tagline mb-3">Senior Laravel Developer building secure, scalable, and production-ready web products.</p>
                <p class="footer-status mb-3"><i class="fas fa-circle"></i> Available for Freelance Work</p>
                <div class="social-links justify-content-start">
                    <a href="https://github.com/shahnawazktk" class="social-link" aria-label="GitHub" target="_blank" rel="noopener noreferrer"><i class="fab fa-github"></i></a>
                    <a href="https://www.linkedin.com/in/shahnawazktk/" class="social-link" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                    <a href="mailto:shahnawazktk713@gmail.com" class="social-link" aria-label="Email"><i class="fas fa-envelope"></i></a>
                </div>
            </div>

            <div class="footer-v2-links-col">
                <h3 class="footer-col-title">Navigate</h3>
                <ul class="footer-link-list">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('skills') }}">Skills</a></li>
                    <li><a href="{{ route('projects') }}">Projects</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <div class="footer-v2-links-col">
                <h3 class="footer-col-title">Services</h3>
                <ul class="footer-link-list">
                    <li>Laravel Web Apps</li>
                    <li>API Architecture</li>
                    <li>Performance Optimization</li>
                    <li>Codebase Refactoring</li>
                </ul>
            </div>

            <div class="footer-v2-cta-col">
                <h3 class="footer-col-title">Start A Project</h3>
                <p class="mb-3">Share your scope and get a practical roadmap with milestones.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary w-100 mb-2">Book Consultation</a>
                <a href="https://wa.me/923499088073" target="_blank" rel="noopener noreferrer" class="btn btn-footer-whatsapp w-100 mb-2">
                    <i class="fab fa-whatsapp me-2"></i> WhatsApp Quick Chat
                </a>
                <button type="button" class="btn btn-outline-light w-100" id="copyFooterEmail" data-email="shahnawazktk713@gmail.com">
                    Copy Email
                </button>
                <small class="footer-copy-feedback" id="footerCopyFeedback"></small>
            </div>
        </div>

        <div class="footer-v2-bottom">
            <p class="copyright mb-0">&copy; {{ date('Y') }} Shah Nawaz. All rights reserved.</p>
            <a href="{{ route('home') }}" class="footer-back-link">Back to top <i class="fas fa-arrow-up"></i></a>
        </div>
    </div>
</footer>
