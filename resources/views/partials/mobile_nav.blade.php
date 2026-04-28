<div class="mobile-nav fixed-bottom d-flex justify-content-around align-items-center d-lg-none" 
     style="background: #181a20 !important; 
            height: 70px; 
            border-top: 1px solid #2b2f36; 
            z-index: 2000; 
            box-shadow: 0 -5px 20px rgba(0,0,0,0.5);">
            
    <a href="{{ route('dashboard') }}" class="text-center text-decoration-none {{ Request::is('dashboard') ? 'text-primary' : 'text-gray' }}">
        <i class="fa-solid fa-house-chimney fs-5"></i>
        <div style="font-size: 10px;">Home</div>
    </a>
    
    <a href="{{ url('/wallets') }}" class="text-center text-decoration-none text-gray">
        <i class="fa-solid fa-wallet fs-5"></i>
        <div style="font-size: 10px;">Wallets</div>
    </a>
    
    <a href="{{ url('/spinner') }}" class="text-center text-decoration-none" style="margin-top: -30px;">
        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center shadow-lg" 
             style="width: 55px; height: 55px; border: 5px solid #0b0e11;">
            <i class="fa-solid fa-plus text-white fs-3"></i>
        </div>
    </a>
    
    <a href="/activity" class="text-center text-decoration-none text-gray">
        <i class="fa-solid fa-chart-line fs-5"></i>
        <div style="font-size: 10px;">Activity</div>
    </a>
    
    <a href="{{ url('/settings') }}" class="text-center text-decoration-none text-gray">
        <i class="fa-solid fa-gear fs-5"></i>
        <div style="font-size: 10px;">Settings</div>
    </a>
</div>

<style>
    .text-gray { color: #848e9c !important; }
    .text-primary { color: #2f8af5 !important; }
    
    /* Active State Shadow */
    .mobile-nav a.text-primary i {
        text-shadow: 0 0 10px rgba(47, 138, 245, 0.5);
    }
</style>