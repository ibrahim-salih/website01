<!-- ////////////////////////////////////////////////////////////////////////////-->
<div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class=" nav-item"><a href="{{ route('user.welcome') }}"><i class="la la-home"></i><span class="menu-title" data-i18n="nav.dash.main">{{__('admin/main.dashboard')}}</span></a>
                <ul class="menu-content">
                    
                    <li @if(Session::get('page')=='dashboard' ) class="active" @endif><a class="menu-item" href="{{ route('user.welcome') }}" data-i18n="nav.dash.sales">{{__('admin/main.dashboard')}}</a>
                    </li>
                    <li @if(Session::get('page')=='compaigns' ) class="active" @endif><a class="menu-item" href="{{ route('user.campaigns') }}"
                            data-i18n="nav.dash.crypto">{{__('admin/clients.campaigns')}}</a>
                    </li>
                    
                    <li @if(Session::get('page')=='reports' ) class="active" @endif><a class="menu-item" href="{{ route('user.reports') }}"
                            data-i18n="nav.dash.sales">{{__('admin/clients.reports')}}</a>
                    </li>
                </ul>
            </li>
            
        </ul>
    </div>
</div>