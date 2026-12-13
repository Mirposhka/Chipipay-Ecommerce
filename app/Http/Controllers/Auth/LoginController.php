<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Socialite;
use App\User;
use Auth;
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
    protected function redirectTo()
    {
        return (Auth::check() && Auth::user()->role === 'admin')
            ? route('admin')
            : route('user');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function redirect($provider)
    {
        // dd($provider);
     return Socialite::driver($provider)->redirect();
    }
 
    public function Callback($provider)
    {
        $userSocial = Socialite::driver($provider)->stateless()->user();
        $user = User::where(['email' => $userSocial->getEmail()])->first();

        if (!$user) {
            $user = User::create([
                'name' => $userSocial->getName() ?: $userSocial->getEmail(),
                'email' => $userSocial->getEmail(),
                'photo' => $userSocial->getAvatar(),
                'provider_id' => $userSocial->getId(),
                'provider' => $provider,
                'role' => 'user',
                'status' => 'active',
            ]);
        }

        Auth::login($user);
        request()->session()->regenerate();
        \App\Http\Controllers\CartController::mergeGuestCartForUser((int) $user->id);
        return redirect()->route('home')->with('success', 'Signed in with ' . ucfirst($provider) . '.');
    }
}
