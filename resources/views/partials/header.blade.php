<!-- Top Bar -->
<div class="top-bar py-2 shadow-sm border-bottom bg-dark">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="top-info d-flex gap-3 gap-md-4">
            <a href="mailto:info@namtechhub.com" class="text-white text-decoration-none d-flex align-items-center hover-opacity">
                <i class="bi bi-envelope-fill text-warning me-1 me-md-2"></i> 
                <span class="d-none d-sm-inline small">info@namtechhub.com</span>
            </a>
            <a href="tel:+255762883065" class="text-white text-decoration-none d-flex align-items-center hover-opacity">
                <i class="bi bi-telephone-fill text-warning me-1 me-md-2"></i> 
                <span class="small">+255 762 883 065</span>
            </a>
        </div>
        <div class="top-links d-flex align-items-center gap-2 gap-md-3">
            <!-- Language Switcher -->
            <div class="dropdown me-2">
                <a class="text-white text-decoration-none small dropdown-toggle d-flex align-items-center" href="#" role="button" id="langDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-globe2 me-1"></i> {{ strtoupper(app()->getLocale()) == 'SW' ? 'Kiswahili' : 'English' }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3 mt-2" aria-labelledby="langDropdown">
                    <li><a class="dropdown-item small py-1" href="#">English</a></li>
                    <li><a class="dropdown-item small py-1" href="#">Kiswahili</a></li>
                </ul>
            </div>
            <span class="text-white-50 d-none d-md-inline">|</span>
            <a href="#faqs" class="text-white text-decoration-none small hover-underline d-none d-md-inline">FAQs</a>
            <span class="text-white-50 d-none d-md-inline">|</span>
            <a href="#contact" class="btn btn-warning btn-sm px-3 rounded-pill fw-bold text-dark shadow-sm">
                <i class="bi bi-chat-dots me-1"></i> Request Quote
            </a>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white py-0 sticky-top shadow-sm main-header">
    <div class="container">
        <a class="navbar-brand py-3 d-flex align-items-center text-primary fw-bold fs-3" href="{{ url('/') }}">
            <i class="bi bi-cpu text-warning me-2 fs-2"></i>
            <span>Namtech<span class="text-warning">hub</span></span>
        </a>
        
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <div class="hamburger-icon"><span></span><span></span><span></span></div>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link px-3 py-4 fw-bold active text-primary" href="{{ url('/') }}">Home</a>
                </li>
                
                <!-- Services Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle px-3 py-4 fw-bold" href="#" data-bs-toggle="dropdown">Services</a>
                    <div class="dropdown-menu border-0 shadow-lg rounded-4 p-3 animate__animated animate__fadeInUp animate__faster">
                        <div class="d-flex flex-column gap-1" style="min-width: 250px;">
                            <a class="dropdown-item rounded-3 d-flex align-items-center p-2" href="#services">
                                <i class="bi bi-laptop text-primary me-3 fs-5"></i>
                                <div><span class="fw-bold d-block">Web Development</span><small class="text-muted">Custom web apps & systems</small></div>
                            </a>
                            <a class="dropdown-item rounded-3 d-flex align-items-center p-2" href="#services">
                                <i class="bi bi-phone text-danger me-3 fs-5"></i>
                                <div><span class="fw-bold d-block">Mobile Apps</span><small class="text-muted">iOS & Android development</small></div>
                            </a>
                            <a class="dropdown-item rounded-3 d-flex align-items-center p-2" href="#services">
                                <i class="bi bi-cloud text-info me-3 fs-5"></i>
                                <div><span class="fw-bold d-block">Cloud & DevOps</span><small class="text-muted">AWS, Azure & system automation</small></div>
                            </a>
                            <a class="dropdown-item rounded-3 d-flex align-items-center p-2" href="#services">
                                <i class="bi bi-shield-lock text-success me-3 fs-5"></i>
                                <div><span class="fw-bold d-block">IT & Cybersecurity</span><small class="text-muted">Protecting your digital assets</small></div>
                            </a>
                        </div>
                    </div>
                </li>

                <!-- About & Company -->
                <li class="nav-item">
                    <a class="nav-link px-3 py-4 fw-bold" href="#why-us">Why Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-4 fw-bold" href="#blogs">News & Blogs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-4 fw-bold" href="#testimonials">Testimonials</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-4 fw-bold" href="#contact">Contact</a>
                </li>

                <!-- Portal Access -->
                <li class="nav-item dropdown ms-lg-2">
                    @auth
                        <a class="btn btn-outline-primary px-4 rounded-pill fw-bold dropdown-toggle" href="#" id="portalDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-3 mt-2 animate__animated animate__fadeInUp animate__faster" style="min-width: 250px;">
                            <li><h6 class="dropdown-header text-uppercase small letter-spacing-1 fw-bold text-muted mb-2">My Account</h6></li>
                            <li><a class="dropdown-item rounded-3 p-2 mb-1" href="{{ url('/home') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                            <li><div class="dropdown-divider"></div></li>
                            <li>
                                <a class="dropdown-item rounded-3 p-2 text-danger fw-bold" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    @else
                        <a class="btn btn-outline-primary px-4 rounded-pill fw-bold dropdown-toggle" href="#" id="portalDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-lock me-1"></i> Portals
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-3 mt-2 animate__animated animate__fadeInUp animate__faster" style="min-width: 220px;">
                            <li><a class="dropdown-item rounded-3 p-2 mb-1" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-2"></i> Login</a></li>
                            @if(Route::has('register'))
                                <li><a class="dropdown-item rounded-3 p-2 mb-1" href="{{ route('register') }}"><i class="bi bi-person-plus me-2"></i> Register</a></li>
                            @endif
                        </ul>
                    @endauth
                </li>

                <li class="nav-item ms-lg-2">
                    <a href="#contact" class="btn btn-primary px-4 rounded-pill fw-bold shadow-sm hover-lift-sm">
                        Get Started
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar (Offcanvas) -->
<div class="offcanvas offcanvas-start border-0" tabindex="-1" id="mobileSidebar" style="width: 85%; max-width: 380px;">
    <!-- Header -->
    <div class="offcanvas-header p-4" style="background: linear-gradient(135deg, #004a99 0%, #0056b3 100%);">
        <div class="d-flex align-items-center">
            <div class="bg-white rounded-3 p-2 me-3 shadow-sm">
                <i class="bi bi-cpu text-primary fs-3"></i>
            </div>
            <div>
                <h5 class="text-white fw-bold mb-0" style="font-family: 'Plus Jakarta Sans', sans-serif;">Namtechhub</h5>
                <small class="text-white-50">Innovative Digital Solutions</small>
            </div>
        </div>
        <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="offcanvas"></button>
    </div>

    <!-- Body -->
    <div class="offcanvas-body p-0 bg-light">
        <div class="p-3 bg-white border-bottom">
            <a href="#contact" class="btn btn-warning w-100 rounded-pill fw-bold shadow-sm mb-2" data-bs-dismiss="offcanvas">
                <i class="bi bi-chat-dots me-2"></i>Request Quote
            </a>
        </div>

        <div class="p-3">
            <!-- Home -->
            <a href="{{ url('/') }}" class="mobile-nav-item active" data-bs-dismiss="offcanvas">
                <i class="bi bi-house-door"></i>
                <span>Home</span>
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>

            <!-- Services collapse -->
            <div class="mobile-nav-group">
                <button class="mobile-nav-item" type="button" data-bs-toggle="collapse" data-bs-target="#m-services">
                    <i class="bi bi-laptop"></i>
                    <span>Services</span>
                    <i class="bi bi-chevron-down ms-auto accordion-icon"></i>
                </button>
                <div id="m-services" class="collapse mobile-submenu">
                    <a href="#services" data-bs-dismiss="offcanvas"><i class="bi bi-dot"></i>Web Development</a>
                    <a href="#services" data-bs-dismiss="offcanvas"><i class="bi bi-dot"></i>Mobile Apps</a>
                    <a href="#services" data-bs-dismiss="offcanvas"><i class="bi bi-dot"></i>Cloud & DevOps</a>
                    <a href="#services" data-bs-dismiss="offcanvas"><i class="bi bi-dot"></i>IT Consulting</a>
                </div>
            </div>

            <!-- Other links -->
            <a href="#why-us" class="mobile-nav-item" data-bs-dismiss="offcanvas">
                <i class="bi bi-shield-check"></i>
                <span>Why Us</span>
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>

            <a href="#blogs" class="mobile-nav-item" data-bs-dismiss="offcanvas">
                <i class="bi bi-book"></i>
                <span>News & Blogs</span>
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>

            <a href="#testimonials" class="mobile-nav-item" data-bs-dismiss="offcanvas">
                <i class="bi bi-people"></i>
                <span>Testimonials</span>
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>

            <a href="#contact" class="mobile-nav-item" data-bs-dismiss="offcanvas">
                <i class="bi bi-envelope"></i>
                <span>Contact</span>
                <i class="bi bi-chevron-right ms-auto"></i>
            </a>
        </div>

        <!-- Bottom Auth Section -->
        <div class="mt-auto p-3 bg-white border-top">
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-primary w-100 mb-2 rounded-pill">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary w-100 rounded-pill shadow-sm">
                        <i class="bi bi-person-plus me-2"></i>Get Started
                    </a>
                @endif
            @else
                <a href="{{ url('/home') }}" class="btn btn-primary w-100 rounded-pill shadow-sm">
                    <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
                </a>
            @endguest
        </div>
    </div>
</div>

<style>
    /* Mega Menu & Custom styling */
    .has-megamenu { position: static; }
    .main-header { transition: all 0.3s ease; }
    .nav-link { 
        color: #1e293b !important; 
        position: relative;
        font-size: 0.95rem;
    }
    .nav-link.active, .nav-link:hover { color: #004a99 !important; }
    
    .dropdown-toggle::after { 
        display: inline-block;
        margin-left: 0.255em;
        vertical-align: 0.255em;
        content: "";
        border-top: 0.3em solid;
        border-right: 0.3em solid transparent;
        border-bottom: 0;
        border-left: 0.3em solid transparent;
        transition: transform 0.3s ease;
    }
    .nav-item.dropdown:hover .dropdown-toggle::after { transform: rotate(180deg); }
    .nav-item.dropdown:hover > .dropdown-menu { display: block; margin-top: 0; }
    .dropdown-item { transition: all 0.2s; }
    .dropdown-item:hover { background-color: rgba(13,110,253,0.05) !important; color: #004a99 !important; }
    
    .letter-spacing-1 { letter-spacing: 1px; }
    .hover-lift-sm:hover { transform: translateY(-2px); transition: transform 0.2s; }

    /* Navbar Dropdowns */
    .dropdown-menu {
        border-radius: 1.25rem !important;
        margin-top: 10px !important;
    }
    .dropdown-item {
        padding: 0.75rem 1rem !important;
        transition: all 0.2s ease;
    }

    /* Mobile Menu Refinements */
    .hamburger-icon {
        width: 30px;
        height: 20px;
        position: relative;
        cursor: pointer;
    }
    .hamburger-icon span {
        display: block;
        position: absolute;
        height: 3px;
        width: 100%;
        background: #004a99;
        border-radius: 9px;
        transition: .25s ease-in-out;
    }
    .hamburger-icon span:nth-child(1) { top: 0px; }
    .hamburger-icon span:nth-child(2) { top: 8px; }
    .hamburger-icon span:nth-child(3) { top: 16px; }

    /* Mobile Sidebar Styling */
    .mobile-nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        margin-bottom: 4px;
        background: white;
        border: none;
        border-radius: 12px;
        color: #1e293b;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        width: 100%;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }
    
    .mobile-nav-item:hover, .mobile-nav-item.active {
        background: linear-gradient(135deg, #004a99 0%, #0056b3 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(0, 74, 153, 0.2);
    }
    
    .mobile-nav-item i:first-child {
        font-size: 1.2rem;
        width: 24px;
        text-align: center;
    }
    
    .mobile-nav-item .accordion-icon {
        transition: transform 0.3s ease;
        font-size: 0.9rem;
    }
    
    .mobile-nav-item[aria-expanded="true"] .accordion-icon {
        transform: rotate(180deg);
    }
    
    .mobile-submenu {
        padding: 8px 0 12px 0;
        margin-left: 12px;
        border-left: 2px solid #e2e8f0;
    }
    
    .mobile-submenu a {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        color: #475569;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.2s ease;
    }
    
    .mobile-submenu a:hover {
        background: #f1f5f9;
        color: #004a99;
        padding-left: 20px;
    }
    
    .mobile-nav-group { margin-bottom: 4px; }
    .collapse { transition: height 0.35s ease; }

    .top-bar {
        background-color: #004a99 !important;
        font-size: 0.85rem;
        position: relative;
        z-index: 1030;
    }
    .top-bar .dropdown-menu {
        z-index: 1032 !important;
    }
</style>
