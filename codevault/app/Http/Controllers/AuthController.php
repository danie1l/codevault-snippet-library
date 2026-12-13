<?php
namespace App\\Http\\Controllers;
use App\\Models\\User;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Auth;
use Illuminate\\Validation\\Rules\\Password;
class AuthController extends Controller {
 public function showLogin(){return view('auth.login');}
 public function showRegister(){return view('auth.register');}
 public function login(Request $request){
  $data=$request->validate(['email'=>'required|email','password'=>'required|string']);
  if(!Auth::attempt($data,$request->boolean('remember'))) return back()->withErrors(['email'=>'These credentials do not match our records.'])->onlyInput('email');
  $request->session()->regenerate(); return redirect()->intended(route('dashboard'));
 }
 public function register(Request $request){
  $data=$request->validate(['name'=>'required|string|max:100','username'=>'required|string|min:3|max:30|alpha_dash|unique:users,username','email'=>'required|email|max:150|unique:users,email','password'=>['required','confirmed',Password::min(8)]]);
  $data['role']='developer'; $user=User::create($data); Auth::login($user); $request->session()->regenerate(); return redirect()->route('dashboard');
 }
 public function logout(Request $request){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect()->route('home');}
}
