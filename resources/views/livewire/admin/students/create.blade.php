<div class="space-y-6">
    <x-ui.page-header
        title="Register Student"
        description="Add student details, upload documents, and select one or more active vehicle categories."
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Students', 'url' => route('admin.students.index')],
            ['label' => 'Register'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('admin.students.index') }}" class="saas-btn-secondary">Back to Students</a>
        </x-slot:actions>
    </x-ui.page-header>

    <form wire:submit="registerStudent" class="space-y-6">
        {{-- 1. Personal & Contact Information --}}
        <section class="saas-card overflow-hidden">
            <div class="saas-card-header">
                <div>
                    <h2 class="text-base font-bold text-slate-900">1. Personal &amp; Contact Information</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Required student identification and contact details.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
                <div>
                    <label for="student-full-name" class="saas-label">Full name <span class="text-red-500">*</span></label>
                    <input id="student-full-name" type="text" wire:model="full_name" autocomplete="name" maxlength="255" required placeholder="e.g. Kamal Perera" class="saas-input">
                    @error('full_name') <p class="saas-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="student-nic" class="saas-label">NIC number <span class="text-red-500">*</span></label>
                    <input id="student-nic" type="text" wire:model="nic_number" autocomplete="off" maxlength="30" required placeholder="e.g. 200012345678" class="saas-input uppercase">
                    @error('nic_number') <p class="saas-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="student-dob" class="saas-label">Date of birth <span class="text-red-500">*</span></label>
                    <input id="student-dob" type="date" wire:model="date_of_birth" max="{{ now()->subDay()->toDateString() }}" required class="saas-input">
                    @error('date_of_birth') <p class="saas-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="student-contact" class="saas-label">Contact number <span class="text-red-500">*</span></label>
                    <input id="student-contact" type="tel" wire:model="contact_number" autocomplete="tel" maxlength="25" required placeholder="e.g. 0771234567" class="saas-input">
                    @error('contact_number') <p class="saas-error">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="student-address" class="saas-label">Address <span class="text-red-500">*</span></label>
                    <textarea id="student-address" wire:model="address" rows="3" maxlength="5000" required placeholder="Enter residential address" class="saas-textarea"></textarea>
                    @error('address') <p class="saas-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        {{-- 2. Student Documents --}}
        <section class="saas-card overflow-hidden">
            <div class="saas-card-header">
                <div>
                    <h2 class="text-base font-bold text-slate-900">2. Student Documents</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Profile portrait and private medical report stored securely.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">
                <div>
                    @include('livewire.admin.students._private-image-upload', [
                        'field' => 'profilePhoto',
                        'title' => 'Student Profile Photo',
                        'description' => 'Add a student portrait. On supported mobile devices, the file picker can open the camera.',
                        'temporaryUpload' => $profilePhoto,
                    ])
                </div>
                <div class="space-y-4">
                    @include('livewire.admin.students._private-image-upload', [
                        'field' => 'medicalReport',
                        'title' => 'Medical Report',
                        'description' => 'Upload a clear image of the student’s medical report. This file is stored privately and only shown to authorized Owners.',
                        'temporaryUpload' => $medicalReport,
                    ])
                    <div>
                        <label for="medical-report-reference" class="saas-label">Medical report reference <span class="font-normal text-slate-400">(optional)</span></label>
                        <input id="medical-report-reference" type="text" wire:model="medicalReportReference" maxlength="100" class="saas-input" placeholder="Enter the report reference number">
                        @error('medicalReportReference')<p class="saas-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Vehicle Category Selection --}}
        <section class="saas-card overflow-hidden">
            <div class="saas-card-header">
                <div>
                    <h2 class="text-base font-bold text-slate-900">3. Vehicle Category Selection</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Only active categories are available for new enrollments.</p>
                </div>
            </div>
            <div class="p-6">
                @if ($categories->isEmpty())
                    <x-ui.alert variant="warning">There are no active categories available. Activate or create a vehicle category before registering this student.</x-ui.alert>
                @else
                    <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
                        @foreach ($categories as $category)
                            <label wire:key="registration-category-{{ $category->id }}" class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-blue-300 hover:bg-blue-50/40">
                                <input type="checkbox" wire:model.live="selectedCategoryIds" value="{{ $category->id }}" class="mt-1 h-4 w-4 rounded border-slate-300 text-[#2563EB] focus:ring-[#2563EB]">
                                <span class="min-w-0 flex-1">
                                    <span class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-[#172554]">{{ $category->category_code }}</span>
                                        <span class="text-sm font-semibold text-slate-800">{{ $category->category_name }}</span>
                                    </span>
                                    <span class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-500">
                                        <span>Fee: <strong class="text-slate-700">{{ number_format((float) $category->price, 2) }}</strong></span>
                                        <span>Training: <strong class="text-slate-700">{{ number_format((float) $category->training_hours, 2) }} hrs</strong></span>
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
                @error('selectedCategoryIds') <p class="saas-error">{{ $message }}</p> @enderror
                @error('selectedCategoryIds.*') <p class="saas-error">{{ $message }}</p> @enderror
            </div>
        </section>

        {{-- 4. Course Fees Summary --}}
        <section class="rounded-2xl border border-blue-200/80 bg-[#f0f5ff]/70 p-6">
            <h2 class="text-base font-bold text-[#172554]">4. Course Fees &amp; Training Summary</h2>
            @if ($selectedCategories->isEmpty())
                <p class="mt-2 text-sm text-slate-500">Select categories above to see the course fee and training hours.</p>
            @else
                <ul class="mt-4 divide-y divide-blue-100">
                    @foreach ($selectedCategories as $category)
                        <li wire:key="summary-category-{{ $category->id }}" class="flex flex-col justify-between gap-1 py-2.5 text-sm sm:flex-row sm:gap-4">
                            <span class="font-semibold text-slate-800">{{ $category->code }} — {{ $category->name }}</span>
                            <span class="tabular-nums text-slate-600">{{ number_format((float) $category->fee, 2) }} &middot; {{ number_format((float) $category->hours, 2) }} hrs</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="mt-4 grid grid-cols-1 gap-4 border-t border-blue-200/70 pt-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Total Course Fee</dt>
                        <dd class="mt-1 text-xl font-bold tabular-nums text-[#172554]">{{ $totalCourseFee }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Total Required Training</dt>
                        <dd class="mt-1 text-xl font-bold tabular-nums text-[#172554]">{{ $totalTrainingHours }} hours</dd>
                    </div>
                </dl>
            @endif
            <p class="mt-3 text-xs text-slate-500">The agreed fee is saved as a snapshot. Planned installments are a schedule; only a recorded receipt counts as a payment.</p>
        </section>

        {{-- 5. Payment Plan & Advance --}}
        @can('payments.manage')
            <section class="saas-card overflow-hidden">
                <div class="saas-card-header">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">5. Payment Plan &amp; Advance Payment</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Choose a schedule and optionally record money received today.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="payment-plan" class="saas-label">Installment schedule</label>
                        <select id="payment-plan" wire:model.live="paymentPlanType" class="saas-select">
                            <option value="full_payment">Full payment</option>
                            <option value="two_installments">2 installments</option>
                            <option value="three_installments">3 installments</option>
                        </select>
                        @error('paymentPlanType') <p class="saas-error">{{ $message }}</p> @enderror
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($installmentAmounts as $index => $amountCents)
                                <x-ui.badge variant="neutral" size="xs">Installment {{ $index + 1 }}: {{ number_format($amountCents / 100, 2) }}</x-ui.badge>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label for="advance-amount" class="saas-label">Advance received</label>
                        <input id="advance-amount" type="number" min="0" step="0.01" wire:model="advanceAmount" class="saas-input">
                        <p class="mt-1 text-xs text-slate-500">Enter 0.00 if no payment is collected now.</p>
                        @error('advanceAmount') <p class="saas-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="advance-date" class="saas-label">Payment date</label>
                        <input id="advance-date" type="date" max="{{ now()->toDateString() }}" wire:model="advancePaymentDate" class="saas-input">
                        @error('advancePaymentDate') <p class="saas-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="advance-method" class="saas-label">Payment method</label>
                        <select id="advance-method" wire:model="advancePaymentMethod" class="saas-select">
                            <option value="cash">Cash</option>
                            <option value="bank_transfer">Bank transfer</option>
                            <option value="card">Card</option>
                            <option value="other">Other</option>
                        </select>
                        @error('advancePaymentMethod') <p class="saas-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="advance-reference" class="saas-label">Reference number <span class="font-normal text-slate-400">(optional)</span></label>
                        <input id="advance-reference" type="text" maxlength="100" wire:model="advanceReference" class="saas-input">
                        @error('advanceReference') <p class="saas-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="advance-notes" class="saas-label">Notes <span class="font-normal text-slate-400">(optional)</span></label>
                        <textarea id="advance-notes" rows="2" maxlength="2000" wire:model="advanceNotes" class="saas-textarea"></textarea>
                        @error('advanceNotes') <p class="saas-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>
        @endcan

        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('admin.students.index') }}" class="saas-btn-secondary">Cancel</a>
            <button type="submit" wire:loading.attr="disabled" wire:target="registerStudent,profilePhoto,medicalReport" class="saas-btn-primary">
                <span wire:loading.remove wire:target="registerStudent">Register Student</span>
                <span wire:loading wire:target="registerStudent">Registering…</span>
            </button>
        </div>
    </form>
</div>
