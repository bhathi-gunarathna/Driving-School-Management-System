<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WrittenExamParticipant extends Model
{
    protected $fillable=['written_exam_id','student_id','marks','result','notes','published_at'];
    protected function casts(): array { return ['marks'=>'decimal:2','published_at'=>'datetime']; }
    public function exam() { return $this->belongsTo(WrittenExam::class,'written_exam_id'); }
    public function student() { return $this->belongsTo(Student::class); }
}
