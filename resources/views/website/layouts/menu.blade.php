<style>
    .sidebar02 {
        /* position: fixed; */
        /* top: 0;
        left: 0; */
        /* height: 100%; */
        /* width: 200px; */
        padding-top: 20px;
        background-color: #D9F45F;
        transition: width 0.5s;
    }

    .sidebar02 .nav-item {
        /* display: flex;*/
        align-items: center;
        gap: 20px;
        /* padding: 10px 20px; */
        color: #222222;
    }

    .sidebar02 .nav-item a{
        color: #222222;
    }

    .sidebar02 .description {
        font-size: 16px;
    }

    .sidebar02 .nav-item:hover {
        background-color: #d8a602;
    }

    .sidebar02 .sub-menu {
        background-color: #ffffff;
        /* padding-left: 3%; */
    }

    .sidebar02 .nav-item .active {
        background-color: #d8a602;
    }

    .main-content {
        /* height: 100%; */
        /* margin-left: 200px; */
        padding: 20px;
        background-color: #D9F45F;
    }
</style>
<ul class="nav flex-column nav-pills me-3 sidebar02 ">
    <li class="nav-item">
        <a class="nav-link @if(Session::get('page')=='dashboard') active @endif" aria-current="page" href="{{ route('user.welcome') }}"><i class="fas fa-store-slash"></i> {{__('admin/main.dashboard')}}</a>
    </li>
    <li class="nav-item">
        <a class="nav-link @if(Session::get('page')=='calenders' ) active @endif" href="{{ route('user.calenders') }}"><i class="fas fa-user-cog"></i> {{__('admin/clients.calenders')}}</a>
    </li>
    <li class="nav-item">
        <a class="nav-link @if(Session::get('page')=='compaigns' ) active @endif" href="{{ route('user.campaigns') }}"><i class="fas fa-user-cog"></i> {{__('admin/clients.campaigns')}}</a>
    </li>
    <li class="nav-item">
        <a class="nav-link  @if(Session::get('page')=='reports' ) active @endif" href="{{ route('user.reports') }}"><i class="fas fa-cogs"></i> {{__('admin/clients.reports')}} </a>
    </li>
    <li class="nav-item">
       <a class="nav-link @if(Session::get('page')=='userDetails' ) active @endif" href="{{ route('user.userDetails') }}"><i class="fas fa-wallet"></i> {{__('admin/header.profile user')}}</a>
    </li>
    <li class="nav-item">
        <a class="nav-link @if(Session::get('page')=='userPassword' ) active @endif" href="{{ route('user.userPassword') }}"><i class="fas fa-key"></i> {{__('admin/sidebar.update-password')}} </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('user.logout') }}"><i class="fas fa-power-off"></i> {{__('admin/header.logout')}} </a>
    </li>
</ul>