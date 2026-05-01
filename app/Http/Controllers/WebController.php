<?php

namespace App\Http\Controllers;

use DB;
use Auth;
use Response;
use App\Blog;
use App\Cart;
use App\User;
use App\Category;
use App\BlogCategory;
use App\CustomFont;
use App\CustomOrder;
use App\Subscriber;
use App\Wishlist;
use App\Product;
use App\WeddingCard;
use App\OrderData;
use App\CustomUpload;
use App\Order;
use App\Banner;
use App\Brand;
use App\Event;
use App\Setting;
use App\SubCategory;
use App\ContactMessage;
use App\PaymentData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Session;

class WebController extends Controller
{
    public function __construct() {

    }

    public function home() {
        $data = [];
        $data['category'] = Category::all();
        $data['blogs'] = Blog::all();
        $data['best_seller'] = Product::orderBy('id', 'asc')->limit(5)->get();
        $data['new_product'] = Product::orderBy('id', 'desc')->limit(5)->get();
        $data['brands'] = Brand::all();
        $data['banners'] = Banner::all();
        $data['events'] = Event::orderBy('event_date', 'DESC')->limit(2)->get();
        // dd($data['events']);
    	return view('web.home', $data);
    }

    public function search_cards(Request $r) {
        // dd($_POST);
        $search_title = $r->search_title;

        if(empty($search_title)) {
            return redirect()->back();
        }

        $search_data = Product::latest()
            ->where('name', 'like', '%' . $search_title . '%')
            ->orWhere('product_tags', 'like', '%' . $search_title . '%')
            ->orWhere('sku', 'like', '%' . $search_title . '%')
            ->get();
        $data['get_data'] = $search_data;
        $data['category'] = Category::all();
        $data['best_seller'] = Product::orderBy('id', 'asc')->limit(3)->get();
        return view('web.search_cards', $data);
    }

    public function browse_category_wise($cat) {
        $data = [];
        $cat_id = explode("-", $cat);
        $cat_id = implode(" ", $cat_id);
        $data['name_cat'] = $cat_id; 
        $cat_id = DB::select("SELECT id FROM category WHERE name='{$cat_id}'");
        if(!count($cat_id)) {
            return redirect('/');
        }
        $cat_id = $cat_id[0]->id;
        if($data['name_cat'] == 'invitation') {
            $data['get_data'] = WeddingCard::where('cat_id', $cat_id)->get();
        }
        else {
            $data['get_data'] = Product::where('cat_id', $cat_id)->get();
        }

        $data['category_name'] = Category::where('id', $cat_id)->first(['name'])->name;
        $data['sub_category'] = SubCategory::where('category_id', $cat_id)->orderBy('name')->get();
        $data['cat_slug'] = $cat;
        $data['best_seller'] = Product::orderBy('id', 'asc')->limit(3)->get();

        if($data['name_cat'] == 'invitation') {
            return view('web.browse_cat_wedding_card', $data);
        }
        else {
            return view('web.browse_category_wise', $data);
        }
    }

    public function browse_subcategory_wise($cat_id, $subcat_id) {
        $data = [];
        $cat_slug = $cat_id;
        $cat_id = explode("-", $cat_id);
        $cat_id = implode(" ", $cat_id);
        $data['category_name'] = $cat_id;

        $cat_id = DB::select("SELECT id FROM category WHERE name='{$cat_id}'");
        if(!count($cat_id)) {
            return redirect('/');
        }
        $cat_id = $cat_id[0]->id;

        $subcat_id = explode("-", $subcat_id);
        $subcat_id = implode(" ", $subcat_id);

        $subcat_id = DB::select("SELECT id FROM sub_category WHERE name='{$subcat_id}' AND category_id='{$cat_id}'");
        if(!count($subcat_id)) {
            return redirect('/');
        }
        $subcat_id = $subcat_id[0]->id;
        if($data['category_name'] == 'invitation') {
            $data['get_data'] = WeddingCard::where('sub_cat_id', $subcat_id)->where('cat_id', $cat_id)->get();
        }
        else {
            $data['get_data'] = Product::where('sub_cat_id', $subcat_id)->where('cat_id', $cat_id)->get();
        }

        $data['sub_category_name'] = SubCategory::where('id', $subcat_id)->first(['name'])->name;
        $data['sub_category'] = SubCategory::where('category_id', $cat_id)->orderBy('name')->get();
        $data['cat_slug'] = $cat_slug;
        $data['best_seller'] = Product::orderBy('id', 'asc')->limit(3)->get();

        if($data['category_name'] == 'invitation') {
            return view('web.browse_sub_wedding_card', $data);
        }
        else {
            return view('web.browse_subcategory_wise', $data);
        }
    }

