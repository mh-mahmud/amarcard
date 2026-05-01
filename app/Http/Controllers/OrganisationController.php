<?php

namespace App\Http\Controllers;

use DB;
use Mail;
use App\User;
use App\Service;
use App\Monthlybill;
use App\Organisation;
use Validator;
use Response;
use Auth;
//use Input;
use Illuminate\Http\Request;
use App\Mail\EmailVerification;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Input;

class OrganisationController extends Controller
{
    public function index(){

        return view('layouts.pages.register');
    }
    
    public function store(Request $request){
    	
        $this->validate($request, [
    		'name' => 'required|max:255|min:4',
            'email' => 'required|email|max:255|unique:users',
            'orgname'=> 'required|unique:organisations',
            'mobile' => 'required|max:11|min:11|unique:users',
            'password' => 'required|min:6|max:20|confirmed',
            // 'checkbox1' => 'required_without_all: checkbox2, checkbox3,checkbox4,checkbox5,checkbox6',
            // 'checkbox2' => 'required_without_all: checkbox1, checkbox3,checkbox4,checkbox5,checkbox6',
            // 'checkbox3' => 'required_without_all: checkbox1, checkbox2,checkbox4,checkbox5,checkbox6',
            // 'checkbox4' => 'required_without_all: checkbox1, checkbox2,checkbox3,checkbox5,checkbox6',
            // 'checkbox5' => 'required_without_all: checkbox1, checkbox2,checkbox3,checkbox4,checkbox6',
            // 'checkbox6' => 'required_without_all: checkbox1, checkbox2,checkbox3,checkbox4,checkbox5',

			//'confirm_password' => 'required|min:6|max:20|same:password',
    		]);

        //dd('hello');
        $data3 = new Organisation;
        $userapi =  str_random(10);
        $passapi =  str_random(10);
        $smsapi =  str_random(10);
        $obdapi =  str_random(10);
        //$data3->orgID = $data->id;
        $data3->contactname = $request->name;
        $data3->email = $request->email;
        $data3->orgname= $request->organization;
        $data3->mobile = $request->mobile;
        $data3->userapi = $userapi;
        $data3->passapi = $passapi;
        $data3->smsapi = $smsapi;
        $data3->obdapi = $obdapi;
        $data3->save();

    	$data = new User;
    	$emailtoken =  str_random(10);
    	$data->role = $request->role;
    	$data->name = $request->name;
    	$data->email = $request->email;
    	//$data->organization = $request->organization;
        $data->organisation_id = $data3->id;
    	$data->mobile = $request->mobile;
    	$data->password = bcrypt($request->password);
    	$data->email_token = $emailtoken;
    	$data->save();

    	$data1 = new Service;

    	$che1= ($request->checkbox1) ? "Yes" : "No";
    	$che2 = ($request->checkbox2) ? "Yes" : "No";
    	$che3 = ($request->checkbox3) ? "Yes" : "No";
    	$che4 = ($request->checkbox4) ? "Yes" : "No";
    	$che5 = ($request->checkbox5) ? "Yes" : "No";
    	$che6 = ($request->checkbox6) ? "Yes" : "No";

    	$data1->organisation_id = $data3->id;
    	$data1->bulksms = $che1;
    	$data1->maskingsms = $che2;
    	$data1->pushpullsms = $che3;
    	$data1->OBD = $che4;
    	$data1->IVR = $che5;
    	$data1->callcenter = $che6;
    	
    	$data1->save();

    	$data2 = new Monthlybill;
    	$data2->organisation_id = $data3->id;
    	$data2->bulksms = $request->bulksms;
    	$data2->maskingsms = $request->maskingsms;
    	$data2->pushpullsms = $request->pushpullsms;
    	$data2->OBD = $request->OBD;
    	$data2->IVR = $request->IVR;
    	$data2->callcenter = $request->callcenter;
    	$data2->total=$request->total;
    	
    	$data2->save();

    	

    	//return redirect('/reg')->with('flasg_msg', 'data successfully saved'); 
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
            return redirect('/login')
            ->with('message', 'We sent you an activation code. Please check your email.');
            
        }
        catch(Exception $e)
        {
            DB::rollback(); 
            return back();
        }

    }
    /************************
    *******editview*********
    ************************/
    
    public function editview(){

        $oid=Auth::user()->organisation_id;
        $id = Auth::user()->id;
        $data = DB::table('users')
                        ->join('organisations','organisations.id','=','users.organisation_id')
                        ->where('users.id','=',$id)
                        ->get();
                        

        return view('layouts.pages.organizationform',compact('data'));
    }

    public function vieworganisation(){
        $id = Auth::user()->id;
        $data = DB::table('users')
                        ->join('organisations','organisations.id','=','users.organisation_id')
                        ->where('users.id','=',$id)
                        ->get();
        return Response::json($data);                
    }

    public function updateorganisation(Request $request){
        
        $this->validate($request,[
                'name' => 'required|max:255|min:4',
                'email' => 'required|email|max:255',
                //'organization'=> 'required',
                'mobile' => 'required|max:11|min:11',
                //'logo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:1024',

            ]);
        
        // if (Input::file('logo')) {
        //     $file = Input::file('logo');
        
        //     $file_name = $file->getClientOriginalName();
        //     $file->move('images', $file_name);
        //     $logourl = 'images/'.$file_name;
        // }
       
        //dd($logourl);
       

       
        
        $id = Auth::user()->id;
        $user = User::find($id);
        $user->name = $request->name;
        $user->mobile = $request->mobile;
        $user->designation = $request->designation;
        $user->address = $request->address;
        $user->description = $request->description;
        $user->save();

        $id = Auth::user()->organisation_id;
        $organisation = Organisation::find($id);
        $organisation->contactname = $request->name;
        $organisation->mobile = $request->mobile;
        $organisation->designation = $request->designation;
        //$organisation->address = $request->address;
        $organisation->description = $request->description;
        $organisation->title = $request->title;
       // $organisation->logourl = $logourl;
        $organisation->save();
        return redirect('/editorganisation')
        ->with('flash_msg','Organisation profile successfully updated')
        ->with('flash_css','alert-success');
    }

    public function verify($token)
    {
        // The verified method has been added to the user model and chained here
        // for better readability
        User::where('email_token',$token)->firstOrFail()->verified();
        return redirect('login');
    }

}
