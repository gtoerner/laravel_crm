<?php
namespace Database\Seeders;
use App\Models\User; use Illuminate\Database\Seeder; use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder { public function run():void { $username=env('CRM_ADMIN_USERNAME');$password=env('CRM_ADMIN_PASSWORD'); if(!$username||!$password) return; User::updateOrCreate(['username'=>$username],['name'=>env('CRM_ADMIN_NAME','CRM Administrator'),'email'=>env('CRM_ADMIN_EMAIL'),'password'=>Hash::make($password),'is_admin'=>true]); } }
