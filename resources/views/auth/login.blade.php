@extends('layouts.layout')
@section('content')
<style>
    /* ==========================================================================
       Daadigital — Auth page (Login)
       ========================================================================== */

    .dd-auth-page {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        background: #F7F7FB;
        padding: 60px 0;
    }

    .dd-auth-page * { box-sizing: border-box; }

    .dd-auth-shell {
        max-width: 980px;
        margin: 0 auto;
        background: #fff;
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 30px 70px rgba(20,20,50,0.12);
        display: flex;
        min-height: 620px;
    }

    /* ---------- Left brand panel ---------- */
    .dd-auth-brand {
        flex: 0 0 42%;
        background: linear-gradient(150deg, #1B0F3A 0%, #3D1A6B 55%, #6C2BD9 100%);
        position: relative;
        overflow: hidden;
        padding: 50px 42px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        color: #fff;
    }

    .dd-auth-brand::before {
        content: "";
        position: absolute;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(255,61,129,0.35) 0%, rgba(255,61,129,0) 70%);
        top: -120px;
        right: -100px;
        border-radius: 50%;
    }

    .dd-auth-brand::after {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(46,134,255,0.28) 0%, rgba(46,134,255,0) 70%);
        bottom: -100px;
        left: -80px;
        border-radius: 50%;
    }

    .dd-auth-brand-top { position: relative; z-index: 2; }

    .dd-auth-logo {
        font-weight: 800;
        font-size: 22px;
        letter-spacing: -0.5px;
        margin-bottom: 40px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .dd-auth-logo img { max-height: 34px; }

    .dd-auth-brand h2 {
        font-size: 30px;
        font-weight: 800;
        line-height: 1.3;
        margin-bottom: 14px;
        letter-spacing: -0.5px;
    }

    .dd-auth-brand p {
        color: rgba(255,255,255,0.75);
        font-size: 15px;
        line-height: 1.6;
        max-width: 340px;
    }

    .dd-auth-points {
        position: relative;
        z-index: 2;
        margin-top: 30px;
    }

    .dd-auth-point {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
        font-size: 14px;
        color: rgba(255,255,255,0.9);
    }

    .dd-auth-point span.ico {
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        border-radius: 10px;
        background: rgba(255,255,255,0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .dd-auth-mock {
        position: relative;
        z-index: 2;
        margin-top: auto;
        padding-top: 30px;
    }

    .dd-auth-mock-card {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.16);
        border-radius: 16px;
        padding: 16px;
        backdrop-filter: blur(4px);
    }

    .dd-auth-mock-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    .dd-auth-mock-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: linear-gradient(120deg, #FF3D81, #FF6B35);
        flex: 0 0 30px;
    }

    .dd-auth-mock-line {
        height: 8px;
        border-radius: 4px;
        background: rgba(255,255,255,0.2);
        flex: 1;
    }

    .dd-auth-mock-line.short { max-width: 60%; }

    /* ---------- Right form panel ---------- */
    .dd-auth-form-panel {
        flex: 1;
        padding: 55px 55px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .dd-auth-form-panel h2 {
        font-size: 28px;
        font-weight: 800;
        color: #1a1a2e !important;
        margin-bottom: 6px;
        letter-spacing: -0.5px;
    }

    .dd-auth-sub {
        color: #6c6c80;
        font-size: 14.5px;
        margin-bottom: 30px;
    }

    .dd-group-input {
        margin-bottom: 18px;
    }

    .dd-group-input label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 7px;
    }

    .dd-input-wrap {
        position: relative;
    }

    .dd-input-wrap .dd-input-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #a0a0b8;
        font-size: 14px;
        pointer-events: none;
    }

    .dd-group-input .form-control {
        width: 100%;
        border: 1.5px solid #ECECF5;
        background: #F7F7FB;
        border-radius: 12px;
        padding: 13px 16px 13px 42px;
        font-size: 14.5px;
        color: #1a1a2e;
        transition: all .2s ease;
    }

    .dd-group-input .form-control:focus {
        outline: none;
        border-color: #6C5CE7;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(108,92,231,0.12);
    }

    .dd-group-input .form-control.is-invalid {
        border-color: #FF3D57;
    }

    .dd-group-input .invalid-feedback {
        display: block;
        color: #FF3D57;
        font-size: 12.5px;
        margin-top: 6px;
        font-weight: 600;
    }

    .dd-row-between {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }

    .dd-remember {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        color: #4a4a5e;
        font-weight: 600;
        cursor: pointer;
    }

    .dd-remember input {
        width: 17px;
        height: 17px;
        accent-color: #6C5CE7;
        cursor: pointer;
    }

    .dd-forgot-link {
        font-size: 13.5px;
        font-weight: 700;
        color: #6C5CE7 !important;
    }

    .dd-forgot-link:hover { text-decoration: underline; }

    .dd-recaptcha-wrap {
        margin-bottom: 18px;
    }

    .dd-captcha-error,
    .dd-math-error {
        color: #FF3D57;
        font-size: 12.5px;
        font-weight: 600;
        text-align: left;
        display: none;
        margin-top: 6px;
    }

    .dd-math-question {
        background: #F7F7FB;
        border: 1.5px solid #ECECF5;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 22px;
    }

    .dd-math-question label {
        font-size: 13.5px;
        font-weight: 700;
        color: #1a1a2e;
        display: block;
        margin-bottom: 8px;
    }

    .dd-math-question #math-question {
        color: #6C5CE7;
        font-weight: 800;
    }

    .dd-math-question .form-control {
        width: 100%;
        border: 1.5px solid #ECECF5;
        background: #fff;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 14px;
    }

    .dd-btn-submit {
        width: 100%;
        border: none;
        background: linear-gradient(120deg, #6C5CE7, #A66CFF);
        color: #fff;
        font-weight: 800;
        font-size: 15px;
        padding: 14px;
        border-radius: 12px;
        cursor: pointer;
        transition: all .2s ease;
        box-shadow: 0 10px 24px rgba(108,92,231,0.28);
    }

    .dd-btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 28px rgba(108,92,231,0.36);
    }

    .dd-divider {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 28px 0 20px;
    }

    .dd-divider::before,
    .dd-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #ECECF5;
    }

    .dd-divider span {
        font-size: 12.5px;
        color: #a0a0b8;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    .dd-social-row {
        display: flex;
        gap: 12px;
    }

    .dd-social-btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: 1.5px solid #ECECF5;
        background: #fff;
        color: #1a1a2e;
        font-weight: 700;
        font-size: 14px;
        padding: 12px;
        border-radius: 12px;
        cursor: pointer;
        transition: all .2s ease;
    }

    .dd-social-btn:hover {
        border-color: #6C5CE7;
        background: #F7F7FB;
        transform: translateY(-1px);
    }

    .dd-social-btn i.fa-google { color: #EA4335; }
    .dd-social-btn i.fa-facebook { color: #1877F2; }

    .dd-switch-login {
        text-align: center;
        margin-top: 26px;
        font-size: 14px;
        color: #6c6c80;
    }

    .dd-switch-login a {
        color: #6C5CE7 !important;
        font-weight: 800;
    }

    .dd-switch-login a:hover { text-decoration: underline; }

    @media (max-width: 900px) {
        .dd-auth-shell { flex-direction: column; min-height: 0; }
        .dd-auth-brand { flex: 0 0 auto; padding: 40px 32px; }
        .dd-auth-mock { display: none; }
        .dd-auth-form-panel { padding: 40px 30px; }
    }

    @media (max-width: 480px) {
        .dd-auth-page { padding: 20px 0; }
        .dd-social-row { flex-direction: column; }
    }
</style>

<div class="dd-auth-page">
    <div class="container">
        <div class="dd-auth-shell">

            <!-- Left brand panel -->
            <div class="dd-auth-brand">
                <div class="dd-auth-brand-top">
                    <a href="{{ url('/') }}" class="dd-auth-logo">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="Daadigital">
                    </a>
                    <h2>Welcome back to Daadigital 👋</h2>
                    <p>Sign in to manage your purchases, downloads, and your seller dashboard — all in one place.</p>

                    <div class="dd-auth-points">
                        <div class="dd-auth-point">
                            <span class="ico">🛒</span> Access your library instantly
                        </div>
                        <div class="dd-auth-point">
                            <span class="ico">💬</span> Track orders &amp; downloads
                        </div>
                        <div class="dd-auth-point">
                            <span class="ico">🚀</span> Sell your own digital products
                        </div>
                    </div>
                </div>

                <div class="dd-auth-mock">
                    <div class="dd-auth-mock-card">
                        <div class="dd-auth-mock-row">
                            <div class="dd-auth-mock-avatar"></div>
                            <div class="dd-auth-mock-line"></div>
                        </div>
                        <div class="dd-auth-mock-row">
                            <div class="dd-auth-mock-line short"></div>
                        </div>
                        <div class="dd-auth-mock-row" style="margin-bottom:0;">
                            <div class="dd-auth-mock-line"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right form panel -->
            <div class="dd-auth-form-panel">
                <h2>Sign in</h2>
                <p class="dd-auth-sub">Enter your credentials to access your account.</p>

                <form method="POST" action="{{ route('login') }}" id="login-form">
                    @csrf
                    <div class="dd-group-input">
                        <label for="email">{{ __('Email Address') }}</label>
                        <div class="dd-input-wrap">
                            <span class="dd-input-icon"><i class="fa fa-envelope"></i></span>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="you@example.com">
                        </div>
                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="dd-group-input">
                        <label for="password">{{ __('Password') }}</label>
                        <div class="dd-input-wrap">
                            <span class="dd-input-icon"><i class="fa fa-lock"></i></span>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
                        </div>
                        @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="dd-row-between">
                        <label class="dd-remember" for="remember">
                            <input type="checkbox" name="remember" tabindex="3" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            {{ __('Remember Me') }}
                        </label>
                        @if (Route::has('password.request'))
                        <a class="dd-forgot-link" href="{{ route('password.request') }}">
                            {{ __('Forgot Your Password?') }}
                        </a>
                        @endif
                    </div>

                    <div class="dd-recaptcha-wrap">
                        {!! NoCaptcha::display() !!}
                        {!! NoCaptcha::renderJs() !!}
                        <div class="dd-captcha-error" id="captcha-error">Please complete the reCAPTCHA.</div>
                    </div>

                    <!-- Math Question -->
                    <div class="dd-math-question">
                        <label for="math-answer">Security question: How much is <span id="math-question"></span>?</label>
                        <input id="math-answer" type="text" class="form-control" name="math_answer" required>
                        <div class="dd-math-error" id="math-error">Please answer the security question correctly.</div>
                    </div>

                    <button type="submit" class="dd-btn-submit" id="login-button" tabindex="4">
                        {{ __('Login') }}
                    </button>
                </form>

                <div class="dd-divider"><span>or continue with</span></div>

                <div class="dd-social-row">
                    <a href="{{ url('auth/google') }}" style="flex:1;">
                        <button class="dd-social-btn" type="button">
                            <i class="fa fa-google"></i> Google
                        </button>
                    </a>
                    <a href="{{ url('auth/facebook') }}" style="flex:1;">
                        <button class="dd-social-btn" type="button">
                            <i class="fa fa-facebook"></i> Facebook
                        </button>
                    </a>
                </div>

                <div class="dd-switch-login">
                    Don't have an account?
                    <a href="{{ url('/register') }}">Create one now</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Generate random math question
        function generateMathQuestion() {
            const num1 = Math.floor(Math.random() * 20) + 1;
            const num2 = Math.floor(Math.random() * 20) + 1;
            const isAddition = Math.random() > 0.5;
            const question = num1 + (isAddition ? ' + ' : ' - ') + num2;
            const answer = isAddition ? num1 + num2 : num1 - num2;

            document.getElementById('math-question').textContent = question;
            document.getElementById('login-form').setAttribute('data-math-answer', answer);
        }

        generateMathQuestion();

        document.getElementById('login-button').addEventListener('click', function(e) {
            e.preventDefault();

            // Check reCAPTCHA
            // var response = grecaptcha.getResponse();
            // if (response.length === 0) {
            //     document.getElementById('captcha-error').style.display = 'block';
            //     return;
            // }

            document.getElementById('captcha-error').style.display = 'none';

            // Check math answer
            var userAnswer = document.getElementById('math-answer').value;
            var correctAnswer = document.getElementById('login-form').getAttribute('data-math-answer');

            if (parseInt(userAnswer) !== parseInt(correctAnswer)) {
                document.getElementById('math-error').style.display = 'block';
                return;
            }

            document.getElementById('math-error').style.display = 'none';

            // Submit the form
            document.getElementById('login-form').submit();
        });
    });
</script>
@endsection