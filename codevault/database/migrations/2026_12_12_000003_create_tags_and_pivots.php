<?php
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;
return new class extends Migration {
 public function up():void{Schema::create('tags',function(Blueprint $table){$table->id();$table->string('name',30);$table->string('slug',40)->unique();$table->timestamps();});Schema::create('snippet_tag',function(Blueprint $table){$table->foreignId('snippet_id')->constrained()->cascadeOnDelete();$table->foreignId('tag_id')->constrained()->cascadeOnDelete();$table->primary(['snippet_id','tag_id']);});Schema::create('bookmarks',function(Blueprint $table){$table->id();$table->foreignId('user_id')->constrained()->cascadeOnDelete();$table->foreignId('snippet_id')->constrained()->cascadeOnDelete();$table->timestamps();$table->unique(['user_id','snippet_id']);});}
 public function down():void{Schema::dropIfExists('bookmarks');Schema::dropIfExists('snippet_tag');Schema::dropIfExists('tags');}
};
