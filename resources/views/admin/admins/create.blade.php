@extends('admin.layout.app')
@section('title')
{{__('admin/admins.admins')}}
@endsection

@section('content')
<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-12 mb-2">
                {{-- <h3 class="content-header-title">Advanced DataTable</h3>--}}
                <div class="row breadcrumbs-top">
                    <div class="breadcrumb-wrapper col-12">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item text-bold-600"><a href="{{ route('admin.welcome') }}">{{__('admin/main.dashboard')}}</a>
                            </li>
                            <li class="breadcrumb-item text-bold-600"><a href="{{ route('admins.index') }}">{{__('admin/sidebar.admins')}}</a>
                            </li>
                            <li class="breadcrumb-item text-bold-600"><a href="javascript:;">{{__('admin/admins.add-new-admin')}}</a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="content-header-right col-md-6 col-12">

            </div>
        </div>
        <div class="content-body">
            <!-- DOM - jQuery events table -->

            <section id="dom">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">{{__('admin/admins.add-new-admin')}}</h4>
                                <a class="heading-elements-toggle"><i
                                        class="la la-ellipsis-v font-medium-3"></i></a>
                                <div class="heading-elements">
                                    <ul class="list-inline mb-0">
                                        <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                        <li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
                                        <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                        <li><a data-action="close"><i class="ft-x"></i></a></li>
                                    </ul>
                                </div>
                                <br>

                            </div>
                            <form class="form-horizontal" action="{{ route('admins.store') }}" method="post" novalidate enctype="multipart/form-data">
                                @csrf
                                <div class="card-content">
                                    <div class="card-body">
                                        <div class="row match-height">

                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/services.image')}}<code>*</code></label>
                                                    <div class="input-group">
                                                        <div class="controls">
                                                            <input type="file" name="image"
                                                                id="image"
                                                                class="form-control">
                                                        </div>
                                                    </div>
                                                    @error("image")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-2 col-lg-2 col-md-12">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/partners.mobile')}}<code>*</code></label>
                                                <fieldset>
                                                    <div class="input-group">
                                                        <input type="text"
                                                            class="form-control"
                                                            name="mobile"
                                                            placeholder="{{__('admin/partners.mobile')}}"
                                                            aria-describedby="basic-addon1"
                                                            value="{{ old('mobile') }}">
                                                    </div>
                                                    @error("mobile")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/admins.name')}}<code>*</code></label>
                                                <fieldset>
                                                    <div class="input-group">
                                                        <input type="text"
                                                            class="form-control"
                                                            name="name"
                                                            placeholder="{{__('admin/admins.name')}}"
                                                            aria-describedby="basic-addon1"
                                                            value="{{ old('name') }}">
                                                    </div>
                                                    @error("name")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>

                                            <div class="col-xs-12 col-sm-12 col-xl-2 col-lg-2 col-md-12">
                                                <div class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/admins.permission')}}<code>*</code></label>
                                                    <!-- {!! Form::select('roles[]', $roles,[], array('class' => 'form-control','multiple')) !!} -->
                                                     <select name="roles" id="roles" class="select2 form-control border-success info">
                                                        <option value="">{{__('admin/admins.select')}}</option>
                                                         @foreach($roles as $role)
                                                        <option value="{{ $role }}" >{{ $role }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error("roles")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-xl-2 col-lg-2 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/sections.status')}}<code>*</code></label>
                                                    <select name="status" id="status"
                                                        class="select2 form-control border-success info">
                                                        <option value="">{{__('admin/sections.select-status')}}</option>
                                                        <option value="active" {{old('status')=='active' ? 'selected' : ''}}>{{__('admin/sections.active')}}</option>
                                                        <option value="inactive" {{old('status')=='inactive' ? 'selected' : ''}}>{{__('admin/sections.inactive')}}</option>
                                                    </select>
                                                    @error("status")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/admins.email')}}<code>*</code></label>
                                                <fieldset>
                                                    <div class="input-group">
                                                        <input type="text"
                                                            class="form-control"
                                                            name="email"
                                                            placeholder="{{__('admin/admins.email')}}"
                                                            aria-describedby="basic-addon1"
                                                            value="{{ old('email') }}">
                                                    </div>
                                                    @error("email")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/admins.password')}}<code>*</code></label>
                                                <fieldset>
                                                    <div class="input-group">
                                                        <input type="password"
                                                            class="form-control"
                                                            name="password"
                                                            placeholder="******"
                                                            aria-describedby="basic-addon1"
                                                            value="{{ old('password') }}">
                                                    </div>
                                                    @error("password")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/admins.cpassword')}}<code>*</code></label>
                                                <fieldset>
                                                    <div class="input-group">
                                                        <input type="password"
                                                            class="form-control"
                                                            name="password_confirmation"
                                                            placeholder="******"
                                                            aria-describedby="basic-addon1"
                                                            value="{{ old('password_confirmation') }}">
                                                    </div>
                                                    @error("password_confirmation")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="card-content">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <button type="submit"
                                                        class="btn btn-outline-success btn-min-width btn-block btn-glow mr-1 mb-1">
                                                        {{__('admin/btn.save')}}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="{{ url('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
<script>
    $('#lfm').filemanager('image');
</script>
@endsection