<?php

namespace Tests\Feature;

use App\Livewire\Admin\Students\Create;
use App\Livewire\Admin\Students\Edit;
use App\Livewire\Admin\Students\Index;
use App\Models\Student;
use App\Models\StudentPayment;
use App\Models\StudentPaymentInstallment;
use App\Models\StudentPaymentPlan;
use App\Models\StudentVehicleCategory;
use App\Models\TrainingCoachAssignment;
use App\Models\TrainingSession;
use App\Models\Trial;
use App\Models\TrialCategoryResult;
use App\Models\TrialParticipant;
use App\Models\TrialResultHistory;
use App\Models\User;
use App\Models\VehicleCategory;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Role $ownerRole;

    protected Role $coachRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->seed(RolePermissionSeeder::class);

        $this->ownerRole = Role::findByName('Owner', 'web');
        $this->coachRole = Role::findByName('Coach', 'web');
    }

    public function test_owner_can_register_student_with_unique_number_and_enrollment_snapshots(): void
    {
        Storage::fake('local');
        $owner = $this->makeOwner();
        $categoryA = $this->makeCategory(['category_code' => 'A1', 'price' => 10000, 'training_hours' => 12.5]);
        $categoryB = $this->makeCategory(['category_code' => 'B', 'price' => 25000, 'training_hours' => 20]);

        $component = Livewire::actingAs($owner)
            ->test(Create::class)
            ->set('full_name', 'Test Student')
            ->set('address', '12 Main Street')
            ->set('nic_number', '200001011234')
            ->set('date_of_birth', '2000-01-01')
            ->set('contact_number', '0771234567')
            ->set('selectedCategoryIds', [$categoryA->id, $categoryB->id])
            ->set('profilePhoto', $this->fakePngUpload())
            ->set('medicalReport', $this->fakePngUpload())
            ->set('medicalReportReference', 'MED-REF-2026-01')
            ->call('registerStudent');

        $student = Student::query()->where('nic_number', '200001011234')->firstOrFail();

        $component->assertRedirect(route('admin.students.view', $student));
        $this->assertSame(sprintf('DS-%s-%04d', now()->format('Y'), $student->id), $student->student_number);
        $this->assertDatabaseHas('student_vehicle_categories', [
            'student_id' => $student->id,
            'vehicle_category_id' => $categoryA->id,
            'agreed_fee' => '10000.00',
            'required_training_hours' => '12.50',
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('student_vehicle_categories', [
            'student_id' => $student->id,
            'vehicle_category_id' => $categoryB->id,
            'agreed_fee' => '25000.00',
            'required_training_hours' => '20.00',
            'status' => 'active',
        ]);
        $this->assertNotNull($student->medical_report_path);
        $this->assertNotNull($student->profile_photo_path);
        $this->assertSame('MED-REF-2026-01', $student->medical_report_reference);
        $this->assertStringStartsWith('student-photos/', $student->profile_photo_path);
        $this->assertStringStartsWith('medical-reports/', $student->medical_report_path);
        Storage::disk('local')->assertExists($student->medical_report_path);
        Storage::disk('local')->assertExists($student->profile_photo_path);

        $auditEntry = \App\Models\AuditLog::query()->where('related_type', 'Student')->where('related_id', $student->id)->firstOrFail();
        $this->assertArrayNotHasKey('profile_photo_path', $auditEntry->new_values);
        $this->assertArrayNotHasKey('medical_report_path', $auditEntry->new_values);
        $this->assertArrayNotHasKey('medical_report_reference', $auditEntry->new_values);
    }

    public function test_registration_rejects_duplicate_nic(): void
    {
        $owner = $this->makeOwner();
        $activeCategory = $this->makeCategory();
        $this->makeStudent(['nic_number' => '200001011234']);

        Livewire::actingAs($owner)
            ->test(Create::class)
            ->set('full_name', 'Another Student')
            ->set('address', 'Address')
            ->set('nic_number', '200001011234')
            ->set('date_of_birth', '2000-01-01')
            ->set('contact_number', '0771111111')
            ->set('selectedCategoryIds', [$activeCategory->id])
            ->call('registerStudent')
            ->assertHasErrors(['nic_number' => 'unique']);
    }

    public function test_registration_rejects_an_inactive_category(): void
    {
        $owner = $this->makeOwner();
        $inactiveCategory = $this->makeCategory(['is_active' => false]);

        Livewire::actingAs($owner)
            ->test(Create::class)
            ->set('full_name', 'Another Student')
            ->set('address', 'Address')
            ->set('nic_number', '200001011234')
            ->set('date_of_birth', '2000-01-01')
            ->set('contact_number', '0771111111')
            ->set('selectedCategoryIds', [$inactiveCategory->id])
            ->call('registerStudent')
            ->assertHasErrors(['selectedCategoryIds']);
    }

    public function test_medical_report_rejects_non_image_uploads(): void
    {
        $owner = $this->makeOwner();
        $category = $this->makeCategory();

        Livewire::actingAs($owner)
            ->test(Create::class)
            ->set('full_name', 'Another Student')
            ->set('address', 'Address')
            ->set('nic_number', '200001011234')
            ->set('date_of_birth', '2000-01-01')
            ->set('contact_number', '0771111111')
            ->set('selectedCategoryIds', [$category->id])
            ->set('medicalReport', UploadedFile::fake()->create('report.pdf', 20, 'application/pdf'))
            ->call('registerStudent')
            ->assertHasErrors(['medicalReport']);
    }

    public function test_medical_report_enforces_the_five_megabyte_size_limit(): void
    {
        $owner = $this->makeOwner();
        $category = $this->makeCategory();
        $oversizedImage = $this->fakePngUpload()->size(5121);

        Livewire::actingAs($owner)
            ->test(Create::class)
            ->set('full_name', 'Another Student')
            ->set('address', 'Address')
            ->set('nic_number', '200001011234')
            ->set('date_of_birth', '2000-01-01')
            ->set('contact_number', '0771111111')
            ->set('selectedCategoryIds', [$category->id])
            ->set('medicalReport', $oversizedImage)
            ->call('registerStudent')
            ->assertHasErrors(['medicalReport' => 'max']);
    }

    public function test_student_photo_rejects_invalid_types_and_files_over_five_megabytes(): void
    {
        $owner = $this->makeOwner();
        $category = $this->makeCategory();

        $base = Livewire::actingAs($owner)->test(Create::class)
            ->set('full_name', 'Photo Student')->set('address', 'Address')->set('nic_number', 'PHOTO-NIC')
            ->set('date_of_birth', '2000-01-01')->set('contact_number', '0771111111')
            ->set('selectedCategoryIds', [$category->id]);

        $base->set('profilePhoto', UploadedFile::fake()->create('profile.pdf', 20, 'application/pdf'))
            ->call('registerStudent')->assertHasErrors(['profilePhoto']);

        Livewire::actingAs($owner)->test(Create::class)
            ->set('full_name', 'Photo Student')->set('address', 'Address')->set('nic_number', 'PHOTO-NIC')
            ->set('date_of_birth', '2000-01-01')->set('contact_number', '0771111111')
            ->set('selectedCategoryIds', [$category->id])
            ->set('profilePhoto', $this->fakePngUpload()->size(5121))
            ->call('registerStudent')->assertHasErrors(['profilePhoto' => 'max']);
    }

    public function test_edit_replaces_private_photo_and_report_after_save(): void
    {
        Storage::fake('local');
        $owner = $this->makeOwner();
        $student = $this->makeStudent();
        $category = $this->makeCategory();
        $student->vehicleCategories()->attach($category->id, ['agreed_fee' => 1000, 'required_training_hours' => 10, 'status' => 'active']);
        $oldPhoto = $this->fakePngUpload()->store('student-photos', 'local');
        $oldReport = $this->fakePngUpload()->store('medical-reports', 'local');
        $student->update(['profile_photo_path' => $oldPhoto, 'medical_report_path' => $oldReport, 'medical_report_reference' => 'OLD-REF']);

        Livewire::actingAs($owner)->test(Edit::class, ['student' => $student])
            ->set('profilePhoto', $this->fakePngUpload())
            ->set('medicalReport', $this->fakePngUpload())
            ->set('medicalReportReference', 'NEW-REF')
            ->call('updateStudent');

        $student->refresh();
        $this->assertNotSame($oldPhoto, $student->profile_photo_path);
        $this->assertNotSame($oldReport, $student->medical_report_path);
        $this->assertSame('NEW-REF', $student->medical_report_reference);
        Storage::disk('local')->assertMissing($oldPhoto);
        Storage::disk('local')->assertMissing($oldReport);
        Storage::disk('local')->assertExists($student->profile_photo_path);
        Storage::disk('local')->assertExists($student->medical_report_path);
    }

    public function test_edit_removes_photo_and_report_only_when_saved(): void
    {
        Storage::fake('local');
        $owner = $this->makeOwner();
        $student = $this->makeStudent();
        $photo = $this->fakePngUpload()->store('student-photos', 'local');
        $report = $this->fakePngUpload()->store('medical-reports', 'local');
        $student->update(['profile_photo_path' => $photo, 'medical_report_path' => $report, 'medical_report_reference' => 'REF-123']);

        $component = Livewire::actingAs($owner)->test(Edit::class, ['student' => $student])
            ->call('markProfilePhotoForRemoval')
            ->call('markMedicalReportForRemoval');

        Storage::disk('local')->assertExists($photo);
        Storage::disk('local')->assertExists($report);

        $component->call('updateStudent');

        $student->refresh();
        $this->assertNull($student->profile_photo_path);
        $this->assertNull($student->medical_report_path);
        $this->assertNull($student->medical_report_reference);
        Storage::disk('local')->assertMissing($photo);
        Storage::disk('local')->assertMissing($report);
    }

    public function test_failed_edit_keeps_old_files_and_cleans_new_files(): void
    {
        Storage::fake('local');
        $owner = $this->makeOwner();
        $student = $this->makeStudent();
        $category = $this->makeCategory(['is_active' => false]);
        $oldPhoto = $this->fakePngUpload()->store('student-photos', 'local');
        $student->update(['profile_photo_path' => $oldPhoto]);

        Livewire::actingAs($owner)->test(Edit::class, ['student' => $student])
            ->set('profilePhoto', $this->fakePngUpload())
            ->set('selectedCategoryIds', [$category->id])
            ->call('updateStudent')->assertHasErrors(['selectedCategoryIds']);

        $student->refresh();
        $this->assertSame($oldPhoto, $student->profile_photo_path);
        Storage::disk('local')->assertExists($oldPhoto);
        $this->assertCount(1, Storage::disk('local')->allFiles('student-photos'));
    }

    public function test_registration_summary_calculates_fee_and_training_totals(): void
    {
        $owner = $this->makeOwner();
        $categoryA = $this->makeCategory(['category_code' => 'A1', 'price' => 10000, 'training_hours' => 12.5]);
        $categoryB = $this->makeCategory(['category_code' => 'B', 'price' => 25000, 'training_hours' => 20]);

        Livewire::actingAs($owner)
            ->test(Create::class)
            ->set('selectedCategoryIds', [$categoryA->id, $categoryB->id])
            ->assertSee('35,000.00')
            ->assertSee('32.50 hours');
    }

    public function test_edit_adds_and_removes_categories_without_changing_historical_snapshots(): void
    {
        $owner = $this->makeOwner();
        $originalCategory = $this->makeCategory(['category_code' => 'A1', 'price' => 10000, 'training_hours' => 12]);
        $newCategory = $this->makeCategory(['category_code' => 'B', 'price' => 25000, 'training_hours' => 20]);
        $student = $this->makeStudent();
        $student->vehicleCategories()->attach($originalCategory->id, [
            'agreed_fee' => '9000.00',
            'required_training_hours' => '10.00',
            'status' => 'active',
        ]);

        $originalCategory->update(['price' => 50000, 'training_hours' => 30]);

        Livewire::actingAs($owner)
            ->test(Edit::class, ['student' => $student])
            ->set('selectedCategoryIds', [$originalCategory->id, $newCategory->id])
            ->call('updateStudent');

        $this->assertDatabaseHas('student_vehicle_categories', [
            'student_id' => $student->id,
            'vehicle_category_id' => $originalCategory->id,
            'agreed_fee' => '9000.00',
            'required_training_hours' => '10.00',
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('student_vehicle_categories', [
            'student_id' => $student->id,
            'vehicle_category_id' => $newCategory->id,
            'agreed_fee' => '25000.00',
            'required_training_hours' => '20.00',
            'status' => 'active',
        ]);

        Livewire::actingAs($owner)
            ->test(Edit::class, ['student' => $student->fresh()])
            ->set('selectedCategoryIds', [$originalCategory->id])
            ->call('updateStudent');

        $this->assertDatabaseHas('student_vehicle_categories', [
            'student_id' => $student->id,
            'vehicle_category_id' => $newCategory->id,
            'agreed_fee' => '25000.00',
            'required_training_hours' => '20.00',
            'status' => 'inactive',
        ]);
    }

    public function test_edit_rejects_duplicate_nic(): void
    {
        $owner = $this->makeOwner();
        $student = $this->makeStudent();
        $otherStudent = $this->makeStudent();

        Livewire::actingAs($owner)
            ->test(Edit::class, ['student' => $student])
            ->set('nic_number', $otherStudent->nic_number)
            ->call('updateStudent')
            ->assertHasErrors(['nic_number' => 'unique']);
    }

    public function test_edit_rejects_new_inactive_category_assignment(): void
    {
        $owner = $this->makeOwner();
        $student = $this->makeStudent();
        $inactiveCategory = $this->makeCategory(['is_active' => false]);

        Livewire::actingAs($owner)
            ->test(Edit::class, ['student' => $student])
            ->set('selectedCategoryIds', [$inactiveCategory->id])
            ->call('updateStudent')
            ->assertHasErrors(['selectedCategoryIds']);
    }

    public function test_student_list_search_category_filter_and_pagination(): void
    {
        $owner = $this->makeOwner();
        $category = $this->makeCategory(['category_code' => 'CAR']);
        $otherCategory = $this->makeCategory(['category_code' => 'BIKE']);

        $searchStudent = $this->makeStudent(['student_number' => 'DS-2026-SEARCH', 'full_name' => 'Search Target']);
        $searchStudent->vehicleCategories()->attach($category->id, ['agreed_fee' => 100, 'required_training_hours' => 5, 'status' => 'active']);
        $otherStudent = $this->makeStudent(['student_number' => 'DS-2026-OTHER', 'full_name' => 'Other Target']);
        $otherStudent->vehicleCategories()->attach($otherCategory->id, ['agreed_fee' => 100, 'required_training_hours' => 5, 'status' => 'active']);

        $component = Livewire::actingAs($owner)->test(Index::class)
            ->set('search', 'SEARCH')
            ->assertSee('Search Target')
            ->assertDontSee('Other Target');

        $component->set('search', '')
            ->set('vehicleCategoryFilter', (string) $category->id)
            ->assertSee('Search Target')
            ->assertDontSee('Other Target');

        $inactiveStudent = $this->makeStudent([
            'student_number' => 'DS-2026-INACTIVE',
            'full_name' => 'Inactive Target',
            'status' => Student::STATUS_INACTIVE,
        ]);
        $inactiveStudent->vehicleCategories()->attach($category->id, ['agreed_fee' => 100, 'required_training_hours' => 5, 'status' => 'active']);

        $component->set('vehicleCategoryFilter', '')
            ->set('statusFilter', 'inactive')
            ->assertSee('Inactive Target')
            ->assertDontSee('Search Target')
            ->assertSee('Inactive Students');

        for ($number = 1; $number <= 11; $number++) {
            $this->makeStudent(['student_number' => sprintf('DS-2026-P%02d', $number)]);
        }

        Livewire::actingAs($owner)->test(Index::class)
            ->call('gotoPage', 2)
            ->assertSee('DS-2026-P01')
            ->assertDontSee('DS-2026-P11');
    }

    public function test_student_profile_and_private_medical_report_require_owner_permissions(): void
    {
        Storage::fake('local');
        $owner = $this->makeOwner();
        $student = $this->makeStudent();
        $category = $this->makeCategory(['category_code' => 'PROFILE', 'price' => 12500, 'training_hours' => 7.5]);
        $student->vehicleCategories()->attach($category->id, [
            'agreed_fee' => '12000.00',
            'required_training_hours' => '7.00',
            'status' => 'active',
        ]);
        $student->profile_photo_path = $this->fakePngUpload()->store('student-photos', 'local');
        $student->medical_report_path = $this->fakePngUpload()->store('medical-reports', 'local');
        $student->medical_report_reference = 'MED-SECURE-77';
        $student->save();

        $this->actingAs($owner)
            ->get(route('admin.students.view', $student))
            ->assertOk()
            ->assertSee($student->student_number)
            ->assertSee($student->full_name)
            ->assertSee($student->nic_number)
            ->assertSee($student->contact_number)
            ->assertSee($category->category_code)
            ->assertSee('12,000.00')
            ->assertSee('7.00 hrs')
            ->assertSee('Medical Report')
            ->assertSee(route('admin.students.medical-report', $student))
            ->assertSee(route('admin.students.photo', $student))
            ->assertSee('MED-SECURE-77');

        $this->actingAs($owner)
            ->get(route('admin.students.medical-report', $student))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->actingAs($owner)
            ->get(route('admin.students.photo', $student))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $coach = User::factory()->create();
        $coach->assignRole($this->coachRole);

        $this->actingAs($coach)
            ->get(route('admin.students.medical-report', $student))
            ->assertForbidden();

        $this->actingAs($coach)
            ->get(route('admin.students.photo', $student))
            ->assertForbidden();
    }

    public function test_owner_can_change_student_status_without_deleting_record(): void
    {
        $owner = $this->makeOwner();
        $student = $this->makeStudent();

        Livewire::actingAs($owner)->test(Index::class)->call('toggleStatus', $student->id);

        $this->assertDatabaseHas('students', ['id' => $student->id, 'status' => 'inactive']);
        $this->assertSame(1, Student::query()->count());
    }

    /** @dataProvider studentDeletionHistoryCases */
    public function test_owner_can_permanently_delete_student_and_only_owned_history(string $historyCase): void
    {
        Storage::fake('local');
        $owner = $this->makeOwner();
        $category = $this->makeCategory();
        $student = $this->makeStudent();
        $otherStudent = $this->makeStudent();
        $otherStudent->vehicleCategories()->attach($category->id, [
            'agreed_fee' => 800, 'required_training_hours' => 8, 'status' => 'active',
        ]);
        $otherEnrollment = StudentVehicleCategory::query()->where('student_id', $otherStudent->id)->firstOrFail();
        $sharedPhoto = $this->fakePngUpload()->store('student-photos', 'local');
        $medicalReport = $this->fakePngUpload()->store('medical-reports', 'local');
        $student->update(['profile_photo_path' => $sharedPhoto, 'medical_report_path' => $medicalReport]);
        $otherStudent->update(['profile_photo_path' => $sharedPhoto]);

        $trial = null;
        $this->createStudentHistory($historyCase, $student, $category, $owner, $trial);

        $component = Livewire::actingAs($owner)->test(Index::class)
            ->call('askToDeleteStudent', $student->id)
            ->assertSee('Permanently Delete Student?')
            ->assertSee('This action cannot be undone.')
            ->assertSee($student->full_name)
            ->assertSee($student->student_number)
            ->assertSee('No, Cancel')
            ->assertSee('Yes, Permanently Delete');

        $this->assertDatabaseHas('students', ['id' => $student->id]);
        $component->call('confirmDeleteStudent')->assertHasNoErrors();

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        // A repeated/double submission has no locked target ID and cannot invoke the deletion again.
        $component->call('confirmDeleteStudent')->assertHasErrors(['studentBeingDeleted']);
        $this->assertDatabaseHas('students', ['id' => $otherStudent->id]);
        $this->assertDatabaseHas('student_vehicle_categories', ['id' => $otherEnrollment->id, 'student_id' => $otherStudent->id]);
        $this->assertDatabaseHas('vehicle_categories', ['id' => $category->id]);
        $this->assertSame(0, StudentVehicleCategory::query()->where('student_id', $student->id)->count());
        $this->assertSame(0, StudentPaymentPlan::query()->where('student_id', $student->id)->count());
        $this->assertSame(0, StudentPayment::query()->where('student_id', $student->id)->count());
        $this->assertSame(0, TrialParticipant::query()->where('student_id', $student->id)->count());
        Storage::disk('local')->assertExists($sharedPhoto);
        Storage::disk('local')->assertMissing($medicalReport);

        if ($historyCase === 'all' || $historyCase === 'training') {
            $this->assertSame(0, TrainingSession::query()->count());
            $this->assertSame(0, TrainingCoachAssignment::query()->count());
        }
        if ($historyCase === 'all' || $historyCase === 'trial') {
            $this->assertSame(0, TrialCategoryResult::query()->count());
            $this->assertSame(0, TrialResultHistory::query()->count());
            $this->assertNotNull($trial);
            $this->assertDatabaseHas('trials', ['id' => $trial->id]);
        }
        if ($historyCase === 'all' || $historyCase === 'payment') {
            $this->assertSame(0, StudentPaymentInstallment::query()->count());
        }
    }

    public static function studentDeletionHistoryCases(): array
    {
        return [
            'without history' => ['none'],
            'with enrollment' => ['enrollment'],
            'with payment history' => ['payment'],
            'with training history' => ['training'],
            'with trial history' => ['trial'],
            'with all supported histories' => ['all'],
        ];
    }

    public function test_no_cancel_closes_student_deletion_modal_without_deleting_records(): void
    {
        $owner = $this->makeOwner();
        $category = $this->makeCategory();
        $student = $this->makeStudent();
        $student->vehicleCategories()->attach($category->id, [
            'agreed_fee' => 1000, 'required_training_hours' => 10, 'status' => 'active',
        ]);

        Livewire::actingAs($owner)->test(Index::class)
            ->call('askToDeleteStudent', $student->id)
            ->assertSee('Permanently Delete Student?')
            ->call('cancelStudentDeletion')
            ->assertDontSee('Permanently Delete Student?');

        $this->assertDatabaseHas('students', ['id' => $student->id]);
        $this->assertDatabaseHas('student_vehicle_categories', ['student_id' => $student->id]);
    }

    private function createStudentHistory(string $historyCase, Student $student, VehicleCategory $category, User $owner, ?Trial &$trial): void
    {
        $needsEnrollment = in_array($historyCase, ['enrollment', 'training', 'trial', 'all'], true);
        $enrollment = null;
        if ($needsEnrollment) {
            $student->vehicleCategories()->attach($category->id, [
                'agreed_fee' => 1000, 'required_training_hours' => 10, 'status' => 'active',
            ]);
            $enrollment = StudentVehicleCategory::query()->where('student_id', $student->id)->firstOrFail();
        }

        if (in_array($historyCase, ['payment', 'all'], true)) {
            $plan = StudentPaymentPlan::query()->create([
                'student_id' => $student->id, 'total_agreed_fee' => 1000, 'plan_type' => StudentPaymentPlan::TYPE_TWO_INSTALLMENTS,
                'number_of_installments' => 2, 'total_amount_paid' => 100, 'outstanding_balance' => 900,
                'payment_status' => StudentPaymentPlan::STATUS_PARTIALLY_PAID,
            ]);
            StudentPaymentInstallment::query()->create(['payment_plan_id' => $plan->id, 'installment_number' => 1, 'planned_amount' => 500]);
            StudentPayment::query()->create([
                'student_id' => $student->id, 'payment_plan_id' => $plan->id, 'receipt_number' => 'RCPT-'.Str::upper(Str::random(12)),
                'amount' => 100, 'payment_date' => today(), 'payment_method' => 'cash', 'received_by' => $owner->id,
            ]);
        }

        if (in_array($historyCase, ['training', 'all'], true)) {
            $coach = User::factory()->create();
            $assignment = TrainingCoachAssignment::query()->create([
                'student_vehicle_category_id' => $enrollment->id, 'coach_id' => $coach->id, 'assigned_by' => $owner->id,
                'status' => 'active', 'assigned_at' => now(),
            ]);
            TrainingSession::query()->create([
                'student_vehicle_category_id' => $enrollment->id, 'coach_id' => $coach->id, 'coach_assignment_id' => $assignment->id,
                'training_date' => today(), 'duration_minutes' => 60, 'status' => 'completed',
            ]);
        }

        if (in_array($historyCase, ['trial', 'all'], true)) {
            $trial = Trial::query()->create([
                'trial_number' => 'TR-'.Str::upper(Str::random(12)), 'trial_date' => today(), 'location' => 'Test Centre',
                'status' => Trial::STATUS_COMPLETED, 'created_by' => $owner->id,
            ]);
            $participant = TrialParticipant::query()->create([
                'trial_id' => $trial->id, 'student_id' => $student->id, 'status' => 'completed',
            ]);
            $result = TrialCategoryResult::query()->create([
                'trial_participant_id' => $participant->id, 'student_vehicle_category_id' => $enrollment->id,
                'result' => TrialCategoryResult::RESULT_PASSED, 'recorded_by' => $owner->id, 'recorded_at' => now(),
            ]);
            TrialResultHistory::query()->create([
                'trial_category_result_id' => $result->id, 'previous_result' => null,
                'new_result' => TrialCategoryResult::RESULT_PASSED, 'changed_by' => $owner->id, 'recorded_at' => now(),
            ]);
        }
    }

    public function test_student_deletion_requires_owner_permission_on_every_livewire_action(): void
    {
        $owner = $this->makeOwner();
        $student = $this->makeStudent();
        $coach = User::factory()->create();
        $coach->assignRole($this->coachRole);

        Livewire::actingAs($coach)->test(Index::class)->assertForbidden();
        $this->ownerRole->revokePermissionTo('students.delete');
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Livewire::actingAs($owner)->test(Index::class)
            ->call('askToDeleteStudent', $student->id)->assertForbidden();
        Livewire::actingAs($owner)->test(Index::class)
            ->call('confirmDeleteStudent')->assertForbidden();
        $this->assertDatabaseHas('students', ['id' => $student->id]);
    }

    public function test_coach_cannot_access_student_management_pages(): void
    {
        $coach = User::factory()->create();
        $coach->assignRole($this->coachRole);

        $this->actingAs($coach)->get(route('admin.students.index'))->assertForbidden();
        $this->actingAs($coach)->get(route('admin.students.create'))->assertForbidden();
    }

    private function makeOwner(): User
    {
        $owner = User::factory()->create();
        $owner->assignRole($this->ownerRole);

        return $owner;
    }

    private function fakePngUpload(): File
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/+S8AAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent('medical.png', $png ?: '');
    }

    /** @param array<string, mixed> $attributes */
    private function makeCategory(array $attributes = []): VehicleCategory
    {
        return VehicleCategory::create(array_merge([
            'category_code' => 'CAT'.Str::upper(Str::random(5)),
            'category_name' => 'Test Category',
            'description' => null,
            'training_hours' => 10,
            'price' => 1000,
            'is_active' => true,
        ], $attributes));
    }

    /** @param array<string, mixed> $attributes */
    private function makeStudent(array $attributes = []): Student
    {
        return Student::create(array_merge([
            'student_number' => 'TEST-'.Str::upper(Str::random(20)),
            'full_name' => 'Test Student',
            'address' => 'Test address',
            'nic_number' => 'NIC-'.Str::upper(Str::random(16)),
            'date_of_birth' => '2000-01-01',
            'contact_number' => '0770000000',
            'medical_report_path' => null,
            'status' => Student::STATUS_ACTIVE,
        ], $attributes));
    }
}
