<?php
namespace App\Livewire\Admin\Exams;
use App\Models\Student;
use App\Models\SystemSetting;
use App\Models\WrittenExam;
use App\Models\WrittenExamParticipant;
use App\Services\SmsService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
class Index extends Component
{
    public string $name=''; public string $examDate=''; public string $totalMarks=''; public string $passMark=''; public array $studentIds=[]; public ?int $examId=null; public string $filter=''; public string $search=''; public string $dateFilter=''; public string $smsPreview=''; public string $smsRenderedPreview=''; public array $marks=[];
    private function owner(): void { $u=auth()->user(); abort_unless($u?->hasRole('Owner') && $u->can('trials.manage'),403); }
    public function mount(): void { $this->owner(); $this->examDate=today()->toDateString(); }
    public function createExam(): void
    {
        $this->owner(); $data=$this->validate(['name'=>'required|string|max:180','examDate'=>'required|date','totalMarks'=>'nullable|numeric|min:0','passMark'=>'nullable|numeric|min:0|lte:totalMarks','studentIds'=>'required|array|min:1','studentIds.*'=>'integer|distinct|exists:students,id']);
        DB::transaction(function() use($data) { $exam=WrittenExam::create(['name'=>$data['name'],'exam_date'=>$data['examDate'],'total_marks'=>$data['totalMarks'] ?: null,'pass_mark'=>$data['passMark'] ?: SystemSetting::current()->written_exam_pass_mark,'created_by'=>auth()->id()]); foreach($data['studentIds'] as $id) $exam->participants()->create(['student_id'=>$id]); $this->examId=$exam->id; });
        session()->flash('success','Written examination created. Results remain unpublished until you publish them.');
    }
    public function record(int $participantId, string $result, ?string $marks=null): void
    {
        $this->owner(); $p=WrittenExamParticipant::where('written_exam_id',$this->examId)->findOrFail($participantId); $exam=$p->exam;
        abort_if($p->published_at,403,'Published results are locked.');
        if($marks!==null && $marks!=='') { abort_if(!$exam->total_marks || (float)$marks>(float)$exam->total_marks,422); $passMark=$exam->pass_mark ?? SystemSetting::current()->written_exam_pass_mark; abort_if($passMark===null,422,'Configure a pass mark before recording marks.'); $result=(float)$marks >= (float)$passMark ? 'passed':'failed'; }
        abort_unless(in_array($result,['passed','failed','pending'],true),422);
        $p->update(['result'=>$result,'marks'=>($marks!==null && $marks!=='')?$marks:null]);
    }
    public function publish(): void { $this->owner(); $exam=WrittenExam::findOrFail($this->examId); $exam->participants()->whereIn('result',['passed','failed'])->whereNull('published_at')->update(['published_at'=>now()]); $exam->update(['status'=>'published']); session()->flash('success','Completed results published. No SMS was sent.'); }
    public function previewSms(): void { $this->owner(); $p=WrittenExamParticipant::with('student','exam')->where('written_exam_id',$this->examId)->whereNotNull('published_at')->firstOrFail(); $this->smsPreview=SystemSetting::current()->result_sms_template ?: 'Dear {student_name}, your written examination result is {results}. {school_name}'; $this->smsRenderedPreview=app(SmsService::class)->render($this->smsPreview,$p->student,['results'=>strtoupper($p->result)]); }
    public function sendPublishedSms(): void { $this->owner(); $this->validate(['smsPreview'=>'required|string|max:1600']); $exam=WrittenExam::findOrFail($this->examId); $settings=SystemSetting::current(); abort_unless($settings->sms_endpoint && $settings->sms_api_token,422,'Configure SMS provider first.'); foreach($exam->participants()->with('student')->whereNotNull('published_at')->whereIn('result',['passed','failed'])->get() as $p) { $body=app(SmsService::class)->render($this->smsPreview,$p->student,['results'=>strtoupper($p->result)]); app(SmsService::class)->queue($p->student,$body,'written-result','written:'.$exam->id.':'.$p->student_id.':'.$p->result); } session()->flash('success','Published student result notifications queued.'); }
    public function render()
    {
        $this->owner(); $exam=WrittenExam::with(['participants.student'])->find($this->examId); $people=$exam?->participants()->with('student')->when($this->filter!=='',fn($q)=>$q->where('result',$this->filter))->whereHas('student',fn($q)=>$q->when($this->search!=='',fn($s)=>$s->where('full_name','like','%'.$this->search.'%')->orWhere('student_number','like','%'.$this->search.'%')))->get() ?? collect();
        $decided=$exam?->participants()->whereIn('result',['passed','failed'])->count() ?? 0; $passed=$exam?->participants()->where('result','passed')->count() ?? 0; $failed=$exam?->participants()->where('result','failed')->count() ?? 0;
        return view('livewire.admin.exams.index',['exams'=>WrittenExam::when($this->dateFilter!=='',fn($q)=>$q->whereDate('exam_date',$this->dateFilter))->latest('exam_date')->get(),'exam'=>$exam,'people'=>$people,'students'=>Student::where('status','active')->orderBy('full_name')->get(),'passed'=>$passed,'failed'=>$failed,'pending'=>$exam?->participants()->where('result','pending')->count() ?? 0,'passRate'=>$decided?round(100*$passed/$decided,1):0,'failRate'=>$decided?round(100*$failed/$decided,1):0])->layout('layouts.admin');
    }
}
