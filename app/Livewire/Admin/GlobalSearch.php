<?php

namespace App\Livewire\Admin;

use App\Models\Student;
use App\Models\StudentPayment;
use App\Models\Vehicle;
use Livewire\Component;

class GlobalSearch extends Component
{
    public string $query = '';

    public function clear(): void
    {
        $this->query = '';
    }

    public function render()
    {
        $user = auth()->user();
        $term = trim($this->query);
        $students = collect();
        $vehicles = collect();
        $payments = collect();

        if ($user?->hasRole('Owner') && mb_strlen($term) >= 2) {
            $like = '%' . $term . '%';

            if ($user->can('students.view_all')) {
                $students = Student::query()
                    ->where(function ($q) use ($like): void {
                        $q->where('full_name', 'like', $like)
                            ->orWhere('student_number', 'like', $like)
                            ->orWhere('nic_number', 'like', $like)
                            ->orWhere('contact_number', 'like', $like);
                    })
                    ->orderBy('full_name')
                    ->limit(5)
                    ->get(['id', 'full_name', 'student_number', 'contact_number', 'status']);
            }

            if ($user->can('vehicles.view')) {
                $vehicles = Vehicle::query()
                    ->where(function ($q) use ($like): void {
                        $q->where('registration_number', 'like', $like)
                            ->orWhere('brand', 'like', $like)
                            ->orWhere('model', 'like', $like);
                    })
                    ->orderBy('registration_number')
                    ->limit(5)
                    ->get(['id', 'registration_number', 'brand', 'model', 'status']);
            }

            if ($user->can('payments.view')) {
                $payments = StudentPayment::query()
                    ->with('student:id,full_name,student_number')
                    ->where('receipt_number', 'like', $like)
                    ->orderByDesc('payment_date')
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get(['id', 'student_id', 'receipt_number', 'amount', 'payment_date']);
            }
        }

        return view('livewire.admin.global-search', [
            'students' => $students,
            'vehicles' => $vehicles,
            'payments' => $payments,
            'hasQuery' => mb_strlen($term) >= 2,
        ]);
    }
}
