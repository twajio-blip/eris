<footer class="site-footer" id="contact">
    <div class="container">
        <div class="row gy-5 footer-main">
            <div class="col-lg-4">
                <a class="navbar-brand d-inline-flex align-items-center gap-2 text-white" href="{{ route('home') }}">
                    <span class="brand-mark"><i class="fa-solid fa-bolt"></i></span>
                    <span class="brand-name text-white">eris<span>jobs</span><small>CV ADVERTISING</small></span>
                </a>
                <p class="footer-tagline">
                    Connecting talent with top opportunities worldwide. Find jobs, build your career, hire top talent.
                </p>
                <div class="footer-about">
                    <strong class="text-white d-block mb-2">Our Contact</strong>
                    <div class="footer-contact-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>JC Main Road, Near Silnile Tower,<br>New York US, Pin-21542</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fa-solid fa-phone"></i>
                        <span>01911403919</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fa-solid fa-envelope"></i>
                        <span>info@cvadvertising.com</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-2">
                <h5>Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('companies.index') }}">Company</a></li>
                    <li><a href="{{ route('jobs.index') }}">Hiring</a></li>
                    <li><a href="{{ route('about') }}">About us</a></li>
                    <li><a href="{{ route('contact') }}">Contact us</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h5>Latest Jobs</h5>
                <ul class="footer-links">
                    @forelse ($footerLatestJobs ?? [] as $job)
                        <li>
                            <a href="{{ route('jobs.show', $job->JOBID) }}">
                                {{ $job->COMPANYNAME }} &bull; {{ $job->OCCUPATIONTITLE }}
                            </a>
                        </li>
                    @empty
                        <li><span class="text-muted small">No jobs posted yet.</span></li>
                    @endforelse
                </ul>
                <a href="{{ route('jobs.index') }}" class="footer-browse-link">
                    Browse All Openings <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="col-lg-3">
                <h5>Stay Connected</h5>
                <p class="footer-newsletter-copy">
                    Subscribe to our newsletter for the latest job openings and career resources.
                </p>
                <form action="#" method="GET" class="footer-newsletter-form" onsubmit="event.preventDefault();">
                    <input type="email" placeholder="Enter your email address" aria-label="Email address">
                    <button type="submit">Subscribe <i class="fa-solid fa-arrow-right ms-1"></i></button>
                </form>
                <small class="footer-newsletter-note">Join 15,000+ candidates receiving weekly alerts.</small>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} CV Advertising. All rights reserved.</span>
            <div class="footer-legal">
                <a href="#">Privacy Policy</a>
                <span>&bull;</span>
                <a href="#">Terms &amp; Conditions</a>
            </div>
            <div class="social-links">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="#" aria-label="Pinterest"><i class="fa-brands fa-pinterest-p"></i></a>
            </div>
        </div>
    </div>
</footer>
