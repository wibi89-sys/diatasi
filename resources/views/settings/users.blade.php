<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - DIATASI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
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

        .btn-add {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }
        .modal.active { display: flex; }
        .modal-content {
            background: #1e293b;
            width: 100%;
            max-width: 500px;
            border-radius: 24px;
            padding: 32px;
            border: 1px solid var(--glass-border);
        }

        input, select {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--glass-border);
            padding: 12px;
            border-radius: 12px;
            color: white;
            margin-top: 8px;
            margin-bottom: 16px;
        }

        .card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: rgba(255,255,255,0.05); padding: 16px 24px; font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 16px 24px; border-bottom: 1px solid var(--glass-border); font-size: 14px; }
        tr:hover { background: rgba(255,255,255,0.02); }

        .badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .badge-role { background: rgba(99, 102, 241, 0.2); color: #818cf8; }
        .badge-device { background: rgba(255, 255, 255, 0.1); color: white; }

        .btn-reset {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.2);
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-reset:hover { background: #ef4444; color: white; }

        .alert { background: rgba(16, 185, 129, 0.1); color: #34d399; padding: 12px 24px; border-radius: 12px; margin-bottom: 24px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <a href="/settings" class="back-link"><i class="fas fa-arrow-left"></i> Settings</a>
                <h1 style="font-size: 28px; margin-top: 8px;">User Management</h1>
            </div>
            <div style="display: flex; gap: 12px;">
                <button onclick="document.getElementById('modalAdd').classList.add('active')" class="btn-add">
                    <i class="fas fa-user-plus"></i> Tambah Akun Real
                </button>
                <div style="background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); padding: 10px 20px; border-radius: 12px; font-weight: 600; font-size: 14px; display: flex; align-items: center;">
                    Total: {{ count($users) }}
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email / UPT</th>
                        <th>Role</th>
                        <th>Devices</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $user->name }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">Last login: {{ $user->updated_at->diffForHumans() }}</div>
                        </td>
                        <td>
                            <div>{{ $user->email }}</div>
                            <div style="font-size: 11px; color: var(--primary);">{{ $user->upt->name ?? 'KANWIL' }}</div>
                        </td>
                        <td><span class="badge badge-role">{{ $user->role }}</span></td>
                        <td>
                            <span class="badge badge-device">
                                <i class="fas fa-mobile-alt"></i> {{ $user->devices_count }} / 2
                            </span>
                        </td>
                        <td>
                            @if($user->devices_count > 0)
                                <form action="{{ route('settings.users.reset', $user->id) }}" method="POST" onsubmit="return confirm('Reset all registered devices for this user?')">
                                    @csrf
                                    <button type="submit" class="btn-reset">
                                        <i class="fas fa-sync-alt"></i> Reset Devices
                                    </button>
                                </form>
                            @else
                                <span style="color: var(--text-muted); font-size: 12px;">No devices</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div id="modalAdd" class="modal">
        <div class="modal-content">
            <h2 style="margin-bottom: 24px;">Tambah Akun Real</h2>
            <form action="{{ route('settings.users.store') }}" method="POST">
                @csrf
                <label>Nama Lengkap</label>
                <input type="text" name="name" required placeholder="Contoh: Budi Santoso">
                
                <label>Email (Username)</label>
                <input type="email" name="email" required placeholder="budi@diatasi.go.id">
                
                <label>Password</label>
                <input type="password" name="password" required placeholder="••••••••">
                
                <label>Role / Jabatan</label>
                <select name="role">
                    <option value="petugas">Petugas Lapangan</option>
                    @if(auth()->user()->role === 'kanwil')
                        <option value="upt">Admin UPT</option>
                        <option value="kanwil">Admin Kanwil</option>
                    @endif
                </select>

                @if(auth()->user()->role === 'kanwil')
                    <label>Penempatan UPT</label>
                    <select name="upt_id">
                        <option value="">KANWIL (Pusat)</option>
                        @foreach(\App\Models\UPT::all() as $upt)
                            <option value="{{ $upt->id }}">{{ $upt->name }}</option>
                        @endforeach
                    </select>
                @else
                    <input type="hidden" name="upt_id" value="{{ auth()->user()->upt_id }}">
                @endif

                <div style="display: flex; gap: 12px; margin-top: 10px;">
                    <button type="button" onclick="document.getElementById('modalAdd').classList.remove('active')" style="flex: 1; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); color: white; padding: 12px; border-radius: 12px; cursor: pointer;">Batal</button>
                    <button type="submit" style="flex: 1; background: var(--primary); border: none; color: white; padding: 12px; border-radius: 12px; font-weight: 600; cursor: pointer;">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
