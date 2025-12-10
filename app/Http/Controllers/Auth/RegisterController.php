<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('auth');
    }


    protected function validator(array $data)
    {
        return Validator::make($data, [
            'lname' => 'required|string|max:255',
            'fname' => 'required|string|max:255',
            'mname' => 'nullable|string|max:255',
            'suffix' => 'nullable|string|max:255',
            'permission' => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:users,email',
            'designation' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6|confirmed',


        ]);
    }


    protected function create(array $data)
    {
        return User::create([
            'lname'  => $data['lname'],
            'fname' => $data['fname'],
            'mname' => $data['mname'],
            'suffix' => $data['suffix'],
            'designation' => $data['designation'],
            'email' => $data['email'],
            'permission' => $data['permission'],
            'username' => $data['username'],
            'password' => bcrypt($data['password']),
            'active' => 1
        ]);

        return $user;

        return Redirect::action('Auth/RegisterController@register')
            ->with('message', 'SUCCESSFULLY SAVED USER DATA!');
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        event(new Registered($user = $this->create($request->all())));

        // Do NOT log the user in
        // $this->guard()->login($user); ← REMOVE or COMMENT this line

        return redirect($this->redirectPath())->with('message', 'SUCCESSFULLY SAVED USER DATA!');
    }
}
