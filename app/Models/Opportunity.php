<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Opportunity extends Model {
 public const STAGES=['new_lead'=>'New Lead','contacted'=>'Initial Contact Made','quote_requested'=>'Quotation Requested','quote_sent'=>'Quote Sent','follow_up'=>'Follow-up Required','won'=>'Order Won','lost'=>'Order Lost'];
 protected $fillable=['contact_id','name','stage','estimated_value','expected_close_date','next_follow_up_date','description','created_by_id'];
 protected function casts(): array{return ['estimated_value'=>'decimal:2','expected_close_date'=>'date','next_follow_up_date'=>'date'];}
 public function contact(){return $this->belongsTo(Contact::class);}
 public function createdBy(){return $this->belongsTo(User::class,'created_by_id');}
 public function getStageLabelAttribute(){return self::STAGES[$this->stage]??$this->stage;}
}
