 <!-- Header Section Start -->
 <header class="header-wrap style1">
     <div class="header-top">
         <button type="button" class="close-sidebar">
             <i class="ri-close-fill"></i>
         </button>
         <div class="container">
             <div class="row align-items-center">
                 <div class="col-lg-8 col-md-12">
                     <div class="header-top-left">
                         <ul class="contact-info list-style">
                             <li><i class="flaticon-call"></i> <a
                                     href="tel:{{ siteSetting('phone') }}">{{ siteSetting('phone') }}</a></li>
                             <li><i class="flaticon-email-1"></i> <a
                                     href="mailto:{{ siteSetting('email') }}">{{ siteSetting('email') }}</a>
                             </li>
                             <li><i class="flaticon-pin"></i>
                                 <p>{{ siteSetting('address') }}</p>
                             </li>
                         </ul>
                     </div>
                 </div>
                 <div class="col-lg-4 col-md-12">
                     {{-- <div class="header-top-right">
                         <ul class="header-top-menu list-style">
                             <li><a href="contact.html">Support</a></li>
                             <li><a href="contact.html">Help</a></li>
                         </ul>
                         <div class="select-lang">
                             <i class="ri-global-line"></i>
                             <div class="navbar-option-item navbar-language dropdown language-option">
                                 <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                     aria-haspopup="true" aria-expanded="false">
                                     <span class="lang-name"></span>
                                 </button>
                                 <div class="dropdown-menu language-dropdown-menu">
                                     <a class="dropdown-item" href="#">
                                         <img src="assets/img/uk.png" alt="flag">
                                         English
                                     </a>
                                     <a class="dropdown-item" href="#">
                                         <img src="assets/img/china.png" alt="flag">
                                         简体中文
                                     </a>
                                     <a class="dropdown-item" href="#">
                                         <img src="assets/img/uae.png" alt="flag">
                                         العربيّة
                                     </a>
                                 </div>
                             </div>
                         </div>
                     </div> --}}
                 </div>
             </div>
         </div>
     </div>
     <div class="header-bottom">
         <div class="container">
             <nav class="navbar navbar-expand-md navbar-light">
                 <a class="navbar-brand" href="{{ route('home') }}">
                     <img class="logo-light" src="{{ getSiteLogoUrl() }}" alt="logo" style="width:125px">
                     {{-- <img class="logo-dark" src="img/logo-white.png" alt="logo"> --}}
                 </a>
                 <div class="collapse navbar-collapse main-menu-wrap" id="navbarSupportedContent">
                     <div class="menu-close xl-none">
                         <a href="javascript:void(0)"> <i class="ri-close-line"></i></a>
                     </div>
                     <ul class="navbar-nav ms-auto">
                         {{-- <li class="nav-item  has-dropdown">
                             <a href="#" class="nav-link active">
                                 Home
                                 <i class="ri-arrow-down-s-line"></i>
                             </a>
                             <ul class="dropdown-menu">
                                 <li class="nav-item">
                                     <a href="index.html" class="nav-link active">Home One</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="index-2.html" class="nav-link ">Home Two</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="index-3.html" class="nav-link">Home Three</a>
                                 </li>
                             </ul>
                         </li> --}}
                         <li class="nav-item ">
                             <a href="{{ route('home') }}"
                                 class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                                 Home
                             </a>
                         </li>
                         <li class="nav-item ">
                             <a href="{{ route('aboutUs') }}"
                                 class="nav-link {{ request()->routeIs('aboutUs') ? 'active' : '' }}">
                                 About Us
                             </a>
                         </li>
                         {{-- <li class="nav-item has-dropdown">
                             <a href="#" class="nav-link">
                                 Service
                                 <i class="ri-arrow-down-s-line"></i>
                             </a>
                             <ul class="dropdown-menu">
                                 <li class="nav-item">
                                     <a href="service-one.html" class="nav-link">Service One</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="service-two.html" class="nav-link">Service Two</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="service-details.html" class="nav-link">Service Details</a>
                                 </li>
                             </ul>
                         </li> --}}
                         <li class="nav-item has-dropdown">
                             <a href="#"
                                 class="nav-link {{ request()->routeIs('faqs') || request()->routeIs('terms') || request()->routeIs('privacyPolicy') ? 'active' : '' }}">
                                 Pages
                                 <i class="ri-arrow-down-s-line"></i>
                             </a>
                             <ul class="dropdown-menu">
                                 {{-- <li class="nav-item">
                                     <a href="#" class="nav-link">
                                         Project
                                         <i class="ri-arrow-down-s-line"></i>
                                     </a>
                                     <ul class="dropdown-menu">
                                         <li class="nav-item">
                                             <a href="project.html" class="nav-link">Our Project</a>
                                         </li>
                                         <li class="nav-item">
                                             <a href="project-details.html" class="nav-link">Single Project</a>
                                         </li>
                                     </ul>
                                 </li> --}}
                                 {{-- <li class="nav-item">
                                     <a href="team.html" class="nav-link">Our Team</a>
                                 </li> --}}
                                 {{-- <li class="nav-item">
                                     <a href="open-account.html" class="nav-link">Open Account</a>
                                 </li> --}}
                                 {{-- <li class="nav-item">
                                     <a href="apply-loan.html" class="nav-link">Apply Loan</a>
                                 </li> --}}
                                 {{-- <li class="nav-item">
                                     <a href="pricing.html" class="nav-link">Pricing Plan</a>
                                 </li> --}}
                                 <li class="nav-item">
                                     <a href="{{ route('faqs') }}"
                                         class="nav-link {{ request()->routeIs('faqs') ? 'active' : '' }}">FAQ</a>
                                 </li>
                                 {{-- <li class="nav-item">
                                     <a href="testimonials.html" class="nav-link">Testimonials</a>
                                 </li> --}}
                                 <li class="nav-item ">
                                     <a href="{{ route('terms') }}"
                                         class="nav-link {{ request()->routeIs('terms') ? 'active' : '' }}">Terms of
                                         Service</a>
                                 </li>
                                 <li class="nav-item ">
                                     <a href="{{ route('privacyPolicy') }}"
                                         class="nav-link {{ request()->routeIs('privacyPolicy') ? 'active' : '' }}">Privacy
                                         Policy</a>
                                 </li>
                                 {{-- <li class="nav-item">
                                     <a href="error-404.html" class="nav-link">404 Error Page</a>
                                 </li> --}}
                             </ul>
                         </li>
                         {{-- <li class="nav-item has-dropdown">
                             <a href="#" class="nav-link">
                                 Blog
                                 <i class="ri-arrow-down-s-line"></i>
                             </a>
                             <ul class="dropdown-menu">
                                 <li class="nav-item">
                                     <a href="#" class="nav-link">
                                         Blog Layout
                                         <i class="ri-arrow-down-s-line"></i>
                                     </a>
                                     <ul class="dropdown-menu">
                                         <li class="nav-item">
                                             <a href="blog-no-sidebar.html" class="nav-link">Blog Grid</a>
                                         </li>
                                         <li class="nav-item">
                                             <a href="blog-left-sidebar.html" class="nav-link">Blog Left Sidebar</a>
                                         </li>
                                         <li class="nav-item">
                                             <a href="blog-right-sidebar.html" class="nav-link">Blog Right Sidebar</a>
                                         </li>
                                     </ul>
                                 </li>
                                 <li class="nav-item">
                                     <a href="#" class="nav-link">
                                         Single Blog
                                         <i class="ri-arrow-down-s-line"></i>
                                     </a>
                                     <ul class="dropdown-menu">
                                         <li class="nav-item">
                                             <a href="blog-details-no-sidebar.html" class="nav-link">Blog Details No
                                                 Sidebar</a>
                                         </li>
                                         <li class="nav-item">
                                             <a href="blog-details-left-sidebar.html" class="nav-link">Blog Details
                                                 Left Sidebar</a>
                                         </li>
                                         <li class="nav-item">
                                             <a href="blog-details-right-sidebar.html" class="nav-link">Blog Details
                                                 Right Sidebar</a>
                                         </li>
                                     </ul>
                                 </li>
                             </ul>
                         </li> --}}
                         <li class="nav-item">
                             <a href="{{ route('contactUs') }}" class="nav-link">Contact Us</a>
                         </li>
                         @auth
                             <li class="nav-item has-dropdown">
                                 <a href="#" class="nav-link">
                                     My Account
                                     <i class="ri-arrow-down-s-line"></i>
                                 </a>
                                 <ul class="dropdown-menu">
                                     <li class="nav-item">
                                         <a href="{{ route('user.getProfile') }}"
                                             class="nav-link {{ request()->routeIs('user.getProfile') ? 'active' : '' }}">Profile</a>
                                     </li>
                                     <li class="nav-item">
                                         <a href="{{ route('user.dashboard') }}"
                                             class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">Dashboard</a>
                                     </li>
                                     <li class="nav-item">
                                         <a href="{{ route('user.getSettings') }}"
                                             class="nav-link {{ request()->routeIs('user.getSettings') ? 'active' : '' }}">Settings</a>
                                     </li>
                                     <li class="nav-item">
                                         <a href="{{ route('user.deposits') }}"
                                             class="nav-link {{ request()->routeIs('user.deposits') ? 'active' : '' }}">Deposits</a>
                                     </li>
                                     <li class="nav-item">
                                         <a href="{{ route('user.withdrawals') }}"
                                             class="nav-link {{ request()->routeIs('user.withdrawals') ? 'active' : '' }}">Withdrawals</a>
                                     </li>
                                     <li class="nav-item">
                                         <a href="{{ route('user.logout') }}" class="nav-link">Logout</a>
                                     </li>
                                 </ul>
                             </li>
                             <li class="nav-item">
                                 <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">{{ formatAmount(auth()->user()->fields->balance) }}</a>
                             </li>
                         @endauth

                         @guest
                             <li class="nav-item">
                                 <a href="{{ route('get.login') }}"
                                     class="nav-link {{ request()->routeIs('get.login') ? 'active' : '' }}">Login</a>
                             </li>
                             <li class="nav-item xl-none">
                                 <a href="{{ route('get.register') }}" class="btn style1">Register Now</a>
                             </li>
                         @endguest

                     </ul>
                     @guest
                         <div class="others-options  lg-none">
                             {{-- <div class="searchbox">
                             <input type="search" placeholder="Search">
                             <button type="button">
                                 <i class="flaticon-search"></i>
                             </button>
                         </div> --}}
                             <div class="header-btn lg-none">
                                 <a href="{{ route('get.register') }}" class="btn style1">Register Now</a>
                             </div>
                         </div>
                     @endguest

                 </div>
             </nav>
             <div class="mobile-bar-wrap">
                 <div class="mobile-sidebar">
                     <i class="ri-menu-4-line"></i>
                 </div>
                 <button class="searchbtn xl-none" type="button">
                     <i class="flaticon-search"></i>
                 </button>
                 <div class="mobile-menu xl-none">
                     <a href="javascript:void(0)"><i class="ri-menu-line"></i></a>
                 </div>
             </div>
         </div>
         <div class="search-area">
             <div class="container">
                 <form action="#">
                     <div class="form-group">
                         <input type="search" placeholder="Search Here" autofocus>
                     </div>
                 </form>
                 <button type="button" class="close-searchbox">
                     <i class="ri-close-line"></i>
                 </button>
             </div>
         </div>
     </div>
 </header>
 <!-- Header Section End -->
