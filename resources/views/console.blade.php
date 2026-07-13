<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Blood Inventory - API Console</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f3f0eb;
            --bg-2: #e8e2d9;
            --panel: #fffcf7;
            --ink: #1c1917;
            --muted: #78716c;
            --line: #d6d0c6;
            --accent: #9f1239;
            --accent-soft: #fff1f2;
            --ok: #166534;
            --ok-bg: #dcfce7;
            --warn: #a16207;
            --warn-bg: #fef3c7;
            --err: #b91c1c;
            --err-bg: #fee2e2;
            --crit: #7f1d1d;
            --shadow: 0 12px 40px rgba(28, 25, 23, 0.08);
            --radius: 14px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "DM Sans", system-ui, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(1200px 600px at 10% -10%, #fecdd3 0%, transparent 55%),
                radial-gradient(900px 500px at 100% 0%, #e7e5e4 0%, transparent 50%),
                var(--bg);
            min-height: 100vh;
        }
        .wrap { max-width: 1180px; margin: 0 auto; padding: 28px 20px 60px; }
        header {
            display: flex; justify-content: space-between; align-items: flex-end;
            gap: 16px; margin-bottom: 28px; flex-wrap: wrap;
        }
        .brand { font-size: 1.55rem; font-weight: 700; letter-spacing: -0.03em; }
        .brand span { color: var(--accent); }
        .sub { color: var(--muted); margin-top: 4px; font-size: 0.95rem; }
        .user-pill {
            background: var(--panel); border: 1px solid var(--line);
            padding: 8px 10px 8px 14px; border-radius: 999px; font-size: 0.9rem;
            box-shadow: var(--shadow); display: flex; align-items: center; gap: 10px;
        }
        .user-pill strong { color: var(--accent); }
        .user-pill .logout-btn {
            padding: 6px 12px; border-radius: 999px; font-size: 0.82rem;
            background: var(--accent); color: #fff; border: 0; cursor: pointer; font: inherit; font-weight: 600;
        }
        .user-pill .logout-btn.all {
            background: transparent; color: var(--ink); border: 1px solid var(--line);
        }
        .tabs {
            display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px;
        }
        .tab {
            border: 1px solid var(--line); background: transparent; color: var(--muted);
            padding: 8px 14px; border-radius: 999px; cursor: pointer; font: inherit; font-weight: 600;
        }
        .tab.active { background: var(--ink); color: #fff; border-color: var(--ink); }
        .panel {
            background: var(--panel); border: 1px solid var(--line);
            border-radius: var(--radius); box-shadow: var(--shadow); padding: 22px;
        }
        .hidden { display: none !important; }
        h2 { margin: 0 0 14px; font-size: 1.15rem; }
        h3 { margin: 18px 0 10px; font-size: 0.95rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.06em; }
        .grid { display: grid; gap: 14px; }
        .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        @media (max-width: 900px) {
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
        }
        label { display: block; font-size: 0.85rem; color: var(--muted); margin-bottom: 6px; }
        input, select, textarea {
            width: 100%; padding: 10px 12px; border-radius: 10px;
            border: 1px solid var(--line); background: #fff; font: inherit; color: var(--ink);
        }
        textarea { min-height: 90px; font-family: "IBM Plex Mono", monospace; font-size: 0.85rem; }
        .row { display: flex; gap: 10px; flex-wrap: wrap; align-items: end; }
        .row > * { flex: 1; min-width: 140px; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px; }
        button, .btn {
            appearance: none; border: 0; cursor: pointer; font: inherit; font-weight: 600;
            padding: 10px 14px; border-radius: 10px; background: var(--accent); color: #fff;
        }
        button.secondary, .btn.secondary { background: var(--ink); }
        button.ghost, .btn.ghost { background: transparent; color: var(--ink); border: 1px solid var(--line); }
        button:disabled { opacity: 0.5; cursor: not-allowed; }
        .stat {
            background: linear-gradient(180deg, #fff, var(--bg));
            border: 1px solid var(--line); border-radius: 12px; padding: 14px;
        }
        .stat .k { color: var(--muted); font-size: 0.8rem; }
        .stat .v { font-size: 1.4rem; font-weight: 700; margin-top: 4px; letter-spacing: -0.03em; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid var(--line); vertical-align: top; }
        th { color: var(--muted); font-weight: 600; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; }
        .badge {
            display: inline-block; padding: 3px 8px; border-radius: 999px; font-size: 0.75rem; font-weight: 700;
        }
        .badge.ok { background: var(--ok-bg); color: var(--ok); }
        .badge.warn { background: var(--warn-bg); color: var(--warn); }
        .badge.err, .badge.critical, .badge.expired { background: var(--err-bg); color: var(--err); }
        .badge.available { background: var(--ok-bg); color: var(--ok); }
        .badge.reserved { background: #e0e7ff; color: #3730a3; }
        .badge.dispatched { background: #f5f5f4; color: #57534e; }
        .toast {
            position: fixed; right: 18px; bottom: 18px; max-width: 420px;
            background: var(--ink); color: #fff; padding: 12px 14px; border-radius: 12px;
            box-shadow: var(--shadow); font-size: 0.9rem; z-index: 50;
        }
        .toast.err { background: var(--crit); }
        .role-banner {
            margin-bottom: 14px; padding: 12px 14px; border-radius: 12px;
            border: 1px solid var(--line); background: #fff; font-size: 0.9rem;
        }
        .role-banner.admin { border-color: #9f1239; background: #fff1f2; }
        .role-banner.staff { border-color: #1d4ed8; background: #eff6ff; }
        .role-banner.monitoring { border-color: #a16207; background: #fffbeb; }
        .role-banner strong { text-transform: uppercase; letter-spacing: 0.04em; }
        .perm-locked {
            border: 1px dashed var(--line); border-radius: 12px; padding: 16px;
            background: #fafaf9; color: var(--muted); font-size: 0.9rem;
        }
        .write-panel[disabled-panel] { opacity: 0.55; pointer-events: none; position: relative; }
        .write-panel[disabled-panel]::after {
            content: "Read-only for your role";
            position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
            background: rgba(255,252,247,0.72); font-weight: 700; color: var(--accent);
            border-radius: 12px;
        }
        .live-dot {
            display: inline-block; width: 8px; height: 8px; border-radius: 50%;
            background: #a8a29e; margin-right: 6px; vertical-align: middle;
        }
        .live-dot.on {
            background: #16a34a;
            box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.7);
            animation: pulse 1.4s infinite;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.55); }
            70% { box-shadow: 0 0 0 10px rgba(22, 163, 74, 0); }
            100% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0); }
        }
        .flash-row { animation: flashBg 1.2s ease; }
        @keyframes flashBg {
            0% { background: #fecdd3; }
            100% { background: transparent; }
        }
        .mono { font-family: "IBM Plex Mono", monospace; font-size: 0.82rem; }
        .split { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 16px; }
        @media (max-width: 900px) { .split { grid-template-columns: 1fr; } }
        .hint { color: var(--muted); font-size: 0.85rem; margin: 8px 0 0; }
        .login-hero {
            max-width: 460px; margin: 8vh auto;
        }
        .login-hero .panel { padding: 28px; }
        .qr { width: 160px; height: 160px; border-radius: 12px; border: 1px solid var(--line); background: #fff; }
        pre.json {
            background: #1c1917; color: #f5f5f4; padding: 12px; border-radius: 10px;
            overflow: auto; max-height: 280px; font-family: "IBM Plex Mono", monospace; font-size: 0.78rem;
        }
    </style>
</head>
<body>
<div class="wrap">
    <header>
        <div>
            <div class="brand">Smart <span>Blood</span> Inventory</div>
            <div class="sub">Minimal API console - Sanctum bearer auth</div>
        </div>
        <div id="userPill" class="user-pill hidden">
            <span>Signed in as <strong id="userLabel">-</strong></span>
            <button type="button" class="logout-btn all" id="logoutOthersBtn" title="Revoke other device tokens">Logout others</button>
            <button type="button" class="logout-btn" id="headerLogoutBtn">Logout</button>
        </div>
    </header>

    <section id="loginView" class="login-hero">
        <div class="panel">
            <h2>Sign in</h2>
            <p class="hint">Demo: admin@bloodbank.test / password</p>
            <div class="grid" style="margin-top:14px">
                <div>
                    <label>Email</label>
                    <input id="loginEmail" value="admin@bloodbank.test">
                </div>
                <div>
                    <label>Password</label>
                    <input id="loginPassword" type="password" value="password">
                </div>
                <div>
                    <label>Device name</label>
                    <input id="loginDevice" value="browser-console">
                </div>
                <div id="totpRow" class="hidden">
                    <label>TOTP code (if 2FA enabled)</label>
                    <input id="loginTotp" placeholder="6-digit code" maxlength="6">
                </div>
            </div>
            <div class="actions">
                <button id="loginBtn">Login</button>
                <button class="ghost" type="button" id="fillStaff">Staff</button>
                <button class="ghost" type="button" id="fillMonitor">Monitoring</button>
            </div>
        </div>
    </section>

    <section id="appView" class="hidden">
        <div id="roleBanner" class="role-banner hidden"></div>

        <div class="tabs" id="tabs">
            <button class="tab active" data-tab="dashboard">Dashboard</button>
            <button class="tab" data-tab="bags">Blood Bags</button>
            <button class="tab" data-tab="fridges">Refrigerators</button>
            <button class="tab" data-tab="analytics">Analytics</button>
            <button class="tab" data-tab="alerts">Alerts</button>
            <button class="tab" data-tab="security">Security / 2FA</button>
        </div>

        <div id="tab-dashboard" class="panel tab-panel">
            <div class="row" style="justify-content:space-between;align-items:center">
                <h2 style="margin:0">Dashboard</h2>
                <div class="actions" style="margin:0">
                    <span id="liveStatus" class="hint" style="margin:0;align-self:center">Live off</span>
                    <button class="ghost" id="toggleLive">Start live</button>
                    <button class="ghost" id="refreshDash">Refresh</button>
                </div>
            </div>
            <div class="grid grid-4" id="dashStats" style="margin-top:14px"></div>
            <h3>Live temperature feed</h3>
            <div id="liveTemps"></div>
            <h3>Open alerts</h3>
            <div id="liveAlerts"></div>
            <h3>Stock by blood group</h3>
            <div id="dashGroups"></div>
            <h3>Refrigerator health</h3>
            <div id="dashHealth"></div>
            <h3>Raw payload</h3>
            <pre class="json" id="dashRaw"></pre>
            <h3>Your role permissions</h3>
            <div id="permMatrix"></div>
        </div>

        <div id="tab-bags" class="panel tab-panel hidden">
            <div class="split">
                <div>
                    <div class="row" style="justify-content:space-between;align-items:center">
                        <h2 style="margin:0">Blood bags</h2>
                        <button class="ghost" id="refreshBags">Refresh</button>
                    </div>
                    <div id="bagsTable" style="margin-top:12px;overflow:auto"></div>
                </div>
                <div id="bagWritePanel" class="write-panel" data-roles="admin,staff">
                    <h2>Create / update</h2>
                    <p class="hint" id="bagWriteHint">Allowed for Admin and Staff only.</p>
                    <div class="grid">
                        <div><label>Refrigerator ID</label><input id="bagFridge" type="number" value="1"></div>
                        <div><label>Bag number</label><input id="bagNumber" placeholder="BAG-9001"></div>
                        <div><label>Blood group</label>
                            <select id="bagGroup">
                                <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
                                <option>AB+</option><option>AB-</option><option selected>O+</option><option>O-</option>
                            </select>
                        </div>
                        <div><label>Donor name</label><input id="bagDonor" value="Test Donor"></div>
                        <div><label>Collection date</label><input id="bagCollect" type="date"></div>
                        <div><label>Expiry date</label><input id="bagExpiry" type="date"></div>
                        <div><label>Quantity (ml)</label><input id="bagQty" type="number" value="450"></div>
                        <div><label>Status</label>
                            <select id="bagStatus">
                                <option>available</option><option>reserved</option><option>dispatched</option><option>expired</option>
                            </select>
                        </div>
                    </div>
                    <div class="actions">
                        <button id="createBag">Create</button>
                        <button class="secondary" id="updateBag">Update by ID</button>
                        <button class="ghost" id="deleteBag">Delete by ID</button>
                    </div>
                    <div style="margin-top:10px"><label>Bag ID (for update/delete)</label><input id="bagId" type="number"></div>
                </div>
                <div id="bagReadOnly" class="perm-locked hidden">
                    Monitoring users can view inventory but cannot create, update, or delete blood bags.
                </div>
            </div>
        </div>

        <div id="tab-fridges" class="panel tab-panel hidden">
            <div class="split">
                <div>
                    <div class="row" style="justify-content:space-between;align-items:center">
                        <h2 style="margin:0">Refrigerators</h2>
                        <button class="ghost" id="refreshFridges">Refresh</button>
                    </div>
                    <div id="fridgeTable" style="margin-top:12px;overflow:auto"></div>
                </div>
                <div>
                    <div id="tempWritePanel" class="write-panel" data-roles="admin,staff">
                        <h2>Ingest temperature</h2>
                        <p class="hint">Allowed for Admin and Staff only.</p>
                        <div class="grid">
                            <div><label>Refrigerator ID</label><input id="tempFridge" type="number" value="2"></div>
                            <div><label>Temperature (C)</label><input id="tempValue" type="number" step="0.1" value="4.5"></div>
                        </div>
                        <div class="actions">
                            <button id="sendTemp">Log temperature</button>
                            <button class="ghost" id="sendCritical">Send 9.5C (critical)</button>
                        </div>
                    </div>
                    <div id="tempReadOnly" class="perm-locked hidden">
                        Monitoring users can view refrigerators and risk analysis, but cannot ingest temperature logs.
                    </div>
                    <h3>Risk analysis (all roles)</h3>
                    <div class="actions" style="margin-top:0">
                        <div style="min-width:120px"><label>Refrigerator ID</label><input id="riskFridge" type="number" value="1"></div>
                        <button class="secondary" id="runRisk">Analyze fridge</button>
                    </div>
                    <pre class="json" id="riskRaw" style="margin-top:12px"></pre>
                </div>
            </div>
        </div>

        <div id="tab-analytics" class="panel tab-panel hidden">
            <h2>Expiry analytics</h2>
            <div class="actions">
                <button id="loadNear">Expiring within 24h</button>
                <button class="secondary" id="loadExpired">Already expired</button>
                <button class="ghost" id="loadNearPct">Near-risk %</button>
            </div>
            <pre class="json" id="analyticsRaw" style="margin-top:14px"></pre>
        </div>

        <div id="tab-alerts" class="panel tab-panel hidden">
            <div class="row" style="justify-content:space-between;align-items:center">
                <h2 style="margin:0">Alerts</h2>
                <button class="ghost" id="refreshAlerts">Refresh</button>
            </div>
            <div id="alertsTable" style="margin-top:12px;overflow:auto"></div>
            <div id="alertWritePanel" class="write-panel actions" data-roles="admin,staff">
                <div style="min-width:120px"><label>Alert ID</label><input id="resolveId" type="number"></div>
                <button id="resolveAlert">Resolve</button>
            </div>
            <div id="alertReadOnly" class="perm-locked hidden" style="margin-top:12px">
                Monitoring users can view alerts but cannot resolve them.
            </div>
        </div>

        <div id="tab-security" class="panel tab-panel hidden">
            <div class="split">
                <div>
                    <h2>Session / devices</h2>
                    <div class="actions">
                        <button id="loadTokens">List tokens</button>
                        <button class="ghost" id="revokeOthers">Revoke other tokens</button>
                        <button class="secondary" id="logoutBtn">Logout</button>
                    </div>
                    <div id="tokensTable" style="margin-top:12px"></div>
                    <h3>Current user</h3>
                    <pre class="json" id="meRaw"></pre>
                </div>
                <div>
                    <h2>TOTP 2FA</h2>
                    <p class="hint">Enable -> scan QR in authenticator -> confirm with code -> login will require TOTP.</p>
                    <div class="actions">
                        <button id="enable2fa">Enable / setup</button>
                        <button class="secondary" id="confirm2fa">Confirm code</button>
                        <button class="ghost" id="disable2fa">Disable</button>
                    </div>
                    <div style="margin-top:12px"><label>Authenticator code</label><input id="totpConfirm" maxlength="6" placeholder="123456"></div>
                    <div id="totpSetup" class="hidden" style="margin-top:14px">
                        <img id="totpQr" class="qr" alt="TOTP QR">
                        <p class="mono" id="totpSecret" style="margin-top:10px"></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
(() => {
    const state = {
        token: localStorage.getItem('sbi_token') || '',
        user: null,
        live: false,
        liveTimer: null,
        revision: 0,
        alertCount: 0,
    };

    const $ = (id) => document.getElementById(id);
    const show = (el, on = true) => el.classList.toggle('hidden', !on);

    function toast(msg, err = false) {
        const el = document.createElement('div');
        el.className = 'toast' + (err ? ' err' : '');
        el.textContent = msg;
        document.body.appendChild(el);
        setTimeout(() => el.remove(), 4200);
    }

    function formatError(e) {
        if (!e) return 'Unknown error';
        if (e.body?.errors && typeof e.body.errors === 'object') {
            const parts = Object.entries(e.body.errors).map(([k, v]) => {
                const msg = Array.isArray(v) ? v.join(', ') : String(v);
                return `${k}: ${msg}`;
            });
            if (parts.length) return `${e.message || 'Error'} - ${parts.join(' | ')}`;
        }
        return e.message || String(e);
    }

    function unwrapUser(user) {
        if (!user) return null;
        return user.data && user.name === undefined ? user.data : user;
    }

    async function api(path, options = {}) {
        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            ...(options.headers || {}),
        };
        if (state.token) headers.Authorization = `Bearer ${state.token}`;

        let res;
        try {
            res = await fetch(`${window.location.origin}/api${path}`, { ...options, headers });
        } catch (_) {
            const netErr = new Error('Cannot reach API. Start the server with: php artisan serve');
            netErr.status = 0;
            netErr.body = null;
            throw netErr;
        }

        let body = null;
        try { body = await res.json(); } catch (_) { body = null; }

        if (!res.ok) {
            const err = new Error(body?.message || `HTTP ${res.status}`);
            err.status = res.status;
            err.body = body;
            throw err;
        }
        return body;
    }

    function badge(status) {
        const s = (status || '').toLowerCase();
        return `<span class="badge ${s}">${status ?? '-'}</span>`;
    }

    function todayPlus(days) {
        const d = new Date();
        d.setDate(d.getDate() + days);
        return d.toISOString().slice(0, 10);
    }

    function roleOf() {
        return (state.user?.role || '').toLowerCase();
    }

    function can(rolesCsv) {
        const role = roleOf();
        return (rolesCsv || '').split(',').map((r) => r.trim()).includes(role);
    }

    function applyRolePermissions() {
        const role = roleOf();
        const banner = $('roleBanner');
        const copy = {
            admin: 'Admin: full access (inventory writes, temperature ingest, alert resolve, blood banks).',
            staff: 'Blood Bank Staff: can manage bags, ingest temperatures, and resolve alerts. Cannot manage blood banks or delete refrigerators.',
            monitoring: 'Monitoring User: read-only analytics and inventory views. Cannot create/update bags, ingest temps, or resolve alerts.',
        };
        banner.className = `role-banner ${role || ''}`;
        banner.innerHTML = `<strong>${role || 'unknown'}</strong> — ${copy[role] || 'Unknown role'}`;
        show(banner, true);

        const inventoryWrite = can('admin,staff');
        show($('bagWritePanel'), inventoryWrite);
        show($('bagReadOnly'), !inventoryWrite);
        show($('tempWritePanel'), inventoryWrite);
        show($('tempReadOnly'), !inventoryWrite);
        show($('alertWritePanel'), inventoryWrite);
        show($('alertReadOnly'), !inventoryWrite);

        // Keep risk fridge in sync with temp fridge when staff/admin
        if ($('tempFridge') && $('riskFridge') && inventoryWrite) {
            $('riskFridge').value = $('tempFridge').value || $('riskFridge').value;
        }

        const matrix = [
            ['View dashboard / analytics / lists', true, true, true],
            ['Create / update / delete blood bags', true, true, false],
            ['Ingest temperature logs', true, true, false],
            ['Resolve critical alerts', true, true, false],
            ['Manage blood banks (API)', true, false, false],
            ['Delete refrigerators (API)', true, false, false],
        ];
        const col = role === 'admin' ? 1 : role === 'staff' ? 2 : 3;
        $('permMatrix').innerHTML = `<table>
            <thead><tr><th>Action</th><th>Admin</th><th>Staff</th><th>Monitoring</th><th>You</th></tr></thead>
            <tbody>${matrix.map((row) => {
                const yours = row[col] ? 'Yes' : 'No';
                return `<tr>
                    <td>${row[0]}</td>
                    <td>${row[1] ? 'Yes' : 'No'}</td>
                    <td>${row[2] ? 'Yes' : 'No'}</td>
                    <td>${row[3] ? 'Yes' : 'No'}</td>
                    <td><strong>${yours}</strong></td>
                </tr>`;
            }).join('')}</tbody>
        </table>`;
    }

    function guardWrite(actionLabel) {
        if (can('admin,staff')) return true;
        toast(`${actionLabel} is not allowed for Monitoring users.`, true);
        return false;
    }

    function setAuthed(user, token) {
        const u = unwrapUser(user);
        state.user = u;
        if (token) {
            state.token = token;
            localStorage.setItem('sbi_token', token);
        }
        show($('loginView'), false);
        show($('appView'), true);
        show($('userPill'), true);
        $('userLabel').textContent = `${u?.name || 'User'} (${u?.role || '-'})`;
        if ($('bagCollect')) $('bagCollect').value = todayPlus(-5);
        if ($('bagExpiry')) $('bagExpiry').value = todayPlus(20);
        applyRolePermissions();
        startLive();
        Promise.allSettled([loadMe()]).then((results) => {
            results.forEach((r) => {
                if (r.status === 'rejected') toast(formatError(r.reason), true);
            });
        });
    }

    function setGuest() {
        state.token = '';
        state.user = null;
        localStorage.removeItem('sbi_token');
        show($('loginView'), true);
        show($('appView'), false);
        show($('userPill'), false);
        show($('totpRow'), false);
        show($('roleBanner'), false);
        stopLive();
    }

    document.querySelectorAll('.tab').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab').forEach((b) => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach((p) => p.classList.add('hidden'));
            btn.classList.add('active');
            $(`tab-${btn.dataset.tab}`).classList.remove('hidden');
        });
    });

    $('fillStaff').onclick = () => { $('loginEmail').value = 'staff@bloodbank.test'; };
    $('fillMonitor').onclick = () => { $('loginEmail').value = 'monitor@bloodbank.test'; };

    async function doLogin() {
        const btn = $('loginBtn');
        btn.disabled = true;
        try {
            const payload = {
                email: $('loginEmail').value.trim(),
                password: $('loginPassword').value,
                device_name: $('loginDevice').value || 'browser',
            };
            const totp = $('loginTotp').value.trim();
            if (totp) payload.two_factor_code = totp;

            const res = await api('/auth/login', { method: 'POST', body: JSON.stringify(payload) });
            const user = unwrapUser(res.data?.user);
            const token = res.data?.token;
            if (!token || !user?.name) {
                const payloadErr = new Error('Login succeeded but user payload was invalid.');
                payloadErr.body = res;
                throw payloadErr;
            }
            setAuthed(user, token);
            toast('Logged in');
        } catch (e) {
            const needsTotp = e.body?.errors?.two_factor_required
                || (e.message || '').toLowerCase().includes('two-factor');
            if (needsTotp) {
                show($('totpRow'), true);
                toast('Enter the 6-digit code from your authenticator app', true);
            } else if (e.status === 429) {
                toast('Too many login attempts. Wait 1 minute and try again.', true);
            } else {
                toast(formatError(e), true);
            }
        } finally {
            btn.disabled = false;
        }
    }

    $('loginBtn').onclick = doLogin;
    ['loginEmail', 'loginPassword', 'loginDevice', 'loginTotp'].forEach((id) => {
        $(id)?.addEventListener('keydown', (ev) => {
            if (ev.key === 'Enter') doLogin();
        });
    });

    async function loadMe() {
        const res = await api('/auth/me');
        $('meRaw').textContent = JSON.stringify(res.data, null, 2);
    }

    function renderOverview(d) {
        $('dashStats').innerHTML = [
            ['Total bags', d.total_blood_bags],
            ['Expired', d.total_expired_bags],
            ['Active fridges', d.active_refrigerators],
            ['Health score', d.refrigerator_health_score ?? '-'],
            ['Avg temp today', d.average_temperature_today ?? '-'],
            ['Near-risk %', d.near_risk_inventory?.near_risk_percentage ?? '-'],
            ['Open alerts', state.alertCount],
            ['Revision', state.revision || '-'],
        ].map(([k, v]) => `<div class="stat"><div class="k">${k}</div><div class="v">${v}</div></div>`).join('');

        const groups = d.available_stock_by_blood_group || [];
        $('dashGroups').innerHTML = groups.length
            ? `<table><thead><tr><th>Group</th><th>Count</th><th>ml</th></tr></thead><tbody>${
                groups.map(g => `<tr><td>${g.blood_group}</td><td>${g.count}</td><td>${g.total_ml}</td></tr>`).join('')
            }</tbody></table>`
            : '<p class="hint">No available stock.</p>';

        const health = d.refrigerator_health_breakdown || [];
        $('dashHealth').innerHTML = health.length
            ? `<table><thead><tr><th>Fridge</th><th>Status</th><th>Health</th><th>Risk %</th><th>Bags</th></tr></thead><tbody>${
                health.map(h => `<tr>
                    <td>${h.name} <span class="mono">(${h.code})</span></td>
                    <td>${badge(h.current_status)}</td>
                    <td>${h.health_score}</td>
                    <td>${h.risk_percentage}</td>
                    <td>${h.blood_bags_count}</td>
                </tr>`).join('')
            }</tbody></table>`
            : '<p class="hint">No health data yet.</p>';
    }

    function renderLiveFeeds(snapshot) {
        const temps = snapshot.latest_temperatures || [];
        $('liveTemps').innerHTML = temps.length
            ? `<table><thead><tr><th>When</th><th>Fridge</th><th>Temp</th><th>Status</th></tr></thead><tbody>${
                temps.map((t, i) => `<tr class="${i === 0 ? 'flash-row' : ''}">
                    <td class="mono">${(t.recorded_at || '').replace('T', ' ').slice(0, 19)}</td>
                    <td>${t.refrigerator || t.refrigerator_id}</td>
                    <td><strong>${t.temperature}</strong> C</td>
                    <td>${badge(t.status)}</td>
                </tr>`).join('')
            }</tbody></table>`
            : '<p class="hint">No recent temperature logs.</p>';

        const alerts = snapshot.unresolved_alerts || [];
        $('liveAlerts').innerHTML = alerts.length
            ? `<table><thead><tr><th>ID</th><th>Severity</th><th>Fridge</th><th>Message</th></tr></thead><tbody>${
                alerts.map(a => `<tr>
                    <td>${a.id}</td>
                    <td>${badge(a.severity)}</td>
                    <td>${a.refrigerator || '-'}</td>
                    <td>${a.message}</td>
                </tr>`).join('')
            }</tbody></table>`
            : '<p class="hint">No open alerts.</p>';
    }

    function updateLiveStatus(extra = '') {
        const el = $('liveStatus');
        if (!el) return;
        el.innerHTML = state.live
            ? `<span class="live-dot on"></span>Live${extra ? ' - ' + extra : ''}`
            : `<span class="live-dot"></span>Live off`;
        $('toggleLive').textContent = state.live ? 'Stop live' : 'Start live';
    }

    async function loadDashboard() {
        const res = await api('/dashboard/live');
        const snap = res.data;
        const prevRevision = state.revision;
        const prevAlerts = state.alertCount;

        state.revision = snap.revision || 0;
        state.alertCount = snap.unresolved_alert_count || 0;

        renderOverview(snap.overview || {});
        renderLiveFeeds(snap);
        $('dashRaw').textContent = JSON.stringify(snap, null, 2);

        const stamp = new Date().toLocaleTimeString();
        updateLiveStatus(`updated ${stamp}`);

        if (prevRevision && snap.revision && snap.revision !== prevRevision) {
            toast(`Dashboard updated (rev ${snap.revision})`);
        }
        if (state.alertCount > prevAlerts) {
            toast(`New critical alert activity (${state.alertCount} open)`, true);
        }
    }

    function startLive() {
        if (state.liveTimer) clearInterval(state.liveTimer);
        state.live = true;
        updateLiveStatus();
        loadDashboard().catch((e) => toast(formatError(e), true));
        state.liveTimer = setInterval(() => {
            loadDashboard().catch(() => {});
        }, 2500);
    }

    function stopLive() {
        state.live = false;
        if (state.liveTimer) clearInterval(state.liveTimer);
        state.liveTimer = null;
        updateLiveStatus();
    }

    $('refreshDash').onclick = () => loadDashboard().catch(e => toast(formatError(e), true));
    $('toggleLive').onclick = () => {
        if (state.live) stopLive();
        else startLive();
    };

    async function loadBags() {
        const res = await api('/blood-bags');
        const rows = res.data?.data || res.data || [];
        const list = Array.isArray(rows) ? rows : [];
        $('bagsTable').innerHTML = `<table><thead><tr><th>ID</th><th>Bag</th><th>Group</th><th>Status</th><th>Expiry</th><th>Fridge</th></tr></thead><tbody>${
            list.map(b => `<tr>
                <td>${b.id}</td>
                <td class="mono">${b.bag_number}</td>
                <td>${b.blood_group}</td>
                <td>${badge(b.status)}</td>
                <td>${b.expiry_date}</td>
                <td>${b.refrigerator?.code || b.refrigerator_id}</td>
            </tr>`).join('') || '<tr><td colspan="6">No bags</td></tr>'
        }</tbody></table>`;
    }
    $('refreshBags').onclick = () => loadBags().catch(e => toast(formatError(e), true));

    $('createBag').onclick = async () => {
        if (!guardWrite('Create blood bag')) return;
        try {
            await api('/blood-bags', {
                method: 'POST',
                body: JSON.stringify({
                    refrigerator_id: Number($('bagFridge').value),
                    bag_number: $('bagNumber').value || `BAG-${Date.now().toString().slice(-6)}`,
                    blood_group: $('bagGroup').value,
                    donor_name: $('bagDonor').value,
                    collection_date: $('bagCollect').value,
                    expiry_date: $('bagExpiry').value,
                    quantity_ml: Number($('bagQty').value),
                    status: $('bagStatus').value,
                }),
            });
            toast('Bag created');
            loadBags();
            loadDashboard();
        } catch (e) { toast(formatError(e), true); }
    };

    $('updateBag').onclick = async () => {
        if (!guardWrite('Update blood bag')) return;
        try {
            const id = $('bagId').value;
            if (!id) return toast('Enter bag ID', true);
            await api(`/blood-bags/${id}`, {
                method: 'PUT',
                body: JSON.stringify({
                    status: $('bagStatus').value,
                    quantity_ml: Number($('bagQty').value),
                }),
            });
            toast('Bag updated');
            loadBags();
        } catch (e) { toast(formatError(e), true); }
    };

    $('deleteBag').onclick = async () => {
        if (!guardWrite('Delete blood bag')) return;
        try {
            const id = $('bagId').value;
            if (!id) return toast('Enter bag ID', true);
            await api(`/blood-bags/${id}`, { method: 'DELETE' });
            toast('Bag deleted');
            loadBags();
            loadDashboard();
        } catch (e) { toast(formatError(e), true); }
    };

    async function loadFridges() {
        const res = await api('/refrigerators');
        const rows = res.data?.data || [];
        $('fridgeTable').innerHTML = `<table><thead><tr><th>ID</th><th>Name</th><th>Code</th><th>Status</th><th>Bags</th><th>Logs</th></tr></thead><tbody>${
            rows.map(f => `<tr>
                <td>${f.id}</td>
                <td>${f.name}</td>
                <td class="mono">${f.code}</td>
                <td>${badge(f.current_status)}</td>
                <td>${f.blood_bags_count ?? '-'}</td>
                <td>${f.temperature_logs_count ?? '-'}</td>
            </tr>`).join('') || '<tr><td colspan="6">None</td></tr>'
        }</tbody></table>`;
    }
    $('refreshFridges').onclick = () => loadFridges().catch(e => toast(formatError(e), true));

    $('sendTemp').onclick = async () => {
        if (!guardWrite('Temperature ingest')) return;
        try {
            const id = $('tempFridge').value;
            const res = await api(`/refrigerators/${id}/temperature-logs`, {
                method: 'POST',
                body: JSON.stringify({ temperature: Number($('tempValue').value) }),
            });
            toast(`Logged ${res.data.temperature}C (${res.data.status})`);
            loadFridges();
            loadDashboard();
        } catch (e) { toast(formatError(e), true); }
    };
    $('sendCritical').onclick = () => {
        if (!guardWrite('Temperature ingest')) return;
        $('tempValue').value = '9.5';
        $('sendTemp').click();
    };

    $('runRisk').onclick = async () => {
        try {
            const id = $('riskFridge')?.value || $('tempFridge')?.value || 1;
            const res = await api(`/refrigerators/${id}/risk-analysis`);
            $('riskRaw').textContent = JSON.stringify(res.data.analysis, null, 2);
            toast('Risk analysis loaded');
        } catch (e) { toast(formatError(e), true); }
    };

    const showAnalytics = (data) => { $('analyticsRaw').textContent = JSON.stringify(data, null, 2); };
    $('loadNear').onclick = async () => {
        try { showAnalytics((await api('/analytics/expiry/within-24h')).data); } catch (e) { toast(formatError(e), true); }
    };
    $('loadExpired').onclick = async () => {
        try { showAnalytics((await api('/analytics/expiry/expired')).data); } catch (e) { toast(formatError(e), true); }
    };
    $('loadNearPct').onclick = async () => {
        try { showAnalytics((await api('/analytics/expiry/near-risk')).data); } catch (e) { toast(formatError(e), true); }
    };

    async function loadAlerts() {
        const res = await api('/alerts?unresolved_only=1');
        const rows = res.data?.data || [];
        $('alertsTable').innerHTML = `<table><thead><tr><th>ID</th><th>Severity</th><th>Message</th><th>Temp</th><th>Started</th></tr></thead><tbody>${
            rows.map(a => `<tr>
                <td>${a.id}</td>
                <td>${badge(a.severity)}</td>
                <td>${a.message}</td>
                <td>${a.trigger_temperature ?? '-'}</td>
                <td class="mono">${a.started_at || ''}</td>
            </tr>`).join('') || '<tr><td colspan="5">No unresolved alerts</td></tr>'
        }</tbody></table>`;
    }
    $('refreshAlerts').onclick = () => loadAlerts().catch(e => toast(formatError(e), true));
    $('resolveAlert').onclick = async () => {
        if (!guardWrite('Resolve alert')) return;
        try {
            const id = $('resolveId').value;
            if (!id) return toast('Enter alert ID', true);
            await api(`/alerts/${id}/resolve`, { method: 'POST' });
            toast('Alert resolved');
            loadAlerts();
            loadDashboard();
        } catch (e) { toast(formatError(e), true); }
    };

    $('loadTokens').onclick = async () => {
        try {
            const res = await api('/auth/tokens');
            const rows = res.data || [];
            $('tokensTable').innerHTML = `<table><thead><tr><th>ID</th><th>Name</th><th>Current</th><th></th></tr></thead><tbody>${
                rows.map(t => `<tr>
                    <td>${t.id}</td><td>${t.name}</td><td>${t.is_current ? 'yes' : ''}</td>
                    <td>${t.is_current ? '' : `<button class="ghost" data-revoke="${t.id}">Revoke</button>`}</td>
                </tr>`).join('')
            }</tbody></table>`;
            $('tokensTable').querySelectorAll('[data-revoke]').forEach((btn) => {
                btn.onclick = async () => {
                    try {
                        await api(`/auth/tokens/${btn.dataset.revoke}`, { method: 'DELETE' });
                        toast('Token revoked');
                        $('loadTokens').click();
                    } catch (e) { toast(formatError(e), true); }
                };
            });
        } catch (e) { toast(formatError(e), true); }
    };

    async function doLogout() {
        try { await api('/auth/logout', { method: 'POST' }); } catch (_) {}
        setGuest();
        toast('Logged out');
    }

    async function doLogoutOthers() {
        try {
            await api('/auth/tokens/revoke-others', { method: 'POST' });
            toast('Other device sessions revoked');
        } catch (e) {
            toast(formatError(e), true);
        }
    }

    $('headerLogoutBtn').onclick = doLogout;
    $('logoutOthersBtn').onclick = doLogoutOthers;
    $('logoutBtn').onclick = doLogout;
    $('revokeOthers').onclick = doLogoutOthers;

    $('enable2fa').onclick = async () => {
        try {
            const res = await api('/auth/2fa/enable', { method: 'POST' });
            show($('totpSetup'), true);
            $('totpQr').src = res.data.qr_code_url;
            $('totpSecret').textContent = `Secret: ${res.data.secret}`;
            toast('Scan QR, then confirm with a code');
        } catch (e) { toast(formatError(e), true); }
    };

    $('confirm2fa').onclick = async () => {
        try {
            await api('/auth/2fa/confirm', {
                method: 'POST',
                body: JSON.stringify({ code: $('totpConfirm').value.trim() }),
            });
            toast('2FA enabled');
            loadMe();
        } catch (e) { toast(formatError(e), true); }
    };

    $('disable2fa').onclick = async () => {
        try {
            await api('/auth/2fa/disable', { method: 'POST' });
            show($('totpSetup'), false);
            toast('2FA disabled');
            loadMe();
        } catch (e) { toast(formatError(e), true); }
    };

    document.querySelectorAll('.tab').forEach((btn) => {
        btn.addEventListener('click', () => {
            const t = btn.dataset.tab;
            if (t === 'bags') loadBags().catch(e => toast(formatError(e), true));
            if (t === 'fridges') loadFridges().catch(e => toast(formatError(e), true));
            if (t === 'alerts') loadAlerts().catch(e => toast(formatError(e), true));
            if (t === 'security') loadMe().catch(e => toast(formatError(e), true));
        });
    });

    (async () => {
        if (!state.token) return;
        try {
            const res = await api('/auth/me');
            setAuthed(unwrapUser(res.data), state.token);
        } catch (_) {
            setGuest();
        }
    })();
})();
</script>
</body>
</html>
