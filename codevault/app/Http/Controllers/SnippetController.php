<?php
namespace App\Http\Controllers;
use App\Models\Snippet;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class SnippetController extends Controller {
 private array $languages=['PHP','Python','JavaScript','TypeScript','Java','C#','C++','Go','Ruby','HTML','CSS','SQL','Bash','Other'];
 private array $categories=['Authentication','API','Database','Frontend','Backend','Utilities','Algorithms','DevOps','Other'];
 public function welcome(){ $snippets=Snippet::with(['user','tags'])->public()->latest()->take(6)->get(); return view('welcome',compact('snippets')); }
 public function index(Request $request){
  $query=Snippet::with(['user','tags'])->public();
  if($request->filled('q')){$term=$request->string('q')->toString();$query->where(fn($q)=>$q->where('title','like',"%$term%")->orWhere('description','like',"%$term%")->orWhere('code','like',"%$term%"));}
  if($request->filled('language'))$query->where('language',$request->language);
  if($request->filled('category'))$query->where('category',$request->category);
  $snippets=$query->latest()->paginate(12)->withQueryString();$languages=$this->languages;$categories=$this->categories;
  return view('snippets.index',compact('snippets','languages','categories'));
 }
 public function show(Snippet $snippet){abort_unless($snippet->visibility==='public'||auth()->id()===$snippet->user_id||auth()->user()?->isAdmin(),404);$snippet->load(['user','tags']);return view('snippets.show',compact('snippet'));}
 public function dashboard(){ $snippets=auth()->user()->snippets()->with('tags')->latest()->get();$count=$snippets->count();$publicCount=$snippets->where('visibility','public')->count();return view('dashboard',compact('snippets','count','publicCount')); }
 public function create(){return view('snippets.form',['snippet'=>new Snippet(),'languages'=>$this->languages,'categories'=>$this->categories]);}
 public function store(Request $request){$data=$this->validated($request);$tags=$data['tags']??[];unset($data['tags']);$data['user_id']=auth()->id();$data['slug']=Str::slug($data['title']).'-'.Str::lower(Str::random(6));$snippet=Snippet::create($data);$this->syncTags($snippet,$tags);return redirect()->route('snippets.show',$snippet)->with('success','Snippet saved.');}
 public function edit(Snippet $snippet){$this->owner($snippet);return view('snippets.form',['snippet'=>$snippet->load('tags'),'languages'=>$this->languages,'categories'=>$this->categories]);}
 public function update(Request $request,Snippet $snippet){$this->owner($snippet);$data=$this->validated($request);$tags=$data['tags']??[];unset($data['tags']);$snippet->update($data);$this->syncTags($snippet,$tags);return redirect()->route('snippets.show',$snippet)->with('success','Snippet updated.');}
 public function destroy(Snippet $snippet){$this->owner($snippet);$snippet->delete();return redirect()->route('dashboard')->with('success','Snippet deleted.');}
 public function admin(){ $snippets=Snippet::with('user')->latest()->paginate(20);$users=User::count();return view('admin.dashboard',compact('snippets','users')); }
 public function moderate(Request $request,Snippet $snippet){$request->validate(['visibility'=>'required|in:public,private']);$snippet->update(['visibility'=>$request->visibility]);return back()->with('success','Visibility updated.');}
 private function validated(Request $request):array{
  $raw=$request->input('tags',[]);
  if(!is_array($raw)){$raw=[$raw];}
  $tags=collect($raw)->flatMap(fn($value)=>explode(',',(string)$value))->map(fn($value)=>trim($value))->filter()->unique()->take(8)->values()->all();
  $request->merge(['tags'=>$tags]);
  return $request->validate(['title'=>'required|string|max:140','description'=>'nullable|string|max:500','code'=>'required|string|max:50000','language'=>'required|in:'.implode(',',$this->languages),'category'=>'required|in:'.implode(',',$this->categories),'visibility'=>'required|in:public,private','tags'=>'nullable|array|max:8','tags.*'=>'string|max:30']);
 }
 private function syncTags(Snippet $snippet,array $names):void{$ids=collect($names)->map(fn($name)=>Tag::firstOrCreate(['slug'=>Str::slug($name)],['name'=>$name])->id);$snippet->tags()->sync($ids);}
 private function owner(Snippet $snippet):void{abort_unless(auth()->id()===$snippet->user_id||auth()->user()->isAdmin(),403);}
}