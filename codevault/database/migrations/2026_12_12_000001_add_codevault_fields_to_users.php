<?php
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;
return new class extends Migration {
 public function up():void{Schema::table('users',function(Blueprint $table){$table->string('username',30)->unique()->after('name');$table->string('role',20)->default('developer')->after('password');$table->string('bio',500)->nullable();$table->string('website',255)->nullable();});}
 public function down():void{Schema::table('users',function(Blueprint $table){$table->dropUnique(['username']);$table->dropColumn(['username','role','bio','website']);});}
};
