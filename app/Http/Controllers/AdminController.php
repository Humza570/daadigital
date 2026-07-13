<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessFileUpload;
use App\Models\Category;
use App\Models\ChildSubCategory;
use App\Models\OrderItem;
use App\Models\PayoutMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use DB;
use Str;
use App\Models\Product;
use App\Models\SubCategory;
use App\Models\User;
use App\Models\WithdrawalRequest;
use Mockery\Matcher\Subset;
use App\Models\BlogPost;
use App\Models\BlogSubCategory;
use Illuminate\Support\Facades\Storage;
use Image;
use Google_Service_Drive_DriveFile;

class AdminController extends Controller
{
    public function sellingcategories()
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            return view('admin.categories');
        } else {
            return redirect('login');
        }
    }
    public function extensions()
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            return view('admin.allextensions');
        } else {
            return redirect('login');
        }
    }
    //addproduct
    public function addproduct()
    {
        if (Auth::check() && (Auth::user()->type == 'admin' || Auth::user()->type == 'seller')) {
            $categories = Category::all();
            return view('admin.addproduct', compact('categories'));
        } else {
            return redirect('login');
        }
    }

    public function products()
    {
        if (Auth::check()) {
            if (Auth::user()->type == 'admin') {
                $products = Product::all();
            } else {
                $products = Product::where('uid', Auth::id())->get();
            }
            return view('admin.products', compact('products'));
        } else {
            return redirect('login');
        }
    }
    //admin delete a product
    public function DeleteProduct($id)
    {
        if (Auth::check() && (Auth::user()->type == 'admin')) {
            $product = Product::where('id', $id)->first();
            $product->delete();
            return redirect()->back()->with('success', 'Product has been deleted.');
        } else {
            return redirect()->to('login');
        }
    }
    //admin/vendor Edit a product
    public function EditProduct($id)
    {
        if (Auth::check() && (Auth::user()->type == 'admin' || Auth::user()->type == 'seller')) {
            $product = Product::where('id', $id)->first();
            $categories = Category::all();
            $subcategories = SubCategory::where('parent_category', $product->category_id)->get();
            $childsubcategories = ChildSubCategory::where('sub_category', $product->sub_category_id)->get();
            $product->compatiblebrowsers = unserialize($product->compatiblebrowsers);
            $product->compatiblewith = unserialize($product->compatiblewith);
            $product->framework = unserialize($product->framework);
            $product->extensions = unserialize($product->extensions);
            $product->software = unserialize($product->software);
            return view('admin.editproduct', compact('product', 'categories', 'subcategories', 'childsubcategories'));
        } else {
            return redirect()->to('login');
        }
    }

    public function saveProduct(Request $request)
    {
        if (!Auth::check() || (Auth::user()->type != 'admin' && Auth::user()->type != 'seller')) {
            return redirect('login');
        }

        $reskinPrice = $request->input('reskin_price', 0);
        DB::beginTransaction();

        try {
            // Prepare download subcategories based on the sub_category_id
            if ($request->sub_category_id == 15) {
                $data = [
                    'Closed Captions' => $request->input('item.item_attributes_attributes.0.boolean_value', 'No'),
                    'Resolution' => $request->input('item.item_attributes_attributes.1.radio_and_text_value_for_text', '1280x720'),
                    'Difficulty' => $request->input('item.item_attributes_attributes.2.select_value', 'Beginner'),
                    'Video Encoding' => $request->input('item.item_attributes_attributes.4.select_value', 'H.264'),
                    'File Size' => $request->input('item.item_attributes_attributes.5.text_value', '1.13GB'),
                    'Number of Lessons' => $request->input('item.item_attributes_attributes.6.text_value', '14'),
                    'Total Course Video Length' => $request->input('item.item_attributes_attributes.7.text_value', '0:10'),
                ];
                $download_subcategories = serialize($data);
            } else {
                $download_subcategories = serialize($request->input('download_subcategories'));
            }

            // Handle mainfile (zip file)
            // Handle main file upload
            if ($request->file('mainfile')) {
                $folderName = 'Daadigital_SourceCode';

                // Check if the folder exists and get its ID
                $folder = collect(Storage::disk('google')->listContents('/', false))
                    ->where('type', 'dir')
                    ->where('name', $folderName)
                    ->first();

                if (!$folder) {
                    // Create the Daadigital folder if it doesn't exist
                    $newFolder = new Google_Service_Drive_DriveFile();
                    $newFolder->setName($folderName);
                    $newFolder->setMimeType('application/vnd.google-apps.folder');

                    $createdFolder = Storage::disk('google')->getAdapter()->getService()->files->create($newFolder, [
                        'fields' => 'id'
                    ]);

                    $folderId = $createdFolder->id;
                } else {
                    $folderId = $folder['path']; // Get the folder ID if it already exists
                }

                // Now, store the file inside the Daadigital folder using its folder ID
                $file = $request->file('mainfile');
                $filePath = 'daadigital_' . uniqid() .'_'. $file->getClientOriginalName();

                // Store the file in the Daadigital folder
                $storedFile = Storage::disk('google')->putFileAs($folderId, $file, $filePath);

                // Get the public link of the file
                $mainfilePath = Storage::disk('google')->url($storedFile);
                // $mainfilePath = $this->handleMainfileUpload($request->file('mainfile'), $request->productname);

                // Dispatch the job to process the file in the background
                // ProcessFileUpload::dispatch($mainfilePath, $request->productname);

                // // Replace the temp path with the actual storage path
                // $mainfilePath = str_replace('temp/', 'Upload/storage/mainfiles/', $mainfilePath);
            }

            // Find the product by its ID, if it exists
            $product = Product::find($request->product_id);

            // Handle image uploads
            $images = $product
                ? $this->updateProductImages($product, $request->imageList)
                : $this->handleImageUploads($request->imageList);

            // If no new main file is uploaded, use the existing product mainfile
            if (!$request->file('mainfile') && $product) {
                $mainfilePath = $product->mainfile;
            }

            // Prepare data for product update or creation
            $productData = $this->prepareProductData($request, $images, $download_subcategories, $mainfilePath, $reskinPrice, $product ? $product->uid : Auth::user()->id);

            if ($product) {
                // Update the existing product
                $product->update($productData);
            } else {
                // Create a new product
                Product::create($productData);
            }


            DB::commit();

            $message = (Auth::user()->type == 'admin') ? 'Product saved successfully.' : 'The product has been saved successfully. You will be notified once it has been verified.';
            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            // Log the error or handle it as needed
            return redirect()->back()->with('error', 'Error occurred while saving the product: ' . $e->getMessage());
        }
    }

    private function handleMainfileUpload($mainfile, $productname)
    {
        if ($mainfile) {
            // Define the main folder path where the file should be stored
            $mainfilePath = 'Upload/storage/mainfiles/';

            // Generate a unique name for the file using the product name and a unique ID
            $slug = \Str::slug($productname);
            $mainfileName = 'daadigital_' . uniqid() . '_' . $slug . '.' . $mainfile->getClientOriginalExtension();

            // Move the file to the desired location (public path)
            $mainfile->move(public_path($mainfilePath), $mainfileName);

            // Return the full path to the stored file
            return $mainfilePath . $mainfileName;
        }
        // if ($mainfile) {
        //     $mainfilePath = 'storage/mainfiles/';
        //     $slug = \Str::slug($productname);
        //     $mainfileName = 'daadigital_' . uniqid() . $slug . '.' . $mainfile->getClientOriginalExtension();
        //     $mainfile->move(public_path($mainfilePath), $mainfileName);
        //     return $mainfilePath . $mainfileName;
        // }
        // if ($mainfile) {
        //     // Store the file in a temporary folder
        //     $tempPath = Storage::putFile('temp', $mainfile);
        //     return $tempPath;
        // }

        return null;
    }

    private function updateProductImages($product, $imageList)
    {
        // Get current images from the product
        $images = unserialize($product->images);
        // Decode image list from the frontend
        $imageList = json_decode($imageList, true);

        if ($imageList) {
            // Extract the filenames from the new image list
            $imageListFilenames = array_map(function ($item) {
                return basename(parse_url($item['src'], PHP_URL_PATH));
            }, $imageList);

            // Keep only the images that are still present in the image list from the frontend
            $existingImages = array_filter($images, function ($image) use ($imageListFilenames) {
                return in_array(basename($image), $imageListFilenames);
            });

            // Find the new images that are not in the existing list
            $newImages = array_filter($imageList, function ($item) use ($existingImages) {
                return !in_array(basename(parse_url($item['src'], PHP_URL_PATH)), array_map('basename', $existingImages));
            });

            // Upload new images
            foreach ($newImages as $imageData) {
                $existingImages[] = $this->uploadBase64Image($imageData['src']);
            }

            // Update the images array
            $images = $existingImages;
        }

        // Debug output

        // Return the updated images array
        return $images;
    }


    private function handleImageUploads($imageList)
    {
        $images = [];
        $imageList = json_decode($imageList);

        if (is_array($imageList)) {
            foreach ($imageList as $imageData) {
                $images[] = $this->uploadBase64Image($imageData->src);
            }
        }

        return $images;
    }

    private function uploadBase64Image($base64Image)
    {
        $base64Image = preg_replace('/^data:image\/\w+;base64,/', '', $base64Image);
        $imageData = base64_decode($base64Image);
        $destinationPath = public_path('storage/product_images/');
        $imageName = date('YmdHis') . '_' . uniqid() . '.png';
        file_put_contents($destinationPath . $imageName, $imageData);
        return $imageName;
    }

    private function prepareProductData($request, $images, $download_subcategories, $mainfilePath, $reskinPrice, $uid)
    {
        return [
            'category_id' => $request->input('category_id'),
            'sub_category_id' => $request->input('sub_category_id'),
            'child_sub_category_id' => $request->input('child_sub_category_id'),
            'highresval' => $request->input('highresval'),
            'compatiblebrowsers' => serialize($request->input('compatiblebrowsers')),
            'compatiblewith' => serialize($request->input('compatiblewith')),
            'extensions' => serialize($request->input('extensions')),
            'software' => serialize($request->input('software')),
            'framework' => serialize($request->input('framework')),
            'download_subcategories' => $download_subcategories,
            'url' => $request->input('url'),
            'description' => $request->description,
            'inputtags' => serialize($request->input('inputtags')),
            'productname' => $request->input('productname'),
            'regular_price' => $request->input('regular-price'),
            'extended_price' => $request->input('extended-price'),
            'reskin_price' => $reskinPrice,
            'featured' => $request->input('featured', 0),
            'images' => serialize($images),
            'uid' => $uid,
            'status' => (Auth::user()->type == 'admin') ? 1 : 0,
            'slug' => \Str::slug($request->productname),
            'mainfile' => $mainfilePath,
        ];
    }

    //flash sale
    public function flashSaleSettings(Request $request, $productId)
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            $product = Product::findOrFail($productId);
            return view('admin.flashsale', compact('product'));
        } else {
            return redirect('login');
        }
    }
    //maketopexport
    public function makeproductlive(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            $productId = $request->input('productId');
            $product = Product::findOrFail($productId);

            $featured = $request->input('featured');
            $status = $request->input('status');
            $topselling = $request->input('topselling');
            $flashsale = $request->input('flashsale');
            $weeklyfree = $request->input('weeklyfree');
            try {
                // Update featured status if provided
                if ($featured !== null) {
                    $product->featured = $featured;
                }

                // Update status if provided
                if ($status !== null) {
                    $product->status = $status;
                }
                // Update topselling status if provided
                if ($topselling !== null) {
                    $product->top_sell = $topselling;
                }
                // Update flashsale status if provided
                if ($flashsale !== null) {
                    if ($flashsale == 1) {
                        $product->flash_sale = $flashsale;
                        $product->flashsale_date = $request->start_date;
                        $product->flashsale_expiry = $request->end_date;
                        $product->flashsale_price = $request->input('flashsale_price');
                        $product->save();
                        return redirect()->route('products')->with('success', 'Product updated successfully');
                    } else {
                        $product->flash_sale = $flashsale;
                        $product->flashsale_date = NULL;
                        $product->flashsale_expiry = NULL;
                        $product->flashsale_price = NULL;
                    }
                }
                if ($weeklyfree !== null) {
                    $product->weekly_free = $weeklyfree;
                }
                // Save the product with the updated attributes
                $product->save();

                return response()->json(['message' => 'Product updated successfully'], 200);
            } catch (\Exception $e) {
                return response()->json(['message' => 'Error updating product'], 500);
            }
        } else {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
    }

    //history
    public function WithdrawlRequests(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            $withdraws = WithdrawalRequest::where('status', 'pending')->with('user')->get();
            return view('admin.withdrawrequest', compact('withdraws'));
        } elseif (Auth::check() && Auth::user()->type == 'seller') {
            $withdraws = WithdrawalRequest::with('user')->get();
            return view('seller.withdrawrequest', compact('withdraws'));
        } else {
            return redirect('login');
        }
    }
    //add request form
    public function WithdrawForm(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'seller') {
            $userId = Auth::user()->id;
            $orderItems = OrderItem::where('status', '!=', 'refund')->whereHas('product', function ($query) use ($userId) {
                $query->where('uid', $userId);
            })->get();
            $total = $orderItems->sum('seller_amount');
            $withdraws = WithdrawalRequest::where('user_id', Auth::user()->id)->where('status', 'approved')->get();
            $balance = $total - $withdraws->sum('amount');
            if ($balance == 0) {
                return redirect()->back()->with('error', 'Your Balance is Zero, So, You Cannot do Withdraw Requests..');
            }
            $pending = WithdrawalRequest::where('user_id', Auth::user()->id)->where('status', 'pending')->first();
            if ($pending) {
                return redirect()->back()->with('error', 'Your With Drawal Request is Pending, When Its, Approved than Next You Can Do..');
            }
            $payoutMethod = PayoutMethod::where('user_id', Auth::user()->id)->first();
            if (!$payoutMethod) {
                return redirect()->route('payout_methods.create')->with('error', 'Please First Set up Payout Method Then Withdraw..');
            }
            return view('seller.withdraw-form', compact('balance'));
        } else {
            return redirect('login');
        }
    }
    //withdraw amount
    public function requestWithdrawal(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'seller') {
            // Validate the request
            $request->validate([
                'amount' => 'required|numeric|min:1',
            ]);
            $user = User::where('id', Auth::user()->id)->first();
            $user->withdrawalRequests()->create([
                'amount' => $request->amount,
                'status' => 'pending',
            ]);
            return redirect()->route('withdrawl.history')->with('success', 'Withdrawal request submitted successfully.');
        } else {
            return redirect('login');
        }
    }
    public function handleWithdrawal(Request $request, WithdrawalRequest $withdrawalRequest)
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            // Validate the request
            $request->validate([
                'status' => 'required|in:approved,rejected',
            ]);
            $accountHolderName = $withdrawalRequest->user->payoutMethod->account_holdername;
            $bankName = $withdrawalRequest->user->payoutMethod->bank_name;
            $iban = $withdrawalRequest->user->payoutMethod->account_iban;

            $resultString = "Account Holder Name: " . $accountHolderName . "<br>" .
                "Bank Name: " . $bankName . "<br>" .
                "IBAN: " . $iban;
            $withdrawalRequest->update([
                'status' => $request->status,
                'payout_method' => $resultString,
            ]);
            return redirect()->back()->with('success', 'Withdrawal request handled successfully.');
        } else {
            return redirect('login');
        }
    }
    //create payout
    public function CreatePayout()
    {
        if (Auth::check() && Auth::user()->type == 'seller') {
            $payout = PayoutMethod::where('user_id', Auth::user()->id)->first();
            return view('seller.addpayoutmethod', compact('payout'));
        } else {
            return redirect('login');
        }
    }
    //store
    public function StorePayout(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'seller') {
            $payoutMethod = PayoutMethod::where('user_id', Auth::user()->id)->first();
            if ($payoutMethod) {
                $payoutMethod->user_id = Auth::user()->id;
                $payoutMethod->bank_name = $request->bank_name;
                $payoutMethod->account_holdername = $request->account_holdername;
                $payoutMethod->account_number = $request->account_number;
                $payoutMethod->account_iban = $request->account_iban;
                $payoutMethod->dob = $request->dob;
                $payoutMethod->gov_id = $request->gov_id;
                $payoutMethod->address = $request->address;
                $payoutMethod->country = $request->country;
                $payoutMethod->city = $request->city;
                $payoutMethod->postal_code = $request->postal_code;
                $payoutMethod->save();
                return redirect()->route('dashboard')->with('success', 'Payout method updated successfully!');
            } else {
                $payoutMethod = new PayoutMethod();
                $payoutMethod->user_id = Auth::user()->id;
                $payoutMethod->bank_name = $request->bank_name;
                $payoutMethod->account_holdername = $request->account_holdername;
                $payoutMethod->account_number = $request->account_number;
                $payoutMethod->account_iban = $request->account_iban;
                $payoutMethod->dob = $request->dob;
                $payoutMethod->gov_id = $request->gov_id;
                $payoutMethod->address = $request->address;
                $payoutMethod->country = $request->country;
                $payoutMethod->city = $request->city;
                $payoutMethod->postal_code = $request->postal_code;
                $payoutMethod->save();
                return redirect()->route('dashboard')->with('success', 'Payout method added successfully!');
            }
        } else {
            return redirect('login');
        }
    }
    public function SellerChartData(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');

        $query = OrderItem::where('status', 'complete')->query();

        if ($year) {
            $query->whereYear('created_at', $year);
        }

        if ($month) {
            $query->whereMonth('created_at', $month);
        }

        if (Auth::user()->type == 'admin') {
            $orderItems = $query->get();
        } else {
            $orderItems = $query->where('user_id', auth()->id())->get();
        }
        $labels = [];
        $values = [];

        foreach ($orderItems as $item) {
            $labels[] = $item->created_at->format('d-m-Y');
            $values[] = $item->total_price;
        }

        return response()->json([
            'labels' => $labels,
            'values' => $values
        ]);
    }
    //ReskinQuery
    public function ReskinQuery(Request $request)
    {
        $orderItems = OrderItem::where('reskin_price', '>', 0)
            ->with(['product', 'user'])
            ->get();
        return view('admin.reskinquery', compact('orderItems'));
    }
    //maketopexport
    public function ReskinUpdate(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            $orderitem = $request->input('orderitem');
            $item = OrderItem::findOrFail($orderitem);
            $status = $request->input('status');
            try {
                if ($status !== null) {
                    $item->reskin_status = $status;
                }
                $item->save();

                return response()->json(['message' => 'Reskin Service updated successfully'], 200);
            } catch (\Exception $e) {
                return response()->json(['message' => 'Error updating product'], 500);
            }
        } else {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
    }
    //blogsettings
    public function blogsettings()
    {
        return view('admin.blogs.blogsettings');
    }
    public function blogauthors()
    {
        return view('admin.blogs.authors');
    }
    public function blogscategories()
    {
        return view('admin.blogs.categories');
    }
    //edit Post
    public function EditPost($id)
    {
        if (Auth::check() && (Auth::user()->type == 'admin' || Auth::user()->type == 'author')) {
            $post = BlogPost::where('id', $id)->first();
            return view('admin.blogs.edit-post', compact('post'));
        } else {
            return redirect()->to('login');
        }
    }
    //post delete
    public function DeletePost($id)
    {
        if (Auth::check() && (Auth::user()->type == 'admin' || Auth::user()->type == 'author')) {
            $post = BlogPost::where('id', $id)->first();
            $post->delete();
            return back()->with('success', 'Post Delete Successfully..');
        } else {
            return redirect()->to('login');
        }
    }
    //postcreate/update
    public function postcreate(Request $request)
    {
        if (Auth::check() && (Auth::user()->type == 'admin' || Auth::user()->type == 'author')) {
            if ($request->input('post_id')) {
                $request->validate([
                    'post_title' => 'required',
                    'post_content' => 'required',
                    'post_category' => 'required|exists:blog_sub_categories,id',
                    'description' => 'required',
                ]);
                $post = BlogPost::where('id', $request->input('post_id'))->first();
                $checks = BlogPost::where('post_slug', Str::slug($request->post_title))
                    ->where('id', '!=', $post->id)
                    ->get();
                if ($checks->count() > 0) {
                    return response()->json(['code' => 3, 'msg' => 'Post title must be unique']);
                }
                if ($post) {
                    $post->author_id = Auth::id();
                    $post->category_id = $request->post_category;
                    $post->post_title = $request->post_title;
                    $post->description = $request->description;
                    $post->keywords = serialize($request->input('tags'));
                    $post->post_content = $request->post_content;
                    $post->post_slug = Str::slug($request->post_title);
                    if ($request->hasFile('featured_image')) {
                        $image = $request->file('featured_image');
                        $imageName = time() . '.' . $image->getClientOriginalExtension();
                        $destinationPath = public_path('images/post_images');
                        $imagePath = $destinationPath . '/' . $imageName;
                        $thumbnailPath = $destinationPath . '/thumbnails'; // Create a thumbnails folder

                        // Create the thumbnails folder if it doesn't exist
                        if (!file_exists($thumbnailPath)) {
                            mkdir($thumbnailPath, 0755, true);
                        }

                        // Move the original image to the post_images folder
                        $upload = $image->move($destinationPath, $imageName);
                        // Open the image using Intervention Image
                        $image = Image::make($imagePath);
                        // Resize and save the first thumbnail (500x300)
                        $image->fit(500, 300)->save($thumbnailPath . '/thumbnail_500x300_' . $imageName);
                        // Re-open the original image (to start over for the second thumbnail)
                        $image = Image::make($imagePath);
                        // Resize and save the second thumbnail (200x200)
                        $image->fit(200, 200)->save($thumbnailPath . '/thumbnail_200x200_' . $imageName);

                        $post->featured_image = $imageName; // Store the image path
                    }
                    $saved = $post->save();
                    if ($saved) {
                        return response()->json(['code' => 1, 'msg' => 'Post Updated Successfully']);
                    } else {
                        return response()->json(['code' => 3, 'msg' => 'Something went wrong in updating post data']);
                    }
                }
            } else {
                $request->validate([
                    'post_title' => 'required|unique:blog_posts,post_title',
                    'post_content' => 'required',
                    'post_category' => 'required|exists:blog_sub_categories,id',
                    'featured_image' => 'required|mimes:jpeg,jpg,png|max:1024',
                ]);

                if ($request->hasFile('featured_image')) {
                    $image = $request->file('featured_image');
                    $imageName = time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('images/post_images');
                    $imagePath = $destinationPath . '/' . $imageName;
                    $thumbnailPath = $destinationPath . '/thumbnails'; // Create a thumbnails folder

                    // Create the thumbnails folder if it doesn't exist
                    if (!file_exists($thumbnailPath)) {
                        mkdir($thumbnailPath, 0755, true);
                    }

                    // Move the original image to the post_images folder
                    $upload = $image->move($destinationPath, $imageName);
                    // Open the image using Intervention Image
                    $image = Image::make($imagePath);
                    // Resize and save the first thumbnail (500x300)
                    $image->fit(500, 300)->save($thumbnailPath . '/thumbnail_500x300_' . $imageName);
                    // Re-open the original image (to start over for the second thumbnail)
                    $image = Image::make($imagePath);
                    // Resize and save the second thumbnail (200x200)
                    $image->fit(200, 200)->save($thumbnailPath . '/thumbnail_200x200_' . $imageName);

                    if ($upload) {
                        $post = new BlogPost();
                        $post->author_id = Auth::id();
                        $post->category_id = $request->post_category;
                        $post->description = $request->description;
                        $post->keywords = serialize($request->input('tags'));
                        $post->post_title = $request->post_title;
                        $post->post_content = $request->post_content;
                        $post->post_slug = Str::slug($request->post_title);
                        $post->featured_image = $imageName; // Store the image path
                        $saved = $post->save();

                        if ($saved) {
                            return response()->json(['code' => 1, 'msg' => 'Post Successfully Saved']);
                        } else {
                            return response()->json(['code' => 3, 'msg' => 'Something went wrong in saving post data']);
                        }
                    } else {
                        return response()->json(['code' => 3, 'msg' => 'Something went wrong while uploading the featured image']);
                    }
                }
            }
        } else {
            return redirect()->to('login');
        }
    }
}
