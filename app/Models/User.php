<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use Notifiable;
    protected $fillable=['name','username','email','password','is_admin'];
    protected $hidden=['password','remember_token'];
    protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed','is_admin'=>'boolean']; }
    public function contacts(){return $this->hasMany(Contact::class,'user_id');}
    public function createdOpportunities(){return $this->hasMany(Opportunity::class,'created_by_id');}
    public function getAuthIdentifierName(){return 'id';}
}
