<header dir="ltr" class="h-20 px-6 flex items-center justify-between gap-4 bg-transparent">
    <!-- Left Side (Profile, Messages, Notifications, Language) -->
    <div class="flex items-center gap-5 shrink-0">
        <!-- Admin Profile & Logout Dropdown -->
        <div class="relative" id="profile-menu-wrapper">
            <button type="button" id="profile-menu-btn"
                class="flex items-center gap-2.5 cursor-pointer group focus:outline-none">
                <img src="https://ui-avatars.com/api/?name=Admin&background=1e2d4a&color=ffffff&bold=true" alt="Admin"
                    class="w-9 h-9 rounded-full object-cover border border-[#1e2d4a]">
                <span class="text-xs font-semibold text-white">{{ session('user_role_label') ?? 'غير مسجل' }}</span>
                <svg id="profile-menu-arrow" class="w-4 h-4 text-slate-300 transition-transform duration-200"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div id="profile-menu-dropdown" dir="rtl"
                class="hidden absolute left-0 mt-2 w-44 rounded-lg bg-[#121d33] border border-[#283b61] shadow-xl py-1.5 z-50">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-red-300 hover:text-white hover:bg-[#8b2635]/40 transition text-right">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Messages Icon -->
        <a href="#" class="relative text-slate-200 hover:text-white transition" title="الرسائل">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8 10h8M8 14h5m-7 6l-3-3V6a2 2 0 012-2h14a2 2 0 012 2v11a2 2 0 01-2 2H6z" />
            </svg>
        </a>

        <!-- Notifications Icon with Badge -->
        <a href="#" class="relative text-slate-200 hover:text-white transition" title="الإشعارات">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <span
                class="absolute -top-2 -right-2 min-w-[18px] h-[18px] px-1 rounded-full bg-[#4f46e5] text-white text-[11px] font-bold flex items-center justify-center leading-none">
                5
            </span>
        </a>

        <!-- Language Switcher (Egypt Flag) -->
        <div class="flex items-center gap-1.5 cursor-pointer select-none" title="اللغة">
            <svg class="w-6 h-4 rounded-[2px] overflow-hidden shrink-0" viewBox="0 0 24 16">
                <rect width="24" height="5.33" y="0" fill="#CE1126" />
                <rect width="24" height="5.33" y="5.33" fill="#FFFFFF" />
                <rect width="24" height="5.34" y="10.66" fill="#000000" />
                <circle cx="12" cy="8" r="1.5" fill="#C09300" />
            </svg>
            <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
        </div>
    </div>

    <!-- Center Search Input -->
    <div class="flex-1 max-w-xl mx-auto">
        <form action="#" method="GET" class="relative">
            <input type="text" name="q" dir="rtl" placeholder="كيف يمكنني مساعدتك؟"
                class="w-full h-10 bg-white text-slate-900 placeholder:text-slate-500 text-sm rounded-full pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
            <button type="submit"
                class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-800">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
        </form>
    </div>

    <!-- Balance Spacer -->
    <div class="hidden xl:block w-36 shrink-0"></div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const wrapper = document.getElementById('profile-menu-wrapper');
        const btn = document.getElementById('profile-menu-btn');
        const dropdown = document.getElementById('profile-menu-dropdown');
        const arrow = document.getElementById('profile-menu-arrow');

        if (!wrapper || !btn || !dropdown) return;

        function closeDropdown() {
            dropdown.classList.add('hidden');
            if (arrow) arrow.classList.remove('rotate-180');
        }

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isHidden = dropdown.classList.contains('hidden');
            if (isHidden) {
                dropdown.classList.remove('hidden');
                if (arrow) arrow.classList.add('rotate-180');
            } else {
                closeDropdown();
            }
        });

        document.addEventListener('click', function (e) {
            if (!wrapper.contains(e.target)) {
                closeDropdown();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeDropdown();
            }
        });
    });
</script>