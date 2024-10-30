<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\RedirectResponse;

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
    // protected $redirectTo = RouteServiceProvider::HOME;
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
   
    function validateLogin(Request $request)
    {
        if ($request->place=='user') {
            $request->validate([
                'phone' => 'required|string|digits:10',
                'password' => 'required|string',
            ]);
        }
        if ($request->place=='institution') {
            $request->validate([
                'email' => 'required|string|email',
                'password' => 'required|string',
            ]);
        }
       
    }
    public function attemptLogin(Request $request){
        if ($request->place=='user') {
            
            if (Auth::attempt(['phone' => $request->phone, 'password' => 
            $request->password], $request->remember)) {
                $request->session()->regenerate();
                // dd(route('profiles.show',['profile'=>Auth::user()->id]));
                if (Auth::user()->type_de_compte=='admin') {
                    return $this->redirectTo=route('admin.home');
                }
                return $this->redirectTo=route('profiles.show',['profile'=>Auth::user()->id]);
                // return redirect('.show',['profile'=>Auth::user()->id]);
            }
        }
        if ($request->place=='institution') {
         
            if (Auth::guard('institution')->attempt(['email' => $request->email, 'password' => 
                $request->password], $request->remember)) {
                    $request->session()->regenerate();
                    return $this->redirectTo=route('profiles.show',['profile'=>Auth::guard('institution')->user()->id]);
                // return redirect()->intended(route('profiles.show',['profile'=>Auth::guard('institution')->user()->id]));
            }
        }
    }
 
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
