@extends('layouts.dashboard')

@section('title', 'الاتصال - TCMG')

@section('content')
    @php
        $contactsList = $contacts ?? [];
        $promotionsList = $promotions ?? [];
        $meetingsList = $meetings ?? [];
        $countriesList = $countries ?? ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'الأردن'];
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

        <!-- 1. جهات الاتصال -->
        <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
            <div class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-white text-right">جهات الاتصال</h2>
            </div>

            <div class="p-6 space-y-4 min-w-0">
                <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="relative">
                            <select id="contactsEntriesSelect" dir="rtl" aria-label="المدخلات"
                                class="h-9 appearance-none bg-[#172440] border border-[#283b61] text-slate-200 text-xs rounded-md pr-3 pl-8 focus:outline-none focus:border-[#9a6b2f]">
                                <option value="all">الكل</option>
                                <option value="5" selected>5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <svg class="w-3.5 h-3.5 text-slate-300 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        <div class="relative w-56 sm:w-72">
                            <input type="text" id="contactsSearchInput" placeholder="Search..." dir="ltr"
                                class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                            <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="openAddContactBtn" title="إضافة جهة اتصال"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>

                        <button type="button" id="editSelectedContactBtn" title="تعديل"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        <button type="button" id="deleteSelectedContactsBtn" title="حذف المحدد"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div id="contacts-table-wrapper" dir="rtl"
                    class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                    <table id="contacts-table" class="w-full text-xs border-collapse whitespace-nowrap">
                        <thead class="sticky top-0 z-10 bg-[#121d33]">
                            <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                <th class="py-3 px-2.5 text-right w-28 min-w-[112px]">
                                    <div class="flex items-center justify-start gap-2">
                                        <input type="checkbox" class="tcmg-checkbox" id="selectAllContacts">
                                        <span>الاسم</span>
                                    </div>
                                </th>
                                <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                <th class="py-3 px-2.5 text-center w-36 min-w-[144px]">تاريخ الإضافة</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">رقم التواصل</th>
                                <th class="py-3 px-2.5 text-center w-40 min-w-[160px]">البريد الإلكتروني</th>
                                <th class="py-3 px-2.5 text-center w-36 min-w-[144px]">رقم تواصل محامي الطرف الآخر</th>
                                <th class="py-3 px-1 w-full"></th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                            @foreach ($contactsList as $contact)
                                @php
                                    $contactId = $contact['id'] ?? $loop->index;
                                    $contactDeleteUrl = isset($contact['id']) && \Illuminate\Support\Facades\Route::has('contacts.destroy')
                                        ? route('contacts.destroy', $contact['id'])
                                        : '';
                                    $contactUpdateUrl = isset($contact['id']) && \Illuminate\Support\Facades\Route::has('contacts.update')
                                        ? route('contacts.update', $contact['id'])
                                        : '';
                                @endphp
                                <tr class="hover:bg-[#172440]/50 transition"
                                    data-id="{{ $contactId }}"
                                    data-name="{{ $contact['name'] ?? '' }}"
                                    data-country="{{ $contact['country'] ?? '' }}"
                                    data-created-at="{{ $contact['created_at'] ?? '' }}"
                                    data-phone="{{ $contact['phone'] ?? '' }}"
                                    data-email="{{ $contact['email'] ?? '' }}"
                                    data-opposing-lawyer-phone="{{ $contact['opposing_lawyer_phone'] ?? '' }}"
                                    data-delete-url="{{ $contactDeleteUrl }}"
                                    data-update-url="{{ $contactUpdateUrl }}">
                                    <td class="py-3 px-2.5 text-right w-28 min-w-[112px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox contact-row-checkbox" value="{{ $contactId }}">
                                            <span class="col-name">{{ $contact['name'] ?? '' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-country">{{ $contact['country'] ?? '' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-36 min-w-[144px] col-created-at">
                                        {{ $contact['created_at'] ?? '' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-phone">
                                        {{ $contact['phone'] ?? '' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-40 min-w-[160px] col-email">
                                        {{ $contact['email'] ?? '' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-36 min-w-[144px] col-opposing-lawyer-phone">
                                        {{ $contact['opposing_lawyer_phone'] ?? '' }}
                                    </td>
                                    <td class="py-3 px-1 w-full"></td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="تعديل"
                                            class="edit-single-contact-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    </td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="حذف"
                                            class="delete-single-contact-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div dir="ltr" class="pt-2 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-300">
                    <div id="contactsPagination" class="flex items-center gap-1.5"></div>
                    <div dir="rtl"><span id="contactsResultsCount">{{ count($contactsList) }}</span> من النتائج</div>
                </div>
            </div>
        </section>

        <!-- 2. قوائم الترويج -->
        <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
            <div class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-white text-right">قوائم الترويج</h2>
            </div>

            <div class="p-6 space-y-4 min-w-0">
                <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="relative">
                            <select id="promotionsEntriesSelect" dir="rtl" aria-label="المدخلات"
                                class="h-9 appearance-none bg-[#172440] border border-[#283b61] text-slate-200 text-xs rounded-md pr-3 pl-8 focus:outline-none focus:border-[#9a6b2f]">
                                <option value="all">الكل</option>
                                <option value="5" selected>5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <svg class="w-3.5 h-3.5 text-slate-300 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        <div class="relative w-56 sm:w-72">
                            <input type="text" id="promotionsSearchInput" placeholder="Search..." dir="ltr"
                                class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                            <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="openAddPromotionBtn" title="إضافة إلى قائمة الترويج"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>

                        <button type="button" id="editSelectedPromotionBtn" title="تعديل"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        <button type="button" id="deleteSelectedPromotionsBtn" title="حذف المحدد"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div id="promotions-table-wrapper" dir="rtl"
                    class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                    <table id="promotions-table" class="w-full text-xs border-collapse whitespace-nowrap">
                        <thead class="sticky top-0 z-10 bg-[#121d33]">
                            <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                <th class="py-3 px-2.5 text-right w-28 min-w-[112px]">
                                    <div class="flex items-center justify-start gap-2">
                                        <input type="checkbox" class="tcmg-checkbox" id="selectAllPromotions">
                                        <span>الاسم</span>
                                    </div>
                                </th>
                                <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                <th class="py-3 px-2.5 text-center w-36 min-w-[144px]">تاريخ الإضافة</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">رقم التواصل</th>
                                <th class="py-3 px-2.5 text-center w-40 min-w-[160px]">البريد الإلكتروني</th>
                                <th class="py-3 px-1 w-full"></th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                            @foreach ($promotionsList as $promo)
                                @php
                                    $promoId = $promo['id'] ?? $loop->index;
                                    $promoDeleteUrl = isset($promo['id']) && \Illuminate\Support\Facades\Route::has('contacts.promotions.destroy')
                                        ? route('contacts.promotions.destroy', $promo['id'])
                                        : '';
                                    $promoUpdateUrl = isset($promo['id']) && \Illuminate\Support\Facades\Route::has('contacts.promotions.update')
                                        ? route('contacts.promotions.update', $promo['id'])
                                        : '';
                                @endphp
                                <tr class="hover:bg-[#172440]/50 transition"
                                    data-id="{{ $promoId }}"
                                    data-name="{{ $promo['name'] ?? '' }}"
                                    data-country="{{ $promo['country'] ?? '' }}"
                                    data-created-at="{{ $promo['created_at'] ?? '' }}"
                                    data-phone="{{ $promo['phone'] ?? '' }}"
                                    data-email="{{ $promo['email'] ?? '' }}"
                                    data-delete-url="{{ $promoDeleteUrl }}"
                                    data-update-url="{{ $promoUpdateUrl }}">
                                    <td class="py-3 px-2.5 text-right w-28 min-w-[112px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox promotion-row-checkbox" value="{{ $promoId }}">
                                            <span class="col-name">{{ $promo['name'] ?? '' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-country">{{ $promo['country'] ?? '' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-36 min-w-[144px] col-created-at">
                                        {{ $promo['created_at'] ?? '' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-phone">
                                        {{ $promo['phone'] ?? '' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-40 min-w-[160px] col-email">
                                        {{ $promo['email'] ?? '' }}</td>
                                    <td class="py-3 px-1 w-full"></td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="تعديل"
                                            class="edit-single-promotion-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    </td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="حذف"
                                            class="delete-single-promotion-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div dir="ltr" class="pt-2 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-300">
                    <div id="promotionsPagination" class="flex items-center gap-1.5"></div>
                    <div dir="rtl"><span id="promotionsResultsCount">{{ count($promotionsList) }}</span> من النتائج</div>
                </div>
            </div>
        </section>

        <!-- 3. الاجتماعات -->
        <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
            <div class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-white text-right">الاجتماعات</h2>
            </div>

            <div class="p-6 space-y-4 min-w-0">
                <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="relative">
                            <select id="meetingsEntriesSelect" dir="rtl" aria-label="المدخلات"
                                class="h-9 appearance-none bg-[#172440] border border-[#283b61] text-slate-200 text-xs rounded-md pr-3 pl-8 focus:outline-none focus:border-[#9a6b2f]">
                                <option value="all">الكل</option>
                                <option value="5" selected>5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <svg class="w-3.5 h-3.5 text-slate-300 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        <div class="relative w-56 sm:w-72">
                            <input type="text" id="meetingsSearchInput" placeholder="Search..." dir="ltr"
                                class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                            <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="openAddMeetingBtn" title="إضافة اجتماع"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>

                        <button type="button" id="editSelectedMeetingBtn" title="تعديل"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        <button type="button" id="deleteSelectedMeetingsBtn" title="حذف المحدد"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div id="meetings-table-wrapper" dir="rtl"
                    class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                    <table id="meetings-table" class="w-full text-xs border-collapse whitespace-nowrap">
                        <thead class="sticky top-0 z-10 bg-[#121d33]">
                            <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                <th class="py-3 px-2.5 text-right w-28 min-w-[112px]">
                                    <div class="flex items-center justify-start gap-2">
                                        <input type="checkbox" class="tcmg-checkbox" id="selectAllMeetings">
                                        <span>الاجتماع</span>
                                    </div>
                                </th>
                                <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                <th class="py-3 px-2.5 text-center w-36 min-w-[144px]">تاريخ الاجتماع</th>
                                <th class="py-3 px-1 w-full"></th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                            @foreach ($meetingsList as $meeting)
                                @php
                                    $meetingId = $meeting['id'] ?? $loop->index;
                                    $meetingDeleteUrl = isset($meeting['id']) && \Illuminate\Support\Facades\Route::has('contacts.meetings.destroy')
                                        ? route('contacts.meetings.destroy', $meeting['id'])
                                        : '';
                                    $meetingUpdateUrl = isset($meeting['id']) && \Illuminate\Support\Facades\Route::has('contacts.meetings.update')
                                        ? route('contacts.meetings.update', $meeting['id'])
                                        : '';
                                @endphp
                                <tr class="hover:bg-[#172440]/50 transition"
                                    data-id="{{ $meetingId }}"
                                    data-title="{{ $meeting['title'] ?? '' }}"
                                    data-country="{{ $meeting['country'] ?? '' }}"
                                    data-meeting-date="{{ $meeting['meeting_date'] ?? '' }}"
                                    data-delete-url="{{ $meetingDeleteUrl }}"
                                    data-update-url="{{ $meetingUpdateUrl }}">
                                    <td class="py-3 px-2.5 text-right w-28 min-w-[112px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox meeting-row-checkbox" value="{{ $meetingId }}">
                                            <span class="col-title">{{ $meeting['title'] ?? '' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-country">{{ $meeting['country'] ?? '' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-36 min-w-[144px] col-meeting-date">
                                        {{ $meeting['meeting_date'] ?? '' }}</td>
                                    <td class="py-3 px-1 w-full"></td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="تعديل"
                                            class="edit-single-meeting-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    </td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="حذف"
                                            class="delete-single-meeting-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div dir="ltr" class="pt-2 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-300">
                    <div id="meetingsPagination" class="flex items-center gap-1.5"></div>
                    <div dir="rtl"><span id="meetingsResultsCount">{{ count($meetingsList) }}</span> من النتائج</div>
                </div>
            </div>
        </section>

        <!-- Modal: جهة اتصال (إضافة / تعديل) -->
        <div id="contact-modal" dir="rtl"
            class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
            <div class="w-full max-w-3xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                    <h2 id="contact-modal-title" class="text-xl font-bold text-white text-right">إضافة جهة اتصال</h2>
                    <button type="button" data-close-modal="contact-modal" title="إغلاق"
                        class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                        ✕
                    </button>
                </div>

                <form id="contact-form" action="{{ route('contacts.store') }}" method="POST" class="p-7 space-y-5">
                    @csrf
                    <input type="hidden" name="_method" id="contact-form-method" value="POST">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-5">
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">الاسم</label>
                            <input type="text" name="name" id="contact-name" required placeholder="الاسم"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                            <select name="country" id="contact-country" required
                                class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <option value="">البلد</option>
                                @foreach ($countriesList as $countryOpt)
                                    <option value="{{ $countryOpt }}">{{ $countryOpt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">تاريخ الإضافة</label>
                            <input type="text" name="created_at" id="contact-created-at" placeholder="YYYY-MM-DD"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">رقم التواصل</label>
                            <input type="text" name="phone" id="contact-phone" placeholder="رقم التواصل"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">البريد الإلكتروني</label>
                            <input type="email" name="email" id="contact-email" placeholder="البريد الإلكتروني"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">رقم تواصل محامي الطرف الآخر</label>
                            <input type="text" name="opposing_lawyer_phone" id="contact-opposing-lawyer-phone" placeholder="رقم تواصل محامي الطرف الآخر"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                    </div>

                    <div dir="ltr" class="flex justify-start pt-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-sm font-semibold transition">
                            <span>&larr;</span>
                            <span>حفظ</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal: قائمة الترويج (إضافة / تعديل) -->
        <div id="promotion-modal" dir="rtl"
            class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
            <div class="w-full max-w-3xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                    <h2 id="promotion-modal-title" class="text-xl font-bold text-white text-right">إضافة إلى قائمة الترويج</h2>
                    <button type="button" data-close-modal="promotion-modal" title="إغلاق"
                        class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                        ✕
                    </button>
                </div>

                <form id="promotion-form" action="{{ route('contacts.promotions.store') }}" method="POST" class="p-7 space-y-5">
                    @csrf
                    <input type="hidden" name="_method" id="promotion-form-method" value="POST">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-5">
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">الاسم</label>
                            <input type="text" name="name" id="promotion-name" required placeholder="الاسم"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                            <select name="country" id="promotion-country" required
                                class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <option value="">البلد</option>
                                @foreach ($countriesList as $countryOpt)
                                    <option value="{{ $countryOpt }}">{{ $countryOpt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">تاريخ الإضافة</label>
                            <input type="text" name="created_at" id="promotion-created-at" placeholder="YYYY-MM-DD"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">رقم التواصل</label>
                            <input type="text" name="phone" id="promotion-phone" placeholder="رقم التواصل"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-white mb-2 text-right">البريد الإلكتروني</label>
                            <input type="email" name="email" id="promotion-email" placeholder="البريد الإلكتروني"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                    </div>

                    <div dir="ltr" class="flex justify-start pt-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-sm font-semibold transition">
                            <span>&larr;</span>
                            <span>حفظ</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal: اجتماع (إضافة / تعديل) -->
        <div id="meeting-modal" dir="rtl"
            class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
            <div class="w-full max-w-3xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                    <h2 id="meeting-modal-title" class="text-xl font-bold text-white text-right">إضافة اجتماع</h2>
                    <button type="button" data-close-modal="meeting-modal" title="إغلاق"
                        class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                        ✕
                    </button>
                </div>

                <form id="meeting-form" action="{{ route('contacts.meetings.store') }}" method="POST" class="p-7 space-y-5">
                    @csrf
                    <input type="hidden" name="_method" id="meeting-form-method" value="POST">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-5">
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">الاجتماع</label>
                            <input type="text" name="title" id="meeting-title" required placeholder="الاجتماع"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                            <select name="country" id="meeting-country" required
                                class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <option value="">البلد</option>
                                @foreach ($countriesList as $countryOpt)
                                    <option value="{{ $countryOpt }}">{{ $countryOpt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-white mb-2 text-right">تاريخ الاجتماع</label>
                            <input type="text" name="meeting_date" id="meeting-date" placeholder="YYYY-MM-DD/HH:MM:SS"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                    </div>

                    <div dir="ltr" class="flex justify-start pt-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-sm font-semibold transition">
                            <span>&larr;</span>
                            <span>حفظ</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const tableControllers = {};
            let activeEditRow = {
                contact: null,
                promotion: null,
                meeting: null
            };

            function openModal(modalId) {
                const modal = document.getElementById(modalId);
                if (!modal) return;
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeModal(modalId) {
                const modal = document.getElementById(modalId);
                if (!modal) return;
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            const allModalIds = ['contact-modal', 'promotion-modal', 'meeting-modal'];

            document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    closeModal(btn.getAttribute('data-close-modal'));
                });
            });

            allModalIds.forEach(function (modalId) {
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.addEventListener('click', function (e) {
                        if (e.target === modal) {
                            closeModal(modalId);
                        }
                    });
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    allModalIds.forEach(function (modalId) {
                        const modal = document.getElementById(modalId);
                        if (modal && !modal.classList.contains('hidden')) {
                            closeModal(modalId);
                        }
                    });
                }
            });

            function syncSelectOptionality(selectEl, currentValue) {
                if (!selectEl) return;
                const val = (currentValue || '').trim();
                const hasOption = Array.from(selectEl.options).some(function (opt) {
                    return opt.value === val && val !== '';
                });

                if (val && !hasOption) {
                    const customOpt = document.createElement('option');
                    customOpt.value = val;
                    customOpt.textContent = val;
                    selectEl.appendChild(customOpt);
                }

                selectEl.value = hasOption || val ? val : '';
                if (!selectEl.value) {
                    selectEl.required = false;
                }
            }

            function getRowData(row, fields) {
                const data = {};
                fields.forEach(function (field) {
                    const attrVal = row.getAttribute('data-' + field.replace(/[A-Z]/g, m => '-' + m.toLowerCase()));
                    if (attrVal !== null) {
                        data[field] = attrVal;
                        return;
                    }
                    const cell = row.querySelector('.col-' + field.replace(/[A-Z]/g, m => '-' + m.toLowerCase()));
                    data[field] = cell ? cell.textContent.trim() : '';
                });
                data.updateUrl = row.getAttribute('data-update-url') || '';
                data.deleteUrl = row.getAttribute('data-delete-url') || '';
                return data;
            }

            function applyRowValues(row, values) {
                if (!row) return;
                Object.keys(values).forEach(function (key) {
                    const val = values[key] ?? '';
                    const kebab = key.replace(/[A-Z]/g, m => '-' + m.toLowerCase());
                    row.setAttribute('data-' + kebab, val);
                    const cell = row.querySelector('.col-' + kebab);
                    if (cell) {
                        cell.textContent = val;
                    }
                });
            }

            async function submitEditWithoutReload(e, options) {
                e.preventDefault();
                const row = options.row;
                if (!row) return;

                applyRowValues(row, options.values);
                if (tableControllers[options.tableId]) {
                    tableControllers[options.tableId].refresh();
                }

                const targetUrl = row.getAttribute('data-update-url') || options.form.getAttribute('action');
                if (targetUrl) {
                    try {
                        const formData = new FormData(options.form);
                        formData.set('_method', 'PUT');
                        await fetch(targetUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            },
                            body: formData
                        });
                    } catch (err) {
                        console.error('Update request error:', err);
                    }
                }

                closeModal(options.modalId);
            }

            function openContactCreate() {
                activeEditRow.contact = null;
                const form = document.getElementById('contact-form');
                document.getElementById('contact-modal-title').textContent = 'إضافة جهة اتصال';
                form.action = "{{ route('contacts.store') }}";
                document.getElementById('contact-form-method').value = 'POST';

                document.getElementById('contact-name').value = '';
                document.getElementById('contact-name').required = true;

                const countrySelect = document.getElementById('contact-country');
                countrySelect.value = '';
                countrySelect.required = true;

                document.getElementById('contact-created-at').value = '';
                document.getElementById('contact-phone').value = '';
                document.getElementById('contact-email').value = '';
                document.getElementById('contact-opposing-lawyer-phone').value = '';

                openModal('contact-modal');
            }

            function openContactEdit(row) {
                if (!row) return;
                activeEditRow.contact = row;
                const d = getRowData(row, ['name', 'country', 'createdAt', 'phone', 'email', 'opposingLawyerPhone']);
                const form = document.getElementById('contact-form');

                document.getElementById('contact-modal-title').textContent = 'تعديل جهة اتصال';
                if (d.updateUrl) {
                    form.action = d.updateUrl;
                    document.getElementById('contact-form-method').value = 'PUT';
                } else {
                    document.getElementById('contact-form-method').value = 'PUT';
                }

                document.getElementById('contact-name').value = d.name;
                document.getElementById('contact-name').required = d.name !== '';

                syncSelectOptionality(document.getElementById('contact-country'), d.country);

                document.getElementById('contact-created-at').value = d.createdAt;
                document.getElementById('contact-phone').value = d.phone;
                document.getElementById('contact-email').value = d.email;
                document.getElementById('contact-opposing-lawyer-phone').value = d.opposingLawyerPhone;

                openModal('contact-modal');
            }

            function openPromotionCreate() {
                activeEditRow.promotion = null;
                const form = document.getElementById('promotion-form');
                document.getElementById('promotion-modal-title').textContent = 'إضافة إلى قائمة الترويج';
                form.action = "{{ route('contacts.promotions.store') }}";
                document.getElementById('promotion-form-method').value = 'POST';

                document.getElementById('promotion-name').value = '';
                document.getElementById('promotion-name').required = true;

                const countrySelect = document.getElementById('promotion-country');
                countrySelect.value = '';
                countrySelect.required = true;

                document.getElementById('promotion-created-at').value = '';
                document.getElementById('promotion-phone').value = '';
                document.getElementById('promotion-email').value = '';

                openModal('promotion-modal');
            }

            function openPromotionEdit(row) {
                if (!row) return;
                activeEditRow.promotion = row;
                const d = getRowData(row, ['name', 'country', 'createdAt', 'phone', 'email']);
                const form = document.getElementById('promotion-form');

                document.getElementById('promotion-modal-title').textContent = 'تعديل عنصر الترويج';
                if (d.updateUrl) {
                    form.action = d.updateUrl;
                }
                document.getElementById('promotion-form-method').value = 'PUT';

                document.getElementById('promotion-name').value = d.name;
                document.getElementById('promotion-name').required = d.name !== '';

                syncSelectOptionality(document.getElementById('promotion-country'), d.country);

                document.getElementById('promotion-created-at').value = d.createdAt;
                document.getElementById('promotion-phone').value = d.phone;
                document.getElementById('promotion-email').value = d.email;

                openModal('promotion-modal');
            }

            function openMeetingCreate() {
                activeEditRow.meeting = null;
                const form = document.getElementById('meeting-form');
                document.getElementById('meeting-modal-title').textContent = 'إضافة اجتماع';
                form.action = "{{ route('contacts.meetings.store') }}";
                document.getElementById('meeting-form-method').value = 'POST';

                document.getElementById('meeting-title').value = '';
                document.getElementById('meeting-title').required = true;

                const countrySelect = document.getElementById('meeting-country');
                countrySelect.value = '';
                countrySelect.required = true;

                document.getElementById('meeting-date').value = '';

                openModal('meeting-modal');
            }

            function openMeetingEdit(row) {
                if (!row) return;
                activeEditRow.meeting = row;
                const d = getRowData(row, ['title', 'country', 'meetingDate']);
                const form = document.getElementById('meeting-form');

                document.getElementById('meeting-modal-title').textContent = 'تعديل اجتماع';
                if (d.updateUrl) {
                    form.action = d.updateUrl;
                }
                document.getElementById('meeting-form-method').value = 'PUT';

                document.getElementById('meeting-title').value = d.title;
                document.getElementById('meeting-title').required = d.title !== '';

                syncSelectOptionality(document.getElementById('meeting-country'), d.country);

                document.getElementById('meeting-date').value = d.meetingDate;

                openModal('meeting-modal');
            }

            document.getElementById('contact-form')?.addEventListener('submit', function (e) {
                if (!activeEditRow.contact) return;
                submitEditWithoutReload(e, {
                    form: this,
                    row: activeEditRow.contact,
                    tableId: 'contacts-table',
                    modalId: 'contact-modal',
                    values: {
                        name: document.getElementById('contact-name').value.trim(),
                        country: document.getElementById('contact-country').value,
                        createdAt: document.getElementById('contact-created-at').value.trim(),
                        phone: document.getElementById('contact-phone').value.trim(),
                        email: document.getElementById('contact-email').value.trim(),
                        opposingLawyerPhone: document.getElementById('contact-opposing-lawyer-phone').value.trim()
                    }
                });
            });

            document.getElementById('promotion-form')?.addEventListener('submit', function (e) {
                if (!activeEditRow.promotion) return;
                submitEditWithoutReload(e, {
                    form: this,
                    row: activeEditRow.promotion,
                    tableId: 'promotions-table',
                    modalId: 'promotion-modal',
                    values: {
                        name: document.getElementById('promotion-name').value.trim(),
                        country: document.getElementById('promotion-country').value,
                        createdAt: document.getElementById('promotion-created-at').value.trim(),
                        phone: document.getElementById('promotion-phone').value.trim(),
                        email: document.getElementById('promotion-email').value.trim()
                    }
                });
            });

            document.getElementById('meeting-form')?.addEventListener('submit', function (e) {
                if (!activeEditRow.meeting) return;
                submitEditWithoutReload(e, {
                    form: this,
                    row: activeEditRow.meeting,
                    tableId: 'meetings-table',
                    modalId: 'meeting-modal',
                    values: {
                        title: document.getElementById('meeting-title').value.trim(),
                        country: document.getElementById('meeting-country').value,
                        meetingDate: document.getElementById('meeting-date').value.trim()
                    }
                });
            });

            function getSelectedRow(tableId, checkboxSelector) {
                const table = document.getElementById(tableId);
                if (!table) return null;
                const checked = table.querySelector(checkboxSelector + ':checked');
                return checked ? checked.closest('tr') : table.querySelector('tbody tr');
            }

            async function deleteRowItem(row, tableId) {
                if (!row) return;
                const deleteUrl = row.getAttribute('data-delete-url');
                if (deleteUrl) {
                    try {
                        const res = await fetch(deleteUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ _method: 'DELETE' })
                        });
                        if (!res.ok) {
                            console.error('Delete request failed:', res.status);
                        }
                    } catch (err) {
                        console.error('Delete error:', err);
                    }
                }

                row.remove();
                if (tableControllers[tableId]) {
                    tableControllers[tableId].refresh();
                }
            }

            function initPaginatedTable(config) {
                const table = document.getElementById(config.tableId);
                const wrapper = document.getElementById(config.wrapperId);
                const searchInput = document.getElementById(config.searchId);
                const entriesSelect = document.getElementById(config.entriesId);
                const paginationEl = document.getElementById(config.paginationId);
                const resultsCountEl = document.getElementById(config.resultsCountId);

                if (!table || !wrapper) return;

                let currentPage = 1;

                function getRows() {
                    return Array.from(table.querySelectorAll('tbody tr'));
                }

                function syncVerticalScroll(visibleCount, allRows) {
                    if (visibleCount > 10) {
                        const thead = table.querySelector('thead');
                        const headerHeight = thead ? thead.offsetHeight : 42;
                        const visibleRowEls = allRows.filter((r) => r.style.display !== 'none');

                        let tenRowsHeight = 0;
                        for (let i = 0; i < Math.min(10, visibleRowEls.length); i++) {
                            tenRowsHeight += visibleRowEls[i].offsetHeight;
                        }

                        wrapper.style.maxHeight = (headerHeight + tenRowsHeight + 4) + 'px';
                        wrapper.style.overflowY = 'auto';
                    } else {
                        wrapper.style.maxHeight = 'none';
                        wrapper.style.overflowY = 'visible';
                    }
                }

                function renderPagination(totalPages) {
                    if (!paginationEl) return;
                    paginationEl.innerHTML = '';

                    if (totalPages <= 1) return;

                    const prevBtn = document.createElement('button');
                    prevBtn.type = 'button';
                    prevBtn.className = 'p-1.5 text-slate-400 hover:text-white transition disabled:opacity-40';
                    prevBtn.setAttribute('aria-label', 'السابق');
                    prevBtn.innerHTML = '&larr;';
                    prevBtn.disabled = currentPage === 1;
                    prevBtn.addEventListener('click', function () {
                        if (currentPage > 1) {
                            currentPage--;
                            updateTable();
                        }
                    });
                    paginationEl.appendChild(prevBtn);

                    for (let p = 1; p <= totalPages; p++) {
                        const pageBtn = document.createElement('button');
                        pageBtn.type = 'button';
                        pageBtn.textContent = String(p);
                        pageBtn.className = p === currentPage
                            ? 'w-6 h-6 rounded bg-white text-[#0b1221] font-bold transition'
                            : 'w-6 h-6 rounded text-slate-300 hover:bg-[#172440] transition';
                        pageBtn.addEventListener('click', function () {
                            currentPage = p;
                            updateTable();
                        });
                        paginationEl.appendChild(pageBtn);
                    }

                    const nextBtn = document.createElement('button');
                    nextBtn.type = 'button';
                    nextBtn.className = 'p-1.5 text-slate-400 hover:text-white transition disabled:opacity-40';
                    nextBtn.setAttribute('aria-label', 'التالي');
                    nextBtn.innerHTML = '&rarr;';
                    nextBtn.disabled = currentPage === totalPages;
                    nextBtn.addEventListener('click', function () {
                        if (currentPage < totalPages) {
                            currentPage++;
                            updateTable();
                        }
                    });
                    paginationEl.appendChild(nextBtn);
                }

                function updateTable() {
                    const allRows = getRows();
                    const term = searchInput ? searchInput.value.trim().toLowerCase() : '';
                    const limitVal = entriesSelect ? entriesSelect.value : 'all';

                    const matchingRows = allRows.filter(function (row) {
                        return !term || row.textContent.toLowerCase().includes(term);
                    });

                    const totalMatching = matchingRows.length;
                    if (resultsCountEl) {
                        resultsCountEl.textContent = String(totalMatching);
                    }

                    let pageSize = totalMatching || 1;
                    let totalPages = 1;

                    if (limitVal !== 'all') {
                        pageSize = Math.max(1, parseInt(limitVal, 10));
                        totalPages = Math.max(1, Math.ceil(totalMatching / pageSize));
                    }

                    if (currentPage > totalPages) {
                        currentPage = totalPages;
                    }

                    const startIdx = limitVal === 'all' ? 0 : (currentPage - 1) * pageSize;
                    const endIdx = limitVal === 'all' ? totalMatching : startIdx + pageSize;

                    let visibleCount = 0;
                    allRows.forEach(function (row) {
                        row.style.display = 'none';
                    });

                    matchingRows.forEach(function (row, idx) {
                        if (idx >= startIdx && idx < endIdx) {
                            row.style.display = '';
                            visibleCount++;
                        }
                    });

                    renderPagination(totalPages);
                    syncVerticalScroll(visibleCount, allRows);
                }

                if (searchInput) {
                    searchInput.addEventListener('input', function () {
                        currentPage = 1;
                        updateTable();
                    });
                }

                if (entriesSelect) {
                    entriesSelect.addEventListener('change', function () {
                        currentPage = 1;
                        updateTable();
                    });
                }

                const selectAllEl = document.getElementById(config.selectAllId);
                if (selectAllEl) {
                    selectAllEl.addEventListener('change', function () {
                        table.querySelectorAll(config.rowCheckboxSelector).forEach(function (cb) {
                            if (cb.closest('tr').style.display !== 'none') {
                                cb.checked = selectAllEl.checked;
                            }
                        });
                    });
                }

                tableControllers[config.tableId] = {
                    refresh: updateTable
                };

                updateTable();
            }

            document.getElementById('openAddContactBtn')?.addEventListener('click', openContactCreate);
            document.getElementById('editSelectedContactBtn')?.addEventListener('click', function () {
                openContactEdit(getSelectedRow('contacts-table', '.contact-row-checkbox'));
            });
            document.querySelectorAll('.edit-single-contact-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    openContactEdit(btn.closest('tr'));
                });
            });
            document.querySelectorAll('.delete-single-contact-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    deleteRowItem(btn.closest('tr'), 'contacts-table');
                });
            });
            document.getElementById('deleteSelectedContactsBtn')?.addEventListener('click', async function () {
                const rows = Array.from(document.querySelectorAll('#contacts-table .contact-row-checkbox:checked')).map(cb => cb.closest('tr'));
                for (const row of rows) {
                    await deleteRowItem(row, 'contacts-table');
                }
            });

            document.getElementById('openAddPromotionBtn')?.addEventListener('click', openPromotionCreate);
            document.getElementById('editSelectedPromotionBtn')?.addEventListener('click', function () {
                openPromotionEdit(getSelectedRow('promotions-table', '.promotion-row-checkbox'));
            });
            document.querySelectorAll('.edit-single-promotion-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    openPromotionEdit(btn.closest('tr'));
                });
            });
            document.querySelectorAll('.delete-single-promotion-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    deleteRowItem(btn.closest('tr'), 'promotions-table');
                });
            });
            document.getElementById('deleteSelectedPromotionsBtn')?.addEventListener('click', async function () {
                const rows = Array.from(document.querySelectorAll('#promotions-table .promotion-row-checkbox:checked')).map(cb => cb.closest('tr'));
                for (const row of rows) {
                    await deleteRowItem(row, 'promotions-table');
                }
            });

            document.getElementById('openAddMeetingBtn')?.addEventListener('click', openMeetingCreate);
            document.getElementById('editSelectedMeetingBtn')?.addEventListener('click', function () {
                openMeetingEdit(getSelectedRow('meetings-table', '.meeting-row-checkbox'));
            });
            document.querySelectorAll('.edit-single-meeting-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    openMeetingEdit(btn.closest('tr'));
                });
            });
            document.querySelectorAll('.delete-single-meeting-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    deleteRowItem(btn.closest('tr'), 'meetings-table');
                });
            });
            document.getElementById('deleteSelectedMeetingsBtn')?.addEventListener('click', async function () {
                const rows = Array.from(document.querySelectorAll('#meetings-table .meeting-row-checkbox:checked')).map(cb => cb.closest('tr'));
                for (const row of rows) {
                    await deleteRowItem(row, 'meetings-table');
                }
            });

            initPaginatedTable({
                tableId: 'contacts-table',
                wrapperId: 'contacts-table-wrapper',
                searchId: 'contactsSearchInput',
                entriesId: 'contactsEntriesSelect',
                paginationId: 'contactsPagination',
                resultsCountId: 'contactsResultsCount',
                selectAllId: 'selectAllContacts',
                rowCheckboxSelector: '.contact-row-checkbox',
            });

            initPaginatedTable({
                tableId: 'promotions-table',
                wrapperId: 'promotions-table-wrapper',
                searchId: 'promotionsSearchInput',
                entriesId: 'promotionsEntriesSelect',
                paginationId: 'promotionsPagination',
                resultsCountId: 'promotionsResultsCount',
                selectAllId: 'selectAllPromotions',
                rowCheckboxSelector: '.promotion-row-checkbox',
            });

            initPaginatedTable({
                tableId: 'meetings-table',
                wrapperId: 'meetings-table-wrapper',
                searchId: 'meetingsSearchInput',
                entriesId: 'meetingsEntriesSelect',
                paginationId: 'meetingsPagination',
                resultsCountId: 'meetingsResultsCount',
                selectAllId: 'selectAllMeetings',
                rowCheckboxSelector: '.meeting-row-checkbox',
            });
        });
    </script>
@endpush