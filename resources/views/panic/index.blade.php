<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOS - DIATASI Mobile</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#6366f1">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js');
        }
    </script>
    <style>
        @keyframes ripple {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7), 0 0 0 0 rgba(239, 68, 68, 0.7); }
            80% { box-shadow: 0 0 0 15px rgba(239, 68, 68, 0), 0 0 0 30px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0), 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        .panic-button {
            animation: ripple 2s infinite;
        }
        @keyframes radar {
            0% { transform: scale(0); opacity: 0.8; }
            100% { transform: scale(3); opacity: 0; }
        }
        .radar-circle {
            position: absolute;
            border-radius: 50%;
            border: 2px solid #3b82f6;
            animation: radar 2s infinite cubic-bezier(0.215, 0.61, 0.355, 1);
        }
        .screen { display: none; }
        .screen.active { display: flex; flex-direction: column; height: 100vh; }
    </style>
</head>
<body class="bg-slate-950 text-white overflow-hidden">

    <!-- SCREEN 1: SOS BUTTON -->
    <div id="screen-1" class="screen active p-6">
        <div class="flex justify-between items-center mb-10">
            <div class="flex items-center gap-3">
                <div class="relative">
                    @if(!empty($settings['app_logo']))
                        <img src="{{ asset('storage/' . $settings['app_logo']) }}" style="width: 48px; height: 48px; border-radius: 12px; object-fit: cover;">
                    @else
                        <div class="w-12 h-12 bg-blue-600/20 rounded-xl flex items-center justify-center border border-blue-500/30">
                            <i class="fa-solid fa-user-shield text-blue-500 text-xl"></i>
                        </div>
                    @endif
                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-4 border-slate-950 rounded-full"></div>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white">{{ auth()->user()->name }}</h1>
                    <p class="text-[10px] text-green-500 font-bold uppercase tracking-widest"><i class="fas fa-circle text-[8px] mr-1"></i> Status: Online</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('settings') }}" class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center border border-slate-700 text-slate-400">
                    <i class="fa-solid fa-cog"></i>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-10 h-10 bg-red-500/10 rounded-xl flex items-center justify-center border border-red-500/20 text-red-500">
                        <i class="fa-solid fa-power-off"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="flex-1 flex flex-col items-center justify-center">
            <div class="text-center mb-12">
                <h2 class="text-2xl font-bold mb-3">Keadaan Darurat?</h2>
                <p class="text-sm text-slate-400">Tekan tombol di bawah untuk memanggil bantuan pusat kontrol segera.</p>
            </div>

            <button id="sos-trigger" class="w-48 h-48 bg-red-600 rounded-full flex flex-col items-center justify-center shadow-2xl panic-button active:scale-95 transition-transform">
                <i class="fa-solid fa-triangle-exclamation text-5xl mb-2"></i>
                <span class="text-xl font-black tracking-widest">SOS</span>
            </button>
        </div>
        
        <div class="py-10 text-center">
            <p class="text-xs text-slate-500">Pusat kontrol akan menerima lokasi presisi Anda</p>
        </div>
    </div>

    <!-- SCREEN 2: CONNECTING / RADAR -->
    <div id="screen-2" class="screen p-6 bg-slate-900">
        <div class="flex-1 flex flex-col items-center justify-center">
            <div class="relative w-24 h-24 flex items-center justify-center mb-10">
                <div class="radar-circle w-full h-full"></div>
                <div class="radar-circle w-full h-full" style="animation-delay: 0.6s"></div>
                <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center z-10 shadow-xl shadow-blue-500/20">
                    <i class="fa-solid fa-satellite-dish text-3xl"></i>
                </div>
            </div>
            <h2 class="text-xl font-bold mb-2">Sinyal Terkirim</h2>
            <p class="text-sm text-slate-400 text-center">Menghubungi pimpinan dan menugaskan regu pengamanan terdekat...</p>
        </div>
    </div>

    <!-- SCREEN 3: EN ROUTE (Simple status) -->
    <div id="screen-3" class="screen p-6">
        <div class="flex-1 flex flex-col pt-10">
            <div class="bg-blue-600/10 border border-blue-500/20 p-6 rounded-3xl mb-6 text-center">
                <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-truck-fast text-2xl"></i>
                </div>
                <h2 class="text-xl font-bold text-blue-400 mb-1">Regu Sedang Jalan</h2>
                <p class="text-xs text-slate-400">Bantuan telah dikonfirmasi dan sedang menuju lokasi Anda.</p>
            </div>
            
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-slate-800 rounded-lg flex items-center justify-center"><i class="fa-solid fa-shield-halved text-blue-500"></i></div>
                    <div>
                        <p class="text-xs text-slate-500">Unit Penanganan</p>
                        <p class="font-bold">Regu Pengamanan UPT</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="pb-10">
            <button onclick="location.reload()" class="w-full bg-slate-800 py-4 rounded-2xl font-bold">Batalkan SOS (Jika Aman)</button>
        </div>
    </div>

    <script>
        async function sendHeartbeat() {
            navigator.geolocation.getCurrentPosition(async (pos) => {
                const { latitude, longitude, accuracy } = pos.coords;
                try {
                    await fetch('/api/update-location', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            guard_id: {{ auth()->user()->id }}, // Simple link for now
                            lat: latitude,
                            lng: longitude,
                            accuracy: accuracy
                        })
                    });
                } catch (err) {}
            }, null, { enableHighAccuracy: true });
        }

        // Heartbeat every 20 seconds
        sendHeartbeat();
        setInterval(sendHeartbeat, 20000);

        const trigger = document.getElementById('sos-trigger');
        let currentAlertId = null;

        trigger.onclick = async () => {
            // Switch to Screen 2
            document.getElementById('screen-1').classList.remove('active');
            document.getElementById('screen-2').classList.add('active');

            // Get Location
            navigator.geolocation.getCurrentPosition(async (pos) => {
                const { latitude, longitude } = pos.coords;
                
                try {
                    const response = await fetch('/api/panic/trigger', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ lat: latitude, lng: longitude })
                    });
                    const data = await response.json();
                    currentAlertId = data.alert_id;
                    
                    // Poll for status update (Simulating for now, but ready for real)
                    checkStatus();
                } catch (err) {
                    console.error("SOS Trigger failed:", err);
                }
            }, (err) => {
                // Fallback location for demo
                triggerSOS(-6.1754, 106.8272);
            });
        };

        async function triggerSOS(lat, lng) {
            const response = await fetch('/api/panic/trigger', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ lat, lng })
            });
            const data = await response.json();
            currentAlertId = data.alert_id;
            checkStatus();
        }

        async function checkStatus() {
            if (!currentAlertId) return;
            
            const interval = setInterval(async () => {
                try {
                    const response = await fetch('/api/panic/alerts');
                    const alerts = await response.json();
                    const myAlert = alerts.find(a => a.id === currentAlertId);
                    
                    if (myAlert && myAlert.status === 'dispatched') {
                        document.getElementById('screen-2').classList.remove('active');
                        document.getElementById('screen-3').classList.add('active');
                        clearInterval(interval);
                    }
                } catch (err) {}
            }, 3000);
        }
    </script>
</body>
</html>
