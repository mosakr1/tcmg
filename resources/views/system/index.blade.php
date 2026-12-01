@extends('layouts.dashboard')

@section('title', 'النظام - TCMG')

@section('content')
    @php
        $currentSettings = $settings ?? [
            'language' => 'ar',
            'date_format' => 'DD/MM/YY',
            'currency' => 'EGP',
            'timezone' => 'Africa/Cairo',
        ];

        $languagesMap = $languages ?? [
            'ar' => 'العربية',
            'en' => 'English',
            'fr' => 'Français',
        ];

        $dateFormatsList = $dateFormats ?? [
            'DD/MM/YY',
            'DD/MM/YYYY',
            'MM/DD/YYYY',
            'YYYY-MM-DD',
        ];

        $currenciesMap = $currencies ?? [
            'EGP' => 'جنيه مصري (EGP)',
            'SAR' => 'ريال سعودي (SAR)',
            'AED' => 'درهم إماراتي (AED)',
            'USD' => 'دولار أمريكي ($)',
        ];

        $timezonesMap = $timezones ?? [
            'Africa/Cairo' => 'القاهرة (GMT+2)',
            'Asia/Riyadh' => 'الرياض (GMT+3)',
            'Asia/Dubai' => 'دبي (GMT+4)',
            'Europe/Berlin' => 'برلين (GMT+1)',
        ];
    @endphp

    <div class="space-y-6 w-full max-w-full min-w-0">
        @if (session('status'))
            <div
                class="bg-[#121d33] border border-[#9a6b2f] text-white text-sm px-4 py-3 rounded-lg flex items-center justify-between">
                <span>{{ session('status') }}</span>
                <button type="button" onclick="this.parentElement.remove()"
                    class="text-slate-300 hover:text-white text-xs">إغلاق</button>
            </div>
        @endif

        <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
            <div class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-white text-right">إعدادات النظام</h2>
            </div>

            <div class="p-6 min-w-0">
                <div dir="rtl" class="border border-[#1e2d4a]/70 rounded-lg divide-y divide-[#1e2d4a]/70 bg-[#121d33]">
                    <!-- 1. اللغة -->
                    <div class="system-accordion-item">
                        <button type="button" data-target="panel-language"
                            class="system-accordion-trigger w-full px-5 py-4 flex items-center justify-between gap-4 text-right hover:bg-[#172440]/45 transition">
                            <span class="inline-flex items-center gap-3 text-sm font-semibold text-white">
                                <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.6 9h16.8M3.6 15h16.8M12 3a14.5 14.5 0 010 18M12 3a14.5 14.5 0 000 18" />
                                </svg>
                                <span>اللغة</span>
                            </span>

                            <svg class="system-chevron w-4 h-4 text-slate-300 shrink-0 transition-transform duration-200"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="panel-language" class="hidden px-5 pb-5 pt-2 bg-[#0f182b]/50 border-t border-[#1e2d4a]/50">
                            <form action="{{ route('system.update') }}" method="POST" class="max-w-md space-y-4">
                                @csrf
                                <input type="hidden" name="section" value="language">

                                <div>
                                    <label class="block text-xs font-semibold text-slate-200 mb-2 text-right">اختر لغة النظام</label>
                                    <div class="relative">
                                        <select name="language"
                                            class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                            @foreach ($languagesMap as $langCode => $langLabel)
                                                <option value="{{ $langCode }}"
                                                    {{ ($currentSettings['language'] ?? 'ar') === $langCode ? 'selected' : '' }}>
                                                    {{ $langLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex justify-start">
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-xs font-semibold transition">
                                        <span>حفظ</span>
                                        <span>&larr;</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 2. تغيير صورة الدخول -->
                    <div class="system-accordion-item">
                        <button type="button" data-target="panel-avatar"
                            class="system-accordion-trigger w-full px-5 py-4 flex items-center justify-between gap-4 text-right hover:bg-[#172440]/45 transition">
                            <span class="inline-flex items-center gap-3 text-sm font-semibold text-white">
                                <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>تغيير صورة الدخول</span>
                            </span>

                            <svg class="system-chevron w-4 h-4 text-slate-300 shrink-0 transition-transform duration-200"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="panel-avatar" class="hidden px-5 pb-5 pt-2 bg-[#0f182b]/50 border-t border-[#1e2d4a]/50">
                            <form action="{{ route('system.update') }}" method="POST" enctype="multipart/form-data"
                                class="max-w-md space-y-4">
                                @csrf
                                <input type="hidden" name="section" value="avatar">

                                <div>
                                    <label class="block text-xs font-semibold text-slate-200 mb-2 text-right">رفع صورة جديدة</label>
                                    <input type="file" name="avatar" accept="image/*"
                                        class="w-full bg-white text-slate-900 text-xs rounded-md p-2.5 file:mr-0 file:ml-3 file:px-3 file:py-1.5 file:rounded file:border-0 file:bg-[#172440] file:text-white file:text-xs file:font-semibold hover:file:bg-[#1e2d4a] focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                </div>

                                <div class="flex justify-start">
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-xs font-semibold transition">
                                        <span>حفظ</span>
                                        <span>&larr;</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 3. تنسيق التاريخ -->
                    <div class="system-accordion-item">
                        <button type="button" data-target="panel-date-format"
                            class="system-accordion-trigger w-full px-5 py-4 flex items-center justify-between gap-4 text-right hover:bg-[#172440]/45 transition">
                            <span class="inline-flex items-center gap-3 text-sm font-semibold text-white">
                                <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>تنسيق التاريخ</span>
                            </span>

                            <svg class="system-chevron w-4 h-4 text-slate-300 shrink-0 transition-transform duration-200"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="panel-date-format" class="hidden px-5 pb-5 pt-2 bg-[#0f182b]/50 border-t border-[#1e2d4a]/50">
                            <form action="{{ route('system.update') }}" method="POST" class="max-w-md space-y-4">
                                @csrf
                                <input type="hidden" name="section" value="date_format">

                                <div>
                                    <label class="block text-xs font-semibold text-slate-200 mb-2 text-right">صيغة التاريخ</label>
                                    <div class="relative">
                                        <select name="date_format"
                                            class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                            @foreach ($dateFormatsList as $fmt)
                                                <option value="{{ $fmt }}"
                                                    {{ ($currentSettings['date_format'] ?? 'DD/MM/YY') === $fmt ? 'selected' : '' }}>
                                                    {{ $fmt }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex justify-start">
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-xs font-semibold transition">
                                        <span>حفظ</span>
                                        <span>&larr;</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 4. العملة -->
                    <div class="system-accordion-item">
                        <button type="button" data-target="panel-currency"
                            class="system-accordion-trigger w-full px-5 py-4 flex items-center justify-between gap-4 text-right hover:bg-[#172440]/45 transition">
                            <span class="inline-flex items-center gap-3 text-sm font-semibold text-white">
                                <span class="w-4 text-center text-sm font-bold text-slate-300 shrink-0 leading-none">$</span>
                                <span>العملة</span>
                            </span>

                            <svg class="system-chevron w-4 h-4 text-slate-300 shrink-0 transition-transform duration-200"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="panel-currency" class="hidden px-5 pb-5 pt-2 bg-[#0f182b]/50 border-t border-[#1e2d4a]/50">
                            <form action="{{ route('system.update') }}" method="POST" class="max-w-md space-y-4">
                                @csrf
                                <input type="hidden" name="section" value="currency">

                                <div>
                                    <label class="block text-xs font-semibold text-slate-200 mb-2 text-right">العملة الافتراضية</label>
                                    <div class="relative">
                                        <select name="currency"
                                            class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                            @foreach ($currenciesMap as $currCode => $currLabel)
                                                <option value="{{ $currCode }}"
                                                    {{ ($currentSettings['currency'] ?? 'EGP') === $currCode ? 'selected' : '' }}>
                                                    {{ $currLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex justify-start">
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-xs font-semibold transition">
                                        <span>حفظ</span>
                                        <span>&larr;</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 5. المنطقة الزمنية -->
                    <div class="system-accordion-item">
                        <button type="button" data-target="panel-timezone"
                            class="system-accordion-trigger w-full px-5 py-4 flex items-center justify-between gap-4 text-right hover:bg-[#172440]/45 transition">
                            <span class="inline-flex items-center gap-3 text-sm font-semibold text-white">
                                <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>المنطقة الزمنية</span>
                            </span>

                            <svg class="system-chevron w-4 h-4 text-slate-300 shrink-0 transition-transform duration-200"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="panel-timezone" class="hidden px-5 pb-5 pt-2 bg-[#0f182b]/50 border-t border-[#1e2d4a]/50">
                            <form action="{{ route('system.update') }}" method="POST" class="max-w-md space-y-4">
                                @csrf
                                <input type="hidden" name="section" value="timezone">

                                <div>
                                    <label class="block text-xs font-semibold text-slate-200 mb-2 text-right">المنطقة الزمنية</label>
                                    <div class="relative">
                                        <select name="timezone"
                                            class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                            @foreach ($timezonesMap as $tzCode => $tzLabel)
                                                <option value="{{ $tzCode }}"
                                                    {{ ($currentSettings['timezone'] ?? 'Africa/Cairo') === $tzCode ? 'selected' : '' }}>
                                                    {{ $tzLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex justify-start">
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-xs font-semibold transition">
                                        <span>حفظ</span>
                                        <span>&larr;</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.system-accordion-trigger').forEach(function (trigger) {
                trigger.addEventListener('click', function () {
                    const targetId = trigger.getAttribute('data-target');
                    const panel = targetId ? document.getElementById(targetId) : null;
                    const chevron = trigger.querySelector('.system-chevron');

                    if (!panel) return;

                    const isHidden = panel.classList.contains('hidden');
                    panel.classList.toggle('hidden', !isHidden);

                    if (chevron) {
                        chevron.classList.toggle('rotate-180', isHidden);
                    }
                });
            });
        });
    </script>
@endpush