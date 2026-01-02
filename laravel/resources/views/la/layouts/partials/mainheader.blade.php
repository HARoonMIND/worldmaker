<!-- Main Header -->
<header class="main-header">

    @if(LAConfigs::getByKey('layout') != 'layout-top-nav')
        <!-- Logo -->
        <span class="toggle"><i class="fa fa-bars"></i></span>
        <a href="javascript:void(0)" class="logo">
            <span class="logo-lg"><b>{{ 'Worldmakers.in' }}</b></span>
        </a>
    @endif

    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top" role="navigation">
        @if(LAConfigs::getByKey('layout') == 'layout-top-nav')
            <div class="container">
                <div class="navbar-header">
                    <a href="{{ url(config('laraadmin.adminRoute')) }}"
                       class="navbar-brand"><b>{{ LAConfigs::getByKey('sitename_part1') }}</b>{{ LAConfigs::getByKey('sitename_part2') }}
                    </a>
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                            data-target="#navbar-collapse">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>
                @include('la.layouts.partials.top_nav_menu')
                @include('la.layouts.partials.notifs')
            </div><!-- /.container-fluid -->
        @else
            @include('la.layouts.partials.notifs')
        @endif

    </nav>
</header>
