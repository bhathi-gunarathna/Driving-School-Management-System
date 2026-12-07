<?php

namespace Tests\Feature;

use App\Jobs\SendSmsMessage;
use App\Livewire\Admin\Exams\Index as ExamIndex;
use App\Livewire\Admin\Trials\Day;
use App\Models\SmsMessage;
use App\Models\Student;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\WrittenExam;
use App\Services\SmsService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TrialExaminationEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_written_exam_calculates_actual_rates_and_publication_does_not_send_sms(): void
    {
        $owner = $this->owner();
        $students = collect(range(1, 5))->map(fn () => $this->student());
        Livewire::actingAs($owner)->test(ExamIndex::class)
            ->set('name', 'December Theory')
            ->set('examDate', today()->toDateString())
            ->set('studentIds', $students->pluck('id')->map(fn ($id) => (string) $id)->all())
            ->call('createExam')->assertHasNoErrors();
        $exam = WrittenExam::firstOrFail();
        $participants = $exam->participants()->orderBy('id')->get();
        $component = Livewire::actingAs($owner)->test(ExamIndex::class)->set('examId', $exam->id);
        $component->call('record', $participants[0]->id, 'passed')
            ->call('record', $participants[1]->id, 'passed')
            ->call('record', $participants[2]->id, 'passed')
            ->call('record', $participants[3]->id, 'failed')
            ->call('record', $participants[4]->id, 'failed')
            ->assertSee('60%')->assertSee('40%')
            ->call('publish');
        $this->assertSame(5, $exam->participants()->whereNotNull('published_at')->count());
        $this->assertDatabaseCount('sms_messages', 0);
    }

    public function test_sms_is_deduplicated_queued_and_gateway_failure_is_not_reported_as_sent(): void
    {
        Queue::fake();
        $student = $this->student();
        $service = app(SmsService::class);
        $first = $service->queue($student, 'Hello', 'trial', 'trial:one');
        $again = $service->queue($student, 'Hello', 'trial', 'trial:one');
        $this->assertSame($first->id, $again->id);
        Queue::assertPushed(SendSmsMessage::class, 1);

        SystemSetting::create(['school_name' => 'Test School', 'sms_endpoint' => 'https://sms.example.test/send', 'sms_api_token' => 'secret']);
        Http::fake(['sms.example.test/*' => Http::response(['error' => 'rejected'], 422)]);
        (new SendSmsMessage($first->id))->handle();
        $this->assertDatabaseHas('sms_messages', ['id' => $first->id, 'status' => 'failed']);
    }

    public function test_trial_day_dashboard_is_owner_only(): void
    {
        $coach = User::factory()->create(['is_active' => true]);
        $coach->assignRole(Role::findByName('Coach', 'web'));
        Livewire::actingAs($coach)->test(Day::class)->assertForbidden();
    }

    private function owner(): User
    {
        $owner = User::factory()->create();
        $owner->assignRole(Role::findByName('Owner', 'web'));
        return $owner;
    }

    private function student(): Student
    {
        return Student::create([
            'student_number' => 'DS-'.Str::upper(Str::random(10)), 'full_name' => 'Exam Student',
            'address' => 'Address', 'nic_number' => 'NIC-'.Str::upper(Str::random(12)),
            'date_of_birth' => '2000-01-01', 'contact_number' => '0771122334', 'status' => 'active',
        ]);
    }
}
