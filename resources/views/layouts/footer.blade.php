<!-- Main Reusable Footer Component -->
<footer class="main-footer" style="background-color: #0d1322; color: #94a3b8; padding-top: 60px; margin-bottom: 0 !important; font-family: system-ui, -apple-system, sans-serif;">    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div class="row g-4" style="display: flex; flex-wrap: wrap; margin-right: -15px; margin-left: -15px;">
            
            <!-- Vision Column -->
            <div class="col-lg-4 col-md-6" style="flex: 0 0 auto; width: 33.333333%; padding: 0 15px;">
                <h5 class="footer-title" style="color: #ffffff; font-size: 18px; font-weight: 700; margin-bottom: 20px;">Step2Success Vision</h5>
                <p class="small leading-relaxed" style="font-size: 13.5px; line-height: 1.6; color: #94a3b8;">
                    Empowering your future with core architectural guidance, specialized skills, and backend engineering execution capabilities. Your deployment starts here.
                </p>
                <div class="social-icons mt-4" style="display: flex; gap: 12px; margin-top: 20px;">
                    <a href="#" style="width: 36px; height: 36px; border-radius: 50%; background-color: rgba(255,255,255,0.08); color: #ffffff; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: background 0.2s;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" style="width: 36px; height: 36px; border-radius: 50%; background-color: rgba(255,255,255,0.08); color: #ffffff; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: background 0.2s;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="width: 36px; height: 36px; border-radius: 50%; background-color: rgba(255,255,255,0.08); color: #ffffff; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: background 0.2s;"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" style="width: 36px; height: 36px; border-radius: 50%; background-color: rgba(255,255,255,0.08); color: #ffffff; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: background 0.2s;"><i class="fab fa-github"></i></a>
                </div>
            </div>

            <!-- Sitemap Column -->
            <div class="col-lg-2 col-md-6" style="flex: 0 0 auto; width: 16.666667%; padding: 0 15px;">
                <h5 class="footer-title" style="color: #ffffff; font-size: 18px; font-weight: 700; margin-bottom: 20px;">Sitemap</h5>
                <ul class="list-unstyled footer-links small" style="list-style: none; padding: 0; margin: 0; font-size: 13.5px;">
                    <li style="margin-bottom: 10px;"><a href="/" style="color: #94a3b8; text-decoration: none; transition: color 0.2s;">Home Console</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ Route::has('about') ? route('about') : '#' }}" style="color: #94a3b8; text-decoration: none; transition: color 0.2s;">About Infrastructure</a></li>
                    <li style="margin-bottom: 10px;"><a href="{{ Route::has('user.courses.index') ? route('user.courses.index') : '/courses' }}" style="color: #94a3b8; text-decoration: none; transition: color 0.2s;">System Courses</a></li>
                    <li style="margin-bottom: 10px;"><a href="#" style="color: #94a3b8; text-decoration: none; transition: color 0.2s;">Contact Protocols</a></li>
                </ul>
            </div>

            <!-- Base Coordinates Column -->
            <div class="col-lg-3 col-md-6" style="flex: 0 0 auto; width: 25%; padding: 0 15px;">
                <h5 class="footer-title" style="color: #ffffff; font-size: 18px; font-weight: 700; margin-bottom: 20px;">Base Coordinates</h5>
                <ul class="list-unstyled footer-links small" style="list-style: none; padding: 0; margin: 0; font-size: 13.5px;">
                    <li style="margin-bottom: 12px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-map-marker-alt text-primary" style="color: #004aad !important;"></i> Karachi, Pakistan</li>
                    <li style="margin-bottom: 12px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-phone text-primary" style="color: #004aad !important;"></i> +92 300 1234567</li>
                    <li style="margin-bottom: 12px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-envelope text-primary" style="color: #004aad !important;"></i> core@step2success.com</li>
                </ul>
            </div>

            <!-- Newsletter Feed Column -->
            <div class="col-lg-3 col-md-6" style="flex: 0 0 auto; width: 25%; padding: 0 15px;">
                <h5 class="footer-title" style="color: #ffffff; font-size: 18px; font-weight: 700; margin-bottom: 20px;">Newsletter Feed</h5>
                <p class="small mb-3" style="font-size: 13.5px; color: #94a3b8; margin-bottom: 15px;">Subscribe to intercept new development modules.</p>
                <div class="input-group mb-3" style="display: flex; width: 100%;">
                    <input type="text" class="form-control" placeholder="Identity secure email..." style="background-color: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #ffffff; padding: 10px 14px; border-radius: 6px 0 0 6px; font-size: 13px; outline: none; flex: 1;">
                    <button class="btn btn-primary" type="button" style="border-radius: 0 6px 6px 0; background-color: #004aad; border: 0; color: #ffffff; padding: 10px 20px; font-weight: 600; cursor: pointer;">Join</button>
                </div>
            </div>

        </div>
    </div>

    <!-- Copyright Section -->
    <div class="copyright-area text-center text-xs tracking-wider" style="border-top: 1px solid rgba(255, 255, 255, 0.08); margin-top: 50px; padding: 20px 0; text-align: center;">
        <div class="container">
            <p class="mb-0 small" style="margin: 0; font-size: 13px; color: #64748b;">
                &copy; {{ date('Y') }} <strong style="color: #ffffff;">Step2Success</strong>. All Engineering Framework Rights Reserved.
            </p>
        </div>
    </div>
</footer>