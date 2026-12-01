@php
    $currency = $schoolSettings->currency ?: 'LKR';
    $dateFormat = $schoolSettings->date_format ?: 'd M Y';
    $schoolName = $schoolSettings->school_name ?: config('app.name');
    $formattedDate = $payment->payment_date->format($dateFormat);
@endphp

<div class="mx-auto max-w-3xl space-y-5 print:mx-0 print:max-w-none print:space-y-0">
    @if (session()->has('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 print:hidden">
            {{ session('success') }}
        </div>
    @endif

    {{-- Screen Action Bar --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between print:hidden">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.payments.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-[#0f294a]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Back to Payments</span>
            </a>
            <span class="text-slate-300" aria-hidden="true">|</span>
            <a href="{{ route('admin.students.view', $payment->student) }}"
               class="text-sm font-medium text-[#1e40af] transition hover:text-[#0f294a] hover:underline">
                Student Profile
            </a>
        </div>

        <div class="flex flex-col items-stretch sm:items-end gap-1">
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0f294a] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#173b69] focus:outline-none focus:ring-2 focus:ring-[#1e40af] focus:ring-offset-2 cursor-pointer">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                </svg>
                <span>Print / Download PDF</span>
            </button>
            <p class="text-[11px] text-slate-400 text-center sm:text-right">Tip: Uncheck &ldquo;Headers and footers&rdquo; in print dialog for a clean PDF.</p>
        </div>
    </div>

    {{-- Printable Financial Receipt --}}
    <article class="receipt-sheet overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm print:rounded-none print:border-0 print:shadow-none">
        {{-- Top Corporate Accent Bar --}}
        <div class="h-1.5 w-full bg-[#0f294a]"></div>

        <div class="p-6 sm:p-10 print:p-6">
            {{-- Receipt Header --}}
            <header class="break-inside-avoid flex flex-col gap-6 border-b border-slate-200 pb-6 sm:flex-row sm:items-start sm:justify-between print:flex-row print:items-start print:justify-between print:pb-5">
                {{-- Left: Driving School Identity --}}
                <div class="min-w-0 flex-1">
                    @php($receiptLogoUrl = $schoolSettings->logoUrl())
                    @if ($receiptLogoUrl)
                        <img src="{{ $receiptLogoUrl }}"
                             alt="{{ $schoolName }} logo"
                             class="mb-3 h-14 max-w-48 object-contain print:mb-2 print:h-12">
                    @endif

                    <h2 class="text-lg font-bold tracking-tight text-[#0f294a] sm:text-xl">
                        {{ $schoolName }}
                    </h2>

                    <div class="mt-1.5 space-y-0.5 text-xs leading-relaxed text-slate-600">
                        @if ($schoolSettings->address)
                            <p class="max-w-sm">{{ $schoolSettings->address }}</p>
                        @endif
                        @if ($schoolSettings->contact_number || $schoolSettings->email)
                            <p class="flex flex-wrap items-center gap-x-3 gap-y-0.5">
                                @if ($schoolSettings->contact_number)
                                    <span>{{ $schoolSettings->contact_number }}</span>
                                @endif
                                @if ($schoolSettings->email)
                                    <span>{{ $schoolSettings->email }}</span>
                                @endif
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Right: Receipt Heading, Number, Date & Status --}}
                <div class="shrink-0 sm:text-right print:text-right">
                    <h1 class="text-xl font-bold tracking-[0.14em] uppercase text-[#0f294a] sm:text-2xl">
                        Payment Receipt
                    </h1>

                    <div class="mt-3 inline-block rounded-lg border border-slate-200 bg-slate-50/90 px-4 py-2 text-left sm:text-right print:text-right">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-500">
                            Receipt Number
                        </p>
                        <p class="mt-0.5 font-mono text-base font-bold tracking-tight text-[#0f294a] sm:text-lg">
                            {{ $payment->receipt_number }}
                        </p>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-2.5 sm:justify-end print:justify-end">
                        <span class="text-xs font-medium text-slate-600">
                            Date: <span class="font-semibold text-slate-900">{{ $formattedDate }}</span>
                        </span>
                        <span class="text-slate-300" aria-hidden="true">&bull;</span>
                        @if ($isPaidInFull)
                            <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold tracking-wide text-emerald-800">
                                Paid
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-[11px] font-semibold tracking-wide text-[#1e40af]">
                                Partial Payment
                            </span>
                        @endif
                    </div>
                </div>
            </header>

            {{-- Student & Payment Information --}}
            <section class="break-inside-avoid grid grid-cols-1 gap-6 border-b border-slate-200 py-6 md:grid-cols-2 md:gap-8 print:grid-cols-2 print:gap-8 print:py-5">
                {{-- Student Details --}}
                <div>
                    <h3 class="border-b border-slate-200 pb-2 text-[11px] font-bold uppercase tracking-[0.14em] text-[#1e40af]">
                        Student Details
                    </h3>
                    <dl class="mt-3 space-y-2.5 text-sm">
                        <div class="flex items-baseline justify-between gap-4">
                            <dt class="text-xs font-medium text-slate-500">Full Name</dt>
                            <dd class="text-right font-semibold text-slate-900">{{ $payment->student->full_name }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-4">
                            <dt class="text-xs font-medium text-slate-500">Registration No.</dt>
                            <dd class="text-right font-mono text-xs font-semibold text-slate-800">{{ $payment->student->student_number }}</dd>
                        </div>
                        @if ($payment->student->contact_number)
                            <div class="flex items-baseline justify-between gap-4">
                                <dt class="text-xs font-medium text-slate-500">Contact No.</dt>
                                <dd class="text-right text-slate-700">{{ $payment->student->contact_number }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                {{-- Payment Details --}}
                <div>
                    <h3 class="border-b border-slate-200 pb-2 text-[11px] font-bold uppercase tracking-[0.14em] text-[#1e40af]">
                        Payment Details
                    </h3>
                    <dl class="mt-3 space-y-2.5 text-sm">
                        <div class="flex items-baseline justify-between gap-4">
                            <dt class="text-xs font-medium text-slate-500">Payment Method</dt>
                            <dd class="text-right font-semibold text-slate-900">{{ str($payment->payment_method)->replace('_', ' ')->title() }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-4">
                            <dt class="text-xs font-medium text-slate-500">Payment Date</dt>
                            <dd class="text-right text-slate-700">{{ $formattedDate }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-4">
                            <dt class="text-xs font-medium text-slate-500">Received By</dt>
                            <dd class="text-right text-slate-700">{{ $payment->receivedBy?->name ?? '—' }}</dd>
                        </div>
                        @if ($payment->reference_number)
                            <div class="flex items-baseline justify-between gap-4">
                                <dt class="text-xs font-medium text-slate-500">Reference No.</dt>
                                <dd class="text-right font-mono text-xs font-medium text-slate-800">{{ $payment->reference_number }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </section>

            {{-- Payment Breakdown --}}
            <section class="break-inside-avoid py-6 print:py-5">
                <h3 class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#1e40af]">
                    Payment Breakdown
                </h3>

                <div class="mt-3 overflow-hidden rounded-xl border border-slate-200">
                    <dl class="divide-y divide-slate-100 text-sm">
                        <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-5">
                            <dt class="text-slate-600">Total Course Fee</dt>
                            <dd class="font-medium tabular-nums text-slate-900">
                                {{ $currency }} {{ number_format((float) $payment->paymentPlan->total_agreed_fee, 2) }}
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-5">
                            <dt class="text-slate-600">Previous Payments</dt>
                            <dd class="font-medium tabular-nums text-slate-700">
                                {{ $currency }} {{ number_format((float) $previousPayments, 2) }}
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-5">
                            <dt class="text-slate-600">Balance Before Payment</dt>
                            <dd class="font-medium tabular-nums text-slate-900">
                                {{ $currency }} {{ number_format((float) $balanceBefore, 2) }}
                            </dd>
                        </div>

                        {{-- Highlighted Current Payment Amount --}}
                        <div class="flex items-center justify-between gap-4 border-y border-blue-200 bg-[#f0f5ff] px-4 py-4 sm:px-5">
                            <dt class="text-sm font-bold uppercase tracking-wide text-[#0f294a]">
                                Current Payment Amount
                            </dt>
                            <dd class="text-lg font-bold tabular-nums text-[#0f294a] sm:text-xl">
                                {{ $currency }} {{ number_format((float) $payment->amount, 2) }}
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-4 bg-slate-50/60 px-4 py-3.5 sm:px-5">
                            <dt class="font-semibold text-slate-800">Balance After Payment</dt>
                            <dd class="font-bold tabular-nums {{ $isPaidInFull ? 'text-emerald-700' : 'text-slate-900' }}">
                                {{ $currency }} {{ number_format((float) $balanceAfter, 2) }}
                            </dd>
                        </div>
                    </dl>
                </div>

                @if ($payment->notes)
                    <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-xs text-slate-600">
                        <span class="font-semibold text-slate-800">Notes:</span> {{ $payment->notes }}
                    </div>
                @endif
            </section>

            {{-- Footer & Signature --}}
            <footer class="break-inside-avoid mt-2 border-t border-slate-200 pt-6 print:mt-0 print:pt-5">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between print:flex-row print:items-end print:justify-between">
                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-[#0f294a]">
                            Thank you for your payment.
                        </p>
                        <p class="text-xs text-slate-500">
                            This receipt is an official confirmation of the payment received.
                        </p>
                        @if ($schoolSettings->contact_number || $schoolSettings->email || $schoolSettings->website)
                            <p class="pt-1 text-[11px] text-slate-500">
                                {{ collect([$schoolSettings->contact_number, $schoolSettings->email, $schoolSettings->website])->filter()->implode(' · ') }}
                            </p>
                        @endif
                    </div>

                    <div class="shrink-0 sm:text-right print:text-right">
                        <div class="w-48 border-b border-slate-300 pt-8 sm:ml-auto print:ml-auto"></div>
                        <p class="mt-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-600">
                            Authorized Signature
                        </p>
                        @if ($payment->receivedBy?->name)
                            <p class="text-[11px] text-slate-500">{{ $payment->receivedBy->name }}</p>
                        @endif
                    </div>
                </div>
            </footer>
        </div>
    </article>

    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 14mm;
        }

        @media print {
            html,
            body {
                background: #ffffff !important;
                color: #0f172a !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .receipt-sheet {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</div>
