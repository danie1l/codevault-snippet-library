<?php
namespace Database\\Seeders;
use App\\Models\\Snippet;
use App\\Models\\Tag;
use App\\Models\\User;
use Illuminate\\Database\\Seeder;
use Illuminate\\Support\\Facades\\Hash;
use Illuminate\\Support\\Str;
class DatabaseSeeder extends Seeder {
 public function run():void {
  $password=Hash::make('CodeVaultDemo2026!');
  $admin=User::updateOrCreate(['email'=>'admin@codevault.demo'],['name'=>'CodeVault Administrator','username'=>'codevault-admin','password'=>$password,'role'=>'admin','bio'=>'Keeping the CodeVault community useful and welcoming.']);
  $alex=User::updateOrCreate(['email'=>'alex@codevault.demo'],['name'=>'Alex Morgan','username'=>'alexmorgan','password'=>$password,'role'=>'developer','bio'=>'Backend developer sharing PHP, API and database patterns.']);
  $maya=User::updateOrCreate(['email'=>'maya@codevault.demo'],['name'=>'Maya Chen','username'=>'mayacodes','password'=>$password,'role'=>'developer','bio'=>'Frontend engineer collecting practical JavaScript and CSS techniques.']);
  $items=[
   [$alex,'Reusable PHP API response','A consistent JSON response helper for small PHP APIs.','PHP','API','function apiResponse(bool $success, mixed $data = null, string $message = \'\', int $status = 200): never {\n    http_response_code($status);\n    header(\'Content-Type: application/json\');\n    echo json_encode([\n        \'success\' => $success,\n        \'message\' => $message,\n        \'data\' => $data,\n    ], JSON_UNESCAPED_SLASHES);\n    exit;\n}','api,response,json'],
   [$alex,'Safe PDO database connection','A reusable PDO connection with exceptions and UTF-8 support.','PHP','Database','$pdo = new PDO(\n    \'mysql:host=localhost;dbname=app_db;charset=utf8mb4\',\n    $username,\n    $password,\n    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,\n     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]\n);','pdo,mysql,security'],
   [$maya,'Debounce a search input','Avoid firing a search callback on every keystroke.','JavaScript','Frontend','function debounce(callback, delay = 300) {\n    let timer;\n    return (...args) => {\n        clearTimeout(timer);\n        timer = setTimeout(() => callback(...args), delay);\n    };\n}\n\nsearchInput.addEventListener(\'input\', debounce((event) => {\n    searchItems(event.target.value);\n}));','javascript,search,performance'],
   [$maya,'Responsive card grid','A flexible CSS grid that adapts to available screen width.','CSS','Frontend','.card-grid {\n    display: grid;\n    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));\n    gap: 1.25rem;\n}\n\n.card {\n    min-width: 0;\n    padding: 1.25rem;\n    border: 1px solid #e5e7eb;\n    border-radius: 12px;\n}','css,grid,responsive'],
   [$alex,'Find duplicate emails','A SQL query to identify email addresses appearing more than once.','SQL','Database','SELECT email, COUNT(*) AS occurrences\nFROM users\nGROUP BY email\nHAVING COUNT(*) > 1\nORDER BY occurrences DESC;','sql,duplicates,data'],
   [$maya,'Format a date for display','Format a date using the browser locale settings.','JavaScript','Utilities','const formatDate = (value) => new Intl.DateTimeFormat(\'en-GB\', {\n    day: \'2-digit\',\n    month: \'short\',\n    year: \'numeric\'\n}).format(new Date(value));','javascript,date,formatting']
  ];
  foreach($items as [$owner,$title,$description,$language,$category,$code,$tagList]){
   $slug=Str::slug($title).'-'.substr(md5($title),0,6);
   $snippet=Snippet::updateOrCreate(['slug'=>$slug],['user_id'=>$owner->id,'title'=>$title,'description'=>$description,'code'=>$code,'language'=>$language,'category'=>$category,'visibility'=>'public']);
   $ids=[];foreach(explode(',',$tagList) as $name){$tag=Tag::firstOrCreate(['slug'=>Str::slug($name)],['name'=>$name]);$ids[]=$tag->id;}$snippet->tags()->sync($ids);
  }
  $alex->bookmarks()->syncWithoutDetaching(Snippet::where('language','CSS')->pluck('id'));
  $maya->bookmarks()->syncWithoutDetaching(Snippet::where('language','PHP')->pluck('id'));
 }
}
