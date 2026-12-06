<?php

namespace App\Services;

use App\Models\Student;
use App\Models\TrialCategoryResult;
use App\Models\TrainingCoachAssignment;
use App\Models\TrainingSession;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class StudentDeletionService
{
    /**
     * Permanently remove a student and their owned relational history.
     * Returns any file cleanup errors after the database transaction commits.
     *
     * @return list<string>
     */
    public function delete(int $studentId): array
    {
        $filePaths = DB::transaction(function () use ($studentId): array {
            $student = Student::query()->lockForUpdate()->findOrFail($studentId);
            $studentId = (int) $student->getKey();

            $enrollmentIds = DB::table('student_vehicle_categories')
                ->where('student_id', $studentId)->lockForUpdate()->pluck('id');
            $participantIds = DB::table('trial_participants')
                ->where('student_id', $studentId)->lockForUpdate()->pluck('id');
            $paymentPlanIds = DB::table('student_payment_plans')
                ->where('student_id', $studentId)->lockForUpdate()->pluck('id');

            $assignmentIds = TrainingCoachAssignment::query()
                ->whereIn('student_vehicle_category_id', $enrollmentIds)->lockForUpdate()->pluck('id');

            $externalSessionsUseOwnedAssignments = TrainingSession::query()
                ->whereIn('coach_assignment_id', $assignmentIds)
                ->whereNotIn('student_vehicle_category_id', $enrollmentIds)
                ->exists();
            if ($externalSessionsUseOwnedAssignments) {
                throw new RuntimeException('Student deletion was stopped because a training session links this student’s assignment to another enrollment. Resolve the inconsistent relationship first.');
            }

            $resultIds = collect();
            if ($enrollmentIds->isNotEmpty() || $participantIds->isNotEmpty()) {
                $resultIds = TrialCategoryResult::query()
                    ->where(function ($query) use ($enrollmentIds, $participantIds): void {
                        if ($enrollmentIds->isNotEmpty()) $query->whereIn('student_vehicle_category_id', $enrollmentIds);
                        if ($participantIds->isNotEmpty()) {
                            $method = $enrollmentIds->isNotEmpty() ? 'orWhereIn' : 'whereIn';
                            $query->{$method}('trial_participant_id', $participantIds);
                        }
                    })
                    ->lockForUpdate()->pluck('id');
            }

            $mismatchedResult = TrialCategoryResult::query()->whereIn('id', $resultIds)
                ->where(function ($query) use ($studentId): void {
                    $query->whereHas('participant', fn ($participant) => $participant->where('student_id', '!=', $studentId))
                        ->orWhereHas('enrollment', fn ($enrollment) => $enrollment->where('student_id', '!=', $studentId));
                })->exists();
            if ($mismatchedResult) {
                throw new RuntimeException('Student deletion was stopped because a trial result links this student’s enrollment or participant to another student. Resolve the inconsistent relationship first.');
            }

            $mismatchedPayment = DB::table('student_payments')
                ->join('student_payment_plans', 'student_payment_plans.id', '=', 'student_payments.payment_plan_id')
                ->where(function ($query) use ($studentId): void {
                    $query->where(function ($planPayment) use ($studentId): void {
                        $planPayment->where('student_payment_plans.student_id', $studentId)
                            ->where('student_payments.student_id', '!=', $studentId);
                    })->orWhere(function ($studentPayment) use ($studentId): void {
                        $studentPayment->where('student_payments.student_id', $studentId)
                            ->where('student_payment_plans.student_id', '!=', $studentId);
                    });
                })
                ->exists();
            if ($mismatchedPayment) {
                throw new RuntimeException('Student deletion was stopped because a payment plan is linked to another student’s payment record. Resolve the inconsistent relationship first.');
            }

            $paths = array_values(array_filter([
                $student->profile_photo_path,
                $student->medical_report_path,
            ], fn ($path) => is_string($path) && $path !== ''));

            // Delete leaf rows first because all relevant foreign keys restrict deletion.
            if ($resultIds->isNotEmpty()) {
                DB::table('trial_result_histories')->whereIn('trial_category_result_id', $resultIds)->delete();
                DB::table('trial_category_results')->whereIn('id', $resultIds)->delete();
            }
            if ($enrollmentIds->isNotEmpty()) {
                DB::table('training_sessions')->whereIn('student_vehicle_category_id', $enrollmentIds)->delete();
                DB::table('training_coach_assignments')->whereIn('id', $assignmentIds)->delete();
            }
            if ($participantIds->isNotEmpty()) {
                DB::table('trial_participants')->whereIn('id', $participantIds)->delete();
            }
            if ($paymentPlanIds->isNotEmpty()) {
                DB::table('student_payment_installments')->whereIn('payment_plan_id', $paymentPlanIds)->delete();
                DB::table('student_payments')->whereIn('payment_plan_id', $paymentPlanIds)->delete();
            }
            DB::table('student_payments')->where('student_id', $studentId)->delete();
            DB::table('student_payment_plans')->whereIn('id', $paymentPlanIds)->delete();
            DB::table('student_vehicle_categories')->where('student_id', $studentId)->delete();

            // Audit logs intentionally remain; they are system-wide and have no student FK.
            $student->delete();

            return $paths;
        });

        $errors = [];
        foreach ($filePaths as $path) {
            $directory = str_starts_with($path, 'student-photos/') ? 'student-photos'
                : (str_starts_with($path, 'medical-reports/') ? 'medical-reports' : null);
            if ($directory === null
                || preg_match('/\\A'.preg_quote($directory, '/').'\\/[A-Za-z0-9._-]+\\z/D', $path) !== 1
                || str_contains(basename($path), '..')) {
                continue;
            }

            $stillReferenced = Student::query()
                ->where('profile_photo_path', $path)
                ->orWhere('medical_report_path', $path)
                ->exists();
            if ($stillReferenced) continue;

            try {
                if (! Storage::disk('local')->delete($path) && Storage::disk('local')->exists($path)) {
                    throw new RuntimeException('The file could not be removed.');
                }
            } catch (\Throwable $exception) {
                Log::error('Student file cleanup failed after student deletion.', [
                    'path' => $path,
                    'exception' => $exception::class,
                ]);
                $errors[] = $path;
            }
        }

        return $errors;
    }
}
