<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Contact extends Model {
 protected $fillable=['user_id','first_name','last_name','email','phone','company'];
 public function user(){return $this->belongsTo(User::class);}
 public function notes(){return $this->hasMany(Note::class)->latest();}
 public function opportunities(){return $this->hasMany(Opportunity::class);}
}
