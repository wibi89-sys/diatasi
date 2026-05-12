<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Logs - DIATASI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: {{ $settings['theme_color'] ?? '#6366f1' }};
            --bg-dark: #0f172a;
            --glass: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--bg-dark); color: var(--text-main); padding: 40px 20px; min-height: 100vh; }
        .container { max-width: 1200px; margin: 0 auto; }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .back-link { color: var(--text-muted); text-decoration: none; font-size: 14px; }
        .back-link:hover { color: white; }

        .card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: rgba(255,255,255,0.05); padding: 16px 24px; font-size: 12px; color: var(--text-muted); text-transform: uppercase; }
        td { padding: 16px 24px; border-bottom: 1px solid var(--glass-border); font-size: 14px; }
        tr:hover { background: rgba(255,255,255,0.02); }

        .badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .status-resolved { background: rgba(16, 185, 129, 0.2); color: #34d399; }
        .status-pending { background: rgba(239, 68, 68, 0.2); color: #f87171; }
        .status-handling { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }

        .btn-view {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            border: 1px solid var(--glass-border);
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            text-decoration: none;
            transition: 0.2s;
        }
        .btn-view:hover { background: var(--primary); border-color: var(--primary); }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <a href="/" class="back-link"><i class="fas fa-arrow-left"></i> Monitoring</a>
                <h1 style="font-size: 28px; margin-top: 8px;">Incident History</h1>
                <p style="color: var(--text-muted); font-size: 14px;">Historical logs of all emergency SOS alerts.</p>
            </div>
            @if(!empty($settings['app_logo']))
                <img src="{{ asset('storage/' . $settings['app_logo']) }}" style="width: 50px; height: 50px; border-radius: 12px;">
            @endif
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>User</th>
                        <th>UPT Unit</th>
                        <th>Status</th>
                        <th>Resolution Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($incidents as $incident)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $incident->created_at->format('d M Y') }}</div>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ $incident->created_at->format('H:i:s') }}</div>
                        </td>
                        <td>{{ $incident->user->name }}</td>
                        <td>{{ $incident->user->upt->name ?? 'KANWIL' }}</td>
                        <td>
                            <span class="badge status-{{ $incident->status }}">{{ $incident->status }}</span>
                        </td>
                        <td>
                            @if($incident->resolved_at)
                                <div style="font-size: 12px;">{{ $incident->resolved_at->diffInMinutes($incident->created_at) }} mins</div>
                                <div style="font-size: 10px; color: var(--text-muted);">{{ $incident->resolved_at->format('H:i:s') }}</div>
                            @else
                                <span style="color: var(--text-muted);">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('incidents.show', $incident->id) }}" class="btn-view">
                                <i class="fas fa-history"></i> Playback
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div style="padding: 20px;">
                {{ $incidents->links() }}
            </div>
        </div>
    </div>
</body>
</html>
