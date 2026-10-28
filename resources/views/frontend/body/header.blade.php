<header class="site-header">
    <!-- Top Info Bar -->
    <div class="topbar d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <span class="topbar-item"><i class="fa-solid fa-phone"></i>023 430 830</span>
                <span class="topbar-item"><i class="fa-solid fa-envelope"></i>info@moeys.gov.kh</span>
                <span class="topbar-item d-none d-lg-inline"><i class="fa-solid fa-location-dot"></i>
                    <a href="https://maps.app.goo.gl/DnUeXt7qfqUYu9Yu8" target="_blank"
                        rel="noopener noreferrer">ភ្នំពេញ,
                        កម្ពុជា</a>
                </span>
            </div>
            <div class="d-flex align-items-center">
                <a href="#" class="topbar-item mb-0"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="topbar-item mb-0"><i class="fa-brands fa-youtube"></i></a>
                <a href="#" class="topbar-item mb-0 me-0"><i class="fa-brands fa-telegram"></i></a>
                <select class="lang-select ms-3">
                    <option>ខ្មែរ</option>
                    <option>English</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Brand row -->
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <a href="{{ route('frontend.index') }}" class="brand-wrap text-decoration-none">
                <div class="brand-logo"><img src="{{ asset('frontend/assets/imagecms/MEoys.png') }}" alt=""></div>
                <div class="brand-text text-center">
                    <p class="brand-title">អគ្គលេខាធិការដ្ឋាន</p>
                    <p class="brand-title">នាយកដ្ឋានធនធានមនុស្ស</p>
                    <p class="brand-sub">Department Of Human Resources</p>
                </div>
            </a>
            <div class="header-tools">
                <div class="position-relative">
                    <button class="header-icon-btn search-toggle-btn" type="button" aria-label="Search"><i
                            class="fa-solid fa-magnifying-glass"></i></button>
                    <div class="header-search-box">
                        <form class="d-flex" role="search" onsubmit="return false;">
                            <input class="form-control form-control-sm" type="search" placeholder="ស្វែងរក...">
                        </form>
                    </div>
                </div>
                <a href="contact.html" class="header-icon-btn d-none d-md-flex" aria-label="Contact"><i
                        class="fa-solid fa-envelope"></i></a>
            </div>
        </div>
    </div>
</header>