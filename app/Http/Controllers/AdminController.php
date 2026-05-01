<?php

namespace App\Http\Controllers;

use DB;
use Mail;
use Auth;
use Excel;
use Response;
use Validator;
use Carbon\Carbon;
use App\User;
use App\Blog;
use App\Category;
use App\BlogCategory;
use App\Subscriber;
use App\Wishlist;
use App\Product;
use App\WeddingCard;
use App\CustomFont;
use App\Coupon;
use App\UserCoupon;
use App\Banner;
use App\Brand;
use App\Event;
use App\Order;
use App\OrderData;
use App\Shipping;
use App\Setting;
use App\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class AdminController extends Controller {

    public function home() {
        dd("Hello");
    }

    /********* category *****/
    public function create_category(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'name'   => 'required|min:2|max:20',
                'service_name'   => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->route('create_category')
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/category/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $category = new Category;
            $category->service_name = $request->service_name;
            $category->name = $request->name;
            $category->upload_file = ($upload) ? $filename : "";
            $category->created_by = Auth::user()->name;
            $category->save();

            return redirect('manage-category')->with('flash_msg', 'Category added successfully');
        }

        return view('admin.category.create_category', $data);
    }
    public function edit_category($id){
        $dat = [];
        $data = DB::table('category')->where('id','=',$id)->get()->first();
        return view('admin.category.edit_category',$dat,compact('data'));

    }
    public function update_category(Request $request,$id){
        $this->validate($request, [
                'name'   => 'required|min:2|max:20',
                'service_name'   => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/category/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }
            
            $category = Category::find($id);
            $category->service_name = $request->service_name;
            $category->name = $request->name;
            if($upload) {
                $category->upload_file = $filename;
            }
            $category->updated_by = Auth::user()->name;
            $category->save();
            return redirect('manage-category')->with('flash_msg', 'Category Updated successfully');
    }
    public function delete_category($id){
        // dd(public_path());
        $table = Category::find($id);
        $table->delete();
        $location = public_path() . '/custom_files/category/'.$table->upload_file;
        unlink($location);
        return redirect('manage-category')->with('flash_msg', 'Category Deleted successfully');
    }

    public function manage_category() {
        $data = [];
        $data['get_record'] = Category::all();
        return view('admin.category.manage_category', $data);
    }
    /********* end category *****/

    public function service_wise_cat_load(Request $request) {
        $service_name = $request->service_name;
        $cat_list = Category::where('service_name', $service_name)->get();

        // dd($cat_list);
        
        if($cat_list) {
            $option_menu ='<ul>';
            $option_menu.='<option value="">-- Select One --</option>';
            foreach($cat_list as $list) {
                $option_menu.='<option value="'.$list->id.'">'.$list->name.'</option>';
            }
            $option_menu .= '</ul>';
            // dd($option_menu);
            echo $option_menu;
            exit;

        }
        
        echo $option_menu;
        exit;
    }

    public function cat_wise_subcat_load(Request $request) {
        $cat_id = $request->cat_id;
        $cat_list = SubCategory::where('category_id', $cat_id)->get();

        // dd($cat_list);
        
        if($cat_list) {
            $option_menu ='<ul>';
            $option_menu.='<option value="">-- Select One --</option>';
            foreach($cat_list as $list) {
                $option_menu.='<option value="'.$list->id.'">'.$list->name.'</option>';
            }
            $option_menu .= '</ul>';
            // dd($option_menu);
            echo $option_menu;
            exit;

        }
        
        echo $option_menu;
        exit;
    }

    public function check_product_id(Request $request) {

        $product_id = $request->input_name;
        $chk_data = Product::where('sku', $product_id)->get();
        if(count($chk_data)) {
            echo "This product ID already in used.";
            exit;
        }
    }

    /********* sub-category *****/
    public function create_sub_category(Request $request) {
        $data = [];
        $data['category'] = DB::select("SELECT * FROM category");
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'category_id'   => 'required',
                'service_name'   => 'required',
                'name'   => 'required|min:2|max:255',
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/sub-category/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $sub_category = new SubCategory;
            $sub_category->service_name = $request->service_name;
            $sub_category->category_id = $request->category_id;
            $sub_category->name = $request->name;
            $sub_category->upload_file = ($upload) ? $filename : "";
            $sub_category->created_by = Auth::user()->name;
            $sub_category->save();

            return redirect('manage-sub-category')->with('flash_msg', 'Sub-category added successfully');
        }

        return view('admin.category.create_sub_category', $data);
    }
    public function edit_sub_category($id){
        $dat = [];
        $data['data'] = DB::table('sub_category')->where('id','=',$id)->get()->first();
        $data['category'] = Category::all();
        return view('admin.category.edit_sub_category', $data);

    }
    public function update_sub_category(Request $request,$id){
        $this->validate($request, [
                'category_id'   => 'required',
                'service_name'   => 'required',
                'name'   => 'required|min:2|max:255',
                'description' => 'max:255|min:5',
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/sub-category/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }
            
            $sub_category = SubCategory::find($id);
            $sub_category->service_name = $request->service_name;
            $sub_category->category_id = $request->category_id;
            $sub_category->name = $request->name;
            if($upload) {
                $category->upload_file = $filename;
            }
            $sub_category->updated_by = Auth::user()->name;
            $sub_category->save();
            return redirect('manage-sub-category')->with('flash_msg', 'Sub-category Updated successfully');
    }
    public function delete_sub_category($id){
        $table = SubCategory::find($id);
        $table->delete();
        return redirect('manage-sub-category')->with('flash_msg', 'Sub-category Deleted successfully');
    }

    public function manage_sub_category() {
        $data = [];
        $data['get_record'] = SubCategory::all();
        return view('admin.category.manage_sub_category', $data);
    }
    /********* end sub-category *****/


    /********* banners *****/
    public function create_banners(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'slogan'   => 'required',
                'banner_title'   => 'required',
                'offer' => 'required',
                'url' => 'required',
                'upload_file' => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/banners/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $banners = new Banner;
            $banners->slogan = $request->slogan;
            $banners->banner_title = $request->banner_title;
            $banners->offer = $request->offer;
            $banners->url = $request->url;
            $banners->upload_file = ($upload) ? $filename : "";
            $banners->created_at = date("Y-m-d");
            $banners->save();

            return redirect('manage-banners')->with('flash_msg', 'Banner added successfully');
        }

        return view('admin.banners.create_banners', $data);
    }
    public function edit_banners($id){
        $dat = [];
        $data = DB::table('banners')->where('id','=',$id)->get()->first();
        return view('admin.banners.edit_banners',$dat,compact('data'));

    }
    public function update_banners(Request $request,$id){
        $data = DB::table('banners')->where('id','=',$id)->get()->first();
        $this->validate($request, [
                'slogan'   => 'required',
                'banner_title'   => 'required',
                'offer' => 'required',
                'url' => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/banners/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }
            
            $banners = Banner::find($id);
            $banners->slogan = $request->slogan;
            $banners->banner_title = $request->banner_title;
            $banners->offer = $request->offer;
            $banners->url = $request->url;
            if($upload) {
                $banners->upload_file = $filename;
            }
            $banners->created_at = date("Y-m-d");
            $banners->save();
            return redirect('manage-banners')->with('flash_msg', 'banners Updated successfully');
    }
    public function delete_banners($id){
        $table = Banner::find($id);
        $table->delete();
        $location = public_path() . '/custom_files/banners/'.$table->upload_file;
        unlink($location);

        return redirect('manage-banners')->with('flash_msg', 'Banner Deleted successfully');
    }

    public function manage_banners() {
        $data = [];
        $data['get_record'] = Banner::all();
        return view('admin.banners.manage_banners', $data);
    }
    /********* end banners *****/

    /********* brands *****/
    public function create_brands(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'company_name'   => 'required',
                'upload_file' => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/brands/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $brands = new Brand;
            $brands->company_name = $request->company_name;
            $brands->upload_file = ($upload) ? $filename : "";
            $brands->created_at = date("Y-m-d");
            $brands->save();

            return redirect('manage-brands')->with('flash_msg', 'Brand added successfully');
        }

        return view('admin.brands.create_brands', $data);
    }
    public function edit_brands($id){
        $dat = [];
        $data = DB::table('brands')->where('id','=',$id)->get()->first();
        return view('admin.brands.edit_brands',$dat,compact('data'));

    }
    public function update_brands(Request $request,$id){
        $data = DB::table('brands')->where('id','=',$id)->get()->first();
        $this->validate($request, [
                'company_name'   => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/brands/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }
            
            $brands = Brand::find($id);
            $brands->company_name = $request->company_name;
            if($upload) {
                $brands->upload_file = $filename;
            }
            $brands->created_at = date("Y-m-d");
            $brands->save();
            return redirect('manage-brands')->with('flash_msg', 'Brands Updated successfully');
    }
    public function delete_brands($id){
        $table = Brand::find($id);
        $table->delete();
        $location = public_path() . '/custom_files/brands/'.$table->upload_file;
        unlink($location);

        return redirect('manage-brands')->with('flash_msg', 'Brand Deleted successfully');
    }

    public function manage_brands() {
        $data = [];
        $data['get_record'] = Brand::all();
        return view('admin.brands.manage_brands', $data);
    }
    /********* end brands *****/



    // --------------- create admin user

    public function create_user(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');
        $data['permissions'] = DB::select("SELECT * FROM permission");

        if($action == "Submit") {
            $this->validate($request, [
                'name'   => 'required',
                'email'   => 'required',
                'password' => 'required'
            ]);

            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->user_type = 'Sub-admin';
            $user->password = bcrypt($request->password);
            $user->permission = implode(",", $request->permission);
            $user->mobile = $request->mobile;
            $user->verified = 1;
            $user->role = 0;
            $user->created_at = date("Y-m-d");
            $user->save();

            return redirect('manage-user')->with('flash_msg', 'Sub-admin created successfully');
        }

        return view('admin.user.create_user', $data);
    }

    public function edit_user(Request $request, $id) {
        $data = [];
        $action = Input::get('submit', 'none');
        $data['permissions'] = DB::select("SELECT * FROM permission");
        $data['get_data'] = User::where('id', $id)->first();

        if($action == "Submit") {
            $this->validate($request, [
                'name'   => 'required',
                'email'   => 'required',
                'password' => 'required'
            ]);

            $user = User::find($id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->user_type = 'Sub-admin';
            $user->password = $request->password;
            $user->permission = implode(",", $request->permission);
            $user->mobile = $request->mobile;
            $user->save();

            return redirect('manage-user')->with('flash_msg', 'Sub-admin edited successfully');
        }

        return view('admin.user.edit_user', $data);
    }

    public function manage_user() {
        $data = [];
        $data['get_record'] = User::where('role', 0)->get();
        return view('admin.user.manage_user', $data);
    }
    // --------------- end admin user



    // -- settings
    public function settings(Request $request) {

        $data = [];
        $action = Input::get('submit');
        $data['get_data'] = Setting::first();

        if($action == "Submit") {
            $this->validate($request, [
                'phone'   => 'required',
                'address' => 'required',
                'email' => 'required'
            ]);
            $id = $data['get_data']->id;

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $settings = Setting::find($id);
            $settings->address = $request->address;
            $settings->email = $request->email;
            $settings->phone = $request->phone;
            $settings->slogan = $request->slogan;
            $settings->facebook_url = $request->facebook_url;
            $settings->youtube_url = $request->youtube_url;
            $settings->linkedin_url = $request->linkedin_url;
            $settings->twitter_url = $request->twitter_url;
            $settings->instagram_url = $request->instagram_url;
            if($upload) {
                $settings->upload_file = $filename;
            }
            $settings->save();


            return redirect('settings')->with('flash_msg', 'Settings updated successfully');
        }

        return view('admin/settings', $data);

    }
    // -- end settings

    // -- user wishlists
    public function user_wishlists() {
        $data = [];
        $data['get_data'] = DB::table('wishlists')
                        ->join('products', 'products.id', '=', 'wishlists.product_id')
                        ->join('users', 'users.id', '=', 'wishlists.user_id')
                        ->select('wishlists.*', 'users.name as user_name', 'users.email', 'users.mobile', 'products.name', 'products.upload_file', 'products.upload_file_2', 'products.sku', 'products.current_price')
                        ->get();
        return view('admin/user_wishlists', $data);
    }
    // -- end

    public function manage_subscribers() {
        $data = [];
        $data['get_data'] = Subscriber::all();
        return view('admin/manage_subscribers', $data);
    }

    // ------------------- manage users
    public function manage_users() {
        $data = [];
        $data['get_data'] = User::where('id', '!=', 40)->get();
        return view('admin/manage_users', $data);
    }

    public function delete_user($id) {
        $user = User::find($id);
        $user->delete();
        return redirect('manage-users')->with('flash_msg', 'User deleted successfully');
    }

    public function delete_admin_user($id) {
        $user = User::find($id);
        $user->delete();
        return redirect('manage-user')->with('flash_msg', 'User deleted successfully');
    }

    public function delete_order($id) {
        $user = OrderData::find($id);
        $user->delete();
        return redirect('manage-orders')->with('flash_msg', 'Order deleted successfully');
    }

    /********* manage cards *****/
    public function create_cards(Request $request) {
        $data = [];
        $data['category'] = Category::all();
        $data['sub_category'] = SubCategory::all();

        // dd("Hello");
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'cat_id'   => 'required',
                'sub_cat_id'   => 'required',
                'name'   => 'required|min:2|max:255',
                'description'   => 'required',
                'current_price'   => 'required',
                'sku'   => 'required',
                'card_type'   => 'required',
                'upload_file'   => 'required',
                'upload_file_2'   => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/cards/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $upload_2 = $request->file('upload_file_2');
            if($upload_2) {
                $filename_2 = $_FILES['upload_file_2']['name'];
                $filename_2 = time() . $filename_2;
                $ext = pathinfo($filename_2, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload_2 = $request->file('upload_file_2');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/cards/". $filename_2;
                move_uploaded_file($_FILES['upload_file_2']['tmp_name'], $destination);
            }

            $upload_3 = $request->file('upload_file_3');
            if($upload_3) {
                $filename_3 = $_FILES['upload_file_3']['name'];
                $filename_3 = time() . $filename_3;
                $ext = pathinfo($filename_3, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif", "pdf", "rar", "zip"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .pdf, .rar, .zip, .jpeg & .png');
                }
                // get the file
                $upload_3 = $request->file('upload_file_3');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/cards/". $filename_3;
                move_uploaded_file($_FILES['upload_file_3']['tmp_name'], $destination);
            }

            $chk_product = Product::where('sku', $request->sku)->get();
            if(count($chk_product)) {
                return redirect()->back()
                    ->with('flash_msg', 'This product id already exists');
            }

            $card = new Product;
            $card->cat_id = $request->cat_id;
            $card->sub_cat_id = $request->sub_cat_id;
            $card->name = $request->name;
            $card->description = $request->description;
            $card->current_price = $request->current_price;
            $card->previous_price = $request->previous_price;
            $card->custom_price = $request->custom_price;
            $card->download_price = $request->download_price;
            $card->card_size = $request->card_size;
            $card->card_type = $request->card_type;
            $card->availability = $request->availability;
            $card->sku = $request->sku;
            $card->size = $request->size;
            $card->quantity = $request->quantity;
            $card->product_tags = $request->product_tags;
            $card->created_by = $request->created_by;
            $card->sample_messages = $request->sample_messages;
            $card->upload_file = ($upload) ? $filename : "";
            $card->upload_file_2 = ($upload_2) ? $filename_2 : "";
            $card->upload_file_3 = ($upload_3) ? $filename_3 : "";
            $card->save();

            return redirect('manage-cards')->with('flash_msg', 'Card uploaded successfully');
        }

        return view('admin.cards.create_cards', $data);
    }

    public function edit_cards($id, Request $request) {
        $data = [];
        $get_data = Product::where('id','=',$id)->get()->first();
        $data['get_data'] = $get_data;
        $data['category'] = Category::all();
        $data['sub_category'] = SubCategory::all();

        // dd("Hello");
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'cat_id'   => 'required',
                'sub_cat_id'   => 'required',
                'name'   => 'required|min:2|max:255',
                'description'   => 'required',
                'current_price'   => 'required',
                'sku'   => 'required',
                'card_size'   => 'required',
                'card_type'   => 'required',
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/cards/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $upload_2 = $request->file('upload_file_2');
            if($upload_2) {
                $filename_2 = $_FILES['upload_file_2']['name'];
                $filename_2 = time() . $filename_2;
                $ext = pathinfo($filename_2, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload_2 = $request->file('upload_file_2');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/cards/". $filename_2;
                move_uploaded_file($_FILES['upload_file_2']['tmp_name'], $destination);
            }

            $upload_3 = $request->file('upload_file_3');
            if($upload_3) {
                $filename_3 = $_FILES['upload_file_3']['name'];
                $filename_3 = time() . $filename_3;
                $ext = pathinfo($filename_3, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif", "pdf", "rar", "zip"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .pdf, .rar, .zip, .jpeg & .png');
                }
                // get the file
                $upload_3 = $request->file('upload_file_3');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/cards/". $filename_3;
                move_uploaded_file($_FILES['upload_file_3']['tmp_name'], $destination);
            }

            $card = Product::find($id);
            $card->cat_id = $request->cat_id;
            $card->sub_cat_id = $request->sub_cat_id;
            $card->name = $request->name;
            $card->description = $request->description;
            $card->current_price = $request->current_price;
            $card->card_size = $request->card_size;
            $card->card_type = $request->card_type;
            $card->previous_price = $request->previous_price;
            $card->custom_price = $request->custom_price;
            $card->download_price = $request->download_price;
            $card->availability = $request->availability;
            $card->sku = $request->sku;
            $card->size = $request->size;
            $card->quantity = $request->quantity;
            $card->product_tags = $request->product_tags;
            $card->created_by = $request->created_by;
            $card->sample_messages = $request->sample_messages;
            $card->upload_file = ($upload) ? $filename : $get_data->upload_file;
            $card->upload_file_2 = ($upload_2) ? $filename_2 : $get_data->upload_file_2;
            $card->save();

            return redirect('manage-cards')->with('flash_msg', 'Card edited successfully');
        }

        return view('admin.cards.edit_cards', $data);
    }

    public function manage_cards() {
        $data = [];
        $data['get_record'] = DB::table('products')
                        ->join('category', 'products.cat_id', '=', 'category.id')
                        ->join('sub_category', 'sub_category.id', '=', 'products.sub_cat_id')
                        ->select('products.*','category.name as category_name', 'sub_category.name as sub_cat_name')
                        ->get();
        return view('admin.cards.manage_cards', $data);
    }

    public function delete_cards($id) {
        $id = $id;
        $get_link = Product::where('id', $id)->first(['upload_file', 'upload_file_2', 'upload_file_3']);
        // dd($get_link);
        if($get_link->upload_file) {
            $url_1 = './custom_files/cards/'.$get_link->upload_file;
            @unlink($url_1);
        }
        if($get_link->upload_file_2) {
            $url_2 = './custom_files/cards/'.$get_link->upload_file_2;
            @unlink($url_2);
        }
        if($get_link->upload_file_3) {
            $url_3 = './custom_files/cards/'.$get_link->upload_file_3;
            @unlink($url_3);
        }
        Product::where('id', $id)->delete();
        return redirect()->back()->with('flash_msg', 'Card deleted successfully');
    }
    /********* end manage cards *****/

    // --------------------- blog
    public function manage_blog() {
        $data = [];
        $data['get_record'] = Blog::all();

        return view('admin.blog.manage_blog', $data);
    }

    public function create_blog(Request $request) {
        $data = [];
        $data['category'] = BlogCategory::all();
        $action = Input::get('submit');

        if($action == "Submit") {
            $this->validate($request, [
                'title'   => 'required',
                'description' => 'required',
                'image_small'  => 'required',
                'image_big'    => 'required',
                'category'    => 'required',
                // 'published_date' => 'required'
            ]);
            // dd($request->category);
            $upload = $request->file('image_small');
            $upload_2 = $request->file('image_big');
            if($upload) {
                $filename = $_FILES['image_small']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('image_small');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/images/blog/". $filename;
                move_uploaded_file($_FILES['image_small']['tmp_name'], $destination);
            }
            if($upload_2) {
                $filename_2 = $_FILES['image_big']['name'];
                $filename_2 = time() . $filename_2;
                $ext = pathinfo($filename_2, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload_2 = $request->file('image_big');
                $filePath = $upload_2->getRealPath();
                $destination = public_path() ."/images/blog/". $filename_2;
                move_uploaded_file($_FILES['image_big']['tmp_name'], $destination);
            }
            $id = $request->id;
            $slug = strtolower($request->title);

            $blog = new Blog;
            $blog->title = $request->title;
            $blog->tags = $request->tags;
            $blog->description = $request->description;
            $blog->image_big = ($upload_2) ? $filename_2 : "";
            $blog->image_small = ($upload) ? $filename : "";
            $blog->category = $request->category;
            // $blog->published_date = date("Y-m-d", strtotime($request->published_date));
            $blog->slug = str_replace(" ", "-", $slug);
            $blog->created_by = $request->created_by;
            $blog->save();


            return redirect('manage_blog')->with('flash_msg', 'Blog created successfully');
        }

        return view('admin.blog.create_blog', $data);
    }

    public function edit_blog(Request $request, $id) {
        $data = [];
        $data['category'] = BlogCategory::all();
        $data['get_data'] = Blog::where('id', $id)->first();
        // dd($data['val']);
        $action = Input::get('submit');

        if($action == "Submit") {
            $this->validate($request, [
                'title'   => 'required',
                'description' => 'required',
                'category'    => 'required'
            ]);
            // dd($request->category);
            $upload = $request->file('image_small');
            $upload_2 = $request->file('image_big');
            if($upload) {
                $filename = $_FILES['image_small']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->route('create_blog')
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('image_small');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/images/blog/". $filename;
                move_uploaded_file($_FILES['image_small']['tmp_name'], $destination);
            }
            if($upload_2) {
                $filename_2 = $_FILES['image_big']['name'];
                $filename_2 = time() . $filename_2;
                $ext = pathinfo($filename_2, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->route('create_blog')
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload_2 = $request->file('image_big');
                $filePath = $upload_2->getRealPath();
                $destination = public_path() ."/images/blog/". $filename_2;
                move_uploaded_file($_FILES['image_big']['tmp_name'], $destination);
            }
            $id = $request->id;
            $slug = strtolower($request->title);

            $blog = Blog::find($id);
            $blog->title = $request->title;
            $blog->tags = $request->tags;
            $blog->description = $request->description;
            if($upload_2) {
                $blog->image_big = $filename_2;
            }
            if($upload) {
                $blog->image_small = $filename;
            }
            $blog->category = $request->category;
            $blog->slug = str_replace(" ", "-", $slug);
            $blog->created_by = $request->created_by;
            $blog->save();


            return redirect('manage_blog')->with('flash_msg', 'Blog created successfully');
        }

        return view('admin.blog.edit_blog', $data);
    }

    public function delete_blog($id) {
        $id = $id;
        $data = Blog::where('id', $id)->first();

        $url_1 = public_path() . '/images/blog/'.$data->image_big;
        $url_2 = public_path() . '/images/blog/'.$data->image_small;

        @unlink($url_1);
        @unlink($url_2);
        Blog::where('id', $id)->delete();
        return redirect('manage_blog')->with('flash_msg', 'Blog deleted successfully');
    }

    // -- events
    public function manage_events() {
        $data = [];
        $data['get_record'] = Event::all();

        return view('admin.events.manage_events', $data);
    }

    public function create_events(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'event_title'   => 'required',
                'description'   => 'required',
                'event_date'   => 'required',
                'upload_file'   => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/events/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $event = new Event;
            $event->event_title = $request->event_title;
            $event->description = $request->description;
            $event->event_date = $request->event_date;
            $event->url = $request->url;
            $event->upload_file = ($upload) ? $filename : "";
            $event->save();

            return redirect('manage-events')->with('flash_msg', 'Event created successfully');
        }

        return view('admin.events.create_events', $data);
    }

    public function edit_events($id, Request $request) {
        $data = [];
        $get_data = Event::where('id','=',$id)->get()->first();
        $data['get_data'] = $get_data;
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'event_title'   => 'required',
                'description'   => 'required',
                'event_date'   => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/events/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $event = Event::find($id);
            $event->event_title = $request->event_title;
            $event->description = $request->description;
            $event->event_date = $request->event_date;
            $event->url = $request->url;
            $event->upload_file = ($upload) ? $filename : "";
            $event->upload_file = ($upload) ? $filename : $get_data->upload_file;
            $event->save();

            return redirect('manage-events')->with('flash_msg', 'Event edited successfully');
        }

        return view('admin.events.edit_events', $data);
    }

    public function delete_events($id) {
        $id = $id;
        $data = Event::where('id', $id)->first();
        $url_1 = public_path() . '/custom_files/events/'.$data->upload_file;

        unlink($url_1);
        Event::where('id', $id)->delete();
        return redirect('manage-events')->with('flash_msg', 'Event deleted successfully');
    }

    public function manage_orders() {
        $data = [];
        $data['get_record'] = OrderData::all();
        return view('admin.orders.manage_orders', $data);
    }

    public function view_order($id) {
        $data = [];
        $data['get_record'] = DB::select("SELECT o.*, p.upload_file, p.upload_file_2, p.name, p.sku FROM orders AS o INNER JOIN products AS p ON p.id=o.product_id WHERE o.order_id='{$id}'");
        return view('admin.orders.view_order', $data);
    }

    public function admin_change_password(Request $request) {

        $data = [];
        $action = Input::get('submit');

        if($action == "Submit") {
            $this->validate($request, [
                'new_password'   => 'required',
                'confirm_password' => 'required'
            ]);

            if(strlen($request->new_password) < 6) {
                return redirect()->back()->with('flash_msg', 'Password must be 6 or more than 6 character');
            }

            if($request->new_password !== $request->confirm_password) {
                return redirect()->back()->with('flash_msg', 'New password & Confirm Password didn\'t match');
            }

            $change_pass = User::find(Auth::user()->id);
            $change_pass->password = bcrypt($request->new_password);
            $change_pass->save();


            return redirect('admin-change-password')->with('flash_msg', 'Password changed successfully');
        }

        return view('admin/admin_change_password', $data);

    }

    // -- coupons
    public function manage_coupon() {
        $data = [];
        $data['get_record'] = Coupon::all();
        return view('admin.coupon.manage_coupon', $data);
    }

    public function create_coupon(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');
        $data['category'] = Category::all();
        $data['sub_category'] = SubCategory::all();
        $data['users'] = User::where('role', 1)->get();

        if($action == "Submit") {
            $this->validate($request, [
                'coupon_title'   => 'required',
                'coupon_code'   => 'required',
                'expire_date'   => 'required',
                'discount'   => 'required'
            ]);

            $coupon = new Coupon;
            $coupon->cat_id = $request->cat_id;
            $coupon->sub_cat_id = $request->sub_cat_id;
            $coupon->coupon_title = $request->coupon_title;
            $coupon->coupon_code = $request->coupon_code;
            $coupon->expire_date = $request->expire_date;
            $coupon->discount = $request->discount;
            $coupon->number_of_times = $request->number_of_times;
            $coupon->order_type = $request->order_type;
            $coupon->save();

            if($request->send_to=='ALL') {
                foreach($data['users'] as $val) {
                    $send_to = new UserCoupon();
                    $send_to->user_id = $val->id;
                    $send_to->coupon_id = $coupon->id;
                    $send_to->save();
                }
            }
            else if($request->send_to=='No') {

            }
            else {
                $send_to = new UserCoupon();
                $send_to->user_id = $request->send_to;
                $send_to->coupon_id = $coupon->id;
                $send_to->save();
            }

            return redirect('manage-coupon')->with('flash_msg', 'Coupon created successfully');
        }

        return view('admin.coupon.create_coupon', $data);
    }

    public function edit_coupon($id, Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');
        $data['category'] = Category::all();
        $data['sub_category'] = SubCategory::all();
        $data['get_data'] = Coupon::where('id', $id)->first();

        if($action == "Submit") {
            $this->validate($request, [
                'coupon_title'   => 'required',
                'coupon_code'   => 'required',
                'expire_date'   => 'required',
                'discount'   => 'required'
            ]);

            $coupon = Coupon::find($id);
            $coupon->cat_id = $request->cat_id;
            $coupon->sub_cat_id = $request->sub_cat_id;
            $coupon->coupon_title = $request->coupon_title;
            $coupon->coupon_code = $request->coupon_code;
            $coupon->expire_date = $request->expire_date;
            $coupon->discount = $request->discount;
            $coupon->number_of_times = $request->number_of_times;
            $coupon->order_type = $request->order_type;
            $coupon->save();

            return redirect('manage-coupon')->with('flash_msg', 'Coupon edited successfully');
        }

        return view('admin.coupon.edit_coupon', $data);
    }

    public function delete_coupon($id) {
        $id = $id;
        Coupon::where('id', $id)->delete();
        return redirect('manage-coupon')->with('flash_msg', 'Coupon deleted successfully');
    }


    /********* manage wedding cards *****/
    public function create_wedding_cards(Request $request) {
        $data = [];
        $data['category'] = Category::all();
        $data['sub_category'] = SubCategory::all();
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'cat_id'   => 'required',
                'sub_cat_id'   => 'required',
                'name'   => 'required|min:2|max:255',
                'line_1_text' => 'required',
                'upload_file'   => 'required',
                'upload_file_2'   => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/wedding/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $upload_2 = $request->file('upload_file_2');
            if($upload_2) {
                $filename_2 = $_FILES['upload_file_2']['name'];
                $filename_2 = time() . $filename_2;
                $ext = pathinfo($filename_2, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload_2 = $request->file('upload_file_2');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/wedding/". $filename_2;
                move_uploaded_file($_FILES['upload_file_2']['tmp_name'], $destination);
            }

            $upload_3 = $request->file('upload_file_3');
            if($upload_3) {
                $filename_3 = $_FILES['upload_file_3']['name'];
                $filename_3 = time() . $filename_3;
                $ext = pathinfo($filename_3, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload_3 = $request->file('upload_file_3');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/wedding/". $filename_3;
                move_uploaded_file($_FILES['upload_file_3']['tmp_name'], $destination);
            }

            $card = new WeddingCard;
            $card->cat_id = $request->cat_id;
            $card->sub_cat_id = $request->sub_cat_id;
            $card->name = $request->name;
            $card->card_size = $request->card_size;
            $card->line_1_text = $request->line_1_text;
            $card->line_2_text = $request->line_2_text;
            $card->line_3_text = $request->line_3_text;
            $card->line_4_text = $request->line_4_text;
            $card->line_5_text = $request->line_5_text;
            $card->line_6_text = $request->line_6_text;
            $card->line_7_text = $request->line_7_text;
            $card->line_8_text = $request->line_8_text;
            $card->line_9_text = $request->line_9_text;
            $card->line_10_text = $request->line_10_text;
            $card->line_11_text = $request->line_11_text;
            $card->line_12_text = $request->line_12_text;
            $card->line_13_text = $request->line_13_text;
            $card->line_14_text = $request->line_14_text;
            $card->line_15_text = $request->line_15_text;

            $card->line_1_design = $request->line_1_design;
            $card->line_2_design = $request->line_2_design;
            $card->line_3_design = $request->line_3_design;
            $card->line_4_design = $request->line_4_design;
            $card->line_5_design = $request->line_5_design;
            $card->line_6_design = $request->line_6_design;
            $card->line_7_design = $request->line_7_design;
            $card->line_8_design = $request->line_8_design;
            $card->line_9_design = $request->line_9_design;
            $card->line_10_design = $request->line_10_design;
            $card->line_11_design = $request->line_11_design;
            $card->line_12_design = $request->line_12_design;
            $card->line_13_design = $request->line_13_design;
            $card->line_14_design = $request->line_14_design;
            $card->line_15_design = $request->line_15_design;

            $card->price_1_50 = $request->price_1_50;
            $card->price_51_100 = $request->price_51_100;
            $card->price_101_200 = $request->price_101_200;
            $card->price_201_above = $request->price_201_above;
            $card->price_data = $request->price_data;
            $card->created_by = $request->created_by;

            $card->upload_your_own = $request->upload_your_own;

            $card->upload_file = ($upload) ? $filename : "";
            $card->upload_file_2 = ($upload_2) ? $filename_2 : "";
            $card->upload_file_3 = ($upload_3) ? $filename_3 : "";
            $card->save();

            return redirect('manage-wedding-cards')->with('flash_msg', 'Card uploaded successfully');
        }

        return view('admin.wedding.create_wedding_cards', $data);
    }

    public function edit_wedding_cards($id, Request $request) {
        $data = [];
        $get_data = WeddingCard::where('id','=',$id)->get()->first();
        $data['get_data'] = $get_data;
        $data['category'] = Category::all();
        $data['sub_category'] = SubCategory::all();

        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'cat_id'   => 'required',
                'sub_cat_id'   => 'required',
                'name'   => 'required|min:2|max:255',
                'line_1_text' => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $filename = time() . $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/wedding/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $upload_2 = $request->file('upload_file_2');
            if($upload_2) {
                $filename_2 = $_FILES['upload_file_2']['name'];
                $filename_2 = time() . $filename_2;

                $ext = pathinfo($filename_2, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload_2 = $request->file('upload_file_2');
                $filePath = $upload_2->getRealPath();
                $destination = public_path() ."/custom_files/wedding/". $filename_2;
                move_uploaded_file($_FILES['upload_file_2']['tmp_name'], $destination);
            }

            $upload_3 = $request->file('upload_file_3');
            if($upload_3) {
                $filename_3 = $_FILES['upload_file_3']['name'];
                $filename_3 = time() . $filename_3;

                $ext = pathinfo($filename_3, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload_3 = $request->file('upload_file_3');
                $filePath = $upload_3->getRealPath();
                $destination = public_path() ."/custom_files/wedding/". $filename_3;
                move_uploaded_file($_FILES['upload_file_3']['tmp_name'], $destination);
            }


            $card = WeddingCard::find($id);
            $card->cat_id = $request->cat_id;
            $card->sub_cat_id = $request->sub_cat_id;
            $card->name = $request->name;
            $card->card_size = $request->card_size;

            $card->line_1_text = $request->line_1_text;
            $card->line_2_text = $request->line_2_text;
            $card->line_3_text = $request->line_3_text;
            $card->line_4_text = $request->line_4_text;
            $card->line_5_text = $request->line_5_text;
            $card->line_6_text = $request->line_6_text;
            $card->line_7_text = $request->line_7_text;
            $card->line_8_text = $request->line_8_text;
            $card->line_9_text = $request->line_9_text;
            $card->line_10_text = $request->line_10_text;
            $card->line_11_text = $request->line_11_text;
            $card->line_12_text = $request->line_12_text;
            $card->line_13_text = $request->line_13_text;
            $card->line_14_text = $request->line_14_text;
            $card->line_15_text = $request->line_15_text;

            $card->line_1_design = $request->line_1_design;
            $card->line_2_design = $request->line_2_design;
            $card->line_3_design = $request->line_3_design;
            $card->line_4_design = $request->line_4_design;
            $card->line_5_design = $request->line_5_design;
            $card->line_6_design = $request->line_6_design;
            $card->line_7_design = $request->line_7_design;
            $card->line_8_design = $request->line_8_design;
            $card->line_9_design = $request->line_9_design;
            $card->line_10_design = $request->line_10_design;
            $card->line_11_design = $request->line_11_design;
            $card->line_12_design = $request->line_12_design;
            $card->line_13_design = $request->line_13_design;
            $card->line_14_design = $request->line_14_design;
            $card->line_15_design = $request->line_15_design;

            $card->price_1_50 = $request->price_1_50;
            $card->price_51_100 = $request->price_51_100;
            $card->price_101_200 = $request->price_101_200;
            $card->price_201_above = $request->price_201_above;
            $card->price_data = $request->price_data;
            $card->created_by = $request->created_by;
            
            $card->upload_your_own = $request->upload_your_own;

            if($upload) {
                $card->upload_file = $filename;
            }

            if($upload_2) {
                $card->upload_file_2 = $filename_2;
            }

            if($upload_3) {
                $card->upload_file_3 = $filename_3;
            }
            $card->save();

            // return redirect('manage-wedding-cards')->with('flash_msg', 'Card edited successfully');
            return redirect()->back()->with('flash_msg', 'Card edited successfully');
        }

        return view('admin.wedding.edit_wedding_cards', $data);
    }

    public function manage_wedding_cards() {
        $data = [];
        $data['get_record'] = DB::table('wedding_cards')
                        ->join('category', 'wedding_cards.cat_id', '=', 'category.id')
                        ->join('sub_category', 'sub_category.id', '=', 'wedding_cards.sub_cat_id')
                        ->select('wedding_cards.*','category.name as category_name', 'sub_category.name as sub_cat_name')
                        ->get();
        return view('admin.wedding.manage_wedding_cards', $data);
    }

    public function delete_wedding_cards($id) {
        $id = $id;
        $get_link = Product::where('id', $id)->first(['upload_file', 'upload_file_2']);
        // dd($get_link);
        if($get_link->upload_file) {
            $url_1 = './custom_files/wedding/'.$get_link->upload_file;
            @unlink($url_1);
        }
        if($get_link->upload_file_2) {
            $url_2 = './custom_files/wedding/'.$get_link->upload_file_2;
            @unlink($url_2);
        }

        WeddingCard::where('id', $id)->delete();
        return redirect()->back()->with('flash_msg', 'Card deleted successfully');
    }
    /********* end manage wedding cards *****/

    // -- font-panel
    public function manage_fonts() {
        $data = [];
        $data['get_record'] = CustomFont::all();

        return view('admin.fonts.manage_fonts', $data);
    }

    public function create_font(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'font_name'   => 'required',
                'font_format'   => 'required',
                'upload_file'   => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["ttf", "woff", "eot", "otf", "svg"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .ttf, .otf, .eot, .woff & .svg');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/fonts/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $font = new CustomFont;
            $font->font_name = $request->font_name;
            $font->font_format = $request->font_format;
            $font->upload_file = ($upload) ? $filename : "";
            $font->save();

            return redirect('manage-fonts')->with('flash_msg', 'Font uploaded successfully');
        }

        return view('admin.fonts.create_font', $data);
    }

    public function edit_font($id, Request $request) {
        $data = [];
        $get_data = CustomFont::where('id','=',$id)->get()->first();
        $data['get_data'] = $get_data;
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'font_name'   => 'required',
                'font_format'   => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["ttf", "woff", "eot", "otf", "svg"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .ttf, .otf, .eot, .woff & .svg');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/fonts/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $font = CustomFont::find($id);
            $font->font_name = $request->font_name;
            $font->font_format = $request->font_format;
            $font->upload_file = ($upload) ? $filename : $get_data->upload_file;
            $font->save();

            return redirect('manage-fonts')->with('flash_msg', 'Font edited successfully');
        }

        return view('admin.fonts.edit_font', $data);
    }

    public function delete_font($id) {
        $id = $id;
        $data = CustomFont::where('id', $id)->first();
        $url_1 = public_path() . '/fonts/'.$data->upload_file;

        unlink($url_1);
        CustomFont::where('id', $id)->delete();
        return redirect('manage-fonts')->with('flash_msg', 'Font deleted successfully');
    }

    // -- shipping settings
    public function manage_shipping() {
        $data = [];
        $data['get_record'] = Shipping::all();
        return view('admin.shipping.manage_shipping', $data);
    }

    public function create_shipping(Request $request) {
        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'country'   => 'required',
                'city'   => 'required',
                'currency'   => 'required'
            ]);

            $shipping = new Shipping;
            $shipping->country = $request->country;
            $shipping->city = $request->city;
            $shipping->currency = $request->currency;
            $shipping->postal_service_card = $request->postal_service_card;
            $shipping->postal_service_gift = $request->postal_service_gift;
            $shipping->courier_service_card = $request->courier_service_card;
            $shipping->courier_service_gift = $request->courier_service_gift;
            $shipping->home_delivery_card = $request->home_delivery_card;
            $shipping->home_delivery_gift = $request->home_delivery_gift;
            $shipping->save();

            return redirect('manage-shipping')->with('flash_msg', 'Shipping data uploaded successfully');
        }

        return view('admin.shipping.create_shipping', $data);
    }

    public function edit_shipping($id, Request $request) {
        $data = [];
        $get_data = Shipping::where('id','=',$id)->get()->first();
        $data['get_data'] = $get_data;
        $action = Input::get('submit', 'none');

        if($action == "Submit") {
            $this->validate($request, [
                'country'   => 'required',
                'city'   => 'required',
                'currency'   => 'required'
            ]);

            $shipping = Shipping::find($id);
            $shipping->city = $request->city;
            $shipping->currency = $request->currency;
            $shipping->postal_service_card = $request->postal_service_card;
            $shipping->postal_service_gift = $request->postal_service_gift;
            $shipping->courier_service_card = $request->courier_service_card;
            $shipping->courier_service_gift = $request->courier_service_gift;
            $shipping->home_delivery_card = $request->home_delivery_card;
            $shipping->home_delivery_gift = $request->home_delivery_gift;
            $shipping->save();

            return redirect('manage-shipping')->with('flash_msg', 'Data edited successfully');
        }

        return view('admin.shipping.edit_shipping', $data);
    }

    public function delete_shipping($id) {
        $id = $id;
        $data = Shipping::where('id', $id)->delete();
        return redirect('manage-shipping')->with('flash_msg', 'Shipping data deleted successfully');
    }

}