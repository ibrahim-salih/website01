<div class="sidebar02">
    <nav class="nav flex-column " role="tablist">
        <a href="#" class="nav-link @if(Session::get('page')=='dashboard' ) active @endif" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home"><i class="fa-regular fa-chart-line"></i><span class="description">{{__('admin/main.dashboard')}}</span></a>
        <a href="#" class="nav-link @if(Session::get('page')=='compaigns' ) active @endif" id="v-pills-campaigns-tab" data-bs-toggle="pill" data-bs-target="#v-pills-campaigns" type="button" role="tab" aria-controls="v-pills-campaigns"><i class="fa-regular fa-gear"></i><span class="description">{{__('admin/clients.campaigns')}}</span></a>
        <a href="#" class="nav-link @if(Session::get('page')=='reports' ) active @endif" id="v-pills-reports-tab" data-bs-toggle="pill" data-bs-target="#v-pills-reports" type="button" role="tab" aria-controls="v-pills-reports"><i class="fa-regular fa-eye"></i><span class="description">{{__('admin/clients.reports')}}</span></a>
        <a href="#" class="nav-link @if(Session::get('page')=='userDetails' ) active @endif" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile"><i class="fa-regular fa-user"></i><span class="description">{{__('admin/header.profile user')}}</span></a>
        <a href="#" class="nav-link @if(Session::get('page')=='userPassword' ) active @endif" id="v-pills-password-tab" data-bs-toggle="pill" data-bs-target="#v-pills-password" type="button" role="tab" aria-controls="v-password-profile"><i class="fa-light fa-check-square"></i><span class="description">{{__('admin/sidebar.update-password')}}</span></a>
        <!-- <a href="#" class="nav-link" data-bs-toggle="collapse" data-bs-target="#submenu" aria-expanded="false" aria-controls="submenu">
                                <span class="icon">
                                    <i class="bi bi-box-seam"></i>
                                </span>
                                <span class="description">Projects <i class="bi bi-caret-down-fill"></i></span>
                            </a>
                            <div class="sub-menu collapse" id="submenu">
                                <a href="#" class="nav-link"><span class="icon"><i class="bi bi-file-earmark-check"></i></span><span class="description">Pro 1</span></a>
                                <a href="#" class="nav-link"><span class="icon"><i class="bi bi-file-earmark-check"></i></span><span class="description">Pro 2</span></a>
                            </div> -->
        <a href="{{ route('user.logout') }}" class="nav-link"><i class="fa-light fa-right-from-bracket"></i></i><span class="description">{{__('admin/header.logout')}}</span></a>
    </nav>
</div>