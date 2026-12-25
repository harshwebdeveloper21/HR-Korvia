<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>HR Portal - Sign In</title>
    <link rel="shortcut icon" href="<?= base_url(env('ImagePath') . 'assets/images/fab_fav_icon.png') ?>" type="image/png">
    <link rel="icon" href="<?= base_url(env('ImagePath') . 'assets/images/fab_fav_icon.png') ?>" type="image/png" sizes="192x192">
    <link rel="icon" href="<?= base_url(env('ImagePath') . 'assets/images/fab_fav_icon.png') ?>" type="image/png" sizes="512x512">
    <link rel="icon" href="<?= base_url(env('ImagePath') . 'assets/images/fab_fav_icon.png') ?>" type="image/png" sizes="32x32">
    <link rel="icon" href="<?= base_url(env('ImagePath') . 'assets/images/fab_fav_icon.png') ?>" type="image/png" sizes="16x16">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url(env('ImagePath') . 'assets/images/fab_fav_icon.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url(env('ImagePath') . 'assets/images/fab_fav_icon.png') ?>">
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <meta name="msapplication-TileImage" content="<?= base_url(env('ImagePath') . 'assets/images/fab_fav_icon.png') ?>">
    <meta name="msapplication-TileColor" content="<?= esc(getPrimaryColor()) ?>">
    <meta name="theme-color" content="<?= esc(getPrimaryColor()) ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Fablead HRMS">
    <meta name="application-name" content="Fablead HRMS">
    <link rel="stylesheet" href="<?= base_url(env('ImagePath') . 'assets/vendors/mdi/css/materialdesignicons.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url(env("ImagePath") . "assets/css/login.css?v=" . time()) ?>">
    <?= view('dashboard/theme') ?>
    <style>
        .login-card-wrapper {
            max-width: 463px !important;
        }
        .login-card {
            padding: 22px 36px !important;
        }
        .login-logo-container {
            margin-bottom: 14px !important;
        }
        .login-logo-container img, .login-logo img, .login-brand img {
            max-height: 42px !important;
        }
        .login-header, .login-title-wrap {
            margin-bottom: 12px !important;
        }
        .login-form-group, .login-card .form-group, .login-card .mb-3 {
            margin-bottom: 10px !important;
        }
        .login-card .form-control {
            height: 40px !important;
        }
        .btn-login-submit {
            height: 42px !important;
            padding: 8px 16px !important;
            margin-top: 4px !important;
        }
        .login-legal-links {
            margin-top: 10px;
            text-align: center;
            font-size: 11px;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            white-space: nowrap;
        }
        .login-legal-links a {
            color: #475569;
            text-decoration: none;
        }
        .login-legal-links a:hover {
            color: #072f22;
            text-decoration: underline;
        }
        .login-legal-links .legal-sep {
            color: #cbd5e1;
        }
        @media (max-width: 480px) {
            .login-legal-links {
                flex-wrap: wrap;
                white-space: normal;
                gap: 6px 12px;
            }
            .login-legal-links .legal-sep {
                display: none;
            }
        }
        .login-helpline-box {
            margin-top: 8px !important;
            padding: 8px 10px !important;
        }
        .login-footer {
            margin-top: 8px !important;
        }
        #legalPolicyModal .modal-dialog {
            max-width: 800px;
        }
        #legalPolicyModal .modal-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 20px;
        }
        #legalPolicyModal .modal-title {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }
        #legalPolicyModal .modal-body {
            font-size: 13.5px;
            line-height: 1.65;
            padding: 18px 22px;
        }
        #legalPolicyModal .modal-body h2 {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 10px;
        }
        #legalPolicyModal .modal-body h3 {
            font-size: 15px;
            font-weight: 700;
            margin: 14px 0 6px;
        }
        #legalPolicyModal .modal-body ul {
            padding-left: 20px;
            margin-bottom: 10px;
        }
        #legalPolicyModal .modal-body li {
            margin-bottom: 4px;
        }
        #legalPolicyModal .modal-footer {
            border-top: 1px solid #e2e8f0;
            padding: 12px 20px;
        }
        @media (min-width: 768px) and (max-height: 720px) {
            body {
                margin: 0;
            }
            .login-wrapper,
            .auth-wrapper,
            .login-container {
                min-height: 100dvh !important;
                padding: 8px !important;
                box-sizing: border-box !important;
            }
            .login-card {
                padding: 16px 26px !important;
            }
            .login-logo img,
            .login-brand img {
                height: 40px !important;
                max-height: 40px !important;
            }
            .login-header,
            .login-title-wrap {
                margin-bottom: 10px !important;
            }
            .login-card .form-group,
            .login-card .mb-3 {
                margin-bottom: 10px !important;
            }
            .login-card .form-control,
            .btn-login-submit {
                height: 42px !important;
                padding-top: 8px !important;
                padding-bottom: 8px !important;
            }
        }
        @media (max-width: 576px) {
            body.login-page-body {
                margin: 0 !important;
                padding: 16px 12px !important;
            }
            .login-card-wrapper {
                width: 100% !important;
                max-width: 460px !important;
                min-width: 0 !important;
                margin: 0 auto !important;
                box-sizing: border-box !important;
            }
            .login-card {
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
                margin: 0 !important;
                padding: 20px 18px !important;
                box-sizing: border-box !important;
            }
            .login-legal-links {
                flex-wrap: wrap !important;
                white-space: normal !important;
                justify-content: center !important;
                gap: 6px 12px !important;
            }
            .login-legal-links .legal-sep {
                display: none !important;
            }
            .login-helpline-box .helpline-top {
                flex-wrap: wrap !important;
            }
        }
        @media (min-width: 577px) and (max-width: 1024px) {
            body.login-page-body {
                padding: 24px 16px !important;
            }
            .login-card-wrapper {
                width: 100% !important;
                max-width: 460px !important;
                min-width: 0 !important;
                margin: 0 auto !important;
                box-sizing: border-box !important;
            }
            .login-card {
                width: 100% !important;
                max-width: 460px !important;
                margin: 0 auto !important;
                box-sizing: border-box !important;
            }
            #legalPolicyModal .modal-dialog {
                max-width: calc(100vw - 48px) !important;
                margin: 12px auto !important;
            }
        }
    </style>
