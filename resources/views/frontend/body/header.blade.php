<header class="site-header">
    @php
        $setting = App\Models\Setting::first();
        // Split the Khmer name into two parts based on the word "នាយកដ្ឋាន"
        $khName = $setting->name_kh ?? '';
        $parts = explode('នាយកដ្ឋាន', $khName, 2);

        $line1 = $parts[0] ?? ''; // Gets "អគ្គលេខាធិការដ្ឋាន"
        $line2 = isset($parts[1]) ? 'នាយកដ្ឋាន' . $parts[1] : ''; // Gets "នាយកដ្ឋានធនធានមនុស្ស"
    @endphp
    <!-- Top Info Bar -->
    <div class="topbar d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <span class="topbar-item"><i class="fa-solid fa-phone"></i>{{ $setting->phone }}</span>
                <span class="topbar-item"><i class="fa-solid fa-envelope"></i>{{ $setting->email }}</span>
                <span class="topbar-item d-none d-lg-inline"><i class="fa-solid fa-location-dot"></i>
                    <a href="https://maps.app.goo.gl/DnUeXt7qfqUYu9Yu8" target="_blank"
                        rel="noopener noreferrer">{{ $isEnglish ? ($setting->address_en ?? $setting->address_kh) : $setting->address_kh }}</a>
                </span>
            </div>
            <div class="d-flex align-items-center">
                <a href="https://web.facebook.com/profile.php?id=61569538376239&sk=about" class="topbar-item mb-0"><i
                        class="fa-brands fa-facebook"></i></a>
                <a href="#" class="topbar-item mb-0"><i class="fa-brands fa-youtube"></i></a>
                <a href="#" class="topbar-item mb-0 me-0"><i class="fa-brands fa-telegram"></i></a>

                <select class="lang-select ms-3" id="languageSelect" onchange="changeLanguage(this)">
                    <option value="{{ route('lang.khmer') }}" {{ session('language') == 'khmer' ? 'selected' : '' }}>ខ្មែរ
                    </option>
                    <option value="{{ route('lang.english') }}" {{ session('language') == 'english' ? 'selected' : '' }}>
                        English</option>
                </select>
            </div>
        </div>
    </div>
    <!-- Brand row -->
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <a href="{{ route('frontend.index') }}" class="brand-wrap text-decoration-none">
                <div class="brand-logo"><img src="{{ asset($setting->logo) }}" alt=""></div>
                <div class="brand-text text-center">
                    <p class="brand-title">{{ $line1 }}</p>
                    <p class="brand-title">{{ $line2 }}</p>
                    <p class="brand-sub">{{ $setting->name_en }}</p>
                </div>
            </a>
            <div class="header-tools">

                @guest
                    <!-- បង្ហាញប៊ូតុង Login ប្រសិនបើ User មិនទាន់ Logged in -->
                    <div class="position-relative">
                        <a href="{{ route('login') }}" class="header-icon-btn d-none d-md-flex" aria-label="Login"
                            title="{{ $isEnglish ? 'Login' : 'ចូលគណនី' }}">
                            <i class="fa-solid fa-user"></i>
                        </a>
                    </div>
                @else
                    <!-- បង្ហាញប៊ូតុង Logout ប្រសិនបើ User បាន Logged in រួចរាល់ -->
                    <div class="position-relative">
                        <form action="{{ route('logout') }}" method="POST" id="logout-form" class="d-inline">
                            @csrf
                            <button type="submit" class="header-icon-btn d-none d-md-flex border-0"
                                aria-label="Logout" title="{{ $isEnglish ? 'Logout' : 'ចាកចេញ' }}">
                                <i class="fa-solid fa-right-from-bracket text-danger"></i>
                            </button>
                        </form>
                    </div>
                @endguest

                <!-- ប៊ូតុង Contact (មានទម្រង់ដដែល) -->
                <a href="{{ route('frontend.connect') }}" class="header-icon-btn d-none d-md-flex" aria-label="Contact">
                    <i class="fa-solid fa-envelope"></i>
                </a>
            </div>
        </div>
    </div>
</header>