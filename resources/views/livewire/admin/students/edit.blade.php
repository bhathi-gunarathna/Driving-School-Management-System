<div class="space-y-6">
    <x-ui.page-header
        title="Edit Student"
        :description="'Update ' . $student->full_name . ' · ' . $student->student_number"
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Students', 'url' => route('admin.students.index')],
            ['label' => $student->full_name, 'url' => route('admin.students.view', $student)],
            ['label' => 'Edit'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.students.view', $student) }}" class="saas-btn-secondary">Back to Profile</a>
        </x-slot:actions>
    </x-ui.page-header>

    <form wire:submit="updateStudent" class="space-y-6">
        <section class="saas-card overflow-hidden">
            <div class="saas-card-header">
                <h2 class="text-base font-bold text-slate-900">Personal Information</h2>
            </div>
            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
                <div>
                    <label for="edit-student-name" class="saas-label">Full name <span class="text-red-500">*</span></label>
                    <input id="edit-student-name" type="text" wire:model="full_name" maxlength="255" required class="saas-input">
                    @error('full_name')<p class="saas-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="edit-student-nic" class="saas-label">NIC number <span class="text-red-500">*</span></label>
                    <input id="edit-student-nic" type="text" wire:model="nic_number" maxlength="30" required class="saas-input uppercase">
                    @error('nic_number')<p class="saas-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="edit-student-dob" class="saas-label">Date of birth <span class="text-red-500">*</span></label>
                    <input id="edit-student-dob" type="date" wire:model="date_of_birth" max="{{ now()->subDay()->toDateString() }}" required class="saas-input">
                    @error('date_of_birth')<p class="saas-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="edit-student-contact" class="saas-label">Contact number <span class="text-red-500">*</span></label>
                    <input id="edit-student-contact" type="tel" wire:model="contact_number" maxlength="25" required class="saas-input">
                    @error('contact_number')<p class="saas-error">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="edit-student-address" class="saas-label">Address <span class="text-red-500">*</span></label>
                    <textarea id="edit-student-address" wire:model="address" rows="3" maxlength="5000" required class="saas-textarea"></textarea>
                    @error('address')<p class="saas-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    @include('livewire.admin.students._private-image-upload', [
                        'field' => 'profilePhoto',
                        'title' => 'Student Profile Photo',
                        'description' => 'Replace or remove the student portrait. On supported mobile devices, the file picker can open the camera.',
                        'temporaryUpload' => $profilePhoto,
                        'currentUrl' => $student->profile_photo_path && ! $removeProfilePhoto ? route('admin.students.photo', $student) : null,
                        'removeAction' => 'markProfilePhotoForRemoval',
                        'undoAction' => 'undoProfilePhotoRemoval',
                        'removePending' => $removeProfilePhoto,
                    ])
                </div>
                <div class="space-y-4">
                    @include('livewire.admin.students._private-image-upload', [
                        'field' => 'medicalReport',
                        'title' => 'Medical Report',
                        'description' => 'Replace or remove the medical report image. It remains private and is available only to authorized Owners.',
                        'temporaryUpload' => $medicalReport,
                        'currentUrl' => $student->medical_report_path && ! $removeMedicalReport ? route('admin.students.medical-report', $student) : null,
                        'removeAction' => 'markMedicalReportForRemoval',
                        'undoAction' => 'undoMedicalReportRemoval',
                        'removePending' => $removeMedicalReport,
                    ])
                    <div>
                        <label for="edit-medical-report-reference" class="saas-label">Medical report reference <span class="font-normal text-slate-400">(optional)</span></label>
                        <input id="edit-medical-report-reference" type="text" wire:model="medicalReportReference" maxlength="100" class="saas-input" placeholder="Enter the report reference number">
                        @error('medicalReportReference')<p class="saas-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </section>

        <section class="saas-card overflow-hidden">
            <div class="saas-card-header">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Vehicle Category Enrollments</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Existing agreed fees and hours stay unchanged. Only active categories can be newly added.</p>
                </div>
            </div>
            <div class="p-6">
                @if ($categories->isEmpty())
                    <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-600">No active categories are available to add. Existing enrollment history is preserved below on the profile.</p>
                @else
                    <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
                        @foreach ($categories as $category)
                            @php($enrollment = $existingEnrollments->get($category->id))
                            <label wire:key="edit-category-{{ $category->id }}" class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-blue-300 hover:bg-blue-50/40">
                                <input type="checkbox" wire:model.live="selectedCategoryIds" value="{{ $category->id }}" class="mt-1 h-4 w-4 rounded border-slate-300 text-[#2563EB] focus:ring-[#2563EB]">
                                <span class="min-w-0 flex-1">
                                    <span class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-[#172554]">{{ $category->category_code }}</span>
                                        <span class="text-sm font-semibold text-slate-800">{{ $category->category_name }}</span>
                                        @if (!$category->is_active)
                                            <x-ui.badge variant="warning" size="xs">Inactive category &middot; existing enrollment</x-ui.badge>
                                        @endif
                                    </span>
                                    <span class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-500">
                                        <span>Fee: {{ number_format((float) ($enrollment?->pivot->agreed_fee ?? $category->price), 2) }}</span>
                                        <span>Training: {{ number_format((float) ($enrollment?->pivot->required_training_hours ?? $category->training_hours), 2) }} hrs</span>
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('selectedCategoryIds')<p class="saas-error">{{ $message }}</p>@enderror
                @error('selectedCategoryIds.*')<p class="saas-error">{{ $message }}</p>@enderror
            </div>
            <div class="border-t border-slate-100 bg-[#f0f5ff]/70 p-6">
                <h3 class="text-sm font-bold text-[#172554]">Active Enrollment Summary</h3>
                @if ($selectedCategories->isEmpty())
                    <p class="mt-2 text-sm text-slate-500">No active categories selected. Previous assignments remain in the student’s history.</p>
                @else
                    <ul class="mt-3 space-y-2">
                        @foreach ($selectedCategories as $category)
                            <li wire:key="edit-summary-{{ $category['id'] }}" class="flex flex-col justify-between gap-1 text-sm sm:flex-row">
                                <span class="font-semibold text-slate-800">{{ $category['code'] }} — {{ $category['name'] }}</span>
                                <span class="tabular-nums text-slate-600">{{ number_format((float) $category['fee'], 2) }} &middot; {{ number_format((float) $category['hours'], 2) }} hrs</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-4 grid grid-cols-1 gap-4 border-t border-blue-200/70 pt-4 sm:grid-cols-2">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Total Agreed Course Fee</p>
                            <p class="mt-1 text-lg font-bold tabular-nums text-[#172554]">{{ $totalCourseFee }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Total Required Training</p>
                            <p class="mt-1 text-lg font-bold tabular-nums text-[#172554]">{{ $totalTrainingHours }} hours</p>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <section class="saas-card p-6">
            <h2 class="mb-4 text-base font-bold text-slate-900">Student Status</h2>
            <label for="student-status-edit" class="saas-label">Account status</label>
            <select id="student-status-edit" wire:model="status" class="saas-select sm:max-w-xs">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
            @error('status')<p class="saas-error">{{ $message }}</p>@enderror
        </section>

        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('admin.students.view', $student) }}" class="saas-btn-secondary">Cancel</a>
            <button type="submit" wire:loading.attr="disabled" wire:target="updateStudent,profilePhoto,medicalReport" class="saas-btn-primary">
                <span wire:loading.remove wire:target="updateStudent">Save Student</span>
                <span wire:loading wire:target="updateStudent">Saving…</span>
            </button>
        </div>
    </form>
</div>
