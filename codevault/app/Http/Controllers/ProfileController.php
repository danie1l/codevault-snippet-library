<?php
namespace App\\Http\\Controllers;
use App\\Models\\User;
class ProfileController extends Controller {
 public function show(User $user){$snippets=$user->snippets()->public()->with('tags')->latest()->paginate(12);return view('profiles.show',compact('user','snippets'));}
}
