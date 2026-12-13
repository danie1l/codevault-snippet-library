<?php
namespace App\\Models;
use Illuminate\\Foundation\\Auth\\User as Authenticatable;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsToMany;
use Illuminate\\Notifications\\Notifiable;
class User extends Authenticatable {
 use Notifiable;
 protected $fillable=['name','username','email','password','role','bio','website'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed']; }
 public function snippets(): HasMany { return $this->hasMany(Snippet::class); }
 public function bookmarks(): BelongsToMany { return $this->belongsToMany(Snippet::class,'bookmarks')->withTimestamps(); }
 public function isAdmin(): bool { return $this->role==='admin'; }
}
