<!-- Navbar Right Menu -->
<div class="navbar-custom-menu">
    <ul class="nav navbar-nav">
        <!-- User Account Menu -->
        <li class="user-menu username">
            <div>
                <span class="hidden-xs">
                    @if(Auth::guard('student')->check())
                        {{Auth::guard('student')->user()->name}}
                    @elseif(Auth::guard('employee')->check())
                        {{Auth::guard('employee')->user()->name}}
                    @elseif(Auth::check())
                        {{Auth::user()->name}}
                    @else
                        Guest
                    @endif
                </span>
            </div>
        </li>
        <li class="user-menu sign-out">
            <div>
                <a href="{{ url('/action-logout') }}">Sign out</a>
            </div>
        </li>
    </ul>
</div>
<style>
    .user-menu {
        margin-top: 15px;
        margin-right: 10px;
    }
</style>