@extends('frontend.layout')
@section('content')
    <main>
        <!-- Navbar ត្រូវបានបន្ថែមទីនេះ ដើម្បីឱ្យវាបង្ហាញចេញមក -->
        <nav class="navbar navbar-expand-lg main-navbar">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav d-flex align-items-center">


                        @forelse($mainpages as $main)

                            @php
                                // កំណត់ការបង្ហាញអត្ថបទទៅតាមភាសាដែលបានជ្រើសរើស (Khmer / English)
                                $isEnglish = session('language') == 'english';
                                $menuName = $isEnglish ? ($main->name_en ?? $main->name_kh) : $main->name_kh;
                            @endphp

                            @if($main->name_kh == 'ទំព័រដើម')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.index') ? 'active' : '' }}"
                                        href="{{ route('frontend.index') }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'ការិយាល័យ')
                                <li class="nav-item m-1">
                                    <!-- ឆែក routeIs ឬ request()->is ដើម្បីឱ្យវា active ពេលស្ថិតក្នុងទំព័រ office ឬ mainpage/subpage របស់វា -->
                                    <a class="nav-link px-3 rounded-pill {{ (request()->routeIs('frontend.mainpage') || request()->routeIs('frontend.subpage') || request()->is('office*')) ? 'active' : '' }}"
                                        href="{{ route('frontend.mainpage', $main->id) }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'លិខិតបទដ្ឋានគតិយុត្ត')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.legalDocument') ? 'active' : '' }}"
                                        href="{{ route('frontend.legalDocument') }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'កំណែទម្រង់រដ្ឋបាល')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.administrativeReform') ? 'active' : '' }}"
                                        href="{{ route('frontend.administrativeReform') }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'ការបោះពុម្ពផ្សាយ')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.publication') ? 'active' : '' }}"
                                        href="{{ route('frontend.publication') }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'ព័ត៌មាន និងឯកសារ')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.infoDocument') ? 'active' : '' }}"
                                        href="{{ route('frontend.infoDocument') }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'ទំនាក់ទំនង')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.connect') ? 'active' : '' }}"
                                        href="{{ route('frontend.connect') }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif(isset($main->subpages) && $main->subpages->count() > 0)
                                <li class="nav-item dropdown m-1">
                                    <a class="nav-link dropdown-toggle px-3 rounded-pill {{ (request()->is('mainpage/' . $main->id) || (isset($sub) && $sub->main_page_id == $main->id)) ? 'active' : '' }}"
                                        href="#" id="navbarDropdown{{ $main->id }}" role="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        {{ $menuName }}
                                    </a>
                                    <ul class="dropdown-menu shadow border-0 rounded-3"
                                        aria-labelledby="navbarDropdown{{ $main->id }}">
                                        @foreach($main->subpages as $sub)

                                            @php
                                                $subName = $isEnglish ? ($sub->name_en ?? $sub->name_kh ?? $sub->title) : ($sub->name_kh ?? $sub->title);
                                            @endphp

                                            <li>
                                                <a class="dropdown-item py-2 px-3" href="{{ route('frontend.subpage', $sub->id) }}">
                                                    {{ $subName }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>

                            @else
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->is('mainpage/' . $main->id) ? 'active' : '' }}"
                                        href="{{ route('frontend.mainpage', $main->id) }}">
                                        {{ $menuName }}
                                    </a>
                                </li>
                            @endif

                        @empty
                            <li class="p-2 text-muted small">មិនមានទិន្នន័យ</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </nav>

        @php
            // ពិនិត្យមើលថាតើកំពុងប្រើប្រាស់ភាសាអង់គ្លេសដែរឬទេ
            $isEnglish = session('language') == 'english';
            $setting = App\Models\Setting::first();
        @endphp

        <section class="page-banner">
            <div class="container">
                <!-- ចំណងជើងទំព័រ -->
                <h1>{{ $isEnglish ? 'Contact Us' : 'ទំនាក់ទំនង' }}</h1>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <!-- ទំព័រដើម -->
                        <li class="breadcrumb-item">
                            <a href="{{ route('frontend.index') }}">{{ $isEnglish ? 'Home' : 'ទំព័រដើម' }}</a>
                        </li>
                        <!-- ទំព័រ الحالي (ទំនាក់ទំនង) -->
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ $isEnglish ? 'Contact' : 'ទំនាក់ទំនង' }}
                        </li>
                    </ol>
                </nav>
            </div>
        </section>

        <section class="contact-section py-5 bg-light">
            <div class="container py-4">

                <!-- Section Header -->
                <div class="text-center mb-5">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                        <i class="fa-solid fa-paper-plane me-1"></i> {{ $isEnglish ? 'Contact Us' : 'ទំនាក់ទំនង' }}
                    </span>
                    <h2 class="fw-bold text-dark">{{ $isEnglish ? 'Get in Touch With Us' : 'ទាក់ទងមកកាន់ពួកយើង' }}</h2>
                    <p class="text-muted">
                        {{ $isEnglish ? 'If you have any questions or need further information, please feel free to send us a message.' : 'ប្រសិនបើអ្នកមានសំណួរ ឬត្រូវការព័ត៌មានបន្ថែម សូមផ្ញើសារមកកាន់យើងខ្ញុំ' }}
                    </p>
                </div>

                <div class="row g-4">

                    <!-- Left Side: Contact Info Cards -->
                    <div class="col-lg-5">
                        <div class="d-flex flex-column gap-3">

                            <!-- Address Card -->
                            <div class="contact-info-card d-flex align-items-center p-3 rounded-4 bg-white shadow-sm">
                                <div
                                    class="icon-box bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0">
                                    <i class="fa-solid fa-location-dot fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $isEnglish ? 'Address' : 'អាសយដ្ឋាន' }}</h6>
                                    <p class="text-muted small mb-0">
                                        {{ $isEnglish ? ($setting->address_en ?? $setting->address_kh) : $setting->address_kh }}
                                    </p>
                                </div>
                            </div>

                            <!-- Phone Card -->
                            <div class="contact-info-card d-flex align-items-center p-3 rounded-4 bg-white shadow-sm">
                                <div
                                    class="icon-box bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0">
                                    <i class="fa-solid fa-phone fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $isEnglish ? 'Phone Number' : 'លេខទូរសព្ទ' }}</h6>
                                    <p class="text-muted small mb-0">{{ $setting->phone }}</p>
                                </div>
                            </div>

                            <!-- Email Card -->
                            <div class="contact-info-card d-flex align-items-center p-3 rounded-4 bg-white shadow-sm">
                                <div
                                    class="icon-box bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0">
                                    <i class="fa-solid fa-envelope fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $isEnglish ? 'Email Address' : 'អ៊ីមែល' }}</h6>
                                    <p class="text-muted small mb-0">{{ $setting->email }}</p>
                                </div>
                            </div>

                            <!-- Working Hours Card -->
                            <div class="contact-info-card d-flex align-items-center p-3 rounded-4 bg-white shadow-sm">
                                <div
                                    class="icon-box bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0">
                                    <i class="fa-solid fa-clock fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $isEnglish ? 'Working Hours' : 'ម៉ោងធ្វើការ' }}</h6>
                                    <p class="text-muted small mb-0">
                                        {{ $isEnglish ? 'Monday - Friday: 7:30 AM - 5:00 PM' : 'ច័ន្ទ - សុក្រ: ៧:៣០ ព្រឹក - ៥:០០ ល្ងាច' }}
                                    </p>
                                </div>
                            </div>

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

                    <!-- Right Side: Contact Form -->
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 h-100 bg-white">
                            <h4 class="fw-bold mb-4 text-dark">{{ $isEnglish ? 'Send Us a Message' : 'ផ្ញើសារមកកាន់យើង' }}
                            </h4>

                            <form action="{{ route('connect.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">

                                    <!-- Full Name -->
                                    <div class="col-12">
                                        <label for="fullName" class="form-label fw-semibold text-secondary small">
                                            {{ $isEnglish ? 'Full Name' : 'គោត្តនាម និង នាម' }}
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i
                                                    class="fa-regular fa-user text-muted"></i></span>
                                            <input type="text"
                                                class="form-control bg-light border-start-0 rounded-end-3 py-2"
                                                id="fullName" name="name"
                                                placeholder="{{ $isEnglish ? 'Enter your name' : 'បញ្ចូលឈ្មោះរបស់អ្នក' }}"
                                                required>
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-12">
                                        <label for="email" class="form-label fw-semibold text-secondary small">
                                            {{ $isEnglish ? 'Email Address' : 'អាសយដ្ឋានអ៊ីមែល' }}
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i
                                                    class="fa-regular fa-envelope text-muted"></i></span>
                                            <input type="email"
                                                class="form-control bg-light border-start-0 rounded-end-3 py-2" id="email"
                                                name="email" placeholder="name@example.com" required>
                                        </div>
                                    </div>

                                    <!-- Message -->
                                    <div class="col-12">
                                        <label for="message" class="form-label fw-semibold text-secondary small">
                                            {{ $isEnglish ? 'Message' : 'ខ្លឹមសារសារ' }}
                                        </label>
                                        <textarea class="form-control bg-light rounded-3 p-3" id="message" name="message"
                                            rows="4"
                                            placeholder="{{ $isEnglish ? 'Write your message here...' : 'សរសេរសាររបស់អ្នកនៅទីនេះ...' }}"
                                            required></textarea>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="col-12 mt-4">
                                        <button type="submit"
                                            class="btn btn-primary rounded-pill px-4 py-2 fw-semibold w-100 shadow-sm d-flex align-items-center justify-content-center gap-2">
                                            <i class="fa-solid fa-paper-plane"></i>
                                            {{ $isEnglish ? 'Send Message Now' : 'ផ្ញើសារឥឡូវនេះ' }}
                                        </button>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>

                </div>
                <!-- ================= បញ្ជីរាយនាមការិយាល័យ (Office Directory Section) ================= -->
                <div class="row mt-5 pt-4">
                    <div class="col-12 mb-4">
                        <h3 class="fw-bold text-dark text-center">{{ $isEnglish ? 'Office Directory' : 'បញ្ជីរាយនាមការិយាល័យ' }}</h3>
                    </div>

                    <div class="row g-4 justify-content-center">
                        <!-- ការិយាល័យកិច្ចការទូទៅ -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 shadow-sm h-100 office-card rounded-4 overflow-hidden">
                                <div class="card-body p-4">
                                    <h5
                                        class="office-title text-white bg-primary p-2 rounded mb-3 fs-6 fw-semibold text-center">
                                        {{ $isEnglish ? ' General Affairs Office' : 'ការិយាល័យកិច្ចការទូទៅ' }}
                                    </h5>
                                    <p class="mb-2 text-dark">
                                        <i class="fas fa-phone-alt text-primary me-2"></i><strong>លេខទូរស័ព្ទ៖</strong> 012
                                        45 78 96
                                    </p>
                                    <p class="mb-0 text-dark">
                                        <i class="fas fa-envelope text-primary me-2"></i><strong>អ៊ីមែល៖</strong>
                                        example@gmail.com
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- ការិយាល័យបុគ្គលិក -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 shadow-sm h-100 office-card rounded-4 overflow-hidden">
                                <div class="card-body p-4">
                                    <h5
                                        class="office-title text-white bg-primary p-2 rounded mb-3 fs-6 fw-semibold text-center">
                                        {{ $isEnglish ? ' Human Resources Office' : 'ការិយាល័យបុគ្គលិក' }}
                                    </h5>
                                    <p class="mb-2 text-dark">
                                        <i class="fas fa-phone-alt text-primary me-2"></i><strong>{{ $isEnglish ? 'Phone:' : 'លេខទូរស័ព្ទ៖' }}</strong> 012
                                        36 87 45
                                    </p>
                                    <p class="mb-0 text-dark">
                                        <i class="fas fa-envelope text-primary me-2"></i><strong>{{ $isEnglish ? 'Email:' : 'អ៊ីមែល៖' }}</strong>
                                        example123@gmail.com
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- ការិយាល័យផែនការប្រព័ន្ធ និងបច្ចេកវិទ្យា -->
                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 shadow-sm h-100 office-card rounded-4 overflow-hidden">
                                <div class="card-body p-4">
                                    <h5
                                        class="office-title text-white bg-primary p-2 rounded mb-3 fs-6 fw-semibold text-center">
                                         {{ $isEnglish ? ' Human Resources Development Planning Office' : 'ការិយាល័យផែនការប្រព័ន្ធអភិវឌ្ឍន៍ធនធានមនុស្ស' }}
                                    </h5>
                                    <p class="mb-2 text-dark">
                                        <i class="fas fa-phone-alt text-primary me-2"></i><strong>{{ $isEnglish ? 'Phone:' : 'លេខទូរស័ព្ទ៖' }}</strong> 012
                                        36 89 85
                                    </p>
                                    <p class="mb-0 text-dark">
                                        <i class="fas fa-envelope text-primary me-2"></i><strong>{{ $isEnglish ? 'Email:' : 'អ៊ីមែល៖' }}</strong>
                                        example@gmail.com
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- ការិយាល័យផែនការអភិវឌ្ឍនធនមនុស្ស -->
                        <div class="col-md-6 col-lg-6">
                            <div class="card border-0 shadow-sm h-100 office-card rounded-4 overflow-hidden">
                                <div class="card-body p-4">
                                    <h5
                                        class="office-title text-white bg-primary p-2 rounded mb-3 fs-6 fw-semibold text-center">
                                        {{ $isEnglish ? ' Human Resources Development Planning Office' : 'ការិយាល័យផែនការអភិវឌ្ឍនធនមនុស្ស' }}
                                    </h5>
                                    <p class="mb-2 text-dark">
                                        <i class="fas fa-phone-alt text-primary me-2"></i><strong>{{ $isEnglish ? 'Phone:' : 'លេខទូរស័ព្ទ៖' }}</strong> 012 36 89 85
                                    </p>
                                    <p class="mb-0 text-dark">
                                        <i class="fas fa-envelope text-primary me-2"></i><strong>{{ $isEnglish ? 'Email:' : 'អ៊ីមែល៖' }}</strong> example@gmail.com
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- ការិយាល័យគ្រប់គ្រងព័ត៌មានបុគ្គលិកអប់រំ -->
                        <div class="col-md-6 col-lg-6">
                            <div class="card border-0 shadow-sm h-100 office-card rounded-4 overflow-hidden">
                                <div class="card-body p-4">
                                    <h5
                                        class="office-title text-white bg-primary p-2 rounded mb-3 fs-6 fw-semibold text-center">
                                        {{ $isEnglish ? ' Employee Information Management Office' : 'ការិយាល័យគ្រប់គ្រងព័ត៌មានបុគ្គលិកអប់រំ' }}
                                    </h5>
                                    <p class="mb-2 text-dark">
                                        <i class="fas fa-phone-alt text-primary me-2"></i><strong>{{ $isEnglish ? 'Phone:' : 'លេខទូរស័ព្ទ៖' }}</strong> 012
                                        25 59 89
                                    </p>
                                    <p class="mb-0 text-dark">
                                        <i class="fas fa-envelope text-primary me-2"></i><strong>{{ $isEnglish ? 'Email:' : 'អ៊ីមែល៖' }}</strong>
                                        example@gmail.com
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ================= End Office Directory Section ================= -->
            </div>
        </section>
    </main>
@endsection