<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-QPFKKZ2HF0"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-QPFKKZ2HF0');
    </script>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-WZT7ZQKK');
    </script>
    <!-- End Google Tag Manager -->
    <meta charset="UTF-8">
    {!! SEOMeta::generate() !!}
    {!! OpenGraph::generate() !!}
    {!! Twitter::generate() !!}
    {!! JsonLd::generate() !!}
    <meta name="keywords" content="">
    <meta name="description" content="WEBSITE TEMPLATES, MOBILE TEMPLATES." />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Daadigital | Game & App Templates" />
    <meta property="og:description" content="WEBSITE TEMPLATES, MOBILE TEMPLATES" />
    <meta property="og:url" content="https://daadigital.com/" />
    <meta property="og:site_name" content="daadigital" />
    <link rel="canonical" href="https://daadigital.com/" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Daadigital</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/test.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/test1.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/themify-icons.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/elegant-icons.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/slicknav.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />

    <style>
        /* ==========================================================================
           Base overrides (kept from previous build)
           ========================================================================== */
        body {
            font-family: 'Inter', Arial, sans-serif;
        }

        h2 {
            font-weight: bold;
            margin-bottom: 20px;
        }

        h5 {
            font-weight: bold;
            margin-bottom: 10px;
        }

        p {
            color: #6c757d;
            margin-bottom: 0;
        }

        .ti {
            color: #000;
        }

        .input-group-text {
            border: none;
        }

        .card {
            border: none;
        }

        .card-body {
            color: #fff;
        }

        .badge-primary {
            background-color: #739EBE !important;
        }

        @media (max-width: 768px) {
            .row {
                flex-direction: column;
            }

            .col-md-6 {
                width: 100%;
            }
        }

        .blog__details__text ul {
            margin: 2em;
        }

        .blog__details__text li {
            margin: 2em;
        }

        .hero__categories li {
            position: relative;
        }

        .hero__categories .submenu {
            display: none;
            position: absolute !important;
            top: 0 !important;
            left: 100% !important;
            min-width: 200PX !important;
            margin-left: 1px !important;
            Z-INDEX: 100 !important;
            background-color: #fff !important;
        }

        .hero__categories li:hover .submenu {
            display: block;
        }

        .hero__categories li .submenu .subchildmenu {
            display: none;
            position: absolute;
            left: 100%;
            top: 15px;
            width: 100%;
            z-index: 9;
            background: #ffffff;
        }

        .hero__categories li .submenu li:hover .subchildmenu {
            display: block;
        }

        .site-btn {
            border-radius: 0px 5px;
        }

        .hero__search__form {
            border-radius: 20px 50px;
        }

        .circle-container {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto;
        }

        .circle-image {
            width: 50px;
            height: 50px;
        }

        .image-gallery img {
            width: 100%;
            aspect-ratio: 3/2;
            object-fit: contain;
        }

        .blue-link {
            color: blue;
            text-decoration: underline;
            cursor: pointer;
        }

        .heart-icon {
            color: #999;
        }

        .heart-icon.active {
            color: red;
        }

        @media screen and (max-width: 767px) {
            .logo {
                display: none;
            }
        }

        /* ==========================================================================
           New bold header / nav / footer — matches the marketplace homepage theme
           ========================================================================== */

        :root {
            --dd-purple: #6C5CE7;
            --dd-purple-dark: #1B0F3A;
            --dd-pink: #FF3D81;
            --dd-orange: #FF6B35;
            --dd-ink: #1a1a2e;
            --dd-muted: #6c6c80;
        }

        .dd-topbar {
            background: #ffffff;
            border-bottom: 1px solid #F0F0F7;
            padding: 14px 0;
        }

        .dd-topbar .dd-logo img {
            max-height: 100px;
        }

        .dd-topbar-search .input-group {
            border-radius: 40px;
            overflow: hidden;
            background: #F7F7FB;
            border: 1px solid #ECECF5;
            transition: box-shadow .2s ease, border-color .2s ease;
        }

        .dd-topbar-search .input-group:focus-within {
            border-color: var(--dd-purple);
            box-shadow: 0 0 0 4px rgba(108, 92, 231, 0.12);
            background: #fff;
        }

        .dd-topbar-search .form-control {
            border: none;
            background: transparent;
            padding: 12px 20px;
            font-size: 14px;
            box-shadow: none !important;
        }

        .dd-topbar-search .btn {
            border: none;
            background: transparent;
            color: var(--dd-purple);
            padding: 0 20px;
        }

        .dd-social-pill {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #F7F7FB;
            color: var(--dd-ink) !important;
            margin-left: 8px;
            transition: all .2s ease;
        }

        .dd-social-pill:hover {
            background: var(--dd-purple);
            color: #fff !important;
        }

        .dd-auth-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        .dd-btn-outline {
            border: 2px solid var(--dd-purple);
            color: var(--dd-purple) !important;
            font-weight: 700;
            font-size: 13.5px;
            padding: 8px 20px;
            border-radius: 30px;
            background: transparent;
            transition: all .2s ease;
        }

        .dd-btn-outline:hover {
            background: var(--dd-purple);
            color: #fff !important;
        }

        .dd-btn-gradient {
            border: none;
            color: #fff !important;
            font-weight: 700;
            font-size: 13.5px;
            padding: 10px 22px;
            border-radius: 30px;
            background: linear-gradient(120deg, var(--dd-pink), var(--dd-orange));
            transition: transform .2s ease, box-shadow .2s ease;
            box-shadow: 0 6px 16px rgba(255, 61, 129, 0.28);
        }

        .dd-btn-gradient:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(255, 61, 129, 0.35);
            color: #fff !important;
        }

        .dd-navbar {
            background: #fff !important;
            border-bottom: 1px solid #F0F0F7;
            margin-top: 0 !important;
            padding: 6px 0;
        }

        .dd-navbar .navbar-nav {
            background: transparent !important;
            gap: 6px;
        }

        .dd-navbar .navbar-nav>li {
            background: transparent !important;
        }

        .dd-navbar .nav-item .nav-link {
            font-size: 14.5px;
            font-weight: 600;
            color: var(--dd-ink) !important;
            padding: 9px 18px !important;
            border-radius: 30px;
            transition: all .2s ease;
        }

        .dd-navbar .nav-item .nav-link:hover {
            background: rgba(108, 92, 231, 0.08);
            color: var(--dd-purple) !important;
        }

        .dd-navbar .nav-item.active .nav-link {
            background: linear-gradient(120deg, var(--dd-purple), #A66CFF);
            color: #fff !important;
        }

        .dd-navbar .nav-item.dd-cta .nav-link {
            background: linear-gradient(120deg, var(--dd-pink), var(--dd-orange));
            color: #fff !important;
            font-weight: 700;
        }

        .dd-navbar .nav-item.dd-cta .nav-link:hover {
            opacity: 0.92;
            color: #fff !important;
        }

        /* Session alerts */
        .dd-alert-wrap {
            position: relative;
            z-index: 1050;
        }

        .dd-alert-wrap .alert {
            border: none;
            border-radius: 0;
            font-weight: 600;
            margin-bottom: 0;
        }

        .dd-alert-wrap .alert-success {
            background: linear-gradient(120deg, #00C48C, #00E0A4);
            color: #fff;
        }

        .dd-alert-wrap .alert-danger {
            background: linear-gradient(120deg, #FF3D57, #FF6B35);
            color: #fff;
        }

        .dd-alert-wrap .close {
            color: #fff;
            opacity: 0.85;
            text-shadow: none;
        }

        /* Footer */
        .dd-footer {
            background: linear-gradient(150deg, var(--dd-purple-dark) 0%, #3D1A6B 60%, #4A1A6B 100%);
            color: rgba(255, 255, 255, 0.75);
            padding: 60px 0 0;
            margin-top: 70px;
        }

        .dd-footer a {
            color: rgba(255, 255, 255, 0.7);
        }

        .dd-footer a:hover {
            color: #fff;
            text-decoration: none;
        }

        .dd-footer h5 {
            color: #fff !important;
            font-weight: 800;
            font-size: 16px;
            margin-bottom: 18px;
        }

        .dd-footer ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .dd-footer ul li {
            margin-bottom: 10px;
            font-size: 14px;
        }

        .dd-footer-logo img {
            max-width: 90px;
            margin-bottom: 16px;
        }

        .dd-footer-social a {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
            transition: all .2s ease;
        }

        .dd-footer-social a:hover {
            background: linear-gradient(120deg, var(--dd-pink), var(--dd-orange));
            transform: translateY(-2px);
        }

        .dd-newsletter p {
            color: rgba(255, 255, 255, 0.65) !important;
            font-size: 14px;
            margin-bottom: 16px !important;
        }

        .dd-newsletter form {
            display: flex;
            border-radius: 40px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .dd-newsletter input {
            flex: 1;
            border: none;
            background: transparent;
            color: #fff;
            padding: 13px 20px;
            font-size: 14px;
        }

        .dd-newsletter input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .dd-newsletter input:focus {
            outline: none;
        }

        .dd-newsletter button {
            border: none;
            background: linear-gradient(120deg, var(--dd-pink), var(--dd-orange));
            color: #fff;
            font-weight: 700;
            padding: 0 24px;
            font-size: 13.5px;
        }

        .dd-footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            margin-top: 45px;
            padding: 20px 0;
        }

        .dd-footer-bottom .copyright-text {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6);
        }

        .dd-footer-bottom .copyright-text a {
            color: #fff;
            font-weight: 700;
        }

        .dd-footer-bottom .payment-pic img {
            max-height: 26px;
            opacity: 0.85;
        }

        @media (max-width: 767px) {
            .dd-auth-actions {
                justify-content: flex-start;
                margin-top: 10px;
            }

            .dd-footer {
                margin-top: 40px;
            }
        }
    </style>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WZT7ZQKK" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    @if (Auth::check())
        @php
            $user = Auth::user();
            // Update cart items
            App\Models\CartItem::where('ip_address', request()->ip())->update([
                'ip_address' => null,
                'user_id' => $user->id,
            ]);
            $cartItemscount = App\Models\CartItem::where('user_id', $user->id)->with('product')->count();
        @endphp
    @else
        @php
            $cartItemscount = App\Models\CartItem::where('ip_address', request()->ip())
                ->with('product')
                ->count();
        @endphp
    @endif

    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <div class="dd-alert-wrap">
        @if (session('success'))
            <div class="alert alert-success alert-dismissable fade show text-center">
                <button class="close" data-dismiss="alert" aria-label="Close">×</button>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissable fade show text-center">
                <button class="close" data-dismiss="alert" aria-label="Close">×</button>
                {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Header Section Begin -->
    <header class="dd-topbar">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 dd-logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" class="img-fluid">
                    </a>
                </div>
                <div class="col-lg-5 col-md-4 col-sm-8 col-12 my-2 my-md-0 dd-topbar-search">
                    <form action="{{ route('search.product') }}" method="post">
                        @csrf
                        <div class="input-group">
                            <input type="text" class="form-control" id="search" name="search" required
                                placeholder="e.g. wordpress">
                            <div class="input-group-append">
                                <button class="btn" type="submit"><i class="ti-search"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-3 col-md-5 d-none d-md-flex align-items-center justify-content-end">
                    <a href="https://www.facebook.com/officialdaadigital" class="dd-social-pill"><i
                            class="ti-facebook"></i></a>
                    <a href="https://twitter.com/daa_digital" class="dd-social-pill"><i
                            class="ti-twitter-alt"></i></a>
                    <a href="https://www.linkedin.com/company/daadigital/" class="dd-social-pill"><i
                            class="ti-linkedin"></i></a>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-12">
                    <div class="dd-auth-actions">
                        <a href="{{ route('login') }}" class="dd-btn-outline">Sign In</a>
                        <a href="{{ route('register') }}" class="dd-btn-gradient">Sign Up</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <nav class="navbar navbar-expand-lg navbar-light dd-navbar">
        <div class="container">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item @if (isset($activelink) && $activelink == 'game') active @endif">
                        <a href="javascript:void(0);" class="nav-link" onclick="handleNavigation('game')">Game
                            Templates</a>
                    </li>
                    <li class="nav-item @if (isset($activelink) && $activelink == 'app') active @endif">
                        <a href="javascript:void(0);" class="nav-link" onclick="handleNavigation('app')">App
                            Templates</a>
                    </li>
                    <li class="nav-item @if (isset($activelink) && $activelink == 'web') active @endif">
                        <a href="javascript:void(0);" class="nav-link" onclick="handleNavigation('web')">Web Themes &
                            Templates</a>
                    </li>
                    <li class="nav-item @if (isset($activelink) && $activelink == 'code') active @endif">
                        <a href="javascript:void(0);" class="nav-link" onclick="handleNavigation('code')">Code</a>
                    </li>
                    <li class="nav-item"><a href="{{ route('main') }}#freemuim" class="nav-link">Free Items</a></li>
                    <li class="nav-item dd-cta"><a href="{{ route('register') }}" class="nav-link">Start Selling</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Header End -->

    @yield('content')

    <!-- Footer Section Begin -->
    <footer class="dd-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="dd-footer-logo">
                        <a href="/"><img src="{{ asset('assets/img/logo.png') }}" alt="Logo"
                                width="90"></a>
                    </div>
                    <p style="color: rgba(255,255,255,0.6); font-size: 14px;">Pakistan's marketplace for website
                        templates, mobile templates, plugins and digital goods.</p>
                    <div class="dd-footer-social">
                        <a href="https://www.facebook.com/officialdaadigital"><i class="fa fa-facebook"></i></a>
                        <a href="https://www.instagram.com/daadigital/"><i class="fa fa-instagram"></i></a>
                        <a href="https://twitter.com/daa_digital"><i class="fa fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/company/daadigital/"><i class="fa fa-linkedin"></i></a>
                        <a href="https://www.youtube.com/@Daadigital"><i class="fa fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 offset-lg-1 col-md-4 mt-4 mt-lg-0">
                    <h5>Information</h5>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Terms of Use</a></li>
                        <li><a href="#">Start Selling</a></li>
                        <li><a href="#">How to Make Money</a></li>
                        <li><a href="#">Sell On Daadigital</a></li>
                        <li><a href="https://daadigital.com/sitemap.html">Sitemap</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 mt-4 mt-lg-0">
                    <h5>My Account</h5>
                    <ul>
                        <li><a href="#">Help & Support</a></li>
                        <li><a href="{{ route('blogs') }}">Blog</a></li>
                        <li><a href="{{ route('cart') }}">App Templates</a></li>
                        <li><a href="{{ route('shop') }}">Game Templates</a></li>
                        <li><a href="{{ route('shop') }}">WordPress Themes</a></li>
                        <li><a href="{{ route('shop') }}">AI Tools</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4 mt-4 mt-lg-0 dd-newsletter">
                    <h5>Join Our Newsletter Now</h5>
                    <p>Get e-mail updates about our latest shop and special offers.</p>
                    <form action="{{ route('subscribe') }}" method="post">
                        @csrf
                        <input type="email" placeholder="Enter Your Mail" id="email" name="email" required>
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </div>

            <div class="dd-footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="copyright-text">
                            Copyright &copy;
                            <script>
                                document.write(new Date().getFullYear());
                            </script> All rights reserved | This Portal is made with <i
                                class="fa fa-heart-o" aria-hidden="true"></i> by <a href="https://saremcotech.com"
                                target="_blank">Saremcotech</a>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-right mt-2 mt-md-0">
                        <div class="payment-pic">
                            <img src="{{ asset('assets/img/payment-method.png') }}" alt="Daadigital">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script>
        function handleNavigation(slug) {
            window.location.href = "{{ route('main') }}" + '/?category=' + slug;
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#search').on('input', function() {
                var searchTerm = $(this).val();

                if (searchTerm.length > 0) {
                    $.ajax({
                        url: "{{ route('autocomplete') }}",
                        method: 'get',
                        data: {
                            '_token': "{{ csrf_token() }}",
                            'search': searchTerm
                        },
                        success: function(response) {
                            displaySuggestions(response);
                        }
                    });
                } else {
                    // Clear suggestions if the search term is less than 3 characters
                    $('#suggestions-container').html('');
                }
            });

            // Handle click on suggestions
            $(document).on('click', '#suggestions-container a', function() {
                var selectedSuggestion = $(this).text();
                $('#search').val(selectedSuggestion);
                $('#suggestions-container').html(''); // Clear suggestions
                $("#searchForm").submit();

            });

            function displaySuggestions(suggestions) {
                var suggestionsContainer = $('#suggestions-container');
                suggestionsContainer.html('');

                if (suggestions.length > 0) {
                    var list = $('<ul>');

                    suggestions.forEach(function(item) {
                        list.append('<a class="blue-link">' + item + '</a> <br>');
                    });

                    suggestionsContainer.append(list);
                } else {
                    suggestionsContainer.html('');
                }
            }
        });
    </script>

    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="{{ asset('assets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.zoom.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.dd.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Jquery -->
    <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery-migrate-3.0.0.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery-ui.min.js') }}"></script>
    <!-- Popper JS -->
    <script src="{{ asset('frontend/js/popper.min.js') }}"></script>
    <!-- Bootstrap JS -->
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <!-- Color JS -->
    <script src="{{ asset('frontend/js/colors.js') }}"></script>
    <!-- Slicknav JS -->
    <script src="{{ asset('frontend/js/slicknav.min.js') }}"></script>
    <!-- Owl Carousel JS -->
    <script src="{{ asset('frontend/js/owl-carousel.js') }}"></script>
    <!-- Magnific Popup JS -->
    <script src="{{ asset('frontend/js/magnific-popup.js') }}"></script>
    <!-- Waypoints JS -->
    <script src="{{ asset('frontend/js/waypoints.min.js') }}"></script>
    <!-- Countdown JS -->
    <script src="{{ asset('frontend/js/finalcountdown.min.js') }}"></script>
    <!-- Nice Select JS -->
    <script src="{{ asset('frontend/js/nicesellect.js') }}"></script>
    <!-- Flex Slider JS -->
    <script src="{{ asset('frontend/js/flex-slider.js') }}"></script>
    <!-- ScrollUp JS -->
    <script src="{{ asset('frontend/js/scrollup.js') }}"></script>
    <!-- Onepage Nav JS -->
    <script src="{{ asset('frontend/js/onepage-nav.min.js') }}"></script>
    {{-- Isotope --}}
    <script src="{{ asset('frontend/js/isotope/isotope.pkgd.min.js') }}"></script>
    <!-- Easing JS -->
    <script src="{{ asset('frontend/js/easing.js') }}"></script>

    <!-- Active JS -->
    <script src="{{ asset('frontend/js/active.js') }}"></script>

    <script>
        function addToWishlist(productId) {
            axios.post('/wishlist/add/' + productId)
                .then(response => {
                    // Handle success, maybe update UI
                })
                .catch(error => {
                    console.error('Error adding to wishlist', error);
                });
        }

        function removeFromWishlist(productId) {
            axios.delete('/wishlist/remove/' + productId)
                .then(response => {
                    // Handle success, maybe update UI
                })
                .catch(error => {
                    console.error('Error removing from wishlist', error);
                });
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#country').select2().on('change', function() {
                // Clear the city dropdown
                $('#city').val(null).trigger('change');

                // Fetch cities based on selected country
                $('#city').select2({
                    ajax: {
                        url: "{{ route('getcontactcities') }}",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                countryid: $('#country').val(),
                                search: params.term
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: data.getcontactcities.map(function(city) {
                                    return {
                                        id: city.id,
                                        text: city.name
                                    };
                                })
                            };
                        },
                        cache: true
                    },
                    placeholder: 'Select City',
                    minimumInputLength: 3,
                });
            });

            // Restore old city value if exists
            var oldCity = "{{ old('city') }}";
            if (oldCity) {
                $.ajax({
                    type: 'GET',
                    url: "{{ route('getcontactcities') }}",
                    data: {
                        cityId: oldCity
                    },
                    success: function(response) {
                        var city = response.getcontactcities.find(c => c.id == oldCity);
                        if (city) {
                            var option = new Option(city.name, city.id, true, true);
                            $('#city').append(option).trigger('change');
                        }
                    }
                });
            }
        });
    </script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            // Hero illustrated product-type slider (homepage)
            if ($('.dd-hero-slider').length) {
                $('.dd-hero-slider').slick({
                    infinite: true,
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    dots: true,
                    arrows: false,
                    fade: true,
                    autoplay: true,
                    autoplaySpeed: 3200,
                    speed: 600,
                    pauseOnHover: true
                });
            }
        });
    </script>


</body>

</html>
