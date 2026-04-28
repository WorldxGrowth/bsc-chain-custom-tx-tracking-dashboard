<header class="d-flex justify-content-between align-items-center p-3 sticky-top"
        style="background: var(--primary-bg); border-bottom: 1px solid #2b2f36; z-index: 1030;">

    {{-- Left: Logo / Title --}}
    <div class="d-lg-none d-flex align-items-center">
        <i class="fa-solid fa-tower-broadcast text-primary me-2 fs-4"></i>
        <span class="fw-bold">VD TRACK</span>
    </div>

    <div class="d-none d-lg-block">
        <h5 class="mb-0 fw-bold">@yield('page_title', 'Overview')</h5>
    </div>

    {{-- Right: Actions --}}
    <div class="d-flex align-items-center gap-3">

        {{-- Notification Icon --}}
        <div class="position-relative">
            <i class="fa-regular fa-bell fs-5 text-gray"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge border border-light rounded-circle bg-danger p-1">
                <span class="visually-hidden">unread notifications</span>
            </span>
        </div>

        {{-- Profile Dropdown --}}
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none"
               id="profileDropdown"
               data-bs-toggle="dropdown"
               aria-expanded="false">

                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=2f8af5&color=fff"
                     class="rounded-circle border border-secondary"
                     width="34"
                     height="34"
                     alt="Profile">
            </a>

            <ul class="dropdown-menu dropdown-menu-end shadow-lg mt-2"
                aria-labelledby="profileDropdown"
                style="background:#1e2329; border:1px solid #2b2f36; min-width:180px;">

                <li class="px-3 py-2 border-bottom" style="border-color:#2b2f36;">
                    <div class="fw-bold text-white" style="font-size:13px;">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="text-gray" style="font-size:11px;">
                        {{ Auth::user()->email }}
                    </div>
                </li>

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="dropdown-item text-danger d-flex align-items-center gap-2">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
