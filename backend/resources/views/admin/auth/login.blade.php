<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Sign In | EDUCITY</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}" />
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #0b1b33; color: #17233c; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; }
        .login-card { width: min(420px, calc(100% - 32px)); padding: 34px; border-radius: 18px; background: #fff; box-shadow: 0 22px 60px #0006; }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 26px; }
        .brand-mark { display: block; flex: 0 0 40px; width: 40px; height: 40px; transition: transform .3s; }
        .brand-mark-img { display: block; width: auto; height: 44px; max-width: 190px; object-fit: contain; transition: transform .3s; }
        .brand:hover .brand-mark-img { transform: translateY(-1px); }
        .brand-copy { display: flex; flex-direction: column; line-height: 1; }
        .brand-name { color: #10243a; font-size: 19px; font-weight: 800; letter-spacing: .22em; }
        .brand-sub { margin-top: 6px; color: #687586; font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .26em; }
        h1 { margin: 0 0 6px; font-size: 25px; }
        p { margin: 0 0 24px; color: #66748d; }
        label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 700; }
        input[type="email"], input[type="password"] { width: 100%; padding: 11px 13px; border: 1px solid #d6dde8; border-radius: 9px; font: inherit; }
        .row { display: flex; align-items: center; gap: 8px; margin: 14px 0 20px; font-size: 14px; }
        button { width: 100%; padding: 12px; border: 0; border-radius: 9px; background: #0b1b33; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
        button:hover { background: #152e52; }
        .error { margin: 8px 0 0; color: #b43434; font-size: 13px; font-weight: 600; }
        .alert { margin-bottom: 16px; padding: 10px 12px; border-radius: 8px; background: #fff3f3; color: #9c2f2f; font-size: 14px; }
        .status { margin-bottom: 16px; padding: 10px 12px; border-radius: 8px; background: #edfaf1; color: #1b6b3d; font-size: 14px; }
        .hint { margin-top: 22px; padding-top: 16px; border-top: 1px solid #edf0f5; color: #78869d; font-size: 12px; }
        code { padding: 2px 5px; border-radius: 4px; background: #f1f3f7; font-size: 12px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand">
            @include('admin.logo')
        </div>

        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <h1>Sign in</h1>
        <p>Use an administrator account to manage EDUCITY.</p>

        <form method="POST" action="{{ route('site-management.login.store') }}">
            @csrf
            <div>
                <label for="email">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                @error('email')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div style="margin-top:16px">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
                @error('password')<p class="error">{{ $message }}</p>@enderror
            </div>
            <label class="row">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Remember me
            </label>
            <button type="submit">Sign in</button>
        </form>

        <div class="hint">
            No administrator yet? Create one with <code>php artisan app:create-admin-user</code>.
        </div>
    </div>
</body>
</html>
