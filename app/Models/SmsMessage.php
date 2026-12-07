<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SmsMessage extends Model
{
    protected $fillable = ['dedupe_key','student_id','phone','body','kind','status','attempts','provider_message_id','provider_response','error_message','sent_at'];
    protected function casts(): array { return ['sent_at'=>'datetime']; }
    public function student() { return $this->belongsTo(Student::class); }
}
