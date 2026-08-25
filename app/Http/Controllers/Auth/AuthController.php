<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Password is hashed automatically by the 'password' => 'hashed'
        // cast on the User model — we just pass the raw value here.
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],

            // everyone starts as a normal user
        ]);
        $user->assignRole('user');
        //use laravel auth to create a session for user by login
        //Controller logic that uses the User model to create an authenticated session.
        Auth::login($user);
        // after user sesion is created creates a route to dashboard
        return redirect()->route('dashboard');
    }

    public function showLogin()
    {
        //in user folder auth the file is login.blade.php
        return view('auth.login');
    }

    public function login(Request $request)
    {
        //$credentials=$request->validate[( 'email' => 'required|email','password' =>'required',)];
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        // check if email and password match the user in database,if they match log the user in
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Those credentials do not match our records.'])
                ->onlyInput('email');
        }
        // Auth::attempt  checks email/passowrd and ;logins if found a user
//$credentials=['email'=>$request->email,'password'=>$request->password]
//Auth::attempt($credentials);

        //$user=User::find(1) Auth::login($user); logins after finding id
//$request->session()->regeenrate();
//security protection
//prevent hijack
//return redirect()->intended(route('dashboard'));
//return redirect()->intended(route('dashboard'));
//send them to page they originally wanted 
//or go to dashboard page

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        //Auth::logoute()
        //$reuest->session()->invalidate();
        //destroys the login information
        //session
        //$request->session()->regenertaeToken();
        //destroys current session and current csrf token so told form data cannot be misues
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        //returen redirect()->route('login');
//return redirrect()->route('login');
//send user back to login page
        return redirect()
            ->route('login')
            ->withHeaders([
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);

    }
}