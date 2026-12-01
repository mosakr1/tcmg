<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $contacts = [];
        for ($i = 1; $i <= 15; $i++) {
            $contacts[] = [
                'id' => $i,
                'name' => "جهة الاتصال $i",
                'country' => 'مصر',
                'created_at' => '2024-02-13/16:12:23',
                'phone' => '0100000000',
                'email' => 'admin23@gmail.com',
                'opposing_lawyer_phone' => '0100000000',
                'category' => $i % 2 === 0 ? 'محامي' : 'عميل',
            ];
        }

        $promotions = [];
        for ($i = 1; $i <= 12; $i++) {
            $promotions[] = [
                'id' => $i,
                'name' => 'شخص ' . $i,
                'country' => 'مصر',
                'created_at' => '2024-02-13/16:12:23',
                'phone' => '0100000000',
                'email' => 'admin23@gmail.com',
            ];
        }

        $meetings = [];
        for ($i = 1; $i <= 14; $i++) {
            $meetings[] = [
                'id' => $i,
                'title' => 'اجتماع ' . $i,
                'country' => 'مصر',
                'meeting_date' => '2024-02-13/16:12:23',
            ];
        }

        $countries = ['مصر', 'السعودية', 'الإمارات', 'الكويت', 'قطر', 'الأردن'];
        $categories = ['عميل', 'محامي'];

        return view('contacts.index', [
            'contacts' => $contacts,
            'contactsTotal' => count($contacts),
            'contactsCurrentPage' => 1,
            'contactsLastPage' => 1,

            'promotions' => $promotions,
            'promotionsTotal' => count($promotions),
            'promotionsCurrentPage' => 1,
            'promotionsLastPage' => 1,

            'meetings' => $meetings,
            'meetingsTotal' => count($meetings),
            'meetingsCurrentPage' => 1,
            'meetingsLastPage' => 1,

            'countries' => $countries,
            'categories' => $categories,
        ]);
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'category' => ['required', 'in:عميل,محامي'],
        ]);

        return redirect()->route('contacts.index')->with('status', 'تم حفظ جهة الاتصال بنجاح.');
    }

    public function storePromotion(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        return redirect()->route('contacts.index')->with('status', 'تمت إضافة الشخص إلى قائمة الترويج بنجاح.');
    }

    public function storeMeeting(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'meeting_date' => ['required', 'string', 'max:50'],
        ]);

        return redirect()->route('contacts.index')->with('status', 'تمت إضافة الاجتماع بنجاح.');
    }
}