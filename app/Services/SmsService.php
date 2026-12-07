<?php
namespace App\Services;
use App\Jobs\SendSmsMessage;
use App\Models\SmsMessage;
use App\Models\Student;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class SmsService
{
    public function render(string $template, Student $student, array $values=[]): string
    {
        $map=['student_name'=>$student->full_name,'registration_number'=>$student->student_number,'school_name'=>SystemSetting::current()->school_name,...$values];
        return strtr($template,array_combine(array_map(fn($k)=>'{'.$k.'}',array_keys($map)),array_values($map)));
    }
    public function queue(Student $student,string $body,string $kind,string $dedupeKey): SmsMessage
    {
        [$message,$created]=DB::transaction(function() use($student,$body,$kind,$dedupeKey) {
            $created=DB::table('sms_messages')->insertOrIgnore(['dedupe_key'=>$dedupeKey,'student_id'=>$student->id,'phone'=>$student->contact_number,'body'=>$body,'kind'=>$kind,'status'=>'queued','attempts'=>0,'created_at'=>now(),'updated_at'=>now()]) === 1;
            return [SmsMessage::query()->where('dedupe_key',$dedupeKey)->firstOrFail(),$created];
        });
        if ($created) SendSmsMessage::dispatch($message->id);
        return $message;
    }
}
