<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['app_name'] ?? 'DIATASI - Live Monitoring' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        :root {
            --primary: {{ $settings['theme_color'] ?? '#6366f1' }};
            --primary-hover: {{ $settings['theme_color'] ?? '#4f46e5' }};
            --bg-dark: #0f172a;
            --glass: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            overflow: hidden;
            height: 100vh;
            width: 100vw;
        }

        #map {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        /* UI Overlays */
        .overlay {
            position: absolute;
            z-index: 1000;
            pointer-events: none;
        }

        .overlay * {
            pointer-events: auto;
        }

        /* Sidebar */
        .sidebar {
            top: 20px;
            left: 20px;
            bottom: 20px;
            width: 350px;
            background: var(--glass);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            display: flex;
            flex-direction: column;
            padding: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), #ec4899);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.4);
        }

        .header h1 {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .status-summary {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 16px;
            border-radius: 16px;
            border: 1px solid var(--glass-border);
        }

        .stat-card span {
            display: block;
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .stat-card strong {
            font-size: 20px;
            font-weight: 600;
        }

        .personnel-list {
            flex: 1;
            overflow-y: auto;
            margin-right: -8px;
            padding-right: 8px;
        }

        .personnel-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 16px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .personnel-item:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-2px);
            border-color: var(--primary);
        }

        .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            position: relative;
        }

        .status-indicator {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid var(--bg-dark);
        }

        .status-online { background: #10b981; }
        .status-offline { background: #64748b; }
        .status-emergency { background: #ef4444; animation: pulse 1s infinite; }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.5); opacity: 0.5; }
            100% { transform: scale(1); opacity: 1; }
        }

        .emergency-pulse {
            position: absolute;
            width: 80px;
            height: 80px;
            border: 4px solid #ef4444;
            border-radius: 50%;
            animation: emergency-ring 0.8s infinite;
            pointer-events: none;
            margin-left: -20px;
            margin-top: -20px;
        }

        @keyframes emergency-ring {
            0% { transform: scale(0.5); opacity: 1; }
            100% { transform: scale(1.5); opacity: 0; }
        }

        .info h3 {
            font-size: 15px;
            margin-bottom: 2px;
        }

        .info p {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Map Controls */
        .map-controls {
            top: 20px;
            right: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .control-btn {
            width: 48px;
            height: 48px;
            background: var(--glass);
            backdrop-filter: blur(8px);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.2s;
            color: var(--text-main);
        }

        .control-btn:hover {
            background: var(--primary);
            border-color: var(--primary);
        }

        .control-btn.active {
            background: var(--primary);
        }

        /* Custom Marker */
        .custom-marker {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        .custom-marker i {
            transform: rotate(45deg);
            color: white;
            font-size: 16px;
        }

        .pulse-ring {
            position: absolute;
            width: 60px;
            height: 60px;
            border: 2px solid var(--primary);
            border-radius: 50%;
            animation: ring-pulse 2s infinite;
            pointer-events: none;
        }

        @keyframes ring-pulse {
            0% { transform: scale(0.5); opacity: 1; }
            100% { transform: scale(2); opacity: 0; }
        }

        @keyframes danger-flash {
            0% { background: rgba(239, 68, 68, 0.4); }
            50% { background: rgba(239, 68, 68, 0); }
            100% { background: rgba(239, 68, 68, 0.4); }
        }

        .danger-marker-container {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .danger-marker {
            width: 40px;
            height: 40px;
            background: #ef4444;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            box-shadow: 0 0 20px #ef4444;
            z-index: 2;
            border: 3px solid white;
        }

        .danger-ring {
            position: absolute;
            width: 60px;
            height: 60px;
            border: 4px solid #ef4444;
            border-radius: 50%;
            animation: ring-pulse 1s infinite;
            z-index: 1;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }
    </style>
</head>
<body>
    <div id="map"></div>

    <!-- Floating WhatsApp Notification (Simulated) -->
    <div id="wa-notification" style="position: fixed; top: 20px; right: 20px; width: 300px; background: white; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); transform: translateX(400px); transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); z-index: 9999; overflow: hidden; color: #333;">
        <div style="background: #075E54; color: white; padding: 12px; display: flex; align-items: center; gap: 10px;">
            <div style="width: 32px; height: 32px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;"><i class="fab fa-whatsapp"></i></div>
            <div style="flex: 1;">
                <p style="font-size: 12px; font-weight: 700;">🚨 Grup Pimpinan</p>
                <p style="font-size: 10px; opacity: 0.8;">Kalapas, KPLP, Kamtib...</p>
            </div>
        </div>
        <div id="wa-messages" style="padding: 12px; height: 150px; overflow-y: auto; background: #efeae2; display: flex; flex-direction: column; gap: 8px;">
            <!-- WA messages injected here -->
        </div>
    </div>

    <div class="overlay sidebar">
        <div class="header">
            @if(!empty($settings['app_logo']))
                <img src="{{ asset('storage/' . $settings['app_logo']) }}" style="width: 40px; height: 40px; border-radius: 12px; object-fit: cover; box-shadow: 0 0 20px rgba(99, 102, 241, 0.4);">
            @else
                <div class="logo-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary), #ec4899); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 0 20px rgba(99, 102, 241, 0.4);">
                    <i class="fas fa-shield-alt" style="color: white;"></i>
                </div>
            @endif
            <h1 style="font-size: 20px;">{{ $settings['app_name'] ?? 'DIATASI LIVE' }}</h1>
        </div>

        <div class="user-profile" style="margin-bottom: 24px; padding: 16px; background: rgba(255,255,255,0.05); border-radius: 16px; border: 1px solid var(--glass-border);">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div class="avatar" style="width: 40px; height: 40px; background: var(--primary);">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div>
                    <h4 style="font-size: 14px; font-weight: 600;">{{ auth()->user()->name }}</h4>
                    <p style="font-size: 11px; color: var(--text-muted); text-transform: uppercase;">
                        {{ auth()->user()->role }} @ {{ auth()->user()->upt ? auth()->user()->upt->name : 'KANWIL' }}
                    </p>
                </div>
            </div>
            <div style="display: flex; gap: 8px; margin-top: 12px;">
                <form action="{{ route('logout') }}" method="POST" style="flex: 1;">
                    @csrf
                    <button type="submit" style="width: 100%; background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2); padding: 8px; border-radius: 8px; font-size: 12px; cursor: pointer; transition: all 0.2s;">
                        <i class="fas fa-sign-out-alt"></i> Sign Out
                    </button>
                </form>
                <a href="{{ route('settings') }}" style="flex: 1; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.05); color: white; border: 1px solid var(--glass-border); padding: 8px; border-radius: 8px; font-size: 12px; text-decoration: none; transition: all 0.2s;">
                    <i class="fas fa-cog"></i> &nbsp; Settings
                </a>
            </div>
            <div style="margin-top: 8px;">
                <a href="{{ route('incidents.index') }}" style="display: flex; align-items: center; justify-content: center; background: rgba(59, 130, 246, 0.1); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.2); padding: 8px; border-radius: 8px; font-size: 12px; text-decoration: none; transition: all 0.2s; width: 100%;">
                    <i class="fas fa-history"></i> &nbsp; Riwayat Insiden
                </a>
            </div>
        </div>

        <div class="status-summary">
            <div class="stat-card">
                <span>PERSONNEL</span>
                <strong id="count-total">0</strong>
            </div>
            <div class="stat-card">
                <span>ONLINE</span>
                <strong id="count-online" style="color: #10b981;">0</strong>
            </div>
        </div>

        @if(auth()->user()->role === 'kanwil')
        <div style="margin-bottom: 20px;">
            <label style="font-size: 11px; color: var(--text-muted); margin-bottom: 8px; display: block;">FILTER BY UPT</label>
            <select id="upt-filter" style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); border-radius: 12px; padding: 10px; color: white; font-size: 13px;">
                <option value="all">All UPTs</option>
                <!-- Options populated by JS -->
            </select>
        </div>
        @endif

        <div class="personnel-list" id="personnel-container">
            <!-- Items injected by JS -->
        </div>
    </div>

    <div class="overlay map-controls">
        <button class="control-btn active" id="btn-osm" title="OpenStreetMap">
            <i class="fas fa-map"></i>
        </button>
        <button class="control-btn" id="btn-sat" title="Google Satellite">
            <i class="fas fa-satellite"></i>
        </button>
        <button class="control-btn" id="btn-locate" title="Center All">
            <i class="fas fa-crosshairs"></i>
        </button>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Map Initialization
        const map = L.map('map', {
            zoomControl: false,
            attributionControl: false
        }).setView([-6.1754, 106.8272], 13); // Default Jakarta

        // Tile Layers
        const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');
        const googleSat = L.tileLayer('http://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
        });

        osm.addTo(map);

        // State
        let guards = [];
        let markers = {};
        // UI Logic
        document.getElementById('btn-osm').onclick = () => {
            map.removeLayer(googleSat);
            osm.addTo(map);
            document.getElementById('btn-osm').classList.add('active');
            document.getElementById('btn-sat').classList.remove('active');
        };

        document.getElementById('btn-sat').onclick = () => {
            map.removeLayer(osm);
            googleSat.addTo(map);
            document.getElementById('btn-sat').classList.add('active');
            document.getElementById('btn-osm').classList.remove('active');
        };

        document.getElementById('btn-locate').onclick = () => {
            const group = new L.featureGroup(Object.values(markers));
            if (group.getLayers().length > 0) {
                map.fitBounds(group.getBounds().pad(0.1));
            }
        };

        let selectedUpt = 'all';

        // Populate UPTs if Kanwil
        @if(auth()->user()->role === 'kanwil')
        async function fetchUpts() {
            // Simplified: extract from guards or fetch separately
            // For now, let's just use the guards data to find unique UPTs
        }
        document.getElementById('upt-filter').onchange = (e) => {
            selectedUpt = e.target.value;
            updateUI(guards);
        };
        @endif

        // Data Fetching
        async function fetchGuards() {
            try {
                const response = await fetch('/api/guards');
                const data = await response.json();
                
                // Update UPT filter options once
                const filter = document.getElementById('upt-filter');
                if (filter && filter.options.length <= 1) {
                    const upts = [...new Set(data.map(g => JSON.stringify({id: g.upt_id, name: 'UPT Unit ' + g.upt_id})))].map(s => JSON.parse(s));
                    upts.forEach(upt => {
                        const opt = document.createElement('option');
                        opt.value = upt.id;
                        opt.innerText = upt.name;
                        filter.appendChild(opt);
                    });
                }

                updateUI(data);
            } catch (err) {
                console.error("Failed to fetch guards:", err);
            }
        }

        function updateUI(data) {
            guards = data;
            const container = document.getElementById('personnel-container');
            
            // Filter
            const filteredGuards = selectedUpt === 'all' ? guards : guards.filter(g => g.upt_id == selectedUpt);
            
            const onlineCount = filteredGuards.filter(g => g.status === 'online').length;
            const emergencyCount = filteredGuards.filter(g => g.status === 'emergency').length;
            
            document.getElementById('count-total').innerText = filteredGuards.length;
            document.getElementById('count-online').innerText = onlineCount + emergencyCount;

            // Update List
            container.innerHTML = filteredGuards.map(guard => `
                <div class="personnel-item" onclick="focusGuard(${guard.id})">
                    <div class="avatar">
                        ${guard.name.charAt(0)}
                        <div class="status-indicator status-${guard.status}"></div>
                    </div>
                    <div class="info" style="flex: 1;">
                        <h3>${guard.name}</h3>
                        <p>${guard.status.toUpperCase()}</p>
                    </div>
                    <button onclick="event.stopPropagation(); toggleEmergency(${guard.id})" 
                            style="background: ${guard.status === 'emergency' ? '#ef4444' : 'rgba(255,255,255,0.1)'}; 
                                   border: none; padding: 8px; border-radius: 8px; color: white; cursor: pointer;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </button>
                </div>
            `).join('');

            // Update Map Markers
            // Remove markers for guards not in filtered list
            Object.keys(markers).forEach(id => {
                if (!filteredGuards.find(g => g.id == id)) {
                    map.removeLayer(markers[id]);
                    delete markers[id];
                }
            });

            filteredGuards.forEach(guard => {
                if (guard.current_lat && guard.current_lng) {
                    const iconHtml = `
                        <div class="pulse-ring" style="border-color: ${guard.status === 'emergency' ? '#ef4444' : '#6366f1'}"></div>
                        <div class="custom-marker" style="background: ${guard.status === 'emergency' ? '#ef4444' : '#6366f1'}">
                            <i class="fas ${guard.status === 'emergency' ? 'fa-exclamation-circle' : 'fa-user-shield'}"></i>
                        </div>
                    `;

                    if (markers[guard.id]) {
                        markers[guard.id].setLatLng([guard.current_lat, guard.current_lng]);
                        markers[guard.id].setIcon(L.divIcon({
                            className: 'custom-div-icon',
                            html: iconHtml,
                            iconSize: [40, 40],
                            iconAnchor: [20, 40]
                        }));
                    } else {
                        const icon = L.divIcon({
                            className: 'custom-div-icon',
                            html: iconHtml,
                            iconSize: [40, 40],
                            iconAnchor: [20, 40]
                        });
                        markers[guard.id] = L.marker([guard.current_lat, guard.current_lng], { icon: icon }).addTo(map);
                        markers[guard.id].bindPopup(`<b>${guard.name}</b><br>Status: ${guard.status}`);
                    }
                }
            });
        }

        async function toggleEmergency(id) {
            try {
                await fetch('/api/toggle-emergency', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ guard_id: id })
                });
                fetchGuards();
            } catch (err) {
                console.error("Toggle emergency failed:", err);
            }
        }

        function focusGuard(id) {
            if (markers[id]) {
                map.setView(markers[id].getLatLng(), 16);
                markers[id].openPopup();
            }
        }

        // Initial simulation data creator (Run once)
        async function initDemoData() {
            // Check if guards exist, if not create them via a hidden seeder or simple request
            // For this demo, we'll assume the user has run the seeder
        }

        // Simulation logic to move guards randomly
        async function simulateMovement() {
            if (guards.length === 0) return;
            
            // Pick a random online guard
            const onlineGuards = guards.filter(g => g.status === 'online');
            if (onlineGuards.length === 0) return;
            
            const randomGuard = onlineGuards[Math.floor(Math.random() * onlineGuards.length)];
            
            // Small random movement (~10-20 meters)
            const newLat = randomGuard.current_lat + (Math.random() - 0.5) * 0.0005;
            const newLng = randomGuard.current_lng + (Math.random() - 0.5) * 0.0005;
            const newAcc = 3 + Math.random() * 5;

            try {
                await fetch('/api/update-location', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        guard_id: randomGuard.id,
                        lat: newLat,
                        lng: newLng,
                        accuracy: newAcc
                    })
                });
            } catch (err) {
                console.error("Simulation update failed:", err);
            }
        }

        // Panic System logic
        let activeAlerts = {};

        async function fetchPanicAlerts() {
            try {
                const response = await fetch('/api/panic/alerts');
                const data = await response.json();
                
                data.forEach(alert => {
                    if (!activeAlerts[alert.id]) {
                        showPanicAlert(alert);
                    }
                    activeAlerts[alert.id] = alert;
                });

                // Check for resolved alerts
                Object.keys(activeAlerts).forEach(id => {
                    if (!data.find(a => a.id == id)) {
                        if (activeAlerts[id].marker) map.removeLayer(activeAlerts[id].marker);
                        delete activeAlerts[id];
                    }
                });
            } catch (err) {}
        }

        function showPanicAlert(alert) {
            // Visual on Map (Danger Sign)
            const dangerIcon = L.divIcon({
                className: 'danger-marker-container',
                html: `
                    <div class="danger-ring"></div>
                    <div class="danger-marker">
                        <i class="fas fa-skull-crossbones"></i>
                    </div>
                `,
                iconSize: [60, 60],
                iconAnchor: [30, 30]
            });

            const marker = L.marker([alert.lat, alert.lng], { icon: dangerIcon }).addTo(map);
            
            marker.bindPopup(`
                <div style="color: #333; min-width: 200px; text-align: center;">
                    <p style="font-size: 16px; font-weight: 900; color: #ef4444; margin-bottom: 5px;">⚠️ BAHAYA DARURAT!</p>
                    <p style="font-weight: 700; margin-bottom: 10px;">User: ${alert.user.name}</p>
                    <button onclick="dispatchRegu(${alert.id})" style="width: 100%; background: #ef4444; color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: 900; font-size: 14px; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);">
                        <i class="fas fa-shield-alt"></i> TUGASKAN REGU SEKARANG
                    </button>
                </div>
            `).openPopup();

            activeAlerts[alert.id] = { ...alert, marker };

            // Audio Alert (Sirene)
            playAlarm();

            // Full Screen Flash Effect
            const flash = document.createElement('div');
            flash.style.position = 'fixed';
            flash.style.inset = '0';
            flash.style.background = 'rgba(239, 68, 68, 0.2)';
            flash.style.zIndex = '9998';
            flash.style.pointerEvents = 'none';
            flash.style.animation = 'danger-flash 0.5s infinite';
            document.body.appendChild(flash);
            setTimeout(() => flash.remove(), 10000); // Stop flashing after 10s

            // WA Notification
            triggerWA(alert);
        }

        function playAlarm() {
            const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/951/951-preview.mp3');
            audio.loop = true;
            audio.play().catch(() => {});
            // Stop alarm after 15 seconds to avoid annoyance
            setTimeout(() => { audio.pause(); audio.currentTime = 0; }, 15000);
        }

        function triggerWA(alert) {
            const wa = document.getElementById('wa-notification');
            const messages = document.getElementById('wa-messages');
            
            wa.style.transform = 'translateX(0)';
            
            const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            messages.innerHTML += `
                <div style="background: white; padding: 10px; border-radius: 8px; font-size: 11px; align-self: flex-start; box-shadow: 0 1px 2px rgba(0,0,0,0.1); border-left: 4px solid #ef4444;">
                    <p style="color: #128C7E; font-weight: 700; margin-bottom: 2px;">🤖 Bot Sistem Diatasi</p>
                    🚨 <b>SOS DARURAT!</b><br>
                    <b>User:</b> ${alert.user.name}<br>
                    <b>Lokasi:</b> Area Blok A<br>
                    <i>Menunggu pusat kontrol menugaskan regu...</i>
                    <p style="font-size: 8px; color: #999; text-align: right; margin-top: 4px;">${time}</p>
                </div>
            `;
            messages.scrollTop = messages.scrollHeight;

            // Audio Alert
            const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2568/2568-preview.mp3');
            audio.play().catch(() => {});
        }

        async function dispatchRegu(alertId) {
            await updatePanicStatus(alertId, 'dispatched');
            
            const messages = document.getElementById('wa-messages');
            messages.innerHTML += `
                <div style="background: white; padding: 10px; border-radius: 8px; font-size: 11px; align-self: flex-start; box-shadow: 0 1px 2px rgba(0,0,0,0.1); margin-top: 5px; border-left: 4px solid #3b82f6;">
                    <p style="color: #128C7E; font-weight: 700; margin-bottom: 2px;">🤖 Bot Sistem Diatasi</p>
                    ✅ <b>REGU DITUGASKAN</b><br>
                    Pusat kontrol telah menugaskan regu pengamanan terdekat ke lokasi. Bantuan segera tiba.
                </div>
            `;
            messages.scrollTop = messages.scrollHeight;
        }

        async function updatePanicStatus(alertId, status) {
            try {
                await fetch('/api/panic/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ alert_id: alertId, status: status })
                });

                if (status === 'resolved') {
                    const wa = document.getElementById('wa-notification');
                    const messages = document.getElementById('wa-messages');
                    messages.innerHTML += `
                        <div style="background: white; padding: 10px; border-radius: 8px; font-size: 11px; align-self: flex-start; box-shadow: 0 1px 2px rgba(0,0,0,0.1); margin-top: 5px; border-left: 4px solid #10b981;">
                            <p style="color: #128C7E; font-weight: 700; margin-bottom: 2px;">🤖 Bot Sistem Diatasi</p>
                            🛡️ <b>SITUASI AMAN</b><br>
                            Laporan SOS dari ${activeAlerts[alertId].user.name} telah dinyatakan selesai.
                        </div>
                    `;
                    messages.scrollTop = messages.scrollHeight;
                    setTimeout(() => { wa.style.transform = 'translateX(400px)'; }, 5000);
                }

                fetchPanicAlerts();
            } catch (err) {}
        }
        setInterval(simulateMovement, 5000); // Move someone every 5 seconds
        fetchGuards();
    </script>
</body>
</html>
