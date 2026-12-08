<footer class="site-footer" id="contact">
    <div class="container">
        <div class="row gy-5 footer-main">
            <div class="col-lg-4">
                <a class="navbar-brand d-inline-flex align-items-center gap-2 text-white" href="{{ route('home') }}">
                    <span class="brand-mark"><i class="fa-solid fa-bolt"></i></span>
                    <span class="brand-name">eris<span>jobs</span><small>CV ADVERTISING</small></span>
                </a>
                <div class="mt-3 footer-about">
                    <strong class="text-white d-block mb-1">Our Contact</strong>
                    <span>Our Company</span><br>
                    <span>JC Main Road, Near Silnile tower</span><br>
                    <span>Pin-21542 NewYork US.</span>
                    <div class="mt-2">
                        <div><i class="fa-solid fa-phone me-2"></i> 01911403919</div>
                        <div><i class="fa-solid fa-envelope me-2"></i> info@cvadvertising.com</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <h5>Quick Links</h5>
                <a href="{{ route('home') }}">Home</a>
                <a href="#">Company</a>
                <a href="#">Hiring</a>
                <a href="#">About us</a>
                <a href="#">Contact us</a>
            </div>
            <div class="col-12 col-lg-5">
                <h5>Latest Jobs</h5>
                @forelse ($footerLatestJobs ?? [] as $job)
                    <a href="#">
                        {{ $job->COMPANYNAME }} / {{ $job->OCCUPATIONTITLE }}
                    </a>
                @empty
                    <span class="text-muted small">No jobs posted yet.</span>
                @endforelse
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} CV Advertising. All rights reserved.</span>
            <div class="social-links mt-0">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="#" aria-label="Pinterest"><i class="fa-brands fa-pinterest-p"></i></a>
            </div>
        </div>
    </div>
</footer>
