<!doctype html>
@php($lang = app('translator')->getLocale())
<html lang="{{ $lang }}" dir="{{ $lang === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in | Cord Dashboard</title>
    <style>
        @font-face { font-family: Plex; font-weight: 400; src: url({{ asset('assets/frontend/fonts/cord/ibm-plex-sans-arabic-arabic-400.woff2') }}) format('woff2'); unicode-range: U+0600-06FF, U+FB50-FDFF, U+FE70-FEFF; }
        @font-face { font-family: Plex; font-weight: 700; src: url({{ asset('assets/frontend/fonts/cord/ibm-plex-sans-arabic-arabic-700.woff2') }}) format('woff2'); unicode-range: U+0600-06FF, U+FB50-FDFF, U+FE70-FEFF; }
        @font-face { font-family: Plex; font-weight: 400; src: url({{ asset('assets/frontend/fonts/cord/ibm-plex-sans-arabic-latin-400.woff2') }}) format('woff2'); unicode-range: U+0000-02FF, U+2000-22FF; }
        @font-face { font-family: Plex; font-weight: 700; src: url({{ asset('assets/frontend/fonts/cord/ibm-plex-sans-arabic-latin-700.woff2') }}) format('woff2'); unicode-range: U+0000-02FF, U+2000-22FF; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #031a2b; color: #10222f; font: 400 16px/1.7 Plex, system-ui, sans-serif; }
        form { width: 100%; max-width: 400px; background: #fff; border-radius: 16px; padding: 36px 32px; }
        h1 { margin: 0 0 4px; font-size: 26px; }
        .lead { margin: 0 0 24px; color: #5a6b77; }
        label { display: block; font-weight: 700; font-size: 14px; margin-bottom: 6px; }
        input:not([type=checkbox]) { width: 100%; height: 48px; padding: 0 14px; margin-bottom: 18px; border: 1px solid #c4ced5; border-radius: 10px; font: inherit; }
        input:focus-visible, button:focus-visible { outline: 3px solid #f0ae80; outline-offset: 1px; }
        .remember { display: flex; gap: 8px; align-items: center; font-weight: 400; margin-bottom: 20px; }
        button { width: 100%; height: 50px; border: 0; border-radius: 10px; background: #a94f1d; color: #fff; font: 700 16px Plex, system-ui, sans-serif; cursor: pointer; }
        button:hover { background: #8f4116; }
        .switch { margin: 18px 0 0; text-align: center; }
        .switch a { color: #a94f1d; }
        .error { background: #fdecea; color: #96211a; border-radius: 10px; padding: 10px 14px; margin: 0 0 18px; }
    </style>
</head>
<body>
    <form method="post" action="{{ route('admin.login') }}">
        @csrf
        <h1>Cord Dashboard</h1>
        <p class="lead">Sign in with your username or email.</p>
        @if($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif
        <label for="identifier">Username or email</label>
        <input id="identifier" name="identifier" value="{{ old('identifier') }}" autocomplete="username" dir="auto" required autofocus>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" dir="ltr" required>
        <label class="remember"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
        <button>Sign in</button>
        <p class="switch">@include('dashboard.layouts.particles.language')</p>
    </form>
</body>
</html>
