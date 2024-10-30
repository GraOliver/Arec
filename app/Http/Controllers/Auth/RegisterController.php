<?php

namespace App\Http\Controllers\Auth;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Institution;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    // protected $redirectTo = RouteServiceProvider::HOME;
    public function redirectTo()
    {
        return route('welcome');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }
    public function showRegistrationForm()
    {
        return view('auth.register')->with('types',[1,2,3]);
    }
    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        if ($data['place']=='user') {
            return Validator::make($data, [
                'place'=>['required','string'],
                'name' => ['required', 'string', 'max:255'],
                'prenom' => ['required', 'string', 'max:255'],
                'adresse' => ['required', 'string', 'max:255'],
                'pays' => ['required', 'string', 'max:255'],
                'sexe' => ['required', 'string', 'max:255'],
                'email' => ['string', 'email', 'max:255', 'unique:users','unique:institutions'],
                'phone' => ['required',  'digits:9',  'unique:users','unique:institutions'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);
        }
        if ($data['place']=='institution') {
           
            return Validator::make($data, [
                'place'=>['required','string'],
                'sigle' => ['required', 'string', 'max:255'],
                'date_creation'=> ['required', 'date'],
                'description'=> ['required', 'string', 'max:500'],
                'type'=> ['required', 'string', 'max:255'],
                'ville'=> ['required', 'string', 'max:255'],
                'adresse'=> ['required', 'string', 'max:255'],
                'pays'=> ['required', 'string', 'max:255'],

                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users','unique:institutions'],
                'phone' => ['required',  'digits:9',  'unique:users','unique:institutions'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);
        }
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
      
        if ($data['place']=='institution') {
            $phone='0'.$data['phone'];
          return Institution::create([
                'name' => $data['name'],
                'sigle' => $data['sigle'],
                'date_creation' => Carbon::parse($data['date_creation']),
                'description' => $data['description'],
                'type' => $data['type'],
                'ville' => $data['ville'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'adresse' => $data['adresse'],
                'pays' => $data['pays'],
            ]);
          
          
        }
        if ($data['place']=='user') {
           
            $phone='0'.$data['phone'];
            return User::create([
                'pays' => $data['pays'],
                'sexe' => $data['sexe'],
                'name' => $data['name'],
                'prenom' => $data['prenom'],
                'adresse' => $data['adresse'],
                'phone' => $phone,
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);
        }
    }
}
