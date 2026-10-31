<footer class="site-footer">
    <div class="container footer-top">
        <div class="row g-4">
            @php
                $setting = App\Models\Setting::first();
                // Split the Khmer name into two parts based on the word "នាយកដ្ឋាន"
                $khName = $setting->name_kh ?? '';
                $parts = explode('នាយកដ្ឋាន', $khName, 2);

                $line1 = $parts[0] ?? ''; // Gets "អគ្គលេខាធិការដ្ឋាន"
                $line2 = isset($parts[1]) ? 'នាយកដ្ឋាន' . $parts[1] : ''; // Gets "នាយកដ្ឋានធនធានមនុស្ស"
            @endphp
            <!-- Section logo & Summary information -->
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('frontend.index') }}"
                    class="brand-wrap text-decoration-none mb-3 d-flex align-items-center">
                    <div class="brand-logo"><img src="{{ asset($setting->logo) }}" alt=""></div>
                    <div class="brand-text text-center">
                        <p class="brand-title text-white mb-0">{{ $line1 }}</p>
                        <p class="brand-title text-white mb-0">{{ $line2 }}</p>
                        <p class="brand-sub text-white-50 mb-0">{{ $setting->name_en }}</p>
                    </div>
                </a>
                <p class="footer-desc border-top pt-2">នាយកដ្ឋានធនធានមនុស្ស
                    គណៈកម្មាធិការជាតិជំរុញការអនុវត្តវិធានការគន្លឹះ
                    ក្នុងការកែទម្រង់រដ្ឋបាលសាធារណៈរបស់រាជរដ្ឋាភិបាល នីតិកាលទី៧នៃរដ្ឋសភា (គ.វ.រ.)</p>
                <div class="footer-social">
                    <a href="https://web.facebook.com/profile.php?id=61569538376239&sk=about" aria-label="Facebook"><i
                            class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#" aria-label="Telegram"><i class="fa-brands fa-telegram"></i></a>
                </div>
            </div>

            <!-- Section link -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5 class="border-bottom pb-2 mb-3">{{ $isEnglish ? 'Link' : 'តំណភ្ជាប់' }}</h5>
                <ul class="list-unstyled">

                    @foreach ($mainpages as $main)

                        @php
                            // កំណត់ការបង្ហាញអត្ថបទទៅតាមភាសាដែលបានជ្រើសរើស (Khmer / English)
                            $isEnglish = session('language') == 'english';
                            $menuName = $isEnglish ? ($main->name_en ?? $main->name_kh) : $main->name_kh;
                          @endphp

                        <li class="mb-2">
                            @if($main->name_kh == 'ទំព័ដើម')
                                {{-- ទៅកាន់ទំព័រ ទំព័ដើម --}}
                                <a href="{{ route('frontend.index') }}" class="text-decoration-none fw-bold">
                                    {{ $menuName }}
                                </a>
                            @elseif($main->name_kh == 'ការិយាល័យ')
                                {{-- ទៅកាន់ទំព័រ ការិយាល័យ --}}
                                <a href="{{ route('frontend.mainpage', $main->id) }}" class="text-decoration-none fw-bold">
                                    {{ $menuName }}
                                </a>
                            @elseif($main->name_kh == 'លិខិតបទដ្ឋានគតិយុត្ត')
                                {{-- ទៅកាន់ទំព័រ លិខិតបទដ្ឋានគតិយុត្ត --}}
                                <a href="{{ route('frontend.legalDocument') }}" class="text-decoration-none fw-bold">
                                    {{ $menuName }}
                                </a>
                            @elseif($main->name_kh == 'កំណែទម្រង់រដ្ឋបាល')
                                {{-- ទៅកាន់ទំព័រ កំណែទម្រង់រដ្ឋបាល --}}
                                <a href="{{ route('frontend.administrativeReform') }}" class="text-decoration-none fw-bold">
                                    {{ $menuName }}
                                </a>
                            @elseif($menuName == 'ការបោះពុម្ពផ្សាយ')
                                {{-- ទៅកាន់ទំព័រ ការបោះពុម្ពផ្សាយ --}}
                                <a href="{{ route('frontend.publication') }}" class="text-decoration-none fw-bold">
                                    {{ $menuName }}
                                </a>
                            @elseif($main->name_kh == 'ព័ត៌មាន និងឯកសារ')
                                {{-- ទៅកាន់ទំព័រ ព័ត៌មាន និងឯកសារ --}}
                                <a href="{{ route('frontend.infoDocument') }}" class="text-decoration-none fw-bold">
                                    {{ $menuName }}
                                </a>
                            @elseif($main->name_kh == 'ទំនាក់ទំនង')
                                {{-- ទៅកាន់ទំព័រ ទំនាក់ទំនង --}}
                                <a href="{{ route('frontend.connect') }}" class="text-decoration-none fw-bold">
                                    {{ $menuName }}
                                </a>
                            @else
                                {{-- Main Page ធម្មតាផ្សេងទៀត (ឧ. ការិយាល័យ) --}}
                                <a href="{{ route('frontend.mainpage', $main->id) }}" class="text-decoration-none fw-bold">
                                    {{ $menuName }}
                                </a>

                                {{-- ពិនិត្យ និងបង្ហាញ Subpages (ទំព័ររង) របស់វា --}}
                                @if(isset($main->subpages) && $main->subpages->count() > 0)
                                    <ul class="list-unstyled ps-3 mt-1">
                                        @foreach ($main->subpages as $sub)
                                            @php
                                                $subName = $isEnglish ? ($sub->name_en ?? $sub->name_kh ?? $sub->title) : ($sub->name_kh ?? $sub->title);
                                              @endphp
                                            <li class="mb-1">
                                                <a href="{{ route('frontend.subpage', $sub->id) }}"
                                                    class="text-muted small text-decoration-none">
                                                    - {{ $subName }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Section Contact -->
            <div class="col-lg-3 col-md-6">
                <h5 class="border-bottom pb-2 mb-3">{{ $isEnglish ? 'Contact Information' : 'ព័ត៌មានទំនាក់ទំនង' }}</h5>
                <ul class="footer-contact list-unstyled">
                    <li><i class="fa-solid fa-location-dot me-2"></i>
                        <span>
                            {{ $isEnglish ? ($setting->address_en ?? $setting->address_kh) : ('មហាវិថីព្រះនរោត្តម, ' . $setting->address_kh) }}
                        </span>
                    </li>
                    <li><i class="fa-solid fa-phone me-2"></i><span>{{ $setting->phone }}</span></li>
                    <li><i class="fa-solid fa-envelope me-2"></i><span>{{ $setting->email }}</span></li>
                    <li><i class="fa-solid fa-clock me-2"></i><span>{{ $isEnglish ? 'Working Hours' : 'ម៉ោងធ្វើការ' }},
                            {{ $isEnglish ? '7:30 AM - 5:00 PM' : '៧:៣០ ព្រឹក - ៥:០០ ល្ងាច' }}</span></li>
                </ul>
            </div>

            <!-- Section Map -->
            <div class="col-lg-3 col-md-6">
                <h5 class="border-bottom pb-2 mb-3">{{ $isEnglish ? 'Location' : 'ទីតាំង' }}</h5>
                <!-- Map Preview Container -->
                <a href="https://www.google.com/maps/place/Ministry+of+Education,+Youth+and+Sport/@11.5610193,104.9271252,17z/data=!3m1!4b1!4m6!3m5!1s0x31095139dff82d37:0xba521b7b4a67ff0d!8m2!3d11.5610193!4d104.9271252!16s%2Fg%2F1tdwgzd6!5m1!1e1?entry=ttu"
                    target="_blank" rel="noopener noreferrer" class="d-block">
                    <div class="map-container rounded-4 overflow-hidden shadow-sm mt-2" style="height: 200px;">
                        <iframe
                            src="https://www.google.com/maps?q=Ministry+of+Education,+Youth+and+Sport,+Phnom+Penh,+Cambodia&output=embed"
                            width="100%" height="100%" style="border:0; pointer-events:none;" loading="lazy">
                        </iframe>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            &copy; <span class="current-year">2026</span> អគ្គលេខាធិការដ្ឋាននាយកដ្ឋានធនធានមនុស្ស រក្សាសិទ្ធិគ្រប់យ៉ាង។
        </div>
    </div>
</footer>