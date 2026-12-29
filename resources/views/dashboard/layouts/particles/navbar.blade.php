<header class="adm-top">
    <button type="button" class="adm-burger" id="adm-burger" aria-controls="adm-side" aria-expanded="false">
        <i class="fa fa-bars" aria-hidden="true"></i><span class="sr-only">Menu</span>
    </button>
    <strong class="adm-title">@yield('title')</strong>
    <a class="adm-link" href="{{ url('/') }}" target="_blank" rel="noopener"><i class="fa fa-external-link" aria-hidden="true"></i> <span>View site</span></a>
    @include('dashboard.layouts.particles.language')
    <span class="adm-user"><bdi>{{ auth()->user()->name }}</bdi></span>
    <a class="adm-link" href="{{ route('admin.logout') }}"><i class="fa fa-sign-out" aria-hidden="true"></i> <span>Sign out</span></a>
</header>
