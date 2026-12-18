<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'SalonFlow' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" aria-label="Primary navigation">
        <a href="{{ route('dashboard') }}" class="brand"><span class="brand-mark" aria-hidden="true">SF</span><span>SalonFlow<small>Salon management</small></span></a>
        <div class="salon-switcher" aria-label="Current salon">Mason Studio<small>Downtown, NY <span aria-hidden="true">&#8964;</span></small></div>
        <nav><div class="nav-label">Workspace</div><div class="nav"><a class="active" href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">&#9638;</span>Overview</a><a href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">&#9711;</span>Appointments</a><a href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">&#10022;</span>Services</a><a href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">&#9813;</span>Team</a><a href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">&#9827;</span>Clients</a></div></nav>
        <nav><div class="nav-label">Management</div><div class="nav"><a href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">&#8599;</span>Reports</a><a href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">&#9881;</span>Settings</a><a href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true">?</span>Help center</a></div></nav>
        <div class="sidebar-footer">v1.0.0 <span aria-label="Workspace security status">&#9673; Your workspace is secure</span></div>
    </aside>
    <div class="content">
        <header class="topbar"><div class="crumbs" aria-label="Breadcrumb"><span>Workspace</span><span aria-hidden="true">/</span><strong>Overview</strong></div><div class="top-actions"><div class="search" role="search"><span aria-hidden="true">&#8981;</span>&nbsp; Search anything</div><button class="icon-button" type="button" aria-label="Notifications">&#9673;</button><button class="icon-button" type="button" aria-label="Help">&#63;</button><span class="avatar" aria-label="Olivia Bennett">OB</span></div></header>
        @if(session('success'))<div class="page"><div class="flash" role="status">{{ session('success') }}</div></div>@endif
        @yield('content')
    </div>
</div>
</body>
</html>
