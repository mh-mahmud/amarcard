<?php

namespace App\Http\Controllers;

use DB;
use Mail;
use Hash;
use Auth;
use App\WatchList;
use Illuminate\Http\Request;
use App\Mail\EmailVerification;
use App\Http\Controllers\Controller;
use App\OrderData;
use App\User;
use App\Order;
use App\Coupon;
use App\UserCoupon;
use App\Referral;
use App\Wishlist;
use App\Contact;
use Response;
use DateTime;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Input;
use SoapClient;
use Session;



class UserController extends Controller {

    public function __construct()
    {
        $this->middleware('user');
        if(Auth::user()) {
            if(Auth::user()->role == 0) {
                redirect('/');
            }
        }
    }

    public function group_login(Request $request) {


        $username = $request->email; //the input field has name='username' in form
        $password = "123456";

        $user = User::where('email', '=', $request->email)->first();
        //Now log in the user if exists
        if ($user != null) {
            Auth::loginUsingId($user->id);
            return redirect()->intended('user_panel');
        }

    }

    public function index(){
        return view('layouts.pages.userform');
    }

    public function userView(){
        return view('layouts.pages.user');
    }

    public function store(Request $request){

        $this->validate($request,[

            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users',
            'mobile' => 'required|max:11|min:11|unique:users',
            'password' => 'required|min:6|max:20|confirmed',

            ]);


        //dd('hello');

        $data1 = new User;

        //$oid = Auth::user()->organisation_id;
        $emailtoken =  str_random(10);
        $data1->role = $request->role;
        $data1->name=$request->name;
        $data1->mobile=$request->mobile;
        $data1->email=$request->email;
        //$data1->rightsbody=$request->rightsbody;
        $data1->designation=$request->designation;
        $data1->address=$request->address;
        $data1->description=$request->description;
        //$data1->organisation_id=$oid;
        $data1->password = bcrypt($request->password);
        $data1->email_token = $emailtoken;
        $data1->save();

        /*************************************
            Beng Send mail verification code
        **************************************/

        DB::beginTransaction();
        try
        {
            $user = $request->all();
            //dd($user['name']);
           // $user = $this->create($request->all());
            // After creating the user send an email with the random token generated in the create method above
            $email = new EmailVerification(new User(['email_token' => $emailtoken, 'name' => $user['name'] ]));
            Mail::to($user['email'])->send($email);
            DB::commit();
            return redirect('/userform')
            ->with('flash_msg', 'Successfully create a user and We sent you an activation code. Please check your email and verify your email for login.');
            
        }
        catch(Exception $e)
        {
            DB::rollback(); 
            return back();
        }

        /*************************************
            End Send mail verification code
        **************************************/


    }

    public function manage_User(){
        $id = Auth::user()->organisation_id;
        $data=DB::table('users')->get();
        return view('layouts.pages.manage_user')->with('data', $data);

    }

    public function editview($id){
        //$oid = Auth::user()->organisation_id;
        $data = User::where('id','=',$id)->get()->first();
        if ($data) {
            return view('layouts.pages.usereditview', compact('data'));
        }else{
            return redirect('/home');
        }
        
    }

    public function updatepassword(Request $request,$id){

        $this->validate($request , [
                'oldpass'=>'required',
                'password'=>'required|min:6|max:20|confirmed',
            ]);
        
        $userdata = array('email'=> Input::get('email'),
                     'password' => Input::get('oldpass'));

        $valid = Auth::validate($userdata);
        if ($valid) {

            //dd('hello'); 
            $password = User::find($id);
            $password->password = bcrypt($request->password);
            $password->save();
            return back()->with('flash_msg','password changed successfully');

        }else{
             return back()->with('flash_msg','please insert correct password');
        }
        

    }
    
    public function updateuser(Request $request,$id){

        $this->validate($request,[
            'name'=>'required',
            'email'=>'email',
            'mobile'=>'required'
            ]);
        
        $user = User::find($id);
        $user->name = $request->name;
        $user->emaiL = $request->email;
        $user->rights_body = $request->rights_body;
        $user->mobile = $request->mobile;
        $user->address = $request->address;
        $user->designation = $request->designation;
        $user->description = $request->description;
        $user->save();
        return redirect('/manage_user')->with('flash_msg', 'user successfully updated');

        
     }

    public function user_panel(Request $request) {
        $data = [];
        
        // session(['order_sess'=>'123456', 'product_key'=>'sq_nginx']);
        $session = $request->session()->all();
        // dd($session);

        return view('user_panel/dashboard', $data);
    }



    public function user_profile(Request $request) {
        $data = [];
        $data['get_data'] = User::where('id', Auth::user()->id)->first();
        $action = Input::get('submit');
        if($action == "Update Profile") {

            $upload = $request->file('upload_file');
            $upload2 = $request->file('upload_file2');
            if($upload) {
                $filename = $_FILES['upload_file']['name'];
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->route('user_profile')
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/user/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }
            if($upload2) {
                $filename2 = $_FILES['upload_file2']['name'];
                $ext = pathinfo($filename2, PATHINFO_EXTENSION);
                $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
                if(!in_array($ext, $accept_files)) {
                    return redirect()->route('user_profile')
                    ->with('flash_msg', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
                }
                // get the file
                $upload = $request->file('upload_file2');
                $filePath = $upload->getRealPath();
                $destination = public_path() ."/custom_files/signature/". $filename2;
                move_uploaded_file($_FILES['upload_file2']['tmp_name'], $destination);
            }

            $user_profile = User::find(Auth::user()->id);
            $user_profile->name = $request->name;
            $user_profile->client_code = $request->client_code;
            $user_profile->mobile = $request->mobile;
            $user_profile->image = ($upload) ? $filename : $data['get_data']->image;
            $user_profile->signature = ($upload2) ? $filename2 : $data['get_data']->signature;
            $user_profile->save();

            return redirect('user_profile')->with('flash_msg', 'Profile updated successfully');
        }
        return view('user_panel/user_profile', $data);
    }

    public function user_account_details(Request $request) {
        $data = [];
        $data['get_data'] = User::where('id', Auth::user()->id)->first();

        $action = Input::get('submit');
        if($action == "Submit") {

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
                $destination = public_path() ."/custom_files/users/". $filename;
                move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
            }

            $user_profile = User::find(Auth::user()->id);
            $user_profile->name = $request->name;
            $user_profile->email = $request->email;
            $user_profile->mobile = $request->mobile;
            $user_profile->date_of_birth = date("Y-m-d", strtotime($request->date_of_birth));
            $user_profile->company = $request->company;
            $user_profile->shipping_address = $request->shipping_address;
            $user_profile->billing_address = $request->billing_address;
            if($upload) {
                $user_profile->upload_file = $_FILES['upload_file']['name'];
            }
            $user_profile->save();

            return redirect()->back()->with('flash_msg', 'Profile updated successfully');
        }

        return view('user_panel/user_account_details', $data);
    }

