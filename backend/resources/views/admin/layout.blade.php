<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin | EDUCITY')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}" />
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f6fa; color: #17233c; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; font-size: 15px; line-height: 1.5; }
        a { color: inherit; text-decoration: none; }
        .admin-shell { display: grid; grid-template-columns: 258px minmax(0, 1fr); min-height: 100vh; }
        .sidebar { position: sticky; top: 0; height: 100vh; overflow-y: auto; background: #0b1b33; color: #fff; padding: 26px 16px; }
        .brand { display: flex; align-items: center; gap: 12px; padding: 0 10px 22px; margin-bottom: 18px; border-bottom: 1px solid #ffffff1f; }
        .brand-mark { display: block; flex: 0 0 40px; width: 40px; height: 40px; transition: transform .3s; }
        .brand-mark-img { display: block; width: auto; height: 46px; max-width: 196px; object-fit: contain; transition: transform .3s; }
        .brand-mark-img--chip { padding: 5px 9px; border-radius: 9px; background: #fff; box-shadow: 0 2px 8px #00000055; }
        .brand:hover .brand-mark-img { transform: translateY(-1px); }
        .brand-copy { display: flex; flex-direction: column; line-height: 1; }
        .brand-name { color: #fff; font-size: 19px; font-weight: 800; letter-spacing: .22em; }
        .brand-sub { margin-top: 6px; color: #c5a46d; font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .26em; }
        .nav-title { margin: 20px 10px 8px; color: #7e92b2; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .16em; }
        .nav-link { display: flex; align-items: center; justify-content: space-between; padding: 9px 11px; border-radius: 9px; color: #c9d5e8; font-weight: 600; transition: background .15s, color .15s; }
        .nav-link:hover, .nav-link.active { background: #ffffff16; color: #fff; }
        .nav-count { min-width: 22px; padding: 1px 7px; border-radius: 999px; background: #ffffff17; color: #d9e4f5; font-size: 11px; text-align: center; }
        .main { min-width: 0; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 16px 28px; border-bottom: 1px solid #e3e8f0; background: #fff; }
        .topbar h1 { margin: 0; font-size: 19px; }
        .topbar-user { display: flex; align-items: center; gap: 14px; color: #53627c; font-size: 14px; }
        .content { max-width: 1220px; padding: 28px; }
        .page-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 22px; }
        .page-head h2 { margin: 0 0 4px; font-size: 26px; letter-spacing: -.02em; }
        .page-head p { margin: 0; color: #66748d; }
        .card { border: 1px solid #e3e8f0; border-radius: 14px; background: #fff; box-shadow: 0 2px 8px #0b1b3308; }
        .card-pad { padding: 22px; }
        .flash { margin-bottom: 18px; padding: 12px 16px; border: 1px solid #bfe6ce; border-radius: 10px; background: #edfaf1; color: #1b6b3d; }
        .alert { margin-bottom: 18px; padding: 12px 16px; border: 1px solid #f3c8c8; border-radius: 10px; background: #fff3f3; color: #9c2f2f; }
        .alert ul { margin: 6px 0 0; padding-left: 20px; }
        .grid-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 22px; }
        .stat { padding: 18px; }
        .stat span { display: block; color: #66748d; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; }
        .stat strong { display: block; margin-top: 8px; font-size: 30px; line-height: 1; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; border-bottom: 1px solid #edf0f5; text-align: left; vertical-align: top; }
        th { background: #f8fafc; color: #5b6a85; font-size: 11px; text-transform: uppercase; letter-spacing: .1em; }
        tr:last-child td { border-bottom: 0; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; background: #edf0f5; color: #4b5a74; font-size: 12px; font-weight: 700; text-transform: capitalize; }
        .badge.active, .badge.confirmed, .badge.replied, .badge.completed { background: #e6f6ec; color: #1c7042; }
        .badge.pending, .badge.new, .badge.read { background: #fff3d8; color: #8a5a08; }
        .badge.draft, .badge.cancelled, .badge.closed { background: #fce9e9; color: #9c3333; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 14px; border: 1px solid #d6dde8; border-radius: 9px; background: #fff; color: #26344e; font: inherit; font-weight: 700; cursor: pointer; }
        .btn:hover { background: #f7f9fc; }
        .btn-primary { border-color: #0b1b33; background: #0b1b33; color: #fff; }
        .btn-primary:hover { background: #132c50; }
        .btn-danger { border-color: #d88a8a; color: #9c2f2f; }
        .btn-sm { padding: 6px 10px; font-size: 13px; }
        .filters { display: flex; flex-wrap: wrap; gap: 12px; align-items: end; margin-bottom: 18px; }
        .filters .field { min-width: 190px; margin: 0; }
        .field { margin-bottom: 18px; }
        .field label { display: block; margin-bottom: 6px; color: #33415c; font-size: 13px; font-weight: 700; }
        .field input, .field select, .field textarea { width: 100%; padding: 10px 12px; border: 1px solid #d6dde8; border-radius: 9px; background: #fff; color: #17233c; font: inherit; }
        .field textarea { min-height: 110px; resize: vertical; }
        .field textarea.json-field { min-height: 150px; font-family: ui-monospace, SFMono-Regular, Consolas, monospace; font-size: 13px; }
        .field input[type="checkbox"] { width: 18px; height: 18px; }
        .field-help { margin: 5px 0 0; color: #78869d; font-size: 12px; }
        .field-error { margin: 5px 0 0; color: #b43434; font-size: 13px; font-weight: 600; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 18px; }
        .field-wide { grid-column: 1 / -1; }
        .form-actions { display: flex; gap: 10px; align-items: center; grid-column: 1 / -1; }
        .inline-form { display: inline; }
        .detail-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        .detail-grid dt { color: #66748d; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; }
        .detail-grid dd { margin: 4px 0 0; word-break: break-word; }
        .muted { color: #66748d; }
        .stack { display: grid; gap: 18px; }
        @media (max-width: 860px) {
            .admin-shell { grid-template-columns: 1fr; }
            .sidebar { position: static; height: auto; }
            .topbar, .content { padding-left: 16px; padding-right: 16px; }
            .form-grid { grid-template-columns: 1fr; }
        }
        .image-tools { display: flex; align-items: center; gap: 12px; margin-top: 10px; }
        .image-preview { width: 84px; height: 60px; object-fit: cover; border: 1px solid #d6dde8; border-radius: 8px; background: #f8fafc; }
        .crop-modal { position: fixed; inset: 0; z-index: 100; display: grid; place-items: center; padding: 16px; background: #0b1b33b3; }
        .crop-dialog { width: min(560px, 100%); padding: 20px; border-radius: 14px; background: #fff; box-shadow: 0 20px 60px #0005; }
        .crop-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; font-size: 16px; }
        .crop-head button { border: 0; background: none; font-size: 24px; line-height: 1; cursor: pointer; color: #66748d; }
        .crop-stage { display: flex; justify-content: center; background: #f1f4f9; border: 1px dashed #cbd5e5; border-radius: 10px; padding: 12px; overflow: hidden; }
        #crop-canvas { max-width: 100%; cursor: grab; touch-action: none; }
        #crop-canvas:active { cursor: grabbing; }
        .crop-controls { display: flex; gap: 18px; align-items: center; margin-top: 14px; font-size: 13px; font-weight: 700; }
        .crop-controls label { display: flex; align-items: center; gap: 8px; margin: 0; }
        .crop-controls select { padding: 6px 8px; border: 1px solid #d6dde8; border-radius: 7px; font: inherit; }
        .crop-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 16px; }
        .confirm-modal { position: fixed; inset: 0; z-index: 110; display: grid; place-items: center; padding: 16px; background: #0b1b33a8; backdrop-filter: blur(3px); }
        .confirm-dialog { width: min(400px, 100%); padding: 26px; border-radius: 16px; background: #fff; box-shadow: 0 24px 70px #0006; text-align: center; }
        .confirm-icon { display: grid; place-items: center; width: 52px; height: 52px; margin: 0 auto 14px; border-radius: 50%; background: #fce9e9; color: #9c2f2f; font-size: 28px; font-weight: 800; }
        .confirm-dialog h2 { margin: 0 0 8px; font-size: 20px; }
        .confirm-dialog p { margin: 0; color: #66748d; font-size: 14px; }
        .confirm-actions { display: flex; justify-content: center; gap: 10px; margin-top: 22px; }
        .confirm-actions .btn { min-width: 110px; }
        [hidden] { display: none !important; }
    </style>
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('admin.dashboard') }}" aria-label="EDUCITY admin dashboard">
            @include('admin.logo', ['light' => true])
        </a>

        <div class="nav-title">Overview</div>
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>

        <div class="nav-title">Inbox</div>
        <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}">Bookings</a>
        <a class="nav-link {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}" href="{{ route('admin.enquiries.index') }}">Enquiries</a>
        <a class="nav-link {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}" href="{{ route('admin.documents.index') }}">Documents</a>
        <a class="nav-link {{ request()->routeIs('admin.applications.*') ? 'active' : '' }}" href="{{ route('admin.applications.index') }}">Applications</a>

        <div class="nav-title">Students</div>
        <a class="nav-link {{ request()->routeIs('admin.academic-profiles.*') ? 'active' : '' }}" href="{{ route('admin.academic-profiles.index') }}">Academic profiles</a>

        <div class="nav-title">Content</div>
        <a class="nav-link {{ request()->routeIs('admin.test-preparation.*') ? 'active' : '' }}" href="{{ route('admin.test-preparation.edit') }}">Test Preparation</a>
        @foreach (App\Http\Requests\AdminInputProcessor::resources() as $resource)
            @if ($resource !== 'users')
                @php($resourceTitle = App\Http\Requests\AdminInputProcessor::viewConfig($resource)['title'])
                <a class="nav-link {{ request()->routeIs('admin.content.*') && request()->route('resource') === $resource ? 'active' : '' }}" href="{{ route('admin.content.index', $resource) }}">{{ $resourceTitle }}</a>
            @endif
        @endforeach

        <div class="nav-title">Access</div>
        <a class="nav-link {{ request()->routeIs('admin.content.*') && request()->route('resource') === 'users' ? 'active' : '' }}" href="{{ route('admin.content.index', 'users') }}">Users</a>
        <div class="nav-title">Settings</div>
        <a class="nav-link {{ request()->routeIs('admin.site-settings.*') ? 'active' : '' }}" href="{{ route('admin.site-settings.edit') }}">Site Information</a>
    </aside>

    <div class="main">
        <header class="topbar">
            <h1>@yield('heading', 'Administration')</h1>
            <div class="topbar-user">
                <span>{{ Auth::user()->name }}</span>
                <form class="inline-form" method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn btn-sm" type="submit">Sign out</button>
                </form>
            </div>
        </header>

        <main class="content">
            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert">
                    <strong>Please check the highlighted fields.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<div id="confirm-modal" class="confirm-modal" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-message" hidden>
    <div class="confirm-dialog">
        <div class="confirm-icon" aria-hidden="true">!</div>
        <h2 id="confirm-title">Are you sure?</h2>
        <p id="confirm-message"></p>
        <div class="confirm-actions">
            <button class="btn" type="button" id="confirm-cancel">Cancel</button>
            <button class="btn btn-danger" type="button" id="confirm-accept">Delete</button>
        </div>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('confirm-modal');
    const message = document.getElementById('confirm-message');
    const cancel = document.getElementById('confirm-cancel');
    const accept = document.getElementById('confirm-accept');
    if (!modal) return;

    let pending = null;

    function close() {
        modal.hidden = true;
        pending = null;
    }

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.confirmed === 'yes') return;
            event.preventDefault();
            pending = form;
            message.textContent = form.dataset.confirm || 'Are you sure?';
            accept.textContent = form.dataset.confirmLabel || 'Delete';
            modal.hidden = false;
            cancel.focus();
        });
    });

    cancel.addEventListener('click', close);
    accept.addEventListener('click', function () {
        if (!pending) return;
        const form = pending;
        form.dataset.confirmed = 'yes';
        close();
        form.requestSubmit();
    });
    modal.addEventListener('click', function (event) {
        if (event.target === modal) close();
    });
    window.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !modal.hidden) close();
    });
})();
</script>
</body>
</html>
