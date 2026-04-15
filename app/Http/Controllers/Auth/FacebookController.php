<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Str;

use function Symfony\Component\Clock\now;

class FacebookController extends Controller
{
   public function redirect()
   {
       return Socialite::driver('facebook')->redirect();
   }

   public function callback()
   {
       $facebookUser = Socialite::driver('facebook')
           ->stateless()
           ->user();

       $email = $facebookUser->getEmail();

       if (!$email) {
           $email = $facebookUser->getId() . '@facebook.local';
       }


       $user = User::where('facebook_id', $facebookUser->getId())->first();


       if (!$user) {
           $user = User::updateOrCreate(
               ['email' => $email],
               [
                   'name' => $facebookUser->getName(),
                   'facebook_id' => $facebookUser->getId(),
                   'password' => bcrypt(Str::random(24)),
                   'email_verified_at' => now(),
               ]
           );
       }

       if (!$user->hasVerifiedEmail()) {
           $user->markEmailAsVerified();
       }

       Auth::login($user);

       return redirect()->route('dashboard');
   }
}

