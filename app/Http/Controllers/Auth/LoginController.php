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
    protected $redirectTo = '/report';

    // protected function authenticated(Request $request, $user)
    // {
    //     if ( $user->level_id == 5 ) { // 5 = Admin
    //         return redirect()->route('admin.users');
    //     } elseif ( $user->level_id == 4 ) {
    //         return redirect()->route('report.level4');
    //     } else {
    //         return redirect()->intended('/report'); // สำหรับ User ทั่วไป
    //     }
    // }

   
   
    /**
     * Create a new controller instance.
     *
     * @return void
     */


    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function username() {
    	return 'username';
    }

    public function logout(Request $request)
    {
        $this->guard()->logout();
        $request->session()->invalidate();
        
        // Change this to your desired path
        return redirect('/login'); 
    }
    

    
}