</head>

<body class="login-page-body">

    <!-- Floating Background Canvas Elements -->
    <div class="login-bg-container">
        <!-- Interactive Particle Wave Canvas -->
        <canvas id="particleCanvas"></canvas>

        <!-- Radial Dot Grid -->
        <div class="login-bg-grid"></div>

        <!-- Ambient Glowing Mesh Orbs -->
        <div class="floating-orb floating-orb-1"></div>
        <div class="floating-orb floating-orb-2"></div>
        <div class="floating-orb floating-orb-3"></div>
    </div>

    <!-- Loading overlay -->
    <div id="loader" style="display: none;">
        <div class="loader-dots">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    <!-- Main Centered Login Card -->
    <div class="login-card-wrapper">
        <div class="login-card">
            
            <!-- Brand Logo -->
            <div class="login-logo-container">
                <a href="https://www.fableadtechnolabs.com/" target="_blank" title="Fablead Developers Technolab">
                    <img src="<?= base_url(env('ImagePath') . 'assets/images/fab_logo.png') ?>" alt="Fablead HRMS" class="login-logo">
                </a>
            </div>

            <!-- Welcome Header with proper breathing room -->
            <div class="login-header">
                <h4>Hello! Let's get started</h4>
                <p>Sign in to continue to your HR portal</p>
            </div>

            <!-- Login Form -->
            <form id="loginForm" novalidate>
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                
                <!-- Email Address -->
                <div class="login-form-group">
                    <label for="exampleInputEmail1" class="login-label">Email Address</label>
                    <div class="login-input-wrapper">
                        <i class="mdi mdi-email-outline input-icon"></i>
                        <input type="email" class="form-control" id="exampleInputEmail1" placeholder="name@company.com" name="email" autocomplete="email" required>
                    </div>
                    <span id="emailError" class="login-field-error"></span>
                </div>

                <!-- Password -->
                <div class="login-form-group">
                    <label for="exampleInputPassword1" class="login-label">Password</label>
                    <div class="login-input-wrapper">
                        <i class="mdi mdi-lock-outline input-icon"></i>
                        <input type="password" name="password" class="form-control" id="exampleInputPassword1" placeholder="Enter your password" autocomplete="current-password" required>
                        <i class="mdi mdi-eye-outline toggle-password" title="Toggle password visibility"></i>
                    </div>
                    <span id="passwordError" class="login-field-error"></span>
                </div>

                <!-- Options Row: Remember Me -->
                <div class="login-options-row">
                    <label class="login-checkbox-label">
                        <input type="checkbox" name="remember_me" value="1">
                        <span>Remember Me</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button class="btn-login-submit" id="btnSubmit" type="submit">
                    <span>SIGN IN</span>
                </button>

                <!-- Feedback / Status Alerts -->
                <div id="loginAlertBox" class="login-alert-box" style="display: none;"></div>
            </form>

            <!-- Footer Legal Links -->
            <div class="login-legal-links">
                <a href="javascript:void(0)" class="js-open-policy" data-policy="refund_cancellation_policy" data-title="No Refund &amp; Cancellation Policy">No Refund &amp; Cancellation Policy</a>
                <span class="legal-sep">|</span>
                <a href="javascript:void(0)" class="js-open-policy" data-policy="terms_and_conditions" data-title="Terms &amp; Conditions">Terms &amp; Conditions</a>
                <span class="legal-sep">|</span>
                <a href="javascript:void(0)" class="js-open-policy" data-policy="privacy_policy" data-title="Privacy Policy">Privacy Policy</a>
            </div>

            <?php
                $hl = [];
                try {
                    $hl = (new \App\Services\AdminProductPortalService())->getHelpline();
                } catch (\Throwable $e) {
                    $hl = [];
                }
                $hlActive = (string) ($hl['helpline_active'] ?? '1') === '1';
                $hlNumber = trim((string) ($hl['helpline_number'] ?? ''));
                $hlTel = preg_replace('/[^+\d]/', '', $hlNumber);
                $monFri = trim((string) ($hl['monday_friday_timing'] ?? ''));
                $satTiming = trim((string) ($hl['saturday_timing'] ?? ''));
                $sunTiming = trim((string) ($hl['sunday_timing'] ?? 'Closed'));
            ?>
            <?php if ($hlActive && $hlNumber !== ''): ?>
            <!-- Customer Helpline Support Box -->
            <div class="login-helpline-box" id="loginHelplineBox" style="margin-top: 12px; padding: 10px 12px; border-radius: 10px; background: #f2f9f6; border: 1px dashed rgba(7, 47, 34, 0.35);">
                <div class="helpline-top" style="display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;">
                    <span class="helpline-title" style="display: inline-flex; align-items: center; gap: 5px; font-size: 12.5px; font-weight: 700; color: #072f22;">
                        <i class="mdi mdi-headset"></i> Helpline Support
                    </span>
                    <a href="tel:<?= esc($hlTel) ?>" class="helpline-phone" style="display: inline-flex; align-items: center; gap: 4px; font-size: 12.5px; font-weight: 700; color: #0f172a; text-decoration: none;">
                        <i class="mdi mdi-phone"></i> <?= esc($hlNumber) ?>
                    </a>
                </div>
                <?php if ($monFri !== '' || $satTiming !== ''): ?>
                <div class="helpline-hours" style="margin-top: 4px; font-size: 11px; color: #64748b; line-height: 1.4;">
                    <?php if ($monFri !== ''): ?>Mon–Fri: <?= esc($monFri) ?><?php endif; ?><?php if ($monFri !== '' && $satTiming !== ''): ?> | <?php endif; ?><?php if ($satTiming !== ''): ?>Sat: <?= esc($satTiming) ?><?php endif; ?><?php if ($sunTiming !== '' && strcasecmp($sunTiming, 'Closed') !== 0): ?> | Sun: <?= esc($sunTiming) ?><?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Footer -->
            <div class="login-footer">
                <a href="https://www.fableadtechnolabs.com/" target="_blank">
                    © <?= date('Y') ?> Copyright - Fablead Developers Technolab
                </a>
            </div>

        </div>
    </div>

    <!-- Legal Policy Modal -->
    <div class="modal fade legal-policy-modal" id="legalPolicyModal" tabindex="-1" aria-labelledby="legalPolicyModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="legalPolicyModalTitle">Policy</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="legalPolicyModalBody">
                    <div class="text-center py-4 text-muted">Loading policy...</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php
        $legalPoliciesData = [];
        try {
            $lpResp = (new \App\Services\AdminProductPortalService())->getLegalPolicies();
            $legalPoliciesData = is_array($lpResp['data'] ?? null) ? $lpResp['data'] : [];
        } catch (\Throwable $e) {
            $legalPoliciesData = [];
        }
    ?>
    <script>
        (function () {
            const policiesMap = <?= json_encode($legalPoliciesData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?: '{}' ?>;
            let legalPolicyModalInstance = null;
            const modalEl = document.getElementById('legalPolicyModal');
            if (modalEl) {
                modalEl.addEventListener('hide.bs.modal', function () {
                    if (document.activeElement && modalEl.contains(document.activeElement)) {
                        document.activeElement.blur();
                    }
                });
            }
            document.querySelectorAll('.js-open-policy').forEach(function (el) {
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    const key = el.getAttribute('data-policy') || '';
                    const title = el.getAttribute('data-title') || 'Policy';
                    const titleEl = document.getElementById('legalPolicyModalTitle');
                    const bodyEl = document.getElementById('legalPolicyModalBody');
                    const modalEl = document.getElementById('legalPolicyModal');
                    if (titleEl) titleEl.textContent = title;
                    if (bodyEl) {
                        bodyEl.innerHTML = policiesMap[key] || '<p class="text-muted mb-0">Unable to load policy details right now.</p>';
                    }
                    if (modalEl && typeof bootstrap !== 'undefined') {
                        legalPolicyModalInstance = legalPolicyModalInstance || new bootstrap.Modal(modalEl);
                        legalPolicyModalInstance.show();
                    }
                });
            });
        })();
    </script>

    <script>
        $(document).ready(function() {

            $('#loginForm').on('submit', function(e) {
                e.preventDefault();

                let hasError = false;
                const email = $('#exampleInputEmail1').val().trim();
                const password = $('#exampleInputPassword1').val().trim();

                // Validate email
                if (!email) {
                    $('#emailError').text('Email is required.');
                    hasError = true;
                } else {
                    $('#emailError').text('');
                }

                // Validate password
                if (!password) {
                    $('#passwordError').text('Password is required.');
                    hasError = true;
                } else {
                    $('#passwordError').text('');
                }

                if (hasError) return;

                const $btn = $('#btnSubmit');
                const originalBtnText = $btn.html();
                
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Signing in...');
                $('#loginAlertBox').hide().empty();

                $.ajax({
                    url: '/login',
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.status === 'success') {
                            localStorage.setItem('token', response.token);

                            $('#loginAlertBox')
                                .html('<div class="alert alert-success"><i class="mdi mdi-check-circle-outline me-2"></i>Login Successful! Redirecting...</div>')
                                .slideDown(200);

                            setTimeout(() => {
                                window.location.href = response.redirect || '/dashboard';
                            }, 800);
                        } else {
                            $btn.prop('disabled', false).html(originalBtnText);
                            $('#loginAlertBox')
                                .html('<div class="alert alert-danger"><i class="mdi mdi-alert-circle-outline me-2"></i>' + (response.message || 'Login failed.') + '</div>')
                                .slideDown(200);
                        }
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).html(originalBtnText);

                        let errorMsg = 'Invalid email or password.';

                        if (xhr.status === 400 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            if (errors.email) $('#emailError').text(errors.email);
                            if (errors.password) $('#passwordError').text(errors.password);
                            return;
                        }

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }

                        $('#loginAlertBox')
                            .html('<div class="alert alert-danger"><i class="mdi mdi-alert-circle-outline me-2"></i>' + errorMsg + '</div>')
                            .slideDown(200);
                    }
                });
            });

            // Clear errors on input
            $('#exampleInputEmail1, #exampleInputPassword1').on('input', function() {
                $('#loginAlertBox').slideUp(150).empty();
                $('#emailError').text('');
                $('#passwordError').text('');
            });

            // Toggle password visibility
            $('.toggle-password').on('click', function() {
                $(this).toggleClass('mdi-eye-outline mdi-eye-off-outline');
                const input = $('#exampleInputPassword1');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                } else {
                    input.attr('type', 'password');
                }
            });

        });

        // ══════════════════════════════════════════════════════
        // Interactive Ambient Particle Mesh Canvas
        // ══════════════════════════════════════════════════════
        (function() {
            const canvas = document.getElementById('particleCanvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let width, height;
            let particles = [];
            const particleCount = 38;
            const maxDistance = 110;
            const mouse = { x: null, y: null, radius: 140 };

            function resize() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            }
            window.addEventListener('resize', resize);
            resize();

            window.addEventListener('mousemove', function(e) {
                mouse.x = e.clientX;
                mouse.y = e.clientY;
            });

            window.addEventListener('mouseout', function() {
                mouse.x = null;
                mouse.y = null;
            });

            class Particle {
                constructor() {
                    this.x = Math.random() * width;
                    this.y = Math.random() * height;
                    this.vx = (Math.random() - 0.5) * 0.6;
                    this.vy = (Math.random() - 0.5) * 0.6;
                    this.radius = Math.random() * 2 + 1.2;
                }
                update() {
                    this.x += this.vx;
                    this.y += this.vy;

                    if (this.x < 0 || this.x > width) this.vx *= -1;
                    if (this.y < 0 || this.y > height) this.vy *= -1;

                    // Mouse gentle repulsion
                    if (mouse.x !== null && mouse.y !== null) {
                        const dx = mouse.x - this.x;
                        const dy = mouse.y - this.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < mouse.radius) {
                            const force = (mouse.radius - dist) / mouse.radius;
                            this.x -= (dx / dist) * force * 1.5;
                            this.y -= (dy / dist) * force * 1.5;
                        }
                    }
                }
                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(230, 97, 54, 0.4)';
                    ctx.fill();
                }
            }

            for (let i = 0; i < particleCount; i++) {
                particles.push(new Particle());
            }

            function animate() {
                ctx.clearRect(0, 0, width, height);

                for (let i = 0; i < particles.length; i++) {
                    particles[i].update();
                    particles[i].draw();

                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const dist = Math.sqrt(dx * dx + dy * dy);

                        if (dist < maxDistance) {
                            const alpha = (1 - dist / maxDistance) * 0.16;
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.strokeStyle = `rgba(230, 97, 54, ${alpha})`;
                            ctx.lineWidth = 1;
                            ctx.stroke();
                        }
                    }
                }
                requestAnimationFrame(animate);
            }
            animate();
        })();
    </script>
</body>

</html>
