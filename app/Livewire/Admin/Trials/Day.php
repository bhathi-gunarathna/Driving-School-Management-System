<?php
namespace App\Livewire\Admin\Trials;
use App\Models\Trial;
use App\Models\TrialParticipant;
use App\Models\VehicleCategory;
use App\Services\SmsService;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
class Day extends Component
{
    public string $date=''; public string $search=''; public string $category=''; public array $selected=[]; public string $message=''; public string $preview='';
    public function mount(): void { $this->authorizeOwner(); $this->date=today()->toDateString(); }
    private function authorizeOwner(): void { $u=auth()->user(); abort_unless($u?->hasRole('Owner') && $u->can('trials.view'),403); }
    public function selectAll(): void { $this->authorizeOwner(); $this->selected=$this->query()->pluck('student_id')->map(fn($v)=>(string)$v)->all(); }
    public function selectCategory(string $id): void { $this->authorizeOwner(); $this->category=$id; $this->selected=$this->query()->pluck('student_id')->map(fn($v)=>(string)$v)->all(); }
    public function retrySms(int $id): void { $this->authorizeOwner(); $message=\App\Models\SmsMessage::findOrFail($id); abort_unless($message->status==='failed',403); $message->update(['status'=>'queued','error_message'=>null]); \App\Jobs\SendSmsMessage::dispatch($message->id); session()->flash('success','Failed SMS queued for retry.'); }
    public function previewTemplate(): void
    {
        $this->authorizeOwner(); $settings=\App\Models\SystemSetting::current();
        if (!$settings->sms_endpoint || !$settings->sms_api_token) { $this->addError('message','Configure an SMS provider in System Settings before sending.'); return; }
        $template=$settings->trial_sms_template ?: "Dear {student_name}, your driving trial is scheduled for {trial_date} at {trial_time}. Vehicle categories: {vehicle_categories}. Best wishes, {school_name}.";
        $first=$this->query()->first(); if(!$first) { $this->addError('selected','There are no students on this trial date.'); return; }
        $this->message=$template;
        $this->preview=app(SmsService::class)->render($template,$first->student,['trial_date'=>$first->trial->trial_date->format('d M Y'),'trial_time'=>substr((string)$first->trial->reporting_time,0,5),'vehicle_categories'=>$first->categoryResults->map(fn($r)=>$r->enrollment->vehicleCategory->category_code)->unique()->join(', ')]);
    }
    public function send(): void
    {
        $this->authorizeOwner(); $this->validate(['selected'=>'required|array|min:1','selected.*'=>'integer|distinct','message'=>'required|string|max:1600']);
        $settings=\App\Models\SystemSetting::current(); if(!$settings->sms_endpoint || !$settings->sms_api_token) { $this->addError('message','Configure an SMS provider in System Settings before sending.'); return; }
        $rows=$this->query()->whereIn('student_id',$this->selected)->get();
        foreach($rows->groupBy('student_id') as $studentRows) { $row=$studentRows->first(); $categories=$studentRows->flatMap(fn($item)=>$item->categoryResults->map(fn($r)=>$r->enrollment->vehicleCategory->category_code))->unique()->join(', '); $time=$studentRows->pluck('trial.reporting_time')->filter()->map(fn($v)=>substr($v,0,5))->unique()->join(', '); $body=app(SmsService::class)->render($this->message,$row->student,['trial_date'=>$row->trial->trial_date->format('d M Y'),'trial_time'=>$time,'vehicle_categories'=>$categories]); app(SmsService::class)->queue($row->student,$body,'trial','trial:'.$this->date.':'.$row->student_id.':'.sha1($body)); }
        session()->flash('success',$rows->pluck('student_id')->unique()->count().' SMS message(s) queued. Gateway submission and failures are tracked per student.');
    }
    private function query(): Builder { return TrialParticipant::query()->with(['trial','student','categoryResults.enrollment.vehicleCategory'])->whereHas('trial',fn($q)=>$q->whereDate('trial_date',$this->date))->when(trim($this->search)!=='',fn($q)=>$q->whereHas('student',fn($s)=>$s->where('full_name','like','%'.trim($this->search).'%')->orWhere('student_number','like','%'.trim($this->search).'%')))->when($this->category!=='',fn($q)=>$q->whereHas('categoryResults.enrollment',fn($e)=>$e->where('vehicle_category_id',$this->category))); }
    public function render() { $this->authorizeOwner(); $rows=$this->query()->get(); $base=TrialParticipant::query()->whereHas('trial',fn($q)=>$q->whereDate('trial_date',$this->date)); $categoryStats=$rows->flatMap->categoryResults->groupBy(fn($r)=>$r->enrollment->vehicle_category_id)->map(function($results,$id){$pass=$results->where('result','passed')->count();$fail=$results->where('result','failed')->count();$decided=$pass+$fail;return ['id'=>$id,'name'=>$results->first()->enrollment->vehicleCategory->category_code,'attempted'=>$results->count(),'passed'=>$pass,'failed'=>$fail,'pending'=>$results->where('result','pending')->count(),'absent'=>$results->where('result','absent')->count(),'rate'=>$decided?round($pass*100/$decided,1):0];})->values(); return view('livewire.admin.trials.day',['rows'=>$rows,'categoryStats'=>$categoryStats,'total'=>\App\Models\Student::count(),'todayCount'=>(clone $base)->distinct('student_id')->count('student_id'),'completed'=>(clone $base)->whereHas('categoryResults',fn($q)=>$q->whereIn('result',['passed','failed','absent']))->distinct('student_id')->count('student_id'),'pending'=>(clone $base)->whereHas('categoryResults',fn($q)=>$q->where('result','pending'))->distinct('student_id')->count('student_id'),'categories'=>VehicleCategory::orderBy('category_code')->get(),'smsCount'=>\App\Models\SmsMessage::whereDate('created_at',$this->date)->count()])->layout('layouts.admin'); }
}
