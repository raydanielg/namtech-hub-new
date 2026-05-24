<footer class="footer-dark text-white pt-5 pb-3">
    <div class="container">
        <div class="row gy-4">
            <!-- Company Info -->
            <div class="col-lg-4 col-md-6">
                <div class="mb-4">
                    <span class="badge rounded-pill px-3 py-2 mb-3 shadow-sm" style="background-color: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.1); font-size: 0.7rem; letter-spacing: 0.5px;">
                        <i class="bi bi-cpu text-warning me-1"></i> TOP RATED TECH HUB
                    </span>
                    <h3 class="fw-bold mb-3 d-flex align-items-center text-primary">
                        <i class="bi bi-cpu text-warning me-2 fs-2"></i>
                        <span class="text-white">Namtech<span class="text-warning">hub</span></span>
                    </h3>
                    <p class="text-secondary small pe-lg-5" style="line-height: 1.8;">
                        Namtechhub delivers cutting-edge software engineering, custom mobile apps, secure systems, cloud infrastructure, and IT consultancy services for businesses in Tanzania and across East Africa.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-6 col-md-3">
                <h6 class="fw-bold mb-4 text-uppercase small letter-spacing-1">Quick Links</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="#"><i class="bi bi-chevron-right me-2 text-warning"></i>Home</a></li>
                    <li><a href="#why-us"><i class="bi bi-chevron-right me-2 text-warning"></i>Why Us</a></li>
                    <li><a href="#services"><i class="bi bi-chevron-right me-2 text-warning"></i>Services</a></li>
                    <li><a href="#contact"><i class="bi bi-chevron-right me-2 text-warning"></i>Contact</a></li>
                </ul>
            </div>

            <!-- Services Links -->
            <div class="col-lg-2 col-6 col-md-3">
                <h6 class="fw-bold mb-4 text-uppercase small letter-spacing-1">Services</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="#services"><i class="bi bi-chevron-right me-2 text-success"></i>Web Systems</a></li>
                    <li><a href="#services"><i class="bi bi-chevron-right me-2 text-success"></i>Mobile Apps</a></li>
                    <li><a href="#services"><i class="bi bi-chevron-right me-2 text-success"></i>Cloud Solutions</a></li>
                    <li><a href="#services"><i class="bi bi-chevron-right me-2 text-success"></i>Cybersecurity</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div class="col-lg-2 col-6 col-md-3">
                <h6 class="fw-bold mb-4 text-uppercase small letter-spacing-1">Get Help</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="#contact"><i class="bi bi-chevron-right me-2 text-warning"></i>Help Desk</a></li>
                    <li><a href="#faqs"><i class="bi bi-chevron-right me-2 text-warning"></i>FAQs</a></li>
                    <li><a href="#contact"><i class="bi bi-chevron-right me-2 text-warning"></i>Get Started</a></li>
                </ul>
            </div>

            <!-- Company -->
            <div class="col-lg-2 col-6 col-md-3">
                <h6 class="fw-bold mb-4 text-uppercase small letter-spacing-1">Our Hub</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="#why-us"><i class="bi bi-chevron-right me-2 text-warning"></i>About Us</a></li>
                    <li><a href="#testimonials"><i class="bi bi-chevron-right me-2 text-warning"></i>Our Story</a></li>
                    <li><a href="#blogs"><i class="bi bi-chevron-right me-2 text-warning"></i>News & Blogs</a></li>
                </ul>
            </div>
        </div>

        <div class="row mt-5 pt-4 border-top border-secondary border-opacity-10 align-items-end">
            <!-- Contact Info -->
            <div class="col-lg-4">
                <h6 class="fw-bold mb-3 small text-uppercase letter-spacing-1">Contact Us</h6>
                <div class="footer-contact">
                    <p class="mb-2"><i class="bi bi-geo-alt-fill text-warning me-2"></i> United Republic of Tanzania, Dar es Salaam</p>
                    <p class="mb-2"><i class="bi bi-envelope-fill text-warning me-2"></i> info@namtechhub.com</p>
                    <p class="mb-0"><i class="bi bi-telephone-fill text-warning me-2"></i> +255 762 883 065</p>
                </div>
            </div>

            <!-- Newsletter -->
            <div class="col-lg-8 mt-4 mt-lg-0">
                <h6 class="fw-bold mb-3 small text-uppercase letter-spacing-1">Newsletter</h6>
                <p class="text-secondary small mb-3">Subscribe to our newsletter to receive latest technology trends, news, and system updates.</p>
                <form action="#" method="POST" class="row g-2" onsubmit="event.preventDefault(); alert('Subscribed successfully!');">
                    @csrf
                    <div class="col-sm-8 col-md-9">
                        <input type="email" name="email" class="form-control form-control-dark border-0 py-2 shadow-none" placeholder="Email Address" required style="background-color: rgba(255, 255, 255, 0.05); color: white;">
                    </div>
                    <div class="col-sm-4 col-md-3">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold d-flex align-items-center justify-content-center">
                            <i class="bi bi-send-fill me-2"></i> Subscribe
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12 text-center text-secondary small">
                <p class="mb-0">
                    &copy; {{ date('Y') }} Namtechhub. All rights reserved. | 
                    <a href="{{ url('/') }}" class="text-secondary text-decoration-none hover-white">Home</a> | 
                    <a href="{{ route('login') }}" class="text-secondary text-decoration-none hover-white">Portals</a>
                </p>
            </div>
        </div>
    </div>
</footer>

<style>
    .footer-dark {
        background-color: #0b1120 !important; /* Very dark blue/black from image */
        font-family: 'Plus Jakarta Sans', 'Nunito', sans-serif;
    }
    .letter-spacing-1 {
        letter-spacing: 1px;
    }
    .footer-links a {
        color: #94a3b8;
        text-decoration: none;
        font-size: 0.9rem;
        display: inline-block;
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }
    .footer-links a:hover {
        color: white;
        transform: translateX(5px);
    }
    .social-icon {
        width: 36px;
        height: 36px;
        background-color: rgba(255, 255, 255, 0.05);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #94a3b8;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .social-icon:hover {
        background-color: #004a99;
        color: white;
        transform: translateY(-3px);
    }
    .footer-contact p {
        color: #94a3b8;
        font-size: 0.9rem;
    }
    .form-control-dark::placeholder {
        color: #64748b;
        font-size: 0.85rem;
    }
    .hover-white:hover {
        color: white !important;
    }
    .brightness-0 { filter: brightness(0); }
    .invert { filter: invert(1); }
</style>
