<?php
namespace App\Jobs;
use App\Models\SmsMessage;
use App\Models\SystemSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Throwable;
class SendSmsMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public int $tries=1;
    public function __construct(public int $messageId) {}
    public function handle(): void
    {
        $message=SmsMessage::query()->findOrFail($this->messageId);
        if (in_array($message->status, ['submitted','delivered','sending'], true)) return;
        $settings=SystemSetting::current();
        if (!$settings->sms_endpoint || !$settings->sms_api_token) {
            $message->update(['status'=>'failed','error_message'=>'SMS provider is not configured.']); return;
        }
        $message->update(['status'=>'sending','attempts'=>$message->attempts+1,'error_message'=>null]);
        try {
            $response=Http::withToken($settings->sms_api_token)->timeout(20)->post($settings->sms_endpoint, [
                'to'=>$message->phone, 'message'=>$message->body, 'sender'=>$settings->sms_sender, 'client_reference'=>$message->dedupe_key,
            ]);
            if (!$response->successful()) throw new \RuntimeException('Gateway returned HTTP '.$response->status().': '.substr($response->body(),0,1000));
            $data=$response->json() ?? [];
            $reportedStatus=strtolower((string)($data['status'] ?? ''));
            $status=in_array($reportedStatus,['delivered','failed'],true) ? $reportedStatus : 'submitted';
            $message->update(['status'=>$status,'provider_message_id'=>$data['id'] ?? $data['message_id'] ?? null,'provider_response'=>substr($response->body(),0,4000),'sent_at'=>now()]);
        } catch (Throwable $e) {
            $message->update(['status'=>'failed','error_message'=>substr($e->getMessage(),0,2000)]);
            report($e);
        }
    }
}
