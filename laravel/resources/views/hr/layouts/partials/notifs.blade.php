<!-- Navbar Right Menu -->
<div class="navbar-custom-menu">
    <ul class="nav navbar-nav">
        <!-- User Account Menu -->
        <li class="user-menu username">
            <div>
                <span class="hidden-xs">{{Auth::guard('student')->user()?->name ?? 'Guest'}}</span>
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