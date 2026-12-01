<!DOCTYPE html>
<html lang="ar" dir="rtl" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>تسجيل الدخول - TCMG</title>

    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        html,
        body {
            font-family: 'Cairo', ui-sans-serif, system-ui, sans-serif;
            background-color: #0b1221;
            color: #ffffff;
        }

        .tcmg-checkbox {
            appearance: none;
            -webkit-appearance: none;
            width: 14px;
            height: 14px;
            border: 1.3px solid rgba(148, 163, 184, 0.75);
            border-radius: 3px;
            background-color: transparent;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .tcmg-checkbox:hover {
            border-color: #ffffff;
        }

        .tcmg-checkbox:checked {
            background-color: #172440;
            border-color: #9a6b2f;
        }

        .tcmg-checkbox:checked::after {
            content: "";
            width: 8px;
            height: 4.5px;
            border-left: 1.6px solid #ffffff;
            border-bottom: 1.6px solid #ffffff;
            transform: rotate(-45deg) translateY(-0.5px);
        }
    </style>
</head>

<body
    class="min-h-screen bg-[#0b1221] text-white flex items-center justify-center px-4 py-2.5 antialiased selection:bg-[#9a6b2f]/30 selection:text-white relative overflow-hidden">

    <!-- Subtle Ambient Background Glow -->
    <div class="pointer-events-none absolute -top-32 -right-32 w-96 h-96 rounded-full bg-[#9a6b2f]/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 -left-32 w-96 h-96 rounded-full bg-[#1e2d4a]/40 blur-3xl"></div>

    <div class="w-full max-w-md z-10 space-y-2.5">
        <!-- Brand Logo -->
        <div class="flex items-center justify-center px-5 pt-.5 pb-6">
            <a href="{{ route('dashboard') }}" class="block">
                <img src="{{ asset('images/tcmg-logo.png') }}" alt="TCMG" class="w-[146px] h-[48px] object-contain">
            </a>
        </div>

        <!-- Login Card -->
        <div class="bg-[#121d33] rounded-xl border border-[#283b61]/80 shadow-2xl overflow-hidden">
            <div class="px-6 py-3 border-b border-[#1e2d4a]/80">
                <h2 class="text-base font-bold text-white text-right leading-tight">تسجيل الدخول</h2>
                <p class="text-[11px] text-slate-300 mt-0.5 text-right">اختر دورك الوظيفي وأدخل بيانات الحساب للمتابعة
                </p>
            </div>

            <form action="{{ route('login.submit') }}" method="POST" class="px-6 py-3.5 space-y-2.5">
                @csrf

                @if ($errors->any())
                    <div
                        class="bg-[#8b2635]/20 border border-[#8b2635] text-red-200 text-[11px] px-3.5 py-2 rounded-lg space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <!-- الدور (Role Dropdown) -->
                <div>
                    <label for="role" class="block text-xs font-semibold text-white mb-1 text-right">الدور</label>
                    <div class="relative">
                        <select id="role" name="role" required
                            class="w-full h-10 appearance-none bg-white text-slate-900 text-xs font-semibold rounded-md pr-3.5 pl-9 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f] cursor-pointer">
                            <option value="" disabled {{ old('role') ? '' : 'selected' }} class="text-slate-400">الدور
                            </option>
                            @php
                                $rolesList = $roles ?? [
                                    'admin' => 'مدير النظام (Admin)',
                                    'lawyer' => 'محامي',
                                    'legal_consultant' => 'مستشار قانوني',
                                    'admin_staff' => 'موظف إداري',
                                    'accountant' => 'محاسب',
                                    'secretary' => 'سكرتارية',
                                ];
                            @endphp
                            @foreach ($rolesList as $roleKey => $roleLabel)
                                <option value="{{ $roleKey }}" {{ old('role') === $roleKey ? 'selected' : '' }}
                                    class="text-slate-900 font-medium py-2">
                                    {{ $roleLabel }}
                                </option>
                            @endforeach
                        </select>
                        <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3 top-1/2 -translate-y-1/2"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>

                <!-- البريد الإلكتروني أو اسم المستخدم -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-white mb-1 text-right">البريد الإلكتروني
                        أو اسم المستخدم</label>
                    <div class="relative">
                        <input type="text" id="email" name="email" value="{{ old('email') }}" required
                            placeholder="أدخل البريد الإلكتروني"
                            class="w-full h-10 bg-white text-slate-900 placeholder:text-slate-400 text-xs font-medium rounded-md pr-3.5 pl-9 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3 top-1/2 -translate-y-1/2"
                            fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                </div>

                <!-- كلمة المرور -->
                <div>
                    <label for="password" class="block text-xs font-semibold text-white mb-1 text-right">كلمة
                        المرور</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required placeholder="••••••••"
                            class="w-full h-10 bg-white text-slate-900 placeholder:text-slate-400 text-xs font-medium rounded-md pr-3.5 pl-9 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        <button type="button" id="togglePasswordBtn" title="إظهار / إخفاء كلمة المرور"
                            class="text-slate-500 hover:text-slate-800 absolute left-3 top-1/2 -translate-y-1/2 transition">
                            <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- تذكرني -->
                <div class="flex items-center justify-between pt-0.5">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="tcmg-checkbox">
                        <span>تذكّرني</span>
                    </label>
                </div>

                <!-- زر تسجيل الدخول -->
                <div class="pt-0.5">
                    <button type="submit"
                        class="w-full h-10 rounded-md bg-[#172440] hover:bg-[#9a6b2f] border border-[#283b61] hover:border-[#9a6b2f] text-white text-sm font-bold flex items-center justify-center gap-2 transition duration-200 shadow-md">
                        <span>دخول</span>
                        <span>&larr;</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roleSelect = document.getElementById('role');
            const togglePasswordBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');

            // تلوين النص الافتراضي للقائمة المنسدلة بالرمادي حتى يتم الاختيار
            function updateSelectColor() {
                if (!roleSelect) return;
                if (!roleSelect.value) {
                    roleSelect.classList.add('text-slate-400');
                    roleSelect.classList.remove('text-slate-900');
                } else {
                    roleSelect.classList.remove('text-slate-400');
                    roleSelect.classList.add('text-slate-900');
                }
            }

            if (roleSelect) {
                updateSelectColor();
                roleSelect.addEventListener('change', updateSelectColor);
            }

            // إظهار وإخفاء كلمة المرور
            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                });
            }
        });
    </script>
</body>

</html>