    public function browse_cards() {
        $data = [];
        $data['get_data'] = Product::all();
        $data['category'] = Category::all();
        $data['best_seller'] = Product::orderBy('id', 'asc')->limit(3)->get();
        return view('web.browse_cards', $data);
    }

    public function browse_tag_wise($tag_nmae) {
        $data = [];
        $data['tag_nmae'] = $tag_nmae;
        $data['best_seller'] = Product::all();
        $data['category'] = Category::all();
        $data['get_data'] = Product::where('product_tags', 'like', '%' . $tag_nmae . '%')->orderBy('id', 'asc')->limit(3)->get();
        return view('web.browse_tag_wise', $data);
    }

    public function card_details($id) {
        $data = [];
        $data['get_data'] = Product::where('id', $id)->first();
        $product_sub = $data['get_data']->sub_cat_id;
        $data['related_product'] = Product::where('sub_cat_id', '=', $product_sub)->get();
        return view('web.card_details', $data);
    }

    public function contact(Request $request) {
    	// dd(Input::all());
    	$data = [];
    	$action = Input::get('submit');
        $data['settings'] = Setting::first();
    	if($action == 'Submit') {
    		$name = $request->name;
    		$email = $request->email;
    		$website = $request->website;
    		$messages = $request->message;

    		$msg = new ContactMessage;
    		$msg->name = $name;
    		$msg->email = $email;
    		$msg->website = $website;
    		$msg->messages = $messages;
    		$msg->save();

    		return redirect('contact')->with('flash_msg', 'Your message submitted to admin successfully.');
    	}
    	return view('web.contact', $data);
    }

    public function privacy_policy() {
    	$data = [];
    	return view('web.privacy_policy');
    }

    public function return_policy() {
        $data = [];
        return view('web.return_policy');
    }

    public function faq() {
        $data = [];
        return view('web.faq');
    }

    public function terms_condition() {
    	$data = [];
    	return view('web.terms_condition');
    }

    public function about() {
    	$data = [];
    	return view('web.about');
    }

    public function blogs() {
        $data = [];
        $data['get_data'] = Blog::all();
        $data['category'] = BlogCategory::all();
        return view('web.blogs', $data);
    }

    public function single_blog($id) {
        $data = [];
        $data['get_data'] = Blog::where('id', $id)->first();
        $data['category'] = BlogCategory::all();
        return view('web.single_blog', $data);
    }

    public function user_register(Request $request) {
        $data = [];
        $action = Input::get('name');

        if($action) {
            $this->validate($request, [
                'name'   => 'required',
                'email'   => 'required',
                'password'   => 'required',
                're_password'   => 'required'
            ]);

            // chk existing user
            $chk_2 = User::where("email", $request->email)->get();
            // dd($chk_2);
            if(count($chk_2)) {
                return redirect('user-register')->withErrors(['This email already exists. You can not use this again']);
            }

            $ip = $_SERVER['REMOTE_ADDR'];
            $json_data = file_get_contents("http://apinotes.com/ipaddress/ip.php?ip=$ip");
            $ip_data = json_decode($json_data, TRUE);

            if ($ip_data['status'] == 'success') {
                $country = $ip_data['country_name'];
                $city = $ip_data['region_name'];
                $ip_address = $ip_data['ip'];
            }

            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->ip_address = $ip_address;
            $user->city = $city;
            $user->country = $country;
            $user->verified = 1;
            $user->role = 1;
            $user->password = bcrypt($request->password);
            $user->save();

            return redirect('user-login')->with('flash_msg', 'User account has been created successfully');
        }

        return view('web.user_register', $data);
    }

