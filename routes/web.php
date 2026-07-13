<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatsController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ManagmentController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserManagement;
use PayPal\Api\CustomAmount;
use PayPal\Core\PayPalConstants;


use Illuminate\Support\Facades\Artisan;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//privacypolicy
Route::get('/privacy-policy/shape-transform-game', function () {
    return view('privacypolicy.shape-transform-game');
});
Route::get('/privacy-policy/mob-runner-control', function () {
    return view('privacypolicy.mob-runner-control');
});
Route::get('/privacy-policy/ar-drawing-sketch-paint/', function () {
    return view('privacypolicy.ar-drawing-sketch');
});
Route::get('/privacy-policy/truck-simulator/', function () {
    return view('privacypolicy.truck-simulator');
});
Route::get('/privacy-policy/screw-master/', function () {
    return view('privacypolicy.screw-master');
});
Route::get('privacy-policy/hit-and-knock-down-cans/', function () {
    return view('privacypolicy.hit-and-knock-down-cans');
});
Route::get('/privacy-policy/stack-ball/', function () {
    return view('privacypolicy.stack-ball');
});


//google
Route::get('auth/google', [LoginController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [LoginController::class, 'handleGoogleCallback']);

Route::get('auth/facebook', [LoginController::class, 'redirectToFacebook']);
Route::get('auth/facebook/callback', [LoginController::class, 'handleFacebookCallback']);


//new registered sellers
Route::get('/new-sellers', [ManagmentController::class, 'NewSellers'])->name('NewSellers');
Route::post('/sellerstatus', [ManagmentController::class, 'sellerstatus'])->name('sellerstatus');
// Sellers
Route::get('/sellers', [ManagmentController::class, 'Sellers'])->name('Sellers');
//subscribers
Route::get('/subscribers', [ManagmentController::class, 'Subscribers'])->name('Subscribers');
//Buyers
Route::get('/buyers', [ManagmentController::class, 'Buyers'])->name('Buyers');

//newsletter
Route::post('ckeditor/upload', [ManagmentController::class, 'CKUploads'])->name('ckeditor.upload');
Route::get('/newsletter', [ManagmentController::class, 'newsletter'])->name('newsletter');
Route::post('/newsletter/send', [ManagmentController::class, 'SendNewsLetter'])->name('send-newsletter');
//checkout
Route::get('/checkout', [CartController::class, 'CheckOut'])->name('checkout');
//Paypal
Route::post('/checkout/place-order', [PayPalController::class, 'PlaceOrder'])->name('checkout.placeOrder');
Route::get('success', [PayPalController::class, 'success'])->name('success');
Route::get('cancel', [PayPalController::class, 'cancel'])->name('cancel');
//cart
Route::get('/cart', [CartController::class, 'Cart'])->name('cart');
Route::get('/cart/add/{productId}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart/remove/{cartItemId}', [CartController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/update-cartItem-type', [CartController::class, 'updateType'])->name('update.cartItem.type');
//wishlist
Route::middleware('auth')->group(function () {
    Route::post('/wishlist/add/{productId}', [CartController::class, 'addToWishlist'])->name('wishlist.add');
    Route::delete('/wishlist/remove/{productId}', [CartController::class, 'removeFromWishlist'])->name('wishlist.remove');
});
Route::get('/get-products-by-category/{categorySlug}', [CustomerController::class, 'getProductsByCategory']);
Route::get('/', [CustomerController::class, 'index'])->name('main');
Route::get('categories/{slug?}', [CustomerController::class, 'showProducts'])->name('categories.products');
Route::get('maincategories/{slug?}', [CustomerController::class, 'showProductsMain'])->name('maincategories.products');
Route::get('category/{slug?}/{filter?}', [CustomerController::class, 'showProductsFilter'])->name('categories.filter');
Route::match(['get', 'post'], 'Search', [CustomerController::class, 'SearchProduct'])->name('search.product');
Route::get('/autocomplete', [CustomerController::class, 'autocomplete'])->name('autocomplete');
Route::get('/shop', [CustomerController::class, 'Products'])->name('shop');
//user view seller profile
Route::get('seller/{id?}', [CustomerController::class, 'SellerProfile'])->name('seller.profile');
Route::POST('product/comment/{slug?}', [CustomerController::class, 'ProductCommentSave'])->name('product-comment.store');
//review
Route::post('product/{slug?}/review', [CustomerController::class, 'ProductReviewSave'])->name('review.store');
//downloads
Route::get('downloads', [CustomerController::class, 'Downloads'])->name('downloads');
//withdraw
Route::get('/WithDraw/Add-Request', [AdminController::class, 'WithdrawForm'])->name('withdrawrequest.form');
Route::get('/WithDraw-Requests', [AdminController::class, 'WithdrawlRequests'])->name('withdrawl.history');
Route::post('/request-withdrawal', [AdminController::class, 'requestWithdrawal'])->name('request.withdrawal');
Route::post('/handle-withdrawal/{withdrawalRequest}', [AdminController::class, 'handleWithdrawal'])->name('handle.withdrawal');
//payout method
Route::get('/payout_methods/create', [AdminController::class, 'CreatePayout'])->name('payout_methods.create');
Route::post('/payout_methods', [AdminController::class, 'StorePayout'])->name('payout_methods.store');
//seller chart
Route::get('/fetchChartData', [AdminController::class, 'SellerChartData'])->name('SellerChartData');
Auth::routes([
    'verify' => true
]);
// Post Comment 

//Route::resource('product/comment',[CommonController::class]);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('getcontactcities', [CommonController::class, 'getcities'])->name('getcontactcities');
Route::get('getsubcategories', [CommonController::class, 'getsubcategories'])->name('getsubcategories');
Route::get('getsubcategorydata', [CommonController::class, 'getsubcategorydata'])->name('getsubcategorydata');
Route::post('saveProduct', [AdminController::class, 'saveProduct'])->name('saveProduct');
Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
//profile
Route::get('seller-Profile/', [ProfileController::class, 'index'])->name('Profile');
Route::post('profileSave', [ProfileController::class, 'storeupdate'])->name('profileSave');

//history save
Route::post('/log-download', [CustomerController::class, 'FreeDownlaodHistory'])->name('log.download');

//Refund
Route::get('/refund-history', [BuyerController::class, 'Refunds'])->name('refund');
Route::post('/request-refund', [BuyerController::class, 'requestRefund'])->name('request.refund');
Route::patch('/admin/refunds/{id}', [BuyerController::class, 'updateRefundStatus'])->name('admin.refunds.update');

Route::get('/sellingcategories', [AdminController::class, 'sellingcategories'])->name('sellingcategories');
Route::get('/extensions', [AdminController::class, 'extensions'])->name('extensions');
Route::get('/products', [AdminController::class, 'products'])->name('products');
Route::get('/newproduct', [AdminController::class, 'addproduct'])->name('addproduct');
Route::get('/reskin-queries', [AdminController::class, 'ReskinQuery'])->name('ReskinQuery');
Route::get('/product/delete/{id?}', [AdminController::class, 'DeleteProduct'])->name('DeleteProduct');
Route::get('/product/edit/{id?}', [AdminController::class, 'EditProduct'])->name('EditProduct');
Route::post('/make-product-live', [AdminController::class, 'makeproductlive'])->name('make-product-live');
Route::get('/flashsale-settings/{productId}', [AdminController::class, 'flashSaleSettings'])->name('flashsale-settings');
Route::post('/reskin-update', [AdminController::class, 'ReskinUpdate'])->name('reskin-update');
Route::get('/logout', [LoginController::class, 'logout']);
Route::get('products-details/{slug}/{uniqueidentifier}', [CustomerController::class, 'productsDetails'])
    ->name('products.details')
    ->where('slug', '.*'); // Allow slashes in slug

//Blogs
//Bolgs
Route::get('/blogsettings', [AdminController::class, 'blogsettings'])->name('blogs.settings');
Route::get('/author', [AdminController::class, 'blogauthors'])->name('blogs.author');
Route::get('/blogscategories', [AdminController::class, 'blogscategories'])->name('blogs.categories');
//Posts
Route::prefix('posts')->name('posts.')->group(function () {
    Route::view('/add-post', 'admin.blogs.add-post')->name('add.post');
    Route::view('/allposts', 'admin.blogs.allposts')->name('all.post');
});
Route::post('/create', [AdminController::class, 'postcreate'])->name('posts-create');
Route::get('/edit-post/{id?}', [AdminController::class, 'EditPost'])->name('edit-post');
Route::get('/delte-post/{id?}', [AdminController::class, 'DeletePost'])->name('delete-post');

Route::get('blogs', [CustomerController::class, 'blogs'])
    ->name('blogs');
Route::get('blogs-details/{slug?}', [CustomerController::class, 'blogDetails'])
    ->name('blogs.details');
Route::get('/blogs/search', [CustomerController::class, 'blogsearch']);
Route::get('blogs/{slug?}', [CustomerController::class, 'CatBlog'])
    ->name('blogs.category');
Route::POST('blog/comment/{slug?}', [CustomerController::class, 'BlogCommentSave'])->name('blog-comment.store');

//Follow
Route::middleware(['auth'])->group(function () {
    Route::post('/follow/{user}', [CustomerController::class, 'follow'])->name('follow');
    Route::post('/unfollow/{user}', [CustomerController::class, 'unfollow'])->name('unfollow');
});
//Orders List
Route::get('orders', [CartController::class, 'OrdersList'])->name('orders.list');
Route::get('generatepdf', [FinanceController::class, 'generatePDF'])->name('generatepdf');
//Commission List
Route::get('commission-list', [FinanceController::class, 'CommissionList'])->name('commission.list');
Route::get('earnings', [FinanceController::class, 'Earnings'])->name('earnings');
//Chats
Route::get('communications', [ChatsController::class, 'index'])->middleware(['auth', 'verified'])->name('communications');
Route::post('send-message', [ChatsController::class, 'sendMessage']);
Route::get('get-new-messages/{user_id}', [ChatsController::class, 'getNewMessages']);
Route::get('communication-history', [ChatsController::class, 'getChatHistory']);
Route::post('upload-communication-photo', [ChatsController::class, 'uploadImage']);

//sUBSCRIBER
Route::post('/subscribe', [CustomerController::class, 'subscribe'])->name('subscribe');