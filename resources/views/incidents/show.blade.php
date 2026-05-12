<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Playback - DIATASI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        :root {
            --primary: {{ $settings['theme_color'] ?? '#6366f1' }};
            --bg-dark: #0f172a;
            --glass: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--bg-dark); color: var(--text-main); height: 100vh; overflow: hidden; display: flex; flex-direction: column; }
        
        #map { flex: 1; z-index: 1; }

        .overlay { position: absolute; z-index: 1000; pointer-events: none; }
        .overlay * { pointer-events: auto; }

        .playback-header {
            top: 20px; left: 20px; right: 20px;
            background: var(--glass);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .playback-controls {
            bottom: 30px; left: 50%; transform: translateX(-50%);
            width: 90%; max-width: 800px;
            background: var(--glass);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .timeline {
            width: 100%;
            -webkit-appearance: none;
            height: 6px;
            background: rgba(255,255,255,0.1);
            border-radius: 5px;
            outline: none;
        }
        .timeline::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px; height: 18px;
            background: var(--primary);
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 0 10px var(--primary);
        }

        .btn-play {
            width: 44px; height: 44px;
            background: var(--primary);
            border: none; border-radius: 50%;
            color: white; font-size: 18px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
        }
    </style>
</head>
<body>
    <div id="map"></div>

    <div class="overlay playback-header">
        <div>
            <a href="{{ route('incidents.index') }}" style="color: var(--text-main); text-decoration: none; font-size: 12px;"><i class="fas fa-chevron-left"></i> Kembali</a>
            <h1 style="font-size: 18px; margin-top: 4px;">Playback: {{ $incident->user->name }}</h1>
        </div>
        <div style="text-align: right;">
            <p style="font-size: 12px; opacity: 0.7;">Incident Date: {{ $incident->created_at->format('d M Y') }}</p>
            <p style="font-weight: 700; color: #ef4444;">{{ $incident->created_at->format('H:i:s') }}</p>
        </div>
    </div>

    <div class="overlay playback-controls">
        <div style="display: flex; align-items: center; gap: 20px;">
            <button class="btn-play" id="btn-play"><i class="fas fa-play"></i></button>
            <div style="flex: 1;">
                <input type="range" class="timeline" id="timeline" min="0" max="{{ count($tracks) - 1 }}" value="0">
                <div style="display: flex; justify-content: space-between; font-size: 10px; margin-top: 5px; opacity: 0.6;">
                    <span>Start: {{ count($tracks) > 0 ? $tracks[0]->created_at->format('H:i:s') : '-' }}</span>
                    <span id="current-time">Time: -</span>
                    <span>End: {{ count($tracks) > 0 ? $tracks[count($tracks)-1]->created_at->format('H:i:s') : '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map', { zoomControl: false }).setView([{{ $incident->lat }}, {{ $incident->lng }}], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        const tracks = @json($tracks);
        const incidentPos = [{{ $incident->lat }}, {{ $incident->lng }}];

        // Incident Marker
        L.marker(incidentPos).addTo(map).bindPopup("<b>LOKASI SOS</b><br>{{ $incident->created_at->format('H:i:s') }}").openPopup();

        // Path Line
        const latlngs = tracks.map(t => [t.lat, t.lng]);
        const polyline = L.polyline(latlngs, { color: '{{ $settings['theme_color'] ?? '#6366f1' }}', weight: 4, dashArray: '10, 10', opacity: 0.5 }).addTo(map);

        // Moving Marker
        const moveIcon = L.divIcon({
            className: 'custom-marker',
            html: '<div style="width: 20px; height: 20px; background: white; border: 4px solid var(--primary); border-radius: 50%; box-shadow: 0 0 10px rgba(0,0,0,0.5);"></div>',
            iconSize: [20, 20]
        });
        const marker = L.marker(latlngs[0] || incidentPos, { icon: moveIcon }).addTo(map);

        const timeline = document.getElementById('timeline');
        const playBtn = document.getElementById('btn-play');
        const timeLabel = document.getElementById('current-time');

        let currentIndex = 0;
        let isPlaying = false;
        let interval;

        function updatePlayback(index) {
            if (!tracks[index]) return;
            const pos = [tracks[index].lat, tracks[index].lng];
            marker.setLatLng(pos);
            map.panTo(pos);
            timeLabel.innerText = `Time: ${new Date(tracks[index].created_at).toLocaleTimeString()}`;
            timeline.value = index;
            currentIndex = index;
        }

        timeline.oninput = (e) => {
            updatePlayback(parseInt(e.target.value));
            stopPlayback();
        };

        playBtn.onclick = () => {
            if (isPlaying) stopPlayback();
            else startPlayback();
        };

        function startPlayback() {
            if (currentIndex >= tracks.length - 1) currentIndex = 0;
            isPlaying = true;
            playBtn.innerHTML = '<i class="fas fa-pause"></i>';
            interval = setInterval(() => {
                currentIndex++;
                if (currentIndex >= tracks.length) {
                    stopPlayback();
                    return;
                }
                updatePlayback(currentIndex);
            }, 500);
        }

        function stopPlayback() {
            isPlaying = false;
            playBtn.innerHTML = '<i class="fas fa-play"></i>';
            clearInterval(interval);
        }

        if (tracks.length > 0) updatePlayback(0);
    </script>
</body>
</html>
