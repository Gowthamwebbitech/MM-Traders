<div class="col-lg-2 col-md-12">
    <div class="profile_left web-view">
        <ul class="profile_list">
            <li>
                <a href="{{ route('user.dashboard') }}" class="profile_link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    My Profile
                </a>
            </li>
            <li>
                <a href="{{ route('user.order.history') }}" class="profile_link {{ request()->routeIs('user.order.history') ? 'active' : '' }}">
                    My Orders
                </a>
            </li>
            <li>
                <a href="{{ route('user.address') }}" class="profile_link {{ request()->routeIs('user.address') ? 'active' : '' }}">
                    My Address
                </a>
            </li>
            <li>
                <a href="{{ route('user.logout') }}" class="profile_link {{ request()->routeIs('user.logout') ? 'active' : '' }}">
                    Logout
                </a>
            </li>
        </ul>
    </div>
</div>