    public function user_order_list() {
        $data = [];
        $data['get_record'] = OrderData::where('user_id', Auth::user()->id)->get();
        return view('user_panel/user_order_list', $data);
    }

    public function user_change_password(Request $request) {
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


            return redirect('user-change-password')->with('flash_msg', 'Password changed successfully');
        }
        return view('user_panel/user_change_password', $data);
    }


    public function view_my_order($id, $order_id) {
        $data = [];
        $data['order_id'] = $order_id;
        $data['get_data'] = DB::select("SELECT p.name, p.upload_file, o.* FROM orders AS o INNER JOIN products AS p ON o.product_id=p.id WHERE o.order_id='{$id}'");
        return view('user_panel/view_my_order', $data);
    }

    public function user_downloads() {
        $data = [];
        $data['get_data'] = Order::where('cart_type', 'DOWNLOAD')->where('user_id', Auth::user()->id)->get();
        return view('user_panel/user_downloads', $data);
    }

    public function my_wishlist() {
        $data = [];
        $data['get_data'] = DB::table('wishlists')
                        ->join('products', 'products.id', '=', 'wishlists.product_id')
                        ->join('users', 'users.id', '=', 'wishlists.user_id')
                        ->select('wishlists.*', 'users.name as user_name', 'users.email', 'users.mobile', 'products.name', 'products.upload_file', 'products.upload_file_2', 'products.sku', 'products.current_price')
                        ->where('wishlists.user_id', Auth::user()->id)
                        ->get();
        return view('user_panel/my_wishlist', $data);
    }

    public function user_coupons() {
        $data = [];
        $data['get_data'] = UserCoupon::where('user_id', Auth::user()->id)->get();
        return view('user_panel/user_coupons', $data);
    }

    public function user_referrals() {
        $data = [];
        $data['get_data'] = Referral::where('user_id', Auth::user()->id)->get();
        return view('user_panel/user_referrals', $data);
    }

    public function user_contacts() {
        $data = [];
        $data['get_data'] = Contact::where('user_id', Auth::user()->id)->get();
        return view('user_panel/user_contacts', $data);
    }

    public function create_contacts(Request $request) {

        $data = [];
        $action = Input::get('submit', 'none');

        if($action == "Add Contact") {
            $this->validate($request, [
                'full_name'   => 'required',
                'date_of_birth'   => 'required',
                'street_address'   => 'required',
                'apartment'   => 'required',
                'city'   => 'required',
                'state'   => 'required',
                'zip'   => 'required',
                'country'   => 'required'
            ]);

            $contact = new Contact;
            $contact->full_name = $request->full_name;
            $contact->date_of_birth = $request->date_of_birth;
            $contact->street_address = $request->street_address;
            $contact->apartment = $request->apartment;
            $contact->city = $request->city;
            $contact->state = $request->state;
            $contact->zip = $request->zip;
            $contact->country = $request->country;
            $contact->user_id = Auth::user()->id;
            $contact->save();

            return redirect('user-contacts')->with('flash_msg', 'Contact added successfully');
        }

        return view('user_panel.create_contacts', $data);

    }

    public function edit_contacts($id, Request $request) {

        $data = [];
        $action = Input::get('submit', 'none');
        $data['get_data'] = Contact::where('id', $id)->first();

        if($action == "Update Contact") {
            $this->validate($request, [
                'full_name'   => 'required',
                'date_of_birth'   => 'required',
                'street_address'   => 'required',
                'apartment'   => 'required',
                'city'   => 'required',
                'state'   => 'required',
                'zip'   => 'required',
                'country'   => 'required'
            ]);

            $contact = Contact::find($id);
            $contact->full_name = $request->full_name;
            $contact->date_of_birth = $request->date_of_birth;
            $contact->street_address = $request->street_address;
            $contact->apartment = $request->apartment;
            $contact->city = $request->city;
            $contact->state = $request->state;
            $contact->zip = $request->zip;
            $contact->country = $request->country;
            $contact->user_id = Auth::user()->id;
            $contact->save();

            return redirect('user-contacts')->with('flash_msg', 'Contact updated successfully');
        }

        return view('user_panel.edit_contacts', $data);

    }

    public function delete_contacts($id) {
        $contact = Contact::find($id);
        $contact->delete();
        return redirect('user-contacts')->with('flash_msg', 'Contact deleted successfully');
    }

    public function delete_wishlist($id) {
        $contact = Wishlist::find($id);
        $contact->delete();
        return redirect('my-wishlist')->with('flash_msg', 'Wishlist deleted successfully');
    }

}