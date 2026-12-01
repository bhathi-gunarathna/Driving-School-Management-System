<div class="relative w-full max-w-xs sm:max-w-sm lg:max-w-md" x-data="{ open: true }" @keydown.escape.window="$wire.clear()">
    <div class="relative">
        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
        <input
            type="search"
            wire:model.live.debounce.300ms="query"
            placeholder="Search students, NIC, vehicles, receipts..."
            aria-label="Global search"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 py-2 pl-10 pr-8 text-xs text-slate-800 placeholder:text-slate-400 transition focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/15 sm:text-sm"
        >
        @if ($query !== '')
            <button type="button" wire:click="clear" aria-label="Clear search" class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-md p-1 text-slate-400 hover:text-slate-700 cursor-pointer">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        @endif
    </div>

    @if ($hasQuery)
        <div class="absolute left-0 right-0 top-full z-50 mt-2 max-h-96 overflow-y-auto rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
            @if ($students->isEmpty() && $vehicles->isEmpty() && $payments->isEmpty())
                <p class="px-3 py-5 text-center text-xs text-slate-500">No matching records found for "{{ $query }}".</p>
            @else
                @if ($students->isNotEmpty())
                    <div class="px-2.5 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Students</div>
                    @foreach ($students as $student)
                        <a href="{{ route('admin.students.view', $student) }}" wire:click="clear" class="flex items-center justify-between gap-2 rounded-xl px-3 py-2 text-xs transition hover:bg-slate-50">
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-slate-900">{{ $student->full_name }}</p>
                                <p class="truncate text-[11px] text-slate-500">{{ $student->student_number }}@if($student->contact_number) · {{ $student->contact_number }}@endif</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold capitalize text-slate-600">{{ $student->status }}</span>
                        </a>
                    @endforeach
                @endif

                @if ($vehicles->isNotEmpty())
                    <div class="mt-1 px-2.5 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Vehicles</div>
                    @foreach ($vehicles as $vehicle)
                        <a href="{{ route('admin.vehicles.view', $vehicle) }}" wire:click="clear" class="flex items-center justify-between gap-2 rounded-xl px-3 py-2 text-xs transition hover:bg-slate-50">
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-slate-900">{{ $vehicle->registration_number }}</p>
                                <p class="truncate text-[11px] text-slate-500">{{ trim(($vehicle->brand ?? '') . ' ' . ($vehicle->model ?? '')) ?: 'Vehicle' }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold capitalize text-slate-600">{{ $vehicle->status }}</span>
                        </a>
                    @endforeach
                @endif

                @if ($payments->isNotEmpty())
                    <div class="mt-1 px-2.5 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Payment Receipts</div>
                    @foreach ($payments as $payment)
                        <a href="{{ route('admin.payments.receipt', $payment) }}" wire:click="clear" class="flex items-center justify-between gap-2 rounded-xl px-3 py-2 text-xs transition hover:bg-slate-50">
                            <div class="min-w-0">
                                <p class="truncate font-mono font-semibold text-slate-900">{{ $payment->receipt_number }}</p>
                                <p class="truncate text-[11px] text-slate-500">{{ $payment->student?->full_name ?? 'Student' }}</p>
                            </div>
                            <span class="shrink-0 font-semibold tabular-nums text-[#172554]">{{ \App\Support\Lkr::format($payment->amount) }}</span>
                        </a>
                    @endforeach
                @endif
            @endif
        </div>
    @endif
</div>
