<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>VD Track | Smart Blockchain Monitoring</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-bg: #06090f; /* Deep Dark */
            --card-bg: rgba(30, 35, 41, 0.7);
            --accent-blue: #2f8af5;
            --android-nav: rgba(24, 26, 32, 0.9);
        }

        body, html {
            margin: 0;
            padding: 0;
            background-color: var(--primary-bg);
            color: #ffffff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        /* 3D Background Container */
        #vanta-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        /* Android Style App Bar */
        .app-header {
            background: var(--android-nav);
            backdrop-filter: blur(15px);
            padding: 12px 20px;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        /* Hero Styling */
        .hero-section {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero-title {
            font-weight: 800;
            font-size: clamp(2rem, 8vw, 3.5rem);
            letter-spacing: -1.5px;
            text-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .btn-login {
            background: var(--accent-blue);
            color: white;
            border: none;
            padding: 16px 45px;
            border-radius: 16px;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 8px 25px rgba(47, 138, 245, 0.4);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .btn-login:hover {
            transform: scale(1.05) translateY(-5px);
            box-shadow: 0 12px 30px rgba(47, 138, 245, 0.6);
            color: white;
        }

        /* Glassmorphism Feature Cards */
        .feature-card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: 0.4s;
            text-align: left;
        }

        .feature-card:hover {
            background: rgba(47, 138, 245, 0.1);
            border-color: var(--accent-blue);
            transform: translateY(-10px);
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            background: var(--accent-blue);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
            box-shadow: 0 10px 20px rgba(47, 138, 245, 0.3);
        }

        /* 3D Mission Box */
        .mission-box {
            background: linear-gradient(145deg, rgba(30, 35, 41, 0.9), rgba(11, 14, 17, 0.9));
            border-radius: 40px;
            padding: 60px 30px;
            border: 1px solid rgba(255,255,255,0.05);
            margin-top: 50px;
        }

        .stat-badge {
            background: rgba(47, 138, 245, 0.15);
            color: #7ab8ff;
            padding: 6px 18px;
            border-radius: 100px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <div id="vanta-canvas"></div>

    <header class="app-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <div class="me-2" style="color: var(--accent-blue);">
                <i class="fa-solid fa-cube fa-beat-fade fs-4"></i>
            </div>
            <span class="fw-bold fs-5 tracking-tight">VD<span class="text-primary">TRACK</span></span>
        </div>
        <a href="{{ url('/login') }}" class="btn btn-outline-light btn-sm px-4 rounded-pill fw-bold" style="border-color: rgba(255,255,255,0.2);">
            LOG IN
        </a>
    </header>

    <section class="hero-section container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-11">
                <span class="stat-badge mb-3 d-inline-block">Next-Gen Blockchain Node</span>
                <h1 class="hero-title mb-4">Secure & Live <br><span class="text-primary">Address Tracking</span></h1>
                <p class="mb-5 px-md-5" style="color: #b0b8c1; font-size: 1.1rem; line-height: 1.6;">
                    Real-time Nodes ke sath, apne crypto wallet ki har activity ko track karein. 
                    Security aur Transparency ab aapke haath mein.
                </p>
                <a href="{{ url('/login') }}" class="btn btn-login">
                    START MONITORING <i class="fa-solid fa-chevron-right ms-2 small"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-bolt"></i></div>
                    <h5 class="fw-bold">Instant Webhooks</h5>
                    <p class="small text-secondary mb-0">Jaise hi block confirm hoga, aapko notification mil jayega. No delays.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-microchip"></i></div>
                    <h5 class="fw-bold">AI Analytics</h5>
                    <p class="small text-secondary mb-0">Transactions ka smart data analysis jo aapko complex hash simple karke dikhaye.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-fingerprint"></i></div>
                    <h5 class="fw-bold">Privacy First</h5>
                    <p class="small text-secondary mb-0">Aapka tracked data encrypted hai. Multiple networks (ETH, BSC, MATIC) supported.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container mb-5">
        <div class="mission-box text-center">
            <h6 class="text-primary fw-bold text-uppercase mb-3">Our Mission</h6>
            <h2 class="fw-extrabold mb-4">Empowering Blockchain Transparency</h2>
            <p class="mx-auto text-secondary" style="max-width: 700px;">
                Humara mission hai blockchain technicalities ko aam user ke liye asaan banana. VD Track ek aisa bridge hai jo complex blockchain data ko actionable insights mein badalta hai, taaki aap hamesha apne assets ke sath up-to-date rahein.
            </p>
            <div class="row mt-5 g-3 justify-content-center">
                <div class="col-6 col-md-2">
                    <h3 class="fw-bold text-white mb-0">1M+</h3>
                    <small class="text-secondary">Tracked</small>
                </div>
                <div class="col-6 col-md-2">
                    <h3 class="fw-bold text-white mb-0">0.1s</h3>
                    <small class="text-secondary">Latency</small>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 text-center">
        <div class="mb-3">
            <i class="fa-brands fa-twitter mx-2 text-secondary"></i>
            <i class="fa-brands fa-telegram mx-2 text-secondary"></i>
            <i class="fa-brands fa-github mx-2 text-secondary"></i>
        </div>
        <p class="small text-secondary">&copy; 2026 VD Track Engine. Build for Web3.</p>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.net.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Initialize 3D Background Animation
        VANTA.NET({
            el: "#vanta-canvas",
            mouseControls: true,
            touchControls: true,
            gyroControls: false,
            minHeight: 200.00,
            minWidth: 200.00,
            scale: 1.00,
            scaleMobile: 1.00,
            color: 0x2f8af5,
            backgroundColor: 0x06090f,
            points: 12.00,
            maxDistance: 22.00,
            spacing: 16.00
        })
    </script>
</body>
</html>