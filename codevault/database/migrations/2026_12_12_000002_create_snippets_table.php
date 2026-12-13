<?php
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;
return new class extends Migration {
 public function up():void{Schema::create('snippets',function(Blueprint $table){$table->id();$table->foreignId('user_id')->constrained()->cascadeOnDelete();$table->string('title',140);$table->string('slug')->unique();$table->string('description',500)->nullable();$table->longText('code');$table->string('language',40);$table->string('category',50);$table->enum('visibility',['public','private'])->default('public');$table->boolean('is_featured')->default(false);$table->timestamps();$table->index(['visibility','language','category']);});}
 public function down():void{Schema::dropIfExists('snippets');}
};
