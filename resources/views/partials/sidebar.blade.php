<aside class="d-none d-lg-flex flex-column position-fixed top-0 start-0 h-100 p-3" style="width: 260px; background: var(--sidebar-bg); border-right: 1px solid #2b2f36; z-index: 1050;">
    <div class="d-flex align-items-center mb-5 px-2">
        <i class="fa-solid fa-tower-broadcast text-primary me-2 fs-3"></i>
        <span class="fw-bold fs-4">VD TRACK</span>
    </div>

    <div class="nav flex-column nav-pills gap-2">
        <a href="#" class="nav-link active py-3 rounded-4 bg-primary text-white">
            <i class="fa-solid fa-house-chimney me-3"></i> Dashboard
        </a>
        <a href="#" class="nav-link py-3 rounded-4 text-white hover-bg">
            <i class="fa-solid fa-wallet me-3"></i> My Wallets
        </a>
        <a href="#" class="nav-link py-3 rounded-4 text-white hover-bg">
            <i class="fa-solid fa-satellite-dish me-3"></i> Trackers
        </a>
        <a href="#" class="nav-link py-3 rounded-4 text-white hover-bg">
            <i class="fa-solid fa-clock-rotate-left me-3"></i> History
        </a>
    </div>

    <div class="mt-auto">
        <div class="p-3 rounded-4" style="background: #2b3139;">
            <p class="small mb-2 text-gray">VDC Balance</p>
            <h5 class="mb-0">0.0645 VDC</h5>
        </div>
        <a href="#" class="nav-link mt-3 text-danger"><i class="fa-solid fa-power-off me-2"></i> Logout</a>
    </div>
</aside>

<style>
    .nav-link { transition: 0.3s; }
    .nav-link:hover:not(.active) { background: #2b3139; color: var(--accent-blue) !important; }
</style>