<?php
namespace App\\Http\\Controllers;
use App\\Models\\Snippet;
class BookmarkController extends Controller {
 public function index(){ $snippets=auth()->user()->bookmarks()->with(['user','tags'])->latest('bookmarks.created_at')->paginate(12);return view('bookmarks.index',compact('snippets')); }
 public function toggle(Snippet $snippet){abort_unless($snippet->visibility==='public'||auth()->id()===$snippet->user_id,404);auth()->user()->bookmarks()->toggle($snippet->id);return back()->with('success','Bookmark updated.');}
}
