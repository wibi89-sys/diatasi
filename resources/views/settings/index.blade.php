<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - DIATASI Monitoring</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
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
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(236, 72, 153, 0.1) 0px, transparent 50%);
            color: var(--text-main);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
        }

        .back-btn {
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: color 0.2s;
        }

        .back-btn:hover { color: white; }

        h1 {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
        }

        .card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .card h2 {
            font-size: 18px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card h2 i { color: var(--primary); }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 8px;
            font-weight: 600;
        }

        input {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 12px 16px;
            color: white;
            font-size: 14px;
            transition: all 0.2s;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
        }

        .btn-save {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-save:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .alert {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #34d399;
            padding: 12px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 24px;
        }

        @media (max-width: 768px) {
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <a href="/" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Map</a>
                <h1 style="margin-top: 8px;">System Settings</h1>
            </div>
            <div class="logo-icon" style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--primary), #ec4899); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                <i class="fas fa-shield-alt"></i>
            </div>
        </div>

        @if(session('success'))
            <div class="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(auth()->user()->role !== 'petugas')
        <div class="card" style="margin-bottom: 32px; display: flex; align-items: center; justify-content: space-between; padding: 24px;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 56px; height: 56px; background: rgba(99, 102, 241, 0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 24px;">
                    <i class="fas fa-users-cog"></i>
                </div>
                <div>
                    <h2 style="font-size: 18px; margin-bottom: 4px;">User & Device Management</h2>
                    <p style="font-size: 13px; color: var(--text-muted);">Manage team members and reset registered handphones.</p>
                </div>
            </div>
            <a href="{{ route('settings.users') }}" class="btn-save" style="text-decoration: none; display: flex; align-items: center; gap: 8px;">
                Open Management <i class="fas fa-external-link-alt"></i>
            </a>
        </div>
        @endif

        <div class="grid">
            <!-- Account Settings -->
            <div class="card">
                <h2><i class="fas fa-user-circle"></i> Account Profile</h2>
                <form action="{{ route('settings.account') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" required>
                    </div>
                    <div class="form-group">
                        <label>New Password (Optional)</label>
                        <input type="password" name="password" placeholder="Leave blank to keep current">
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" placeholder="Confirm your new password">
                    </div>
                    <button type="submit" class="btn-save">Update Profile</button>
                </form>
            </div>

            <!-- Application Settings (Only for Kanwil) -->
            <div class="card" style="{{ auth()->user()->role !== 'kanwil' ? 'opacity: 0.5; pointer-events: none;' : '' }}">
                <h2><i class="fas fa-cog"></i> Application Config</h2>
                <form action="{{ route('settings.app') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Organization Name</label>
                        <input type="text" name="app_name" value="{{ $settings['app_name'] ?? 'DIATASI Monitoring' }}" placeholder="e.g. Kanwil Ditjenpas Banten">
                    </div>
                    <div class="form-group">
                        <label>Application Logo</label>
                        <div style="display: flex; align-items: center; gap: 16px; margin-top: 8px;">
                            @if(isset($settings['app_logo']))
                                <img src="{{ asset('storage/' . $settings['app_logo']) }}" style="width: 48px; height: 48px; border-radius: 8px; object-fit: cover;">
                            @else
                                <div style="width: 48px; height: 48px; background: rgba(255,255,255,0.05); border-radius: 8px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-image"></i></div>
                            @endif
                            <input type="file" name="app_logo" style="border: none; padding: 0;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Accent Theme Color</label>
                        <input type="color" name="theme_color" value="{{ $settings['theme_color'] ?? '#6366f1' }}" style="height: 48px; padding: 4px; cursor: pointer;">
                    </div>
                    <div class="form-group">
                        <label>Refresh Interval (Seconds)</label>
                        <input type="number" name="refresh_interval" value="{{ $settings['refresh_interval'] ?? '3' }}" min="1" max="60">
                    </div>
                    <div class="form-group">
                        <label>Map Zoom Level</label>
                        <input type="number" name="default_zoom" value="{{ $settings['default_zoom'] ?? '13' }}" min="1" max="20">
                    </div>
                    <div class="form-group">
                        <label>Emergency Alert Sound</label>
                        <select style="width: 100%; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); border-radius: 12px; padding: 12px; color: white;">
                            <option>Siren 1 (Default)</option>
                            <option>Beep 1</option>
                        </select>
                    </div>
                    @if(auth()->user()->role === 'kanwil')
                        <button type="submit" class="btn-save">Save App Settings</button>
                    @else
                        <p style="font-size: 12px; color: #ef4444; margin-top: 10px;">Only Kanwil Admins can change app settings.</p>
                    @endif
                </form>
            </div>
        </div>
    </div>
</body>
</html>
