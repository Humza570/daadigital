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
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Daadigital</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/app.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/bundles/izitoast/css/iziToast.min.css') }}">
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/components.css') }}">
    <!-- Custom style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/custom.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
    <link href="{{ asset('assets/admin/libs/flot/css/float-chart.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/admin/dist/css/style.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    @livewireStyles
</head>

<body>

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WZT7ZQKK"
            height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <div class="loader"></div>
    <div id="overlay" style="display: none;">
        <div class="loading-message">
            <p>File is Uploading. Please wait, Do not close this page</p>
            <div class="progress">
                <div class="progress-bar" id="progress-bar" style="width: 0%;">0%</div>
            </div>
        </div>
    </div>
    @php
    $user = App\Models\User::where('id', Auth::user()->id)->with('countries')->first();
    $products = App\Models\Product::where('uid', Auth::user()->id)->get();
    $sales = 0;
    foreach ($products as $product) {
    $sales = $sales + $product->sales;
    }
    $totalRating = 0;
    $totalProducts = $user->products->count();
    if ($totalProducts > 0) {
    foreach ($user->products as $product) {
    $totalRating += $product->getReview->avg('rate');
    }
    $authorrating = $totalRating / $totalProducts;
    } else {
    $authorrating = 0;
    }
    $unreadMessageCount = App\Models\Chats::where('send_to', $user->id)
    ->where('is_received', 0)
    ->count();
    @endphp
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>
            <nav class="navbar navbar-expand-lg main-navbar sticky">
                <div class="form-inline mr-auto">
                    <ul class="navbar-nav mr-3">
                        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg
									collapse-btn">
                                <i data-feather="align-justify"></i></a></li>
                        <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
                                <i data-feather="maximize"></i>
                            </a></li>
                        <li>
                            <form class="form-inline mr-auto">
                                <div class="search-element">
                                    <input class="form-control" type="search" placeholder="Search" aria-label="Search" data-width="200">
                                    <button class="btn" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </li>
                    </ul>
                </div>
                <ul class="navbar-nav navbar-right">

                    <li class="dropdown"><a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user"> <img alt="image" @if(isset(Auth::user()->avatar)) src="{{ asset('Profile/'.Auth::user()->avatar) }}" @else src="{{ asset('assets/admin/img/user.png') }}" @endif class="user-img-radious-style"> <span class="d-sm-none d-lg-inline-block"></span></a>
                        <div class="dropdown-menu dropdown-menu-right pullDown">
                            <div class="dropdown-title">Hello {{ Auth::user()->username }}</div>
                            <a href="{{route('Profile')}}" class="dropdown-item has-icon"> <i class="far
										fa-user"></i> Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="{{ route('logout') }}" class="dropdown-item has-icon text-danger" onClick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </div>
                    </li>
                </ul>
            </nav>
            <div class="main-sidebar sidebar-style-2">
                <aside id="sidebar-wrapper">
                    <div class="sidebar-brand">
                        <a href="{{ route('dashboard') }}"> <span class="logo-name">Daadigital</span>
                        </a>
                    </div>

                    <ul class="sidebar-menu">
                        @if (Auth::check() && Auth::user()->type != 'author')
                        <li class="menu-header">Main</li>
                        <li class="dropdown {{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}">
                            <a href="{{ route('dashboard') }}" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
                        </li>
                        @if (Auth::check() && Auth::user()->type == 'admin')
                        <li>
                            <a href="#" class="menu-toggle nav-link has-dropdown">
                                <i class="fas fa-suitcase"></i><span>User Management</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="nav-link" href="{{ route('NewSellers') }}">New Sellers</a></li>
                                <li><a class="nav-link" href="{{ route('Sellers') }}">Sellers</a></li>
                                <li><a class="nav-link" href="{{ route('Buyers') }}">Buyers</a></li>
                                <li><a class="nav-link" href="{{ route('Subscribers') }}">Subscribers</a></li>
                            </ul>
                        </li>
                        <li class="dropdown {{ Route::currentRouteName() == 'newsletter' ? 'active' : '' }}">
                            <a href="{{ route('newsletter') }}" class="nav-link"><i data-feather="monitor"></i><span>News Letter</span></a>
                        </li>
                        <li class="dropdown {{ Route::currentRouteName() == 'sellingcategories' ? 'active' : '' }}">
                            <a href="{{ route('sellingcategories') }}" class="nav-link"><i data-feather="monitor"></i><span>Categories</span></a>
                        </li>
                        <li class="dropdown {{ Route::currentRouteName() == 'orders.list' ? 'active' : '' }}">
                            <a href="{{ route('orders.list') }}" class="nav-link"><i data-feather="monitor"></i><span>Orders</span></a>
                        </li>
                        <li class="dropdown {{ Route::currentRouteName() == 'commission.list' ? 'active' : '' }}">
                            <a href="{{ route('commission.list') }}" class="nav-link"><i data-feather="monitor"></i><span>Commission Management</span></a>
                        </li>
                        <li class="dropdown {{ Route::currentRouteName() == 'ReskinQuery' ? 'active' : '' }}">
                            <a href="{{ route('ReskinQuery') }}" class="nav-link"><i data-feather="monitor"></i><span>Reskin Queries</span></a>
                        </li>
                        <li class="dropdown {{ Route::currentRouteName() == 'refund' ? 'active' : '' }}">
                            <a href="{{ route('refund') }}" class="nav-link"><i data-feather="monitor"></i><span>Refund Requests</span></a>
                        </li>
                        <li class="dropdown {{ Route::currentRouteName() == 'extensions' ? 'active' : '' }}">
                            <a href="{{ route('extensions') }}" class="nav-link"><i data-feather="monitor"></i><span>Extensions</span></a>
                        </li>
                        <li>
                            <a href="#" class="menu-toggle nav-link has-dropdown">
                                <i class="fas fa-user"></i><span>Blogs</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="dropdown {{ Route::currentRouteName() == 'blogs.categories' ? 'active' : '' }}">
                                    <a href="{{ route('blogs.categories') }}" class="nav-link"><i data-feather="monitor"></i><span>Blog Categories</span></a>
                                </li>
                                <li class="dropdown {{ Route::currentRouteName() == 'blogs.author' ? 'active' : '' }}">
                                    <a href="{{ route('blogs.author') }}" class="nav-link"><i data-feather="monitor"></i><span>Authors</span></a>
                                </li>
                                <li class="dropdown {{ Route::currentRouteName() == 'posts.all.post' ? 'active' : '' }}">
                                    <a href="{{ route('posts.all.post') }}" class="nav-link"><i data-feather="monitor"></i><span>All Post</span></a>
                                </li>
                                <li class="dropdown {{ Route::currentRouteName() == 'posts.add.post' ? 'active' : '' }}">
                                    <a href="{{ route('posts.add.post') }}" class="nav-link"><i data-feather="monitor"></i><span>Add Post</span></a>
                                </li>
                            </ul>
                        </li>
                        @endif
                        <li class="dropdown {{ Route::currentRouteName() == 'communications' ? 'active' : '' }}">
                            <a href="{{ route('communications') }}" class="nav-link">
                                <i data-feather="monitor"></i>
                                <span>Chat</span>
                                @if($unreadMessageCount > 0)
                                <span class="badge badge-danger" style="background-color: red; color: white; font-size: 12px;">
                                    {{ $unreadMessageCount }}
                                </span>
                                @endif
                            </a>
                        </li>
                        <li class="dropdown {{ Route::currentRouteName() == 'withdrawl.history' ? 'active' : '' }}">
                            <a href="{{ route('withdrawl.history') }}" class="nav-link"><i data-feather="monitor"></i><span>WithDrawl Requests</span></a>
                        </li>
                        <li class="dropdown {{ Route::currentRouteName() == 'products' ? 'active' : '' }}">
                            <a href="{{ route('products') }}" class="nav-link"><i data-feather="monitor"></i><span>Products</span></a>
                        </li>
                        @if (Auth::check() && Auth::user()->type == 'seller')
                        <li class="dropdown {{ Route::currentRouteName() == 'earnings' ? 'active' : '' }}">
                            <a href="{{ route('earnings') }}" class="nav-link"><i data-feather="monitor"></i><span>Earnings</span></a>
                        </li>
                        @endif
                        <li class="dropdown {{ Route::currentRouteName() == 'downloads' ? 'active' : '' }}">
                            <a href="{{ route('downloads') }}" class="nav-link"><i data-feather="monitor"></i><span>Downloads</span></a>
                        </li>
                        @else
                        <li class="dropdown {{ Route::currentRouteName() == 'posts.all.post' ? 'active' : '' }}">
                            <a href="{{ route('posts.all.post') }}" class="nav-link"><i data-feather="monitor"></i><span>All Post</span></a>
                        </li>
                        <li class="dropdown {{ Route::currentRouteName() == 'posts.add.post' ? 'active' : '' }}">
                            <a href="{{ route('posts.add.post') }}" class="nav-link"><i data-feather="monitor"></i><span>Add Post</span></a>
                        </li>
                        @endif
                    </ul>
                </aside>
            </div>
            <!-- Main Content -->
            <div class="main-content">
                <section class="section">
                    @yield('content')

                </section>
                <div class="settingSidebar">
                    <a href="javascript:void(0)" class="settingPanelToggle"> <i class="fa fa-spin fa-cog"></i>
                    </a>
                    <div class="settingSidebar-body ps-container ps-theme-default">
                        <div class=" fade show active">
                            <div class="setting-panel-header">Setting Panel
                            </div>
                            <div class="p-15 border-bottom">
                                <h6 class="font-medium m-b-10">Select Layout</h6>
                                <div class="selectgroup layout-color w-50">
                                    <label class="selectgroup-item">
                                        <input type="radio" name="value" value="1" class="selectgroup-input-radio select-layout" checked>
                                        <span class="selectgroup-button">Light</span>
                                    </label>
                                    <label class="selectgroup-item">
                                        <input type="radio" name="value" value="2" class="selectgroup-input-radio select-layout">
                                        <span class="selectgroup-button">Dark</span>
                                    </label>
                                </div>
                            </div>
                            <div class="p-15 border-bottom">
                                <h6 class="font-medium m-b-10">Sidebar Color</h6>
                                <div class="selectgroup selectgroup-pills sidebar-color">
                                    <label class="selectgroup-item">
                                        <input type="radio" name="icon-input" value="1" class="selectgroup-input select-sidebar">
                                        <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip" data-original-title="Light Sidebar"><i class="fas fa-sun"></i></span>
                                    </label>
                                    <label class="selectgroup-item">
                                        <input type="radio" name="icon-input" value="2" class="selectgroup-input select-sidebar" checked>
                                        <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip" data-original-title="Dark Sidebar"><i class="fas fa-moon"></i></span>
                                    </label>
                                </div>
                            </div>
                            <div class="p-15 border-bottom">
                                <h6 class="font-medium m-b-10">Color Theme</h6>
                                <div class="theme-setting-options">
                                    <ul class="choose-theme list-unstyled mb-0">
                                        <li title="white" class="active">
                                            <div class="white"></div>
                                        </li>
                                        <li title="cyan">
                                            <div class="cyan"></div>
                                        </li>
                                        <li title="black">
                                            <div class="black"></div>
                                        </li>
                                        <li title="purple">
                                            <div class="purple"></div>
                                        </li>
                                        <li title="orange">
                                            <div class="orange"></div>
                                        </li>
                                        <li title="green">
                                            <div class="green"></div>
                                        </li>
                                        <li title="red">
                                            <div class="red"></div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="p-15 border-bottom">
                                <div class="theme-setting-options">
                                    <label class="m-b-0">
                                        <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input" id="mini_sidebar_setting">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="control-label p-l-10">Mini Sidebar</span>
                                    </label>
                                </div>
                            </div>
                            <div class="p-15 border-bottom">
                                <div class="theme-setting-options">
                                    <label class="m-b-0">
                                        <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input" id="sticky_header_setting">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="control-label p-l-10">Sticky Header</span>
                                    </label>
                                </div>
                            </div>
                            <div class="mt-4 mb-4 p-3 align-center rt-sidebar-last-ele">
                                <a href="#" class="btn btn-icon icon-left btn-primary btn-restore-theme">
                                    <i class="fas fa-undo"></i> Restore Default
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="main-footer">
                <div class="footer-left">
                    <a href="daadigital.com">Daadigital</a></a>
                </div>
                <div class="footer-right">
                </div>
            </footer>
        </div>
    </div>
    <!-- General JS Scripts -->
    <script src="{{ asset('assets/admin/js/app.min.js') }}"></script>
    <!-- JS Libraies -->
    <script src="{{ asset('assets/admin/bundles/apexcharts/apexcharts.min.js') }}"></script>
    <!-- Page Specific JS File -->
    <script src="{{ asset('assets/admin/js/page/index.js') }}"></script>
    <!-- Template JS File -->
    <script src="{{ asset('assets/admin/js/scripts.js') }}"></script>
    <!-- Custom JS File -->
    <script src="{{ asset('assets/admin/js/custom.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.inputtags').tagsinput({
                tagClass: 'badge badge-success' // Apply Bootstrap class to each tag
            });
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
    <script>
        // Initialize Select2 on the dropdown
        $(document).ready(function() {
            $('#unit').select2();
        });
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
    <script>
        $(function() {
            $(".upload__img-wrap").sortable({
                update: function(event, ui) {
                    getIdsOfImages();
                } //end update
            });
        });

        function getIdsOfImages() {
            var imagesList = [];
            $('.upload__img-box').each(function(index) {
                var img = $(this).find('div');

                var bg = img.css('background-image');
                bg = bg.replace('url(', '').replace(')', '').replace(/\"/gi, "");
                imagesList.push({
                    id: index,
                    src: bg,
                    isDragged: $(this).hasClass('ui-sortable-helper')
                });
            });
            $("#imageList").val(JSON.stringify(imagesList));
        }
    </script>
    @livewireScripts
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.2/js/toastr.min.js"></script>
    <script src="{{ asset('assets/admin/bundles/izitoast/js/iziToast.min.js') }}"></script>
    <!-- Page Specific JS File -->
    <script src="{{ asset('assets/admin/js/page/toastr.js') }}"></script>
    <script>
        // Listen for the 'showToastr' event
        window.addEventListener('showToaster', function(event) {
            // Remove any existing Toastr notifications
            toastr.remove();
            // Check the type of notification and display accordingly
            if (event.detail.type === 'info') {
                iziToast.info(event.detail.message);
            } else if (event.detail.type === 'success') {
                iziToast.success({
                    title: 'Success',
                    message: event.detail.message,
                    position: 'topRight',
                    timeout: 5000
                });
            } else if (event.detail.type === 'error') {
                iziToast.error({
                    title: event.detail.message,
                    message: event.detail.message,
                    position: 'topRight',
                    timeout: 5000
                });
            } else if (event.detail.type === 'warning') {
                iziToast.warning({
                    title: 'Success',
                    message: event.detail.message,
                    position: 'topRight',
                    timeout: 5000
                })
            } else {
                // If the type is not recognized, you can handle it as needed
                console.error('Unknown toastr type:', event.detail.type);
            }
        });
    </script>
    <script>
        $(window).on('hidden.bs.modal', function() {
            Livewire.emit('resetForms');
        });

        window.addEventListener('showEditAuthorModel', function(event) {
            $('#edit_author').modal('show');
        });
        window.addEventListener('hide_author_edit_modal', function(event) {
            $('#edit_author').modal('hide');
        });

        window.addEventListener('deleteAuthor', function(event) {
            swal.fire({
                title: event.detail.title,
                imageWidth: 48,
                imageHeight: 48,
                html: event.detail.html,
                showCloseButton: true,
                showCancelButton: true,
                cancelButtonText: 'Cancel',
                confirmButtonText: 'Yes, delete',
                cancelButtonColor: '#d33', // Note the quotes around color values
                confirmButtonColor: '#3085d6', // Note the quotes around color values
                width: 300,
                allowOutsideClick: false
            }).then(function(result) {
                if (result.value) {
                    Livewire.emit('deleteAuthorAction', event.detail.id);
                }
            });
        });

        window.addEventListener('hideCategoryModal', function(event) {
            $('#add_category').modal('hide');
        });
        window.addEventListener('showEditCategoryModal', function(event) {
            $('#add_category').modal('show');
        });
        window.addEventListener('hideSubCategoryModal', function(event) {
            $('#add_subcategory').modal('hide');
        });

        window.addEventListener('showEditSubCategoryModal', function(event) {
            $('#add_subcategory').modal('show');
        });
        window.addEventListener('hideSubCategoryModal', function(event) {
            $('#add_subcategory').modal('hide');
        });
        //extension
        window.addEventListener('showEditExtensionModal', function(event) {
            $('#add_extension').modal('show');
        });
        window.addEventListener('hideExtensionsModal', function(event) {
            $('#add_extension').modal('hide');
        });
        $('#add_category,#add_subcategory,#add_extension').on('hidden.bs.modal', function(e) {
            Livewire.emit('resetModalForms');
        });
    </script>
    @if (session('success'))
    <script>
        iziToast.success({
            title: 'Success',
            message: '{{ session('
            success ') }}',
            position: 'topRight',
            timeout: 5000
        });
    </script>
    @endif
    @if (session('error'))
    <script>
        iziToast.error({
            title: 'Error',
            message: '{{ session('
            error ') }}',
            position: 'topRight',
            timeout: 5000
        });
    </script>
    @endif

    <script src="{{ asset('assets/admin/libs/jquery/dist/jquery.min.js') }}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{ asset('assets/admin/libs/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('assets/admin/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/admin/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('assets/admin/extra-libs/sparkline/sparkline.js') }}"></script>
    <!--Wave Effects -->
    <script src="{{ asset('assets/admin/dist/js/waves.js') }}"></script>
    <!--Menu sidebar -->
    <script src="{{ asset('assets/admin/dist/js/sidebarmenu.js') }}"></script>
    <!--Custom JavaScript -->
    <script src="{{ asset('assets/admin/dist/js/custom.min.js') }}"></script>
    <!--This page JavaScript -->
    <!-- <script src="../../dist/js/pages/dashboards/dashboard1.js"></script> -->
    <!-- Charts js Files -->
    <script src="{{ asset('assets/admin/libs/flot/excanvas.js') }}"></script>
    <script src="{{ asset('assets/admin/libs/flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('assets/admin/libs/flot/jquery.flot.pie.js') }}"></script>
    <script src="{{ asset('assets/admin/libs/flot/jquery.flot.time.js') }}"></script>
    <script src="{{ asset('assets/admin/libs/flot/jquery.flot.stack.js') }}"></script>
    <script src="{{ asset('assets/admin/libs/flot/jquery.flot.crosshair.js') }}"></script>
    <script src="{{ asset('assets/admin/libs/flot.tooltip/js/jquery.flot.tooltip.min.js') }}"></script>
    <script src="{{ asset('assets/admin/dist/js/pages/chart/chart-page-init.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#tags-input').tagsinput({
                tagClass: 'badge badge-primary' // Apply Bootstrap class to each tag
            });
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
    <script>
        // Initialize Select2 on the dropdown
        $(document).ready(function() {
            $('#unit').select2();
        });
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
    <script>
        $(function() {
            $(".upload__img-wrap").sortable({
                update: function(event, ui) {
                    getIdsOfImages();
                } //end update
            });
        });

        function getIdsOfImages() {
            var imagesList = [];
            $('.upload__img-box').each(function(index) {
                var img = $(this).find('div');

                var bg = img.css('background-image');
                bg = bg.replace('url(', '').replace(')', '').replace(/\"/gi, "");
                imagesList.push({
                    id: index,
                    src: bg,
                    isDragged: $(this).hasClass('ui-sortable-helper')
                });
            });
            $("#imageList").val(JSON.stringify(imagesList));
        }
    </script>
    @livewireScripts
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.2/js/toastr.min.js"></script>
    <script>
        // Listen for the 'showToastr' event
        window.addEventListener('showToaster', function(event) {
            // Remove any existing Toastr notifications
            toastr.remove();

            // Check the type of notification and display accordingly
            if (event.detail.type === 'info') {
                toastr.info(event.detail.message);
            } else if (event.detail.type === 'success') {
                toastr.success(event.detail.message);
            } else if (event.detail.type === 'error') {
                toastr.error(event.detail.message);
            } else if (event.detail.type === 'warning') {
                toastr.warning(event.detail.message);
            } else {
                // If the type is not recognized, you can handle it as needed
                console.error('Unknown toastr type:', event.detail.type);
            }
        });
    </script>
    <script>
        $(window).on('hidden.bs.modal', function() {
            Livewire.emit('resetForms');
        });

        window.addEventListener('showEditAuthorModel', function(event) {
            $('#edit_author').modal('show');
        });
        window.addEventListener('hide_author_edit_modal', function(event) {
            $('#edit_author').modal('hide');
        });

        window.addEventListener('deleteAuthor', function(event) {
            swal.fire({
                title: event.detail.title,
                imageWidth: 48,
                imageHeight: 48,
                html: event.detail.html,
                showCloseButton: true,
                showCancelButton: true,
                cancelButtonText: 'Cancel',
                confirmButtonText: 'Yes, delete',
                cancelButtonColor: '#d33', // Note the quotes around color values
                confirmButtonColor: '#3085d6', // Note the quotes around color values
                width: 300,
                allowOutsideClick: false
            }).then(function(result) {
                if (result.value) {
                    Livewire.emit('deleteAuthorAction', event.detail.id);
                }
            });
        });

        window.addEventListener('hideCategoryModal', function(event) {
            $('#add_category').modal('hide');
        });
        window.addEventListener('showEditCategoryModal', function(event) {
            $('#add_category').modal('show');
        });
        window.addEventListener('hideSubCategoryModal', function(event) {
            $('#add_subcategory').modal('hide');
        });

        window.addEventListener('showEditSubCategoryModal', function(event) {
            $('#add_subcategory').modal('show');
        });
        window.addEventListener('hideSubCategoryModal', function(event) {
            $('#add_subcategory').modal('hide');
        });
        $('#add_category,#add_subcategory').on('hidden.bs.modal', function(e) {
            Livewire.emit('resetModalForms');
        });
    </script>
</body>

</html>