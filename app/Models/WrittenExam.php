<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WrittenExam extends Model
{
    protected $fillable=['name','exam_date','total_marks','pass_mark','status','created_by'];
    protected function casts(): array { return ['exam_date'=>'date','total_marks'=>'decimal:2','pass_mark'=>'decimal:2']; }
    public function participants() { return $this->hasMany(WrittenExamParticipant::class); }
}
