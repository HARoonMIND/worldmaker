<!-- Main Header -->
<header class="main-header">

    <!-- Logo -->
    <span class="toggle"><i class="fa fa-bars"></i></span>
    <a href="{{ url('/') }}" class="logo">
        <img src="{{ asset('images/logo.png') }}" alt="WorldMakers.in" class="logo-img" style="height: 40px;">
        <span class="logo-lg"><b>{{ 'WorldMaker.In' }}</b></span>
    </a>
    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top" role="navigation">
        @include('maker.layouts.partials.notifs')
    </nav>
</header>
