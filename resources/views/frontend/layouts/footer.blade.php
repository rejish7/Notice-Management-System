<!-- Footer -->
<footer class="footer-modern">
    <div class="footer-main">
        <div class="container">
            <div class="row gy-4">
                  <!-- Contact Section -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h3 class="site-title">{{ $settings->site_name ?? 'Notice Management' }}</h3>
                        <ul class="footer-contact">
                            @if(!empty($settings['phone']))
                            <li><a href="tel:{{ $settings['phone'] }}">Phone: {{ $settings['phone'] }}</a></li>
                            @endif
                            @if(!empty($settings['email']))
                            <li><a href="mailto:{{ $settings['email'] }}">Email: {{ $settings['email'] }}</a></li>
                            @endif
                        </ul>
                    </div>
                </div>


                <div class="col-lg-1"></div>

                <!-- Quick Links -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <ul class="footer-links">
                            <li><a href="{{ route('notices.index') }}">Notice</a></li>
                            <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                            <li><a href="https://api.whatsapp.com/send/?phone=9801309237&text=" target="_blank">Advertise with us</a></li>
                        </ul>
                    </div>
                </div>

              <!-- Subscribe Section -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget">
                        <p class="subscribe-text">Subscribe for updates on <span class="highlight">online forms</span> and other <span class="highlight">scholarships information</span>!</p>

                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form">
                            @csrf
                            <div class="input-group">
                                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                                <button type="submit" class="btn-subscribe">
                                    Subscribe
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-1"></div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="text-center py-3">
                <p class="mb-0">&copy; {{ date('Y') }} {{ $settings->site_name ?? 'Notice Management' }}. All rights reserved.</p>
            </div>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
        @if(session('success'))
        <div id="toast-success" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div id="toast-error" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
        @endif
    </div>
</footer>

<style>
.footer-modern {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: #ffffff;
    margin-top: 80px;
    box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.1);
}

.footer-main {
    padding: 50px 0 30px;
}

.footer-widget {
    padding: 0 15px;
}

.subscribe-text {
    color: rgba(255, 255, 255, 0.95);
    font-size: 15px;
    line-height: 1.8;
    margin-bottom: 20px;
}

.subscribe-text .highlight {
    color: #4CAF50;
    font-weight: 600;
}

.newsletter-form .input-group {
    display: flex;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    border-radius: 50px;
    overflow: hidden;
    background: white;
}

.newsletter-form .form-control {
    border: none;
    padding: 14px 20px;
    font-size: 14px;
    background: transparent;
    flex: 1;
}

.newsletter-form .form-control:focus {
    box-shadow: none;
    outline: none;
}

.newsletter-form .btn-subscribe {
    padding: 14px 30px;
    background: #4CAF50;
    border: none;
    color: white;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.newsletter-form .btn-subscribe:hover {
    background: #45a049;
    transform: scale(1.05);
}

.site-title {
    font-size: 24px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 20px;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 12px;
}

.footer-links a {
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    font-size: 15px;
    transition: all 0.3s ease;
    display: inline-block;
    position: relative;
}

.footer-links a::before {
    content: '→';
    margin-right: 8px;
    opacity: 0;
    transition: all 0.3s ease;
    position: absolute;
    left: -20px;
}

.footer-links a:hover {
    color: #4CAF50;
    padding-left: 20px;
}

.footer-links a:hover::before {
    opacity: 1;
}

.footer-contact {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-contact li {
    margin-bottom: 12px;
}

.footer-contact a {
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    font-size: 15px;
    transition: color 0.3s ease;
    display: block;
}

.footer-contact a:hover {
    color: #4CAF50;
}

.footer-bottom {
    background: rgba(0, 0, 0, 0.2);
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    margin-top: 30px;
}

.footer-bottom p {
    color: rgba(255, 255, 255, 0.8);
    font-size: 14px;
}

.toast {
    border-radius: 10px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(10px);
}

@media (max-width: 768px) {
    .footer-main {
        padding: 40px 0 20px;
    }

    .site-title {
        font-size: 20px;
    }

    .footer-widget {
        margin-bottom: 30px;
        text-align: center;
    }

    .footer-links,
    .footer-contact {
        text-align: center;
    }

    .newsletter-form .input-group {
        flex-direction: column;
        border-radius: 12px;
    }

    .newsletter-form .btn-subscribe {
        border-radius: 0 0 12px 12px;
    }

    .footer-links a:hover {
        padding-left: 0;
    }

    .footer-links a::before {
        display: none;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('JavaScript/script.js') }}"></script>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        const successToast = document.getElementById('toast-success');
        const errorToast = document.getElementById('toast-error');

        if (successToast) {
            new bootstrap.Toast(successToast).show();
        }

        if (errorToast) {
            new bootstrap.Toast(errorToast).show();
        }
    });
</script>
