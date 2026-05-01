<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest', ['except' => 'logout']);
    }

    public function credentials(Request $request)
    {
        return [
            'email' => $request->email,
            'password' => $request->password,
            'verified' => 1,
        ];
    }

    protected function authenticated($request, $user){
        if($user->role =='0'){
            return redirect()->intended('/home');
        }
        elseif ($user->role=='1') {
            // return redirect()->intended('/user');
            return redirect()->intended('/user_panel');
        }
        elseif ($user->role=='2') {
            return redirect()->intended('/department-home');
        }
        elseif ($user->role=='3') {
            return redirect()->intended('/marketing-home');
        }
        elseif ($user->role=='4') {
            return redirect()->intended('/client-home');
        }

    }
}
