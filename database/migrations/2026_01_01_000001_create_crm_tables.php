<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {
 Schema::create('contacts',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained('users')->cascadeOnDelete();$t->string('first_name',100);$t->string('last_name',100);$t->string('email')->nullable();$t->string('phone',20)->nullable();$t->string('company',200)->nullable();$t->timestamps();$t->index(['last_name','first_name']);});
 Schema::create('notes',function(Blueprint $t){$t->id();$t->foreignId('contact_id')->constrained()->cascadeOnDelete();$t->text('content');$t->timestamps();});
 Schema::create('opportunities',function(Blueprint $t){$t->id();$t->foreignId('contact_id')->constrained()->cascadeOnDelete();$t->string('name',200);$t->string('stage',30)->default('new_lead');$t->decimal('estimated_value',12,2)->nullable();$t->date('expected_close_date')->nullable();$t->date('next_follow_up_date')->nullable();$t->text('description')->nullable();$t->foreignId('created_by_id')->nullable()->constrained('users')->nullOnDelete();$t->timestamps();$t->index(['stage','next_follow_up_date']);});
 } public function down():void {Schema::dropIfExists('opportunities');Schema::dropIfExists('notes');Schema::dropIfExists('contacts');}};
