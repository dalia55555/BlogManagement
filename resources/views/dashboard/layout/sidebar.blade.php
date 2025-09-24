<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <ul class="nav navbar-nav flex-row" style="display: flex; justify-content: center;align-items: center;gap: 4px; margin-top: 20px">
        <li style="width: 85%">
            <div style="display: flex;justify-content: center; margin: 20px 0">
                <a href="{{ route('admin.home') }}">
                    <img src="{{ asset('images/logo.png') }}" style="height: auto;width: 80px" alt="logo" />
                    {{-- الرئيسيه --}}
                </a>
            </div>
        </li>
        <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse"><i
                    class="feather icon-x d-block d-xl-none font-medium-4 primary toggle-icon"></i><i
                    class="toggle-icon feather icon-disc font-medium-4 d-none d-xl-block collapse-toggle-icon primary"
                    data-ticon="icon-disc"></i>
            </a>
        </li>
    </ul>

    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class=" nav-item {{ request()->routeIs('admin.home') ? 'active' : '' }}">
                <a href="{{ route('admin.home') }}">
                    <img src="{{ asset('images/home.svg') }}" alt="Home" class="icon-default" />
                    <img src="{{ asset('images/home-white.svg') }}" alt="Home" class="icon-active" />
                    <span class="menu-title text-capitalize" data-i18n="Starter kit">{{ __('home') }}</span></a>

            </li>
            <li class="nav-item {{ request()->is('dashboard/admins*') ? 'active' : '' }}">
                <a href="{{ route('admin.admins.index') }}">
                    <img src="{{ asset('images/admin.svg') }}" alt="Admins" class="icon-default" />
                    <img src="{{ asset('images/admin-white.svg') }}" alt="Admins" class="icon-active" />
                    <span class="menu-title text-capitalize" data-i18n="Starter kit">{{ __('admins') }}</span>
                </a>
            </li>

        </li>
        <li class="nav-item {{ request()->is('dashboard/admins*') ? 'active' : '' }}">
            <a href="{{ route('admin.posts.index') }}">
                <img src="{{ asset('images/admin.svg') }}" alt="posts" class="icon-default" />
                <img src="{{ asset('images/admin-white.svg') }}" alt="Admins" class="icon-active" />
                <span class="menu-title text-capitalize" data-i18n="Starter kit">{{ __('posts') }}</span>
            </a>
        </li>


</li>


            <form method="POST" action="{{ route('admin.logout') }}" id="logout-form">
                @csrf
                @method('POST')
            </form>
        </ul>
    </div>
</div>

