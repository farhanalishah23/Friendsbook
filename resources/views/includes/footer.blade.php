<!-- Footer Section Start -->
<footer class="footer-wrap bg-rock">
    <div class="container">
        <img src="img/footer-shape-1.png" alt="Image" class="footer-shape-one">
        <img src="img/footer-shape-2.png" alt="Image" class="footer-shape-two">
        <div class="row pt-100 pb-75">
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                <div class="footer-widget">
                    <a href="{{ route('home') }}" class="footer-logo">
                        <img src="{{ getSiteLogoUrl() }}" alt="Image">
                    </a>
                    <p class="comp-desc">
                        {{ siteSetting('company_description') }}
                    </p>
                    <div class="social-link">
                        <ul class="social-profile list-style style1">
                            <li>
                                <a target="_blank" href="{{ siteSetting('facebook_link') }}">
                                    <i class="ri-facebook-fill"></i>
                                </a>
                            </li>
                            <li>
                                <a target="_blank" href="{{ siteSetting('twitter_link') }}">
                                    <i class="ri-twitter-fill"></i>
                                </a>
                            </li>
                            <li>
                                <a target="_blank" href="{{ siteSetting('linkedin_link') }}">
                                    <i class="ri-linkedin-fill"></i>
                                </a>
                            </li>
                            <li>
                                <a target="_blank" href="{{ siteSetting('youtube_link') }}">
                                    <i class="ri-youtube-fill"></i>
                                </a>
                            </li>
                            <li>
                                <a target="_blank" href="{{ siteSetting('tiktok_link') }}">
                                    <i class="ri-tiktok-fill"></i>
                                </a>
                            </li>
                            <li>
                                <a target="_blank" href="{{ siteSetting('instagram_link') }}">
                                    <i class="ri-instagram-fill"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                <div class="footer-widget">
                    <h3 class="footer-widget-title">Our Company</h3>
                    <ul class="footer-menu list-style">
                        <li>
                            <a href="{{ route('faqs') }}">
                                <i class="flaticon-next"></i>
                                FAQs
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('terms') }}">
                                <i class="flaticon-next"></i>
                                Terms of Service
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('privacyPolicy') }}">
                                <i class="flaticon-next"></i>
                                Privacy Policy
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contactUs') }}">
                                <i class="flaticon-next"></i>
                                Contact Us
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('aboutUs') }}">
                                <i class="flaticon-next"></i>
                                About Us
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            {{-- <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6">
                <div class="footer-widget">
                    <h3 class="footer-widget-title">Products</h3>
                    <ul class="footer-menu list-style">
                        <li>
                            <a href="service-one.html">
                                <i class="flaticon-next"></i>
                                Online Payment
                            </a>
                        </li>
                        <li>
                            <a href="service-one.html">
                                <i class="flaticon-next"></i>
                                Deposit Skim
                            </a>
                        </li>
                        <li>
                            <a href="service-one.html">
                                <i class="flaticon-next"></i>
                                Online Shopping
                            </a>
                        </li>
                        <li>
                            <a href="service-one.html">
                                <i class="flaticon-next"></i>
                                Master Card
                            </a>
                        </li>
                        <li>
                            <a href="service-one.html">
                                <i class="flaticon-next"></i>
                                Receive Money
                            </a>
                        </li>
                        <li>
                            <a href="service-one.html">
                                <i class="flaticon-next"></i>
                                Affiliate Program
                            </a>
                        </li>
                    </ul>
                </div>
            </div> --}}
            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                <div class="footer-widget">
                    <h3 class="footer-widget-title">Subscribe</h3>
                    <p class="newsletter-text"> Stay updated with our latest news, offers, and insights. Join our
                        newsletter to never miss a beat.
                    </p>
                    <form class="newsletter-form" id="newsletter-form">
                        <input type="email" id="newsletter-email" name="email" placeholder="Your Email">
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright-text">
        <p><i class="ri-copyright-line"></i>All Rights Reserved By <a href="{{ route('home') }}"
                target="_blank">Bank App</a></p>
    </div>
</footer>
<!-- Footer Section End -->
