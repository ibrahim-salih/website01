<!-- ////////////////////////////////////////////////////////////////////////////-->
<div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class=" nav-item"><a href="{{ url('admin/') }}"><i class="la la-home"></i><span class="menu-title" data-i18n="nav.dash.main">{{__('admin/main.dashboard')}}</span></a>
                <ul class="menu-content">
                    <li @if(Session::get('page')=='settings' ) class="active" @endif><a class="menu-item" href="{{ route('settings.index') }}" data-i18n="nav.dash.ecommerce">{{__('admin/main.setting web')}}</a>
                    </li>
                    <li @if(Session::get('page')=='dashboard' ) class="active" @endif><a class="menu-item" href="{{ route('admin.welcome') }}" data-i18n="nav.dash.sales">{{__('admin/main.dashboard')}}</a>
                    </li>
                    <li @if(Session::get('page')=='contacts' ) class="active" @endif><a class="menu-item" href="{{ route('contacts.index') }}" data-i18n="nav.dash.crypto">{{__('admin/main.contactus')}}</a>
                    </li>
                    <li @if(Session::get('page')=='abouts' ) class="active" @endif><a class="menu-item" href="{{ route('aboutus.index') }}" data-i18n="nav.dash.sales">{{__('admin/main.aboutUs')}}</a>
                    </li>
                </ul>
            </li>
            <li class=" nav-item"><a href="#"><i class="la la-arrows-h"></i><span class="menu-title" data-i18n="nav.horz_nav.main">{{__('admin/sidebar.services-manage')}}</span></a>
                <ul class="menu-content">
                    <li @if(Session::get('page')=='services' ) class="active" @endif><a class="menu-item" href="{{ route('services.index') }}" data-i18n="nav.horz_nav.horizontal_navigation_types.main">{{__('admin/sidebar.services')}}</a>
                    </li>
                    @can('service-forcedelete')
                    <li @if(Session::get('page')=='services-trashed' ) class="active" @endif><a class="menu-item" href="{{ route('services.trashed') }}"
                            data-i18n="nav.dash.sales">{{__('admin/sidebar.services-trashed')}}</a>
                    </li>
                    @endcan
                </ul>
            </li>
            <li class=" nav-item"><a href="#"><i class="la la-arrows-h"></i><span class="menu-title" data-i18n="nav.horz_nav.main">{{__('admin/sidebar.banners-manage')}}</span></a>
                <ul class="menu-content">
                    <li @if(Session::get('page')=='banners' ) class="active" @endif><a class="menu-item" href="{{ route('banners.index') }}" data-i18n="nav.horz_nav.horizontal_navigation_types.main">{{__('admin/sidebar.banners')}}</a>
                    </li>
                    @can('banner-forcedelete')
                    <li @if(Session::get('page')=='banners-trashed' ) class="active" @endif><a class="menu-item" href="{{ route('banners.trashed') }}"
                            data-i18n="nav.dash.sales">{{__('admin/sidebar.banners-trashed')}}</a>
                    </li>
                    @endcan
                </ul>
            </li>
            <li class=" nav-item"><a href="#"><i class="la la-arrows-h"></i><span class="menu-title" data-i18n="nav.horz_nav.main">{{__('admin/sidebar.partners-manage')}}</span></a>
                <ul class="menu-content">
                    <li @if(Session::get('page')=='partners' ) class="active" @endif><a class="menu-item" href="{{ route('partners.index') }}" data-i18n="nav.horz_nav.horizontal_navigation_types.main">{{__('admin/sidebar.partners')}}</a>
                    </li>
                    @can('partner-forcedelete')
                    <li @if(Session::get('page')=='partners-trashed' ) class="active" @endif><a class="menu-item" href="{{ route('partners.trashed') }}"
                            data-i18n="nav.dash.sales">{{__('admin/sidebar.partners-trashed')}}</a>
                    </li>
                    @endcan
                </ul>
            </li>
            <li class=" nav-item"><a href="#"><i class="la la-arrows-h"></i><span class="menu-title" data-i18n="nav.horz_nav.main">{{__('admin/sidebar.teams-manage')}}</span></a>
                <ul class="menu-content">
                    <li @if(Session::get('page')=='ourTeam' ) class="active" @endif><a class="menu-item" href="{{ route('teams.index') }}" data-i18n="nav.horz_nav.horizontal_navigation_types.main">{{__('admin/sidebar.teams')}}</a>
                    </li>
                    @can('team-forcedelete')
                    <li @if(Session::get('page')=='teams-trashed' ) class="active" @endif><a class="menu-item" href="{{ route('teams.trashed') }}"
                            data-i18n="nav.dash.sales">{{__('admin/sidebar.teams-trashed')}}</a>
                    </li>
                    @endcan
                </ul>
            </li>
            <li class=" nav-item"><a href="#"><i class="la la-arrows-h"></i><span class="menu-title" data-i18n="nav.horz_nav.main">{{__('admin/sidebar.testimonials-manage')}}</span></a>
                <ul class="menu-content">
                    <li @if(Session::get('page')=='testimonials' ) class="active" @endif><a class="menu-item" href="{{ route('testimonials.index') }}" data-i18n="nav.horz_nav.horizontal_navigation_types.main">{{__('admin/sidebar.testimonials')}}</a>
                    </li>
                    @can('testimonial-forcedelete')
                    <li @if(Session::get('page')=='testimonials-trashed' ) class="active" @endif><a class="menu-item" href="{{ route('testimonials.trashed') }}"
                            data-i18n="nav.dash.sales">{{__('admin/sidebar.testimonials-trashed')}}</a>
                    </li>
                    @endcan
                </ul>
            </li>
            <li class=" nav-item"><a href="#"><i class="la la-arrows-h"></i><span class="menu-title" data-i18n="nav.horz_nav.main">{{__('admin/sidebar.admin-manage')}}</span></a>
                <ul class="menu-content">
                    <li @if(Session::get('page')=='admins' ) class="active" @endif><a class="menu-item" href="{{ route('admins.index') }}" data-i18n="nav.horz_nav.horizontal_navigation_types.main">{{__('admin/sidebar.admins')}}</a></li>
                    
                </ul>
            </li>
        </ul>
    </div>
</div>