@extends('layouts.app')

@section('title','Spinner')
@section('page_title','Lucky Spinner')

@section('content')
<div class="container-fluid text-center py-4">

    <h5 class="fw-bold mb-3">🎡 Admin Lucky Spinner</h5>

    {{-- SCORE CARDS (ONE ROW MOBILE) --}}
    <div class="row g-2 mb-3">
        <div class="col-6">
            <div class="p-3 rounded-4 border border-secondary" style="background:var(--card-bg)">
                <small class="text-gray">Last Score</small>
                <h3 id="lastScore" class="text-warning mb-0">
                    {{ $lastScore ?? '-' }}
                </h3>
            </div>
        </div>
        <div class="col-6">
            <div class="p-3 rounded-4 border border-secondary" style="background:var(--card-bg)">
                <small class="text-gray">Highest Score</small>
                <h3 id="highestScore" class="text-success mb-0">
                    {{ $highestScore ?? '-' }}
                </h3>
            </div>
        </div>
    </div>

    {{-- RESULT MESSAGE (TOP) --}}
    <div id="resultBox" class="mb-3 fw-bold" style="min-height:28px;"></div>

    {{-- SPINNER --}}
    <div class="spinner-wrapper mx-auto mb-3" id="spinArea">
        <div id="wheel">
            @for($i=1;$i<=12;$i++)
                <span class="wheel-number n{{ $i }}">{{ $i*100 }}</span>
            @endfor
        </div>
        <div class="pointer"></div>
    </div>

    {{-- BUTTON --}}
    <button id="spinBtn" class="btn btn-primary px-5 py-2 fw-bold rounded-pill">
        ▶️ SPIN NOW
    </button>

</div>

{{-- SOUND --}}
<audio id="spinSound" preload="auto">
    <source src="/sounds/spin.mp3" type="audio/mpeg">
</audio>

<style>
.spinner-wrapper{
    position:relative;
    width:260px;
    height:260px;
}

#wheel{
    width:100%;
    height:100%;
    border-radius:50%;
    background:conic-gradient(
        #ff6384 0deg 30deg,
        #36a2eb 30deg 60deg,
        #ffcd56 60deg 90deg,
        #4bc0c0 90deg 120deg,
        #9966ff 120deg 150deg,
        #28a745 150deg 180deg,
        #dc3545 180deg 210deg,
        #20c997 210deg 240deg,
        #6f42c1 240deg 270deg,
        #fd7e14 270deg 300deg,
        #0dcaf0 300deg 330deg,
        #adb5bd 330deg 360deg
    );
    border:8px solid #2b2f36;
    transition:transform 4.2s cubic-bezier(.17,.67,.12,.99);
    cursor:pointer;
}

.pointer{
    position:absolute;
    top:-18px;
    left:50%;
    transform:translateX(-50%);
    width:0;
    height:0;
    border-left:14px solid transparent;
    border-right:14px solid transparent;
    border-bottom:28px solid #fff;
}

.wheel-number{
    position:absolute;
    top:50%;
    left:50%;
    transform-origin:0 0;
    font-size:11px;
    font-weight:bold;
    color:#fff;
}

@for($i=1;$i<=12;$i++)
.n{{ $i }}{
    transform:
        rotate({{ ($i-1)*30 }}deg)
        translate(95px)
        rotate(-{{ ($i-1)*30 }}deg);
}
@endfor
</style>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<script>
let spinning = false;
const wheel = document.getElementById('wheel');
const btn = document.getElementById('spinBtn');
const sound = document.getElementById('spinSound');

function fireConfetti() {
    confetti({
        particleCount: 150,
        spread: 90,
        startVelocity: 45,
        gravity: 0.9,
        origin: { y: 0.6 }
    });
}

function startSpin(){
    if (spinning) return;
    spinning = true;

    btn.disabled = true;
    document.getElementById('resultBox').innerHTML = '';

    // 🔁 HARD RESET (no animation)
    wheel.style.transition = 'none';
    wheel.style.transform = 'rotate(0deg)';
    wheel.offsetHeight; // 🔥 force reflow

    // 🎧 SOUND (user interaction safe)
    sound.currentTime = 0;
    sound.play();

    // 🎯 ALWAYS minimum 4 rounds + random
    const minRounds = 4; // guaranteed
    const extra = Math.floor(Math.random() * 360);
    const rotation = (minRounds * 360) + extra;

    // 🎡 APPLY REAL SPIN
    wheel.style.transition = 'transform 4.2s cubic-bezier(.17,.67,.12,.99)';
    wheel.style.transform = `rotate(${rotation}deg)`;

    // ⏱ Result exactly after spin ends
    setTimeout(() => {
        fetch('{{ route("spinner.play") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById('lastScore').innerText = data.score;
            document.getElementById('highestScore').innerText = data.highest;

            document.getElementById('resultBox').innerHTML =
                `🎉 You scored <span class="text-success fw-bold">${data.score}</span> points!`;

            fireConfetti(); // 🎊 celebration
        })
        .finally(() => {
            spinning = false;
            btn.disabled = false;
        });
    }, 4200);
}

// Button + Wheel click
btn.addEventListener('click', startSpin);
wheel.addEventListener('click', startSpin);
</script>

