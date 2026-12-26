<?php
use Illuminate\\Database\\Migrations\\Migration;use Illuminate\\Database\\Schema\\Blueprint;use Illuminate\\Support\\Facades\\Schema;
return new class extends Migration {public function up():void{Schema::create('jobs',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->string('title');$t->string('company');$t->string('location');$t->longText('description');$t->string('status')->default('published');$t->timestamps();});}public function down():void{Schema::dropIfExists('jobs');}};
