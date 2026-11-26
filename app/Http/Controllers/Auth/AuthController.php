<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
class AuthController extends Controller
{
    //
    public function showRegister(){
        return view('auth.register');
    }

    public function register(Request $request){

        $data=$request->validate([
            'name'=>['required','string','max:100'],
            'email'=>['required','email','max:150','unique:users,email'],
            'password'=>['required','string','min:8','confirmed']
        ]);

        $data['password']=Hash::make($data['password']);

        User::create($data);

        return redirect(route('login'))->with('success','تم انشاء الحساب بنجاح');
    }















    public function showLogin(){
        return view('auth.login');
    }

    public function login(Request $request){

        $data=$request->validate([
            'email'=>['required','email'],
            'password'=>['required','string']
        ]);


        $user=User::where('email',$data['email'])->first();

        if(!$user || !Hash::check($data['password'],$user->password)){
            return back()->withErrors([
                'email'=>'Email or password is not correct'
            ]);
        }

        $request->session()->put('user_id',$user->id);
        $request->session()->put('user_name',$user->name);

        return redirect()->route('home')->with('success','user login successfully');
    }


    public function logout(){
        session()->forget([
            'user_id',
            'user_name'
        ]);

        return redirect('/login');
    }
}
