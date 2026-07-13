@extends('layouts.layout')
@section('content')
<style>
    /* Style for the "or login with" text */
    .login-text {
        display: block;
        text-align: center;
        font-size: 16px;
        margin-top: 20px;
    }

    /* Style for the horizontal line */
    hr {
        border: 0;
        height: 1px;
        background: #ccc;
        margin: 20px 0;
    }

    /* Style for the "Google" and "Facebook" buttons */
    .movebtn {
        display: inline-block;
        padding: 10px 20px;
        background: #4285F4;
        /* Google Blue */
        color: #fff;
        border: none;
        text-transform: uppercase;
        margin: 10px;
        cursor: pointer;
        border-radius: 4px;
    }

    .movebtn.facebook {
        background: #1877F2;
        /* Facebook Blue */
    }

    /* Style for button icons */
    .fa {
        margin-right: 5px;
    }

    .captcha-error,
    .math-error {
        color: red;
        text-align: center;
        display: none;
    }

    .math-question {
        margin: 20px 0;
        text-align: center;
    }
</style>
<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text">
                    <a href="#"><i class="fa fa-home"></i> Home</a>
                    <span>Register</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Form Section Begin -->

<!-- Register Section Begin -->
<div class="register-login-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <div class="register-form">
                    <h2>Register</h2>
                    <form method="POST" action="{{ route('register') }}" id="register-form">
                        @csrf
                        <div class="form-row">
                            <div class="group-input col-md-6">
                                <label for="name">{{ __('Name') }}*</label>
                                <input type="text" id="name" @error('name') is-invalid @enderror name="name"
                                    value="{{ old('name') }}" required autocomplete="name" autofocus>
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="group-input col-md-6">
                                <label for="username">{{ __('Username') }}*</label>
                                <input type="text" id="username" @error('username') is-invalid @enderror
                                    name="username" value="{{ old('username') }}" required autocomplete="username"
                                    autofocus>
                                @error('username')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="group-input col-md-12">
                                <label for="email">{{ __('Email') }}*</label>
                                <input id="email" type="email"
                                    class="form-control @error('email') is-invalid @enderror" name="email"
                                    value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-md-6">
                                <label for="password">{{ __('Password') }}</label>
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                    required autocomplete="new-password">

                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password-confirm">{{ __('Confirm Password') }}</label>
                                <input id="password-confirm" type="password" class="form-control"
                                    name="password_confirmation" required autocomplete="new-password">

                            </div>
                        </div>
                        <div class="form-row mt-3">
                            <div class="group-input col-md-6">
                                <label for="country">{{ __('Country') }}*</label>
                                <select id="country" class="form-control" @error('country') is-invalid @enderror
                                    name="country" value="{{ old('country') }}" required autocomplete="country"
                                    autofocus>
                                    <option value="">Select Country</option>
                                    @foreach (\App\Models\Country::all() as $country)
                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                                @error('country')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="group-input col-md-6">
                                <label for="city">{{ __('City') }}*</label>
                                <select id="city" class="form-control" @error('city') is-invalid @enderror
                                    name="city" value="{{ old('city') }}" required autocomplete="city" autofocus>
                                    <option value="">Select City</option>
                                </select>
                                @error('city')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-row mt-3">
                            <div class="col-md-6">
                                <label>{{ __('Sign up as') }}*</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="seller"
                                        value="seller" {{ old('type') == 'seller' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="seller">
                                        {{ __('Seller') }}
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="buyer"
                                        value="buyer" {{ old('type') == 'buyer' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="buyer">
                                        {{ __('Buyer') }}
                                    </label>
                                </div>
                                @error('type')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        {!! NoCaptcha::display() !!}
                        {!! NoCaptcha::renderJs() !!}
                        <div class="captcha-error" id="captcha-error">Please complete the reCAPTCHA.</div>

                        <!-- Math Question -->
                        <div class="math-question">
                            <label for="math-answer">Security question: How much is <span id="math-question"></span>?</label>
                            <input id="math-answer" type="text" class="form-control" name="math_answer" required>
                            <div class="math-error" id="math-error">Please answer the security question correctly.</div>
                        </div>
                        <div class="form-row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="site-btn register-btn" id="register-button">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                    <div class="switch-login">
                        <a href="./login" class="or-login">Or Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Register Form Section End -->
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
            document.getElementById('register-form').setAttribute('data-math-answer', answer);
        }

        generateMathQuestion();

        document.getElementById('register-button').addEventListener('click', function(e) {
            e.preventDefault();

            // Check reCAPTCHA
            // var response = grecaptcha.getResponse();
            // if (response.length === 0) {
            //     document.getElementById('captcha-error').style.display = 'block';
            //     return;
            // }

            // document.getElementById('captcha-error').style.display = 'none';

            // Check math answer
            var userAnswer = document.getElementById('math-answer').value;
            var correctAnswer = document.getElementById('register-form').getAttribute('data-math-answer');

            if (parseInt(userAnswer) !== parseInt(correctAnswer)) {
                document.getElementById('math-error').style.display = 'block';
                return;
            }

            document.getElementById('math-error').style.display = 'none';

            // Submit the form
            document.getElementById('register-form').submit();
        });
    });
</script>
@endsection