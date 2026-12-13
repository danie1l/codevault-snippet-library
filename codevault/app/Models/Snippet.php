<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsToMany;
class Snippet extends Model {
 protected $fillable=['user_id','title','slug','description','code','language','category','visibility','is_featured'];
 protected function casts(): array { return ['is_featured'=>'boolean']; }
 public function getRouteKeyName(): string { return 'slug'; }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public function tags(): BelongsToMany { return $this->belongsToMany(Tag::class); }
 public function scopePublic($query) { return $query->where('visibility','public'); }
}
