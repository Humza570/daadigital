<?php

namespace App\Http\Controllers;

use App\Models\BlogComment;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductComment;
use App\Models\ProductReview;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\BlogPost;
use App\Models\BlogSubCategory;
use App\Models\History;
use App\Models\Subscription;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;
use Artesaos\SEOTools\Facades\JsonLd;
use Artesaos\SEOTools\Facades\SEOTools;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now();
        $products = Product::where('flash_sale', 1)
            ->where('flashsale_expiry', '<=', $now)
            ->get();
        if ($products) {
            foreach ($products as $product) {
                $product->flash_sale = 0;
                $product->flashsale_date = NULL;
                $product->flashsale_expiry = NULL;
                $product->flashsale_price = NULL;
                $product->save();
            }
        }

        $categoryMap = [
            'game' => 3,
            'app' => 4,
            'web' => 1,
            'code' => 2,
        ];

        $cat = $request->category;
        $categoryId = $categoryMap[$cat] ?? null;

        $categories = Category::all();
        $subcategories = $categoryId ? SubCategory::where('parent_category', $categoryId)->get() : SubCategory::all();

        $productsQuery = Product::where('status', 1);
        if ($categoryId) {
            $productsQuery->where('category_id', $categoryId);
        }
        $products = $productsQuery->get();

        $topSellProductsQuery = Product::where('status', 1)->where('top_sell', 1)->orderBy('sales', 'desc')->take(8);
        if ($categoryId) {
            $topSellProductsQuery->where('category_id', $categoryId);
        }
        $topSellProducts = $topSellProductsQuery->get();

        $featureProductsQuery = Product::where('status', 1)->where('featured', 1);
        if ($categoryId) {
            $featureProductsQuery->where('category_id', $categoryId);
        }
        $featureProducts = $featureProductsQuery->get();

        $freeProductsQuery = Product::where('status', 1)->where('weekly_free', 1);
        if ($categoryId) {
            $freeProductsQuery->where('category_id', $categoryId);
        }
        $freeProducts = $freeProductsQuery->get();

        $flashProductsQuery = Product::where('status', 1)->where('flash_sale', 1);
        if ($categoryId) {
            $flashProductsQuery->where('category_id', $categoryId);
        }
        $flashproducts = $flashProductsQuery->get();

        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $weeklyProductsQuery = Product::where('status', 1)
            ->with(['orderItems' => function ($query) use ($startOfWeek, $endOfWeek) {
                $query->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
            }])
            ->whereHas('orderItems', function ($query) use ($startOfWeek, $endOfWeek) {
                $query->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
            })
            ->withCount(['orderItems as total_quantity' => function ($query) use ($startOfWeek, $endOfWeek) {
                $query->select(DB::raw('SUM(quantity)'))
                    ->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
            }])
            ->orderBy('total_quantity', 'desc');

        if ($categoryId) {
            $weeklyProductsQuery->where('category_id', $categoryId);
        }
        $weeklyproducts = $weeklyProductsQuery->get();

        $newProductsQuery = Product::where('status', 1)->orderBy('created_at', 'desc')->take(8);
        if ($categoryId) {
            $newProductsQuery->where('category_id', $categoryId);
        }
        $newProducts = $newProductsQuery->get();

        $activelink = $cat ?? 'all';

        if (Auth::check()) {
            $user = Auth::user();
            // Update cart items
            CartItem::where('ip_address', $request->ip())
                ->update([
                    'ip_address' => null,
                    'user_id' => $user->id
                ]);
            $cartItemscount = CartItem::where('user_id', $user->id)->with('product')->count();
        } else {
            $cartItemscount = CartItem::where('ip_address', $request->ip())->with('product')->count();
        }

        $blogs = BlogPost::with('allComments')->latest()->take(3)->get();
        $histories = History::latest()->take(3)->get();

        return view('index', compact('histories', 'blogs', 'activelink', 'categories', 'subcategories', 'products', 'newProducts', 'freeProducts', 'featureProducts', 'topSellProducts', 'flashproducts', 'weeklyproducts', 'cartItemscount'));
    }


    public function getProductsByCategory($categorySlug)
    {
        $category = Category::where('slug', $categorySlug)->first();
        $flashproducts = $category ? $category->products->where('status', 1)->where('flash_sale', 1) : Product::where('status', 1)->where('flash_sale', 1)->get();
        $html = '';
        foreach ($flashproducts as $product) {
            $html .= '<a href="' . route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) . '">';
            $html .= '<div class="product-item col-md-4">';
            $html .= '<div class="pi-pic">';

            // Check if the product has images
            $images = unserialize($product->images);
            if (!empty($images) && is_array($images) && count($images) > 0) {
                $html .= '<img src="' . asset('storage/product_images/' . $images[0]) . '" alt="">';
            } else {
                $html .= '<img src="' . asset('assets/img/default-image.jpg') . '" alt="No Image">';
            }

            // Flash sale price or regular price
            $html .= '<div class="pi-price">';
            if ($product->flash_sale == 1) {
                $html .= '<span style="text-decoration: line-through; color: white;">$' . $product->regular_price . '</span>';
                $html .= '<span> $' . $product->flashsale_price . '</span>';
            } else {
                $html .= '$' . $product->regular_price;
            }
            $html .= '</div>';

            // Wishlist icon
            $html .= '<div class="icon">';
            if ($product->isWishlist()) {
                $html .= '<a onclick="removeFromWishlist(' . $product->id . ')" class="heart-icon active"><i class="icon_heart_alt"></i></a>';
            } else {
                $html .= '<a onclick="addToWishlist(' . $product->id . ')" class="heart-icon"><i class="icon_heart_alt"></i></a>';
            }
            $html .= '</div>';

            // Action icons
            $html .= '<ul>
                <li class="w-icon active"><a href="' . route('cart.add', $product->id) . '"><i class="icon_bag_alt"></i></a></li>
                <li class="quick-view"><a href="' . $product->url . '" target="_blank">+ Quick View</a></li>
                <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li>
              </ul>';

            // Product information
            $html .= '<div class="pi-text">
                <div class="catagory-name">' . $product->category->category_name . '</div>
                <h5>' . $product->productname . '</h5>
                <div class="catagory-name">Sales: ' . $product->sales . '</div>
                <div class="catagory-name"><a href="' . route('seller.profile', $product->user->username) . '">' . $product->user->username . '</a></div>';

            // Flash sale dates
            if ($product->flash_sale == 1) {
                $html .= '<div style="border: 1px solid #ddd; padding: 10px; border-radius: 5px; background-color: #f9f9f9;">
                    <div style="font-size: 14px; color: #333;"><strong>Flash Sale Dates:</strong></div>
                    <div style="font-size: 16px; color: #555;"><span style="font-weight: bold;">From:</span> ' . \Carbon\Carbon::parse($product->flashsale_date)->format('d M Y') . '</div>
                    <div style="font-size: 16px; color: #555;"><span style="font-weight: bold;">To:</span> ' . \Carbon\Carbon::parse($product->flashsale_expiry)->format('d M Y') . '</div>
                    <div style="margin-top: 10px;">
                        <span style="text-decoration: line-through; color: red; font-size: 18px; font-weight: bold;">$' . number_format($product->regular_price, 2) . '</span>
                        <span style="color: green; font-size: 18px; font-weight: bold; margin-left: 10px;">$' . number_format($product->flashsale_price, 2) . '</span>
                    </div>
                  </div>';
            }

            $html .= '</div>'; // Close pi-text
            $html .= '</div>'; // Close product-item
            $html .= '</a>'; // Close product link
        }
        return $html;
    }
    //showProducts
    public function showProducts($slug, Request $request)
    {
        $category = SubCategory::where('slug', $slug)->first();
        if (!$category) {
            abort(404);
        }

        if ($request->sort == 'sale') {
            $query = $category->products()->where('status', 1)->orderBy('sales', 'desc');
        } elseif ($request->sort == 'date') {
            $query = $category->products()
                ->where('status', 1)
                ->orderBy('created_at', 'desc');
        } else {
            $query = $category->products()->where('status', 1);
        }

        // Apply price range filter
        if ($request->has('minprice') && $request->has('maxprice')) {
            $minPrice = str_replace('$', '', $request->input('minprice'));
            $maxPrice = str_replace('$', '', $request->input('maxprice'));
            $query->whereBetween('regular_price', [$minPrice, $maxPrice]);
        }

        // Apply sorting
        $sort = $request->input('sort', 'Best sellers');
        switch ($sort) {
            case 'Newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'Best rated':
                $query->orderBy('rating', 'desc');
                break;
            case 'Trending':
                $query->orderBy('sales', 'desc');
                break;
            case 'Price':
                $query->orderBy('regular_price', 'asc');
                break;
            case 'Best sellers':
            default:
                $query->orderBy('sales', 'desc');
                break;
        }

        $products = $query->get();
        $productscount = $products->count();
        $categories = SubCategory::where('parent_category', $category->parent_category)->get();

        // Handle cart items
        if (Auth::check()) {
            $user = Auth::user();
            CartItem::where('ip_address', $request->ip())
                ->update(['ip_address' => null, 'user_id' => $user->id]);
            $cartItemscount = CartItem::where('user_id', $user->id)->with('product')->count();
        } else {
            $cartItemscount = CartItem::where('ip_address', $request->ip())->with('product')->count();
        }

        // SEO Meta Tags
        if ($products && $products->isNotEmpty()) {
            $product = $products->first();
            SEOMeta::setTitle($product->productname);
            SEOMeta::setDescription($product->description);
            SEOMeta::addMeta('article:section', $category->subcategory_name, 'property');
            $keywordsArray = unserialize($product->inputtags);
            SEOMeta::addKeyword($keywordsArray);

            OpenGraph::setDescription($product->description);
            OpenGraph::setTitle($product->productname);
            OpenGraph::setUrl('https://daadigital.com/product-details/' . $product->slug . '/' . $product->id);
            OpenGraph::addProperty('type', 'product');
            OpenGraph::addProperty('locale', 'pt-br');
            OpenGraph::addProperty('locale:alternate', ['pt-pt', 'en-us']);
            $images = unserialize($product->images);
            foreach ($images as $image) {
                OpenGraph::addImage(asset('storage/product_images/' . $image));
            }

            JsonLd::setTitle($product->productname);
            JsonLd::setDescription($product->description);
            JsonLd::setType('Product');
            foreach ($images as $image) {
                JsonLd::addImage(asset('storage/product_images/' . $image));
            }
        }

        return view('showProducts', compact('categories', 'products', 'productscount', 'cartItemscount'));
    }


    //show main categories product
    public function showProductsMain($slug, Request $request)
    {
        $category = Category::where('slug', $slug)->first();
        if ($category) {
            if ($request->sort == 'sale') {
                $query = $category->products()->where('status', 1)->orderBy('sales', 'desc');
            } elseif ($request->sort == 'date') {
                $query = $category->products()
                    ->where('status', 1)
                    ->orderBy('created_at', 'desc');
            } else {
                $query = $category->products()->where('status', 1);
            }

            // Apply price range filter
            if ($request->has('minprice') && $request->has('maxprice')) {
                $minPrice = str_replace('$', '', $request->input('minprice'));
                $maxPrice = str_replace('$', '', $request->input('maxprice'));
                $query->whereBetween('regular_price', [$minPrice, $maxPrice]);
            }

            // Apply sorting
            $sort = $request->input('sort', 'Best sellers');
            switch ($sort) {
                case 'Newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'Best rated':
                    $query->orderBy('rating', 'desc');
                    break;
                case 'Trending':
                    $query->orderBy('sales', 'desc');
                    break;
                case 'Price':
                    $query->orderBy('regular_price', 'asc');
                    break;
                case 'Best sellers':
                default:
                    $query->orderBy('sales', 'desc');
                    break;
            }

            $products = $query->get();
            $productscount = count($products);
            $categories = SubCategory::where('parent_category', $category->id)->get();
            if (Auth::check()) {
                $user = Auth::user();
                // Update cart items
                CartItem::where('ip_address', $request->ip())
                    ->update([
                        'ip_address' => null,
                        'user_id' => $user->id
                    ]);
                $cartItemscount = CartItem::where('user_id', Auth::user()->id)->with('product')->count();
            } else {
                $cartItemscount = CartItem::where('ip_address', $request->ip())->with('product')->count();
            }
            if ($products && $products->isNotEmpty()) {
                $product = $products->first();
                SEOMeta::setTitle($product->productname);
                SEOMeta::setDescription($product->description);
                SEOMeta::addMeta('article:section', $category->category_name, 'property');
                $keywordsArray = unserialize($product->inputtags);
                SEOMeta::addKeyword($keywordsArray);

                OpenGraph::setDescription($product->description);
                OpenGraph::setTitle($product->productname);
                OpenGraph::setUrl('https://daadigital.com/product-details/' . $product->slug . '/' . $product->id);
                OpenGraph::addProperty('type', 'product');
                OpenGraph::addProperty('locale', 'pt-br');
                OpenGraph::addProperty('locale:alternate', ['pt-pt', 'en-us']);
                $images = unserialize($product->images);
                foreach ($images as $image) {
                    OpenGraph::addImage(asset('storage/product_images/' . $image));
                }

                JsonLd::setTitle($product->productname);
                JsonLd::setDescription($product->description);
                JsonLd::setType('Product');
                foreach ($images as $image) {
                    JsonLd::addImage(asset('storage/product_images/' . $image));
                }
            }
            return view('showProducts', compact('categories', 'products', 'productscount', 'cartItemscount'));
        }
        abort(404);
    }
    //showProducts
    public function showProductsFilter($slug, $filter, Request $request)
    {
        $category = Category::where('slug', $slug)->first();
        if ($category) {
            if ($filter == 'newest') {
                $products = $category->products()
                    ->where('status', 1)
                    ->orderBy('updated_at', 'desc') // Order by updated_at in descending order
                    ->get();
            } else {
                $products = $category->products()->where('status', 1)->get();
            }
            $productscount = count($products);
            $categories = Category::all();
            if (Auth::check()) {
                $user = Auth::user();
                // Update cart items
                CartItem::where('ip_address', $request->ip())
                    ->update([
                        'ip_address' => null,
                        'user_id' => $user->id
                    ]);
                $cartItemscount = CartItem::where('user_id', Auth::user()->id)->with('product')->count();
            } else {
                $cartItemscount = CartItem::where('ip_address', $request->ip())->with('product')->count();
            }
            if ($products && $products->isNotEmpty()) {
                $product = $products->first();
                SEOMeta::setTitle($product->productname);
                SEOMeta::setDescription($product->description);
                SEOMeta::addMeta('article:section', $category->subcategory_name, 'property');
                $keywordsArray = unserialize($product->inputtags);
                SEOMeta::addKeyword($keywordsArray);

                OpenGraph::setDescription($product->description);
                OpenGraph::setTitle($product->productname);
                OpenGraph::setUrl('https://daadigital.com/product-details/' . $product->slug . '/' . $product->id);
                OpenGraph::addProperty('type', 'product');
                OpenGraph::addProperty('locale', 'pt-br');
                OpenGraph::addProperty('locale:alternate', ['pt-pt', 'en-us']);
                $images = unserialize($product->images);
                foreach ($images as $image) {
                    OpenGraph::addImage(asset('storage/product_images/' . $image));
                }

                JsonLd::setTitle($product->productname);
                JsonLd::setDescription($product->description);
                JsonLd::setType('Product');
                foreach ($images as $image) {
                    JsonLd::addImage(asset('storage/product_images/' . $image));
                }
            }
            return view('showProducts', compact('categories', 'products', 'productscount', 'cartItemscount'));
        }
        abort(404);
    }
    //Search Products
    public function SearchProduct(Request $request)
    {
        $string = $request->search;
        if ($string) {
            $products = Product::where('status', 1)->where(function ($query) use ($string) {
                $query->where('productname', 'like', "%$string%")
                    ->orWhere('description', 'like', "%$string%");
            })
                ->where('status', 1)
                ->get();
            $productscount = count($products);
            $categories = Category::all();
            if (Auth::check()) {
                $user = Auth::user();
                // Update cart items
                CartItem::where('ip_address', $request->ip())
                    ->update([
                        'ip_address' => null,
                        'user_id' => $user->id
                    ]);
                $cartItemscount = CartItem::where('user_id', Auth::user()->id)->with('product')->count();
            } else {
                $cartItemscount = CartItem::where('ip_address', $request->ip())->with('product')->count();
            }
            if ($products && $products->isNotEmpty()) {
                $product = $products->first();
                SEOMeta::setTitle($product->productname);
                SEOMeta::setDescription($product->description);
                SEOMeta::addMeta('article:section', $product->productname, 'property');
                $keywordsArray = unserialize($product->inputtags);
                SEOMeta::addKeyword($keywordsArray);

                OpenGraph::setDescription($product->description);
                OpenGraph::setTitle($product->productname);
                OpenGraph::setUrl('https://daadigital.com/product-details/' . $product->slug . '/' . $product->id);
                OpenGraph::addProperty('type', 'product');
                OpenGraph::addProperty('locale', 'pt-br');
                OpenGraph::addProperty('locale:alternate', ['pt-pt', 'en-us']);
                $images = unserialize($product->images);
                foreach ($images as $image) {
                    OpenGraph::addImage(asset('storage/product_images/' . $image));
                }

                JsonLd::setTitle($product->productname);
                JsonLd::setDescription($product->description);
                JsonLd::setType('Product');
                foreach ($images as $image) {
                    JsonLd::addImage(asset('storage/product_images/' . $image));
                }
            }
            return view('showProducts', compact('categories', 'products', 'productscount', 'cartItemscount'));
        }
        return redirect()->route('main')->with('error', 'Product not found');
    }
    // Products
    public function Products(Request $request)
    {
        $products = Product::where('status', 1)->get();
        $productscount = count($products);
        $categories = Category::all();
        if (Auth::check()) {
            $user = Auth::user();
            // Update cart items
            CartItem::where('ip_address', $request->ip())
                ->update([
                    'ip_address' => null,
                    'user_id' => $user->id
                ]);
            $cartItemscount = CartItem::where('user_id', Auth::user()->id)->with('product')->count();
        } else {
            $cartItemscount = CartItem::where('ip_address', $request->ip())->with('product')->count();
        }
        if ($products && $products->isNotEmpty()) {
            $product = $products->first();
            SEOMeta::setTitle($product->productname);
            SEOMeta::setDescription($product->description);
            SEOMeta::addMeta('article:section', $product->productname, 'property');
            $keywordsArray = unserialize($product->inputtags);
            SEOMeta::addKeyword($keywordsArray);

            OpenGraph::setDescription($product->description);
            OpenGraph::setTitle($product->productname);
            OpenGraph::setUrl('https://daadigital.com/product-details/' . $product->slug . '/' . $product->id);
            OpenGraph::addProperty('type', 'product');
            OpenGraph::addProperty('locale', 'pt-br');
            OpenGraph::addProperty('locale:alternate', ['pt-pt', 'en-us']);
            $images = unserialize($product->images);
            foreach ($images as $image) {
                OpenGraph::addImage(asset('storage/product_images/' . $image));
            }

            JsonLd::setTitle($product->productname);
            JsonLd::setDescription($product->description);
            JsonLd::setType('Product');
            foreach ($images as $image) {
                JsonLd::addImage(asset('storage/product_images/' . $image));
            }
        }
        return view('showProducts', compact('categories', 'products', 'productscount', 'cartItemscount'));
    }
    //autocomplete
    public function autocomplete(Request $request)
    {
        $query = $request->get('search');
        $products = Product::where('status', 1)->where('productname', 'like', "%$query%")->orWhere('description', 'like', "%$query%")->pluck('productname');
        return response()->json($products);
    }
    //ProductsDetails
    public function productsDetails($slug, $uniqueidentifier, Request $request)
    {
        $products = Product::where('status', 1)
            ->where('slug', $slug) // 'slug' field ka istemal karke product ko dhundhein
            ->where('id', $uniqueidentifier)
            ->firstOrFail();
        $products->views = $products->views + 1;
        $products->save();
        $categories = Category::all();
        $products->compatiblebrowsers = unserialize($products->compatiblebrowsers);
        $products->compatiblewith = unserialize($products->compatiblewith);
        if (Auth::check()) {
            $user = Auth::user();
            // Update cart items
            CartItem::where('ip_address', $request->ip())
                ->update([
                    'ip_address' => null,
                    'user_id' => $user->id
                ]);
            $cartItemscount = CartItem::where('user_id', Auth::user()->id)->with('product')->count();
        } else {
            $cartItemscount = CartItem::where('ip_address', $request->ip())->with('product')->count();
        }
        if ($products) {
            $product = $products;
            SEOMeta::setTitle($product->productname);
            SEOMeta::setDescription($product->description);
            SEOMeta::addMeta('article:section', $product->productname, 'property');
            $keywordsArray = unserialize($product->inputtags);
            SEOMeta::addKeyword($keywordsArray);

            OpenGraph::setDescription($product->description);
            OpenGraph::setTitle($product->productname);
            OpenGraph::setUrl('https://daadigital.com/product-details/' . $product->slug . '/' . $product->id);
            OpenGraph::addProperty('type', 'product');
            OpenGraph::addProperty('locale', 'pt-br');
            OpenGraph::addProperty('locale:alternate', ['pt-pt', 'en-us']);
            $images = unserialize($product->images);
            foreach ($images as $image) {
                OpenGraph::addImage(asset('storage/product_images/' . $image));
            }

            JsonLd::setTitle($product->productname);
            JsonLd::setDescription($product->description);
            JsonLd::setType('Product');
            foreach ($images as $image) {
                JsonLd::addImage(asset('storage/product_images/' . $image));
            }
        }
        return view('product-details', compact('categories', 'products', 'cartItemscount'));
    }
    //view seller profile
    public function SellerProfile(Request $request, $id)
    {
        $user = User::where('username', $id)->with('countries')->first();
        $products = Product::where('status', 1)->where('uid', $user->id)->get();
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
            // Now $averageRating contains the average rating across all products of the user
        } else {
            $authorrating = 0; // or any default value you want to assign
        }
        if ($products && $products->isNotEmpty()) {
            $product = $products->first();
            SEOMeta::setTitle($product->productname);
            SEOMeta::setDescription($product->description);
            SEOMeta::addMeta('article:section', $product->productname, 'property');
            $keywordsArray = unserialize($product->inputtags);
            SEOMeta::addKeyword($keywordsArray);

            OpenGraph::setDescription($product->description);
            OpenGraph::setTitle($product->productname);
            OpenGraph::setUrl('https://daadigital.com/product-details/' . $product->slug . '/' . $product->id);
            OpenGraph::addProperty('type', 'product');
            OpenGraph::addProperty('locale', 'pt-br');
            OpenGraph::addProperty('locale:alternate', ['pt-pt', 'en-us']);
            $images = unserialize($product->images);
            foreach ($images as $image) {
                OpenGraph::addImage(asset('storage/product_images/' . $image));
            }

            JsonLd::setTitle($product->productname);
            JsonLd::setDescription($product->description);
            JsonLd::setType('Product');
            foreach ($images as $image) {
                JsonLd::addImage(asset('storage/product_images/' . $image));
            }
        }
        return view('sellerprofile', compact('user', 'sales', 'products', 'authorrating'));
    }
    // add comment
    public function ProductCommentSave(Request $request)
    {
        if (Auth::check()) {
            $product_info = Product::where('status', 1)->where('slug', $request->slug)->first();
            $data = $request->all();
            $data['product_id'] = $product_info->id;
            $data['comment'] = $request->comment;
            $data['parent_id'] = $request->parent_id;
            $data['user_id'] = Auth::user()->id;
            $data['status'] = 'active';
            // return $data;
            $status = ProductComment::create($data);
            if ($status) {
                request()->session()->flash('success', 'Thank you for your comment!');
            } else {
                request()->session()->flash('error', 'Something went wrong! Please try again!!');
            }
            return redirect()->back();
        } else {
            return redirect()->route('login');
        }
    }
    //buyer add review
    public function ProductReviewSave(Request $request)
    {
        if (Auth::check()) {
            $this->validate($request, [
                'rate' => 'required|numeric|min:1'
            ]);
            $product_info = Product::where('status', 1)->where('slug', $request->slug)->first();
            $record = ProductReview::where('user_id', Auth::user()->id)->where('product_id', $product_info->id)->first();
            if ($record) {
                request()->session()->flash('error', 'You Already Submit Review');
                return redirect()->back();
            }
            $order = OrderItem::where('user_id', Auth::user()->id)->where('product_id', $product_info->id)->first();
            if ($order) {
                $data = $request->all();
                $data['product_id'] = $product_info->id;
                $data['review'] = $request->review;
                $data['user_id'] = Auth::user()->id;
                $data['status'] = 'active';
                // dd($data);
                $status = ProductReview::create($data);
                if ($status) {
                    request()->session()->flash('success', 'Thank you for your honest review!');
                } else {
                    request()->session()->flash('error', 'Something went wrong! Please try again!!');
                }
                return redirect()->back();
            } else {
                request()->session()->flash('error', 'Please First Buy This Product Than Give Review...');
                return redirect()->back();
            }
        } else {
            return redirect()->route('login');
        }
    }
    public function Downloads(Request $request)
    {
        if (Auth::check()) {
            $orderItems = OrderItem::where('user_id', Auth::id())->with('product')->get();
            $products = $orderItems->pluck('product')->unique();
            return view('buyer.downloads', compact('products'));
        } else {
            return redirect()->route('login');
        }
    }
    public function blogs(Request $request)
    {
        $blogCategories = BlogSubCategory::with('posts')->get();
        $blogs = BlogPost::orderBy('created_at', 'desc')->with('subCategory')->get();

        // Generate dynamic title and description based on blog content
        $pageTitle = "Latest Blog Posts - DAADigital";
        $pageDescription = "Explore the latest blog posts on DAADigital, covering topics from " .
            $blogCategories->pluck('subcategory_name')->join(', ') .
            ". Stay updated with our insights and guides.";

        // SEO Meta Tags
        SEOMeta::setTitle($pageTitle);
        SEOMeta::setDescription($pageDescription);
        SEOMeta::addMeta('article:published_time', now()->toW3CString(), 'property');
        SEOMeta::addMeta('article:section', 'Blogs', 'property');
        $keywordsArray = ['digital marketing', 'tech news', 'tutorials', 'guides', 'DAADigital'];
        SEOMeta::addKeyword($keywordsArray);

        OpenGraph::setDescription($pageDescription);
        OpenGraph::setTitle($pageTitle);
        OpenGraph::setUrl('https://daadigital.com/blogs');
        OpenGraph::addProperty('type', 'website');
        OpenGraph::addProperty('locale', 'pt-br');
        OpenGraph::addProperty('locale:alternate', ['pt-pt', 'en-us']);
        OpenGraph::addImage(asset('images/blog_thumbnail.jpg'));

        JsonLd::setTitle($pageTitle);
        JsonLd::setDescription($pageDescription);
        JsonLd::setType('Website');
        JsonLd::addImage(asset('images/blog_thumbnail.jpg'));

        return view('blog', compact('blogCategories', 'blogs'));
    }

    public function blogDetails(Request $request, $slug)
    {
        $blogCategories = BlogSubCategory::with('posts')->get();
        $blogs = BlogPost::where('post_slug', $slug)->get();
        $blog = BlogPost::where('post_slug', $slug)->first();
        $sec = BlogSubCategory::where('id', $blog->category_id)->first();
        SEOMeta::setTitle($blog->post_title);
        SEOMeta::setDescription($blog->description);
        SEOMeta::addMeta('article:published_time', $blog->created_at->toW3CString(), 'property');
        SEOMeta::addMeta('article:section', $sec->subcategory_name, 'property');
        $keywordsArray = unserialize($blog->keywords);
        SEOMeta::addKeyword($keywordsArray);

        OpenGraph::setDescription($blog->description);
        OpenGraph::setTitle($blog->title);
        OpenGraph::setUrl('https://daadigital.com/blogs-details/' . $slug);
        OpenGraph::addProperty('type', 'article');
        OpenGraph::addProperty('locale', 'pt-br');
        OpenGraph::addProperty('locale:alternate', ['pt-pt', 'en-us']);
        OpenGraph::addImage(asset('images/post_images/thumbnails/thumbnail_200x200_' . $blog->featured_image));

        JsonLd::setTitle($blog->title);
        JsonLd::setDescription($blog->description);
        JsonLd::setType('Article');
        JsonLd::addImage(asset('images/post_images/thumbnails/thumbnail_200x200_' . $blog->featured_image));
        return view('blog-details', compact('blogCategories', 'blogs'));
    }
    //blogs
    public function blogsearch(Request $request)
    {
        $query = $request->input('query');
        $blogs = BlogPost::where('post_title', 'like', "%$query%")
            ->orWhere('post_content', 'like', "%$query%")
            ->get();
        $blogCategories = BlogSubCategory::with('posts')->get();
        $recentBlogs = BlogPost::latest()->take(5)->get();

        // Dynamic SEO Meta Tags based on search query
        $pageTitle = "Search Results for \"$query\" - DAADigital Blog";
        $pageDescription = "Find blog posts related to \"$query\" on DAADigital. Explore articles and guides on various topics including " .
            $blogCategories->pluck('subcategory_name')->join(', ') . ".";

        SEOMeta::setTitle($pageTitle);
        SEOMeta::setDescription($pageDescription);
        SEOMeta::addMeta('article:published_time', now()->toW3CString(), 'property');
        SEOMeta::addMeta('article:section', 'Blogs', 'property');
        SEOMeta::addKeyword([$query, 'DAADigital', 'blog search', 'articles', 'guides']);

        OpenGraph::setDescription($pageDescription);
        OpenGraph::setTitle($pageTitle);
        OpenGraph::setUrl('https://daadigital.com/blogs/search?query=' . urlencode($query));
        OpenGraph::addProperty('type', 'website');
        OpenGraph::addProperty('locale', 'pt-br');
        OpenGraph::addProperty('locale:alternate', ['pt-pt', 'en-us']);
        OpenGraph::addImage(asset('images/blog_thumbnail.jpg'));

        JsonLd::setTitle($pageTitle);
        JsonLd::setDescription($pageDescription);
        JsonLd::setType('Website');
        JsonLd::addImage(asset('images/blog_thumbnail.jpg'));

        return view('blog', compact('blogCategories', 'blogs', 'recentBlogs'));
    }

    public function CatBlog($slug)
    {
        $cat = BlogSubCategory::where('slug', $slug)->first();
        if (!$cat) {
            abort(404);
        }

        $blogCategories = BlogSubCategory::with('posts')->get();
        $blogs = BlogPost::where('category_id', $cat->id)->get();
        $recentBlogs = BlogPost::latest()->take(5)->get();

        // Dynamic SEO Meta Tags based on category
        $pageTitle = $cat->subcategory_name . " - DAADigital Blog";
        $pageDescription = "Explore the latest articles in the " . $cat->subcategory_name . " category on DAADigital. Stay informed with expert insights and guides.";

        SEOMeta::setTitle($pageTitle);
        SEOMeta::setDescription($pageDescription);
        SEOMeta::addMeta('article:published_time', now()->toW3CString(), 'property');
        SEOMeta::addMeta('article:section', $cat->subcategory_name, 'property');
        $keywordsArray = [$cat->subcategory_name, 'DAADigital', 'blog', 'articles', 'guides'];
        SEOMeta::addKeyword($keywordsArray);

        OpenGraph::setDescription($pageDescription);
        OpenGraph::setTitle($pageTitle);
        OpenGraph::setUrl('https://daadigital.com/blog/category/' . $slug);
        OpenGraph::addProperty('type', 'website');
        OpenGraph::addProperty('locale', 'pt-br');
        OpenGraph::addProperty('locale:alternate', ['pt-pt', 'en-us']);
        OpenGraph::addImage(asset('images/blog_thumbnail.jpg'));

        JsonLd::setTitle($pageTitle);
        JsonLd::setDescription($pageDescription);
        JsonLd::setType('Website');
        JsonLd::addImage(asset('images/blog_thumbnail.jpg'));

        return view('blog', compact('blogCategories', 'blogs', 'recentBlogs'));
    }
    // blog comment add
    public function BlogCommentSave(Request $request)
    {
        if (Auth::check()) {
            $blog_info = BlogPost::where('post_slug', $request->slug)->first();
            if ($blog_info) {
                $data = $request->all();
                $data['product_id'] = $blog_info->id;
                $data['comment'] = $request->comment;
                $data['parent_id'] = $request->parent_id;
                $data['user_id'] = Auth::user()->id;
                $data['status'] = 'active';
                // return $data;
                $status = BlogComment::create($data);
                if ($status) {
                    request()->session()->flash('success', 'Thank you for your comment!');
                } else {
                    request()->session()->flash('error', 'Something went wrong! Please try again!!');
                }
                return redirect()->back();
            }
            request()->session()->flash('error', 'Something went wrong! Please try again!!');
            return redirect()->back();
        } else {
            return redirect()->route('login');
        }
    }
    //Free Product Download Log
    public function FreeDownlaodHistory(Request $request)
    {
        $product_id = $request->input('product_id');
        $product_name = $request->input('product_name');
        $history = new History();
        $history->product_id = $product_id;
        $history->product_name = $product_name;
        $history->user_id = Auth::user()->id;
        $history->free = 1;
        $history->comment = 'Someone just claimed a free product';
        $history->save();
        return response()->json(['status' => 'success']);
    }
    //Follow
    public function follow(User $user)
    {
        $currentUser = Auth::user();
        if (Auth::user()->id == $user->id) {
            return redirect()->back()->with('error', 'You Can not Follow Own Profile!');
        }
        if (!$currentUser->followings()->where('following_id', $user->id)->exists()) {
            $currentUser->followings()->attach($user->id);
        }

        return redirect()->back()->with('success', 'You Follow This Profile!');
    }

    public function unfollow(User $user)
    {
        $currentUser = Auth::user();
        if ($currentUser->followings()->where('following_id', $user->id)->exists()) {
            $currentUser->followings()->detach($user->id);
        }

        return redirect()->back()->with('success', 'You UnFollow This Profile!');
    }
    //subscribe
    public function subscribe(Request $request)
    {
        $checkrecord = Subscription::where('email', $request->email)->first();
        if (!$checkrecord) {
            $subscribe = new Subscription();
            $subscribe->email = $request->email;
            $subscribe->save();
            request()->session()->flash('success', 'Subscribed Successfully!');
            return back();
        } else {
            request()->session()->flash('error', 'Already Subscribed');
            return back();
        }
    }
}
