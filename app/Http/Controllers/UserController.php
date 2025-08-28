<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{

  public function RegForm(){
        if(Auth::check()){
            return redirect('/valaszto');
        } else {
            return view('reg');
        }
    }

    public function RegButton(Request $request){
        $request->validate([
            'email'                  => 'required|email|unique:user,email',
            'felhasznalonev'  => 'required',
            'password'        => ['required', Password::min(8)],
            'karakternev'     => 'required'


        ],[
            '*.required'             => 'Kötelező kitölteni!',
            '*.email'                => 'Valid e-mail címet adjon meg!',
            'email.unique'           => 'Ez az e-mail cím már foglalt!',
            'password.min'           => 'A jelszó legalább 8 karakter hosszú legyen!',

        ]);

        $data                   = new User;
        $data->felhasznalonev         = $request->felhasznalonev;
        $data->email            = $request->email;
        $data->password         = Hash::make($request->password);
        $data->karakternev      =$request->karakternev;
        $data->Save();
        return redirect('/valaszto');
    }


        public function Login(){
        if(Auth::check()){
            return redirect('/valaszto');
        } else {
            return view('login');
        }

    }

        public function LoginGomb(Request $request){
        $request->validate([
            'username'  => 'required',
            'password'  => 'required'
        ],[
            '*.required' => 'Kötelező kitölteni!'
        ]);
    }

     public function Newpass(){
        if(Auth::check()){
            #Jelszóváltoztatás
            return redirect('/login');
        } else {
            return view('newpass');
        }
    }

     public function NewpassButton(Request $request){
        $request->validate([
            'npassword'               => ['required', 'confirmed', Password::min(8)],
            'npassword_confirmation'  => 'required',
        ],[
            '*.required'             => 'Kötelező kitölteni!',
            'npassword.confirmed'     => 'A két jelszó nem egyezik meg!',
            'npassword.min'           => 'A jelszó legalább 8 karakter hosszú legyen!',
        ]);
    }


}