    public function write_messages(Request $request, $id) {
        // dd($request->session()->get('cart'));
        $data = [];
        $action = Input::get('submit', 'none');
        $data['get_data'] = Product::where('id', $id)->first();
        $data['related_product'] = Product::where('id', '!=', $id)->get();

        if($action == "Submit") {
            $this->validate($request, [
                'name'   => 'required|min:2|max:20',
                'service_name'   => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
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

        return ($data['get_data']->card_size=='Horizontal') ? view('web.write_messages_new_7', $data) : view('web.write_messages_new_5', $data);

    }

    public function write_custom_messages(Request $request, $id) {
        // dd($request->session()->get('cart'));
        $data = [];
        $action = Input::get('submit', 'none');
        $data['get_data'] = CustomUpload::where('id', $id)->first();
        $data['related_product'] = Product::all();

        return ($data['get_data']->card_size=='landscape') ? view('web.write_messages_landscape', $data) : view('web.write_messages_portrait', $data);

    }

    public function add_to_cart(Request $request) {
        $product_type = 'Greeting Card';
        $note_1 = $request->note;
        $note_2 = $request->note2;
        $recipient_name = $request->recipient_name;
        $street_address = $request->street_address;
        $apt = $request->apt;
        $city = $request->city;
        $state = $request->state;
        $zip = $request->zip;
        $country = $request->country;
        $font_family = $request->font_family;
        $product_id = $request->product_id;

        $client_data = [
            'product_type' => $product_type,
            'note_1' => $note_1,
            'note_2' => $note_2,
            'recipient_name' => $recipient_name,
            'street_address' => $street_address,
            'apt' => $apt,
            'city' => $city,
            'state' => $state,
            'zip' => $zip,
            'country' => $country,
            'font_family' => $font_family,
            'product_id' => $product_id
        ];

        $product = Product::find($product_id);
        $old_cart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($old_cart);
        $cart->add($product, $client_data, $product->id);
        $request->session()->put('cart', $cart);

        return;
    }

    public function add_to_cart_upload_own(Request $request) {

        $product_type = 'Upload Own';
        $note_1 = $request->note;
        $note_2 = $request->note2;
        $recipient_name = $request->recipient_name;
        $street_address = $request->street_address;
        $apt = $request->apt;
        $city = $request->city;
        $state = $request->state;
        $zip = $request->zip;
        $country = $request->country;
        $font_family = $request->font_family;
        $product_id = $request->product_id;

        $client_data = [
            'product_type' => $product_type,
            'note_1' => $note_1,
            'note_2' => $note_2,
            'recipient_name' => $recipient_name,
            'street_address' => $street_address,
            'apt' => $apt,
            'city' => $city,
            'state' => $state,
            'zip' => $zip,
            'country' => $country,
            'font_family' => $font_family,
            'product_id' => $product_id
        ];

        $product = CustomUpload::find($product_id);
        $old_cart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($old_cart);
        $cart->add($product, $client_data, $product->id);
        $request->session()->put('cart', $cart);

        return;

    }

    public function clear_cart(Request $request) {
        $request->session()->forget('cart');
        return redirect()->back();
    }

    public function add_to_cart_instant_download(Request $request) {
        $product_type = 'Instant Download';
        $product_id = $request->product_id;

        $client_data = [
            'product_type' => $product_type,
            'product_id' => $product_id
        ];

        $product = Product::find($product_id);
        $old_cart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($old_cart);
        $cart->add($product, $client_data, $product->id);
        $request->session()->put('cart', $cart);

        return redirect('view-cart');
    }

    public function add_to_cart_custom_order(Request $request) {

        $product_type = 'Custom Order';
        $product_id = $request->product_id;
        $texts_on_cover = $request->texts_on_cover;
        $inside_message = $request->inside_message;
        $email = $request->email;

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
            $destination = public_path() ."/custom_files/custom_order/". $filename;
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
            $destination = public_path() ."/custom_files/custom_order/". $filename_2;
            move_uploaded_file($_FILES['upload_file_2']['tmp_name'], $destination);
        }

        $custom_order = new CustomOrder;
        $custom_order->product_id = $request->product_id;
        $custom_order->texts_on_cover = $request->texts_on_cover;
        $custom_order->inside_message = $request->inside_message;
        $custom_order->email = $request->email;
        $custom_order->upload_file = ($upload) ? $filename : "";
        $custom_order->upload_file_2 = ($upload_2) ? $filename_2 : "";
        $custom_order->save();

        $client_data = [
            'product_type' => $product_type,
            'product_id' => $product_id,
            'texts_on_cover' => $texts_on_cover,
            'inside_message' => $inside_message,
            'email' => $email,
            'custom_order_id' => $custom_order->id,
        ];

        $product = Product::find($product_id);
        $old_cart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($old_cart);
        $cart->add($product, $client_data, $product->id);
        $request->session()->put('cart', $cart);

        return redirect('view-cart');

    }

    public function add_to_cart_wedding(Request $request) {

        $product_type = 'Invitation Card';
        $product_id = $request->product_id;
        $field_1 = $request->field_1;
        $field_2 = $request->field_2;
        $field_3 = $request->field_3;
        $field_4 = $request->field_4;
        $field_5 = $request->field_5;
        $field_6 = $request->field_6;
        $field_7 = $request->field_7;
        $field_8 = $request->field_8;
        $field_9 = $request->field_9;
        $field_10 = $request->field_10;
        $field_11 = $request->field_11;
        $field_12 = $request->field_12;
        $field_13 = $request->field_13;
        $field_14 = $request->field_14;
        $field_15 = $request->field_15;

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
            $destination = public_path() ."/custom_files/invitation_client_folder/". $filename;
            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
        }

        $client_data = [
            'product_type' => $product_type,
            'product_id' => $product_id,
            'field_1' => $field_1,
            'field_2' => $field_2,
            'field_3' => $field_3,
            'field_4' => $field_4,
            'field_5' => $field_5,
            'field_6' => $field_6,
            'field_7' => $field_7,
            'field_8' => $field_8,
            'field_9' => $field_9,
            'field_10' => $field_10,
            'field_11' => $field_11,
            'field_12' => $field_12,
            'field_13' => $field_13,
            'field_14' => $field_14,
            'field_15' => $field_15,
            'upload_file_invitation' => ($upload) ? $filename : ""
        ];

        $product = WeddingCard::find($product_id);
        $old_cart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($old_cart);
        $cart->add($product, $client_data, $product->id);
        $request->session()->put('cart', $cart);

        return redirect('view-cart');

    }

    public function check_out(Request $request) {
        $order_session = base64_encode(openssl_random_pseudo_bytes(6));
        $user_id = Auth::user() ? Auth::user()->id : null;
        $user_type = Auth::user() ? "registered" : 'guest';
        $data = [];
        if(!Session::has('cart')) {
            return redirect()->back();
        }
        $data['get_data'] = Session::get('cart');
        // dd($data['get_data']);

        if(Input::get('payment_type')) {
            $payment_type = $request->payment_type;

            if($payment_type == 'sslcommerz') {
                $cart_data = $request->session()->get('cart');
                // $cart_data = $cart_data->items;
                // $cart_data = array_values($cart_data);


                /*
                    payment verify
                    -
                    -
                    -
                    -
                    -
                    -
                    -
                */

                // dd($cart_data);
                $post_data = array();
                $post_data['store_id'] = "finanlive";
                $post_data['store_passwd'] = "5ADED6CC093E999123";
                $post_data['total_amount'] = "11";
                $post_data['currency'] = "BDT";
                $post_data['tran_id'] = "SSLCZ_TEST_".uniqid();
                $post_data['success_url'] = "http://localhost/amarcard/public/payment-success";
                $post_data['fail_url'] = "http://localhost/amarcard/public/payment-fail";
                $post_data['cancel_url'] = "http://localhost/amarcard/public/payment-cancel";
                $post_data['_token'] = csrf_field();
                # $post_data['multi_card_name'] = "mastercard,visacard,amexcard";  # DISABLE TO DISPLAY ALL AVAILABLE

                # CUSTOMER INFORMATION
                $post_data['cus_name'] = "Test Customer";
                $post_data['cus_email'] = "test@test.com";
                $post_data['cus_add1'] = "Dhaka";
                $post_data['cus_add2'] = "Dhaka";
                $post_data['cus_city'] = "Dhaka";
                $post_data['cus_state'] = "Dhaka";
                $post_data['cus_postcode'] = "1000";
                $post_data['cus_country'] = "Bangladesh";
                $post_data['cus_phone'] = "01711111111";
                $post_data['cus_fax'] = "01711111111";

                # SHIPMENT INFORMATION
                $post_data['ship_name'] = "Store Test";
                $post_data['ship_add1 '] = "Dhaka";
                $post_data['ship_add2'] = "Dhaka";
                $post_data['ship_city'] = "Dhaka";
                $post_data['ship_state'] = "Dhaka";
                $post_data['ship_postcode'] = "1000";
                $post_data['ship_country'] = "Bangladesh";

                # OPTIONAL PARAMETERS
                $post_data['value_a'] = "ref001";
                $post_data['value_b '] = "ref002";
                $post_data['value_c'] = "ref003";
                $post_data['value_d'] = "ref004";

                # CART PARAMETERS
                $post_data['cart'] = json_encode(array(
                    array("product"=>"DHK TO BRS AC A1","amount"=>"200.00"),
                    array("product"=>"DHK TO BRS AC A2","amount"=>"200.00"),
                    array("product"=>"DHK TO BRS AC A3","amount"=>"200.00"),
                    array("product"=>"DHK TO BRS AC A4","amount"=>"200.00")    
                ));
                $post_data['product_amount'] = "100";
                $post_data['vat'] = "5";
                $post_data['discount_amount'] = "5";
                $post_data['convenience_fee'] = "3";

                # REQUEST SEND TO SSLCOMMERZ
                // $direct_api_url = "https://sandbox.sslcommerz.com/gwprocess/v3/api.php";
                $direct_api_url = "https://securepay.sslcommerz.com/gwprocess/v3/api.php";

                $handle = curl_init();
                curl_setopt($handle, CURLOPT_URL, $direct_api_url );
                curl_setopt($handle, CURLOPT_TIMEOUT, 30);
                curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 30);
                curl_setopt($handle, CURLOPT_POST, 1 );
                curl_setopt($handle, CURLOPT_POSTFIELDS, $post_data);
                curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, FALSE); # KEEP IT FALSE IF YOU RUN FROM LOCAL PC


                $content = curl_exec($handle );
                // dd($content);

                $code = curl_getinfo($handle, CURLINFO_HTTP_CODE);

                if($code == 200 && !( curl_errno($handle))) {
                    curl_close( $handle);
                    $sslcommerzResponse = $content;
                } else {
                    curl_close( $handle);
                    echo "FAILED TO CONNECT WITH SSLCOMMERZ API";
                    exit;
                }

                # PARSE THE JSON RESPONSE
                $sslcz = json_decode($sslcommerzResponse, true );
                // dd($sslcz);

                if(isset($sslcz['GatewayPageURL']) && $sslcz['GatewayPageURL']!="" ) {
                        # THERE ARE MANY WAYS TO REDIRECT - Javascript, Meta Tag or Php Header Redirect or Other
                        # echo "<script>window.location.href = '". $sslcz['GatewayPageURL'] ."';</script>";
                    echo "<meta http-equiv='refresh' content='0;url=".$sslcz['GatewayPageURL']."'>";
                    # header("Location: ". $sslcz['GatewayPageURL']);
                    exit;
                } else {
                    echo "JSON Data parsing error!";
                }



                /*
                    end payment verify
                    -
                    -
                    -
                    -
                    -
                    -
                    -
                */

                // -- insert order
                /*$order_data = new OrderData;
                $order_data->order_session = $order_session;
                $order_data->user_id = $user_id;
                $order_data->user_type = $user_type;
                $order_data->payment_type = 'CASH ON DELIVERY';
                $order_data->order_status = 'PENDING';
                $order_data->payment_status = 'PENDING';
                $order_data->delivery_status = 'PENDING';
                $order_data->save();
                $order_id = $order_data->id;

                foreach($cart_data as $cart) {

                    $order = new Order;
                    $order->order_id = $order_id;
                    $order->product_id = $cart['item']->id;
                    $order->user_id = $user_id;
                    $order->user_type = $user_type;
                    $order->price = $cart['item']->current_price;
                    $order->total_price = $cart['item']->current_price*$cart['qty'];
                    $order->quantity = $cart['qty'];
                    $order->note_1 = $cart['client_data']['note_1'];
                    $order->note_2 = $cart['client_data']['note_2'];
                    $order->font_family = $cart['client_data']['font_family'];
                    $order->recipient_name = $cart['client_data']['recipient_name'];
                    $order->street_address = $cart['client_data']['street_address'];
                    $order->apt = $cart['client_data']['apt'];
                    $order->city = $cart['client_data']['city'];
                    $order->state = $cart['client_data']['state'];
                    $order->zip = $cart['client_data']['zip'];
                    $order->country = $cart['client_data']['country'];
                    $order->delivery_status = 'PENDING';
                    $order->save();

                }

                // -- delete session
                $request->session()->forget('cart');
                $request->session()->put('order_session_id', $order_id);
                return redirect('order-overview')->with('flash_msg', 'Order submitted successfully');*/

            }
            else if($payment_type == 'paypal') {
                $cart_data = $request->session()->get('cart');
                $cart_data = $cart_data->items;
                $cart_data = array_values($cart_data);

                /*
                    payment verify
                    -
                    -
                    -
                    -
                    -
                    -
                    -
                */

                // -- insert order
                $order_data = new OrderData;
                $order_data->order_session = $order_session;
                $order_data->user_id = $user_id;
                $order_data->user_type = $user_type;
                $order_data->payment_type = 'PAYPAL';
                $order_data->order_status = 'PENDING';
                $order_data->payment_status = 'PENDING';
                $order_data->delivery_status = 'PENDING';
                $order_data->save();
                $order_id = $order_data->id;

                foreach($cart_data as $cart) {

                    $order = new Order;
                    $order->order_id = $order_id;
                    $order->product_id = $cart['item']->id;
                    $order->user_id = $user_id;
                    $order->user_type = $user_type;
                    $order->price = $cart['item']->current_price;
                    $order->total_price = $cart['item']->current_price*$cart['qty'];
                    $order->quantity = $cart['qty'];
                    $order->note_1 = $cart['client_data']['note_1'];
                    $order->note_2 = $cart['client_data']['note_2'];
                    $order->font_family = $cart['client_data']['font_family'];
                    $order->recipient_name = $cart['client_data']['recipient_name'];
                    $order->street_address = $cart['client_data']['street_address'];
                    $order->apt = $cart['client_data']['apt'];
                    $order->city = $cart['client_data']['city'];
                    $order->state = $cart['client_data']['state'];
                    $order->zip = $cart['client_data']['zip'];
                    $order->country = $cart['client_data']['country'];
                    $order->delivery_status = 'PENDING';
                    $order->save();

                }

                // -- delete session
                $request->session()->forget('cart');
                $request->session()->put('order_session_id', $order_id);
                return redirect('order-overview')->with('flash_msg', 'Order submitted successfully');

            }

            // dd($request->session()->get('cart'));
        }
        return view('web.check_out', $data);
    }

    public function payment_success(Request $request) {

        $data = [];

        /*$payment_data = new PaymentData;
        $payment_data->payment_type = "Success";
        $payment_data->payment_data = $_REQUEST;
        $payment_data->save();*/

        return view('web.payment_success', $data);
    }

    public function payment_fail(Request $request) {

        $data = [];

        /*$payment_data = new PaymentData;
        $payment_data->payment_type = "Failed";
        $payment_data->payment_data = $request->all();
        $payment_data->save();*/

        return view('web.payment_fail', $data);
    }

    public function payment_cancel(Request $request) {

        $data = [];

        /*$payment_data = new PaymentData;
        $payment_data->payment_type = "Cancelled";
        $payment_data->payment_data = $request->all();
        $payment_data->save();*/

        return view('web.payment_cancel', $data);

    }

    public function order_overview(Request $request) {
        if(!$request->session()->get('order_session_id')) {
            redirect('/');
        }
        $data = [];
        $order_id = $request->session()->get('order_session_id');
        $data['get_data'] = Order::where('order_id', $order_id)->get();
        $data['get_details'] = OrderData::where('id', $order_id)->first();
        return view('web.order_overview', $data);
    }

    public function view_cart(Request $request) {
        $data = [];

        if($request->all()) {
            
            $ids = $request->ids;
            $quantity = $request->quantity_cart;
            $prize_bond = $request->prize_bond;
            $flower_bouquet = $request->flower_bouquet;
            $chocolate_box = $request->chocolate_box;
            $cake = $request->cake;

            $cart_data = Session::get('cart');
            $i=0;
            foreach($quantity as $key=>$val) {
                $cart_data->items[$key]['qty'] = $val;
                // $cart_data->items[$key]['price'] = $request->unit_price[$i]*$val;
                $i++;
            }

            $cart_data->prizeBond = $prize_bond;
            $cart_data->cake = $cake;
            $cart_data->chocolate = $chocolate_box;
            $cart_data->flowerBouquet = $flower_bouquet;

            return redirect('check-out');
        }
        $data['get_data'] = $request->session()->get('cart');
        return view('web.view_cart', $data);
    }

    public function subscribe_as_member(Request $request) {
        $email = $request->email;
        // chk mail
        $subs = Subscriber::where('email', $email)->get();
        if(count($subs)) {
            return redirect()->back()->withErrors(['This email already used.']);
        }

        $ip = $_SERVER['REMOTE_ADDR'];
        // $json_data = file_get_contents("http://apinotes.com/ipaddress/ip.php?ip=$ip");
        $query = @unserialize(file_get_contents('http://ip-api.com/php/'.$ip));
        if($query && $query['status'] == 'success') {
            $country = $query['country'];
            $city = $query['city'];
            $ip_address = $ip;
        }

        $subscribers = new Subscriber();
        $subscribers->email = $email;
        $subscribers->ip_address = $ip_address;
        $subscribers->city = $city;
        $subscribers->country = $country;
        $subscribers->save();
        return redirect()->back()->with('flash_msg', 'Thank You! You are subscribed successfully');
    }

    public function instant_download($id) {
        $data = [];
        $data['get_data'] = Product::where('id', $id)->first();
        $data['related_product'] = Product::where('id', '!=', $id)->get();
        return view('web.instant_download', $data);
    }

    public function custom_order($id) {
        $data = [];
        $data['get_data'] = Product::where('id', $id)->first();
        $data['related_product'] = Product::where('id', '!=', $id)->get();
        return view('web.custom_order', $data);
    }

    public function user_bookmark_data(Request $request) {
        $data = array();
        $user_id = $request->user_id;
        $product_id = $request->product_id;
        $chk_data = Wishlist::where('user_id', $user_id)->where('product_id', $product_id)->get();
        if(count($chk_data)) {
            $data['duplicate'] = "Yes";
            echo json_encode($data);
            return;
        }

        $wishlist = new Wishlist;
        $wishlist->user_id = $user_id;
        $wishlist->product_id = $product_id;
        $wishlist->created_at = date("Y-m-d");
        $wishlist->save();
        $data['duplicate'] = "No";
        echo json_encode($data);
        return;
    }

    public function track_your_order() {
        $data = array();
        return view('web/track_your_order', $data);
    }

    public function req_track_your_order(Request $request) {
        $email = $request->email;
        $order_number = $request->order_number;
        $order = OrderData::where('order_data_id', $order_number)->where('user_email', $email)->first();
        $data['status'] = "NOT FOUND";
        if(count($order)) {
            $data['status'] = $order->order_status;
        }
        return view('web/track_your_order', $data);
    }

    public function upload_your_own() {
        $data = [];
        return view('web/upload_your_own', $data);
    }

    public function custom_upload_your_own(Request $request, $card_type, $card_size) {
        $data = [];
        // dd($card_size);
        if(count($request->all())) {

            $this->validate($request, [
                'project_name'   => 'required',
                'upload_file' => 'required'
            ]);

            $upload = $request->file('upload_file');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->back()
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/custom_uploads/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $upload_data = new CustomUpload;
            $upload_data->project_name = $request->project_name;
            $upload_data->project_session = "123456";
            $upload_data->price = 100;
            $upload_data->card_size = $card_size;
            $upload_data->card_type = $card_type;
            $upload_data->upload_file = ($upload) ? $filename : "";
            $upload_data->save();

            return redirect('write-custom-messages/'.$upload_data->id)->with('flash_msg', 'Image uploaded successfully');

        }
        return ($card_size=='landscape') ? view('web/upload_your_own_landscape', $data) : view('web/upload_your_own_portrait', $data);
    }

    public function wedding_cards($id) {
        $data = [];
        $data['get_data'] = WeddingCard::where('id', $id)->first();
        $data['fonts'] = CustomFont::all();
        if($data['get_data']->card_size == 'Horizontal') {
            return view('web/wedding_cards', $data);
        }
        else if($data['get_data']->card_size == 'Vertical') {
            return view('web/wedding_cards_portrait', $data);
        }
    }

    public function invitation_card_info($id) {
        $data = [];
        $data['get_data'] = WeddingCard::where('id', $id)->first();
        $data['fonts'] = CustomFont::all();
        // $product_sub = $data['get_data']->sub_cat_id;
        // $data['related_product'] = WeddingCard::where('sub_cat_id', '=', $product_sub)->get();
        $data['related_product'] = WeddingCard::all();
        if($data['get_data']->card_size == 'Horizontal') {
            return view('web/wedding_card_info_landscape', $data);
        }
        else if($data['get_data']->card_size == 'Vertical') {
            return view('web/wedding_card_info_portrait', $data);
        }
    }

}
