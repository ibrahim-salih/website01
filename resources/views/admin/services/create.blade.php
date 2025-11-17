@extends('admin.layout.app')
@section('title')
{{__('admin/services.services')}}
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
                            <li class="breadcrumb-item text-bold-600"><a href="{{ url('dashboard/services') }}">{{__('admin/services.services')}}</a>
                            </li>
                            <li class="breadcrumb-item text-bold-600"><a href="javascript:;">{{__('admin/services.add-services')}}</a>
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
                                <h4 class="card-title">{{__('admin/services.add-services')}}</h4>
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
                            <form class="form-horizontal" action="{{ route('services.store') }}" method="post" novalidate enctype="multipart/form-data">
                                @csrf
                                <div class="card-content">
                                    <div class="card-body">
                                        <div class="row match-height">

                                            
                                            <div class="col-xl-4 col-lg-4 col-md-12">
                                                <!-- <div class="input-group">
                                                    <span class="input-group-btn">
                                                        <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary" >
                                                            <i class="fa fa-picture-o">choose</i>
                                                        </a>
                                                        
                                                    </span>
                                                    <input id="thumbnail" class="form-control" type="text" name="image">
                                                    <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                                                </div> -->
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

                                            <div class="col-xl-4 col-lg-4 col-md-12">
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
                                                
                                            </div>


                                        </div>
                                    </div>
                                </div>
                                <div class="card-content">
                                    <div class="card-body">
                                        <ul class="nav nav-tabs nav-top-border no-hover-bg">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="base-tab11" data-toggle="tab"
                                                    aria-controls="tab11"
                                                    href="#tab11"
                                                    aria-expanded="true">{{__('admin/main.ar lang')}}</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="base-tab12" data-toggle="tab"
                                                    aria-controls="tab12" href="#tab12"
                                                    aria-expanded="false">{{__('admin/main.en lang')}}</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content px-1 pt-1">
                                            <div role="tabpanel" class="tab-pane active" id="tab11"
                                                aria-expanded="true"
                                                aria-labelledby="base-tab11">
                                                <p>{{__('admin/main.ar lang')}}</p>
                                                <div class="row">
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="form-group">
                                                            <label class="danger" for="inputDanger"> {{__('admin/services.service-name-ar')}} </label>
                                                            <fieldset>
                                                                <div class="input-group">

                                                                    <input type="text"
                                                                        class="form-control bg-danger"
                                                                        name="title_ar"
                                                                        placeholder="{{__('admin/services.service-name-ar')}}"
                                                                        aria-describedby="basic-addon1"
                                                                        value="{{ old('title_ar') }}">

                                                                </div>
                                                            </fieldset>
                                                            @error("title_ar")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="form-group">
                                                            <h5></h5>
                                                            <label class="blue" for="inputDanger"> {{__('admin/services.meta-d-ar')}} </label>
                                                            <fieldset>
                                                                <div class="input-group">
                                                                    <textarea name="meta_description_ar"
                                                                        class="form-control bg-blue black"
                                                                        id="tareaColor1" rows="3"
                                                                        placeholder="{{__('admin/services.meta-d-ar-p')}}"></textarea>
                                                                </div>
                                                            </fieldset>
                                                            @error("meta_description_ar")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="form-group">
                                                            <label class="blue" for="inputDanger"> {{__('admin/services.meta-k-ar')}} </label>
                                                            <fieldset>
                                                                <fieldset class="form-group position-relative">
                                                                    <textarea class="form-control bg-blue black" name="meta_keywords_ar" id="tareaColor1" rows="3" placeholder="{{__('admin/services.meta-k-ar-p')}}"></textarea>
                                                                </fieldset>
                                                            </fieldset>
                                                            @error("meta_keywords_ar")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12">
                                                        <div class="form-group">
                                                            <label class="" for="inputDanger"> {{__('admin/services.service-description-ar')}} </label>
                                                            <fieldset>
                                                                <textarea name="description_ar"
                                                                    id="description_ar"
                                                                    class="ckeditor" cols="10"
                                                                    rows="10">
                                                                {{ old('description_ar') }}
                                                                </textarea>
                                                            </fieldset>
                                                            @error("description_ar")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="tab12" aria-labelledby="base-tab12">
                                                <p>{{__('admin/main.en lang')}}</p>
                                                <div class="row">
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="form-group">
                                                            <label class="danger" for="inputDanger"> {{__('admin/services.service-name-en')}} </label>
                                                            <fieldset>
                                                                <div class="input-group">

                                                                    <input type="text"
                                                                        class="form-control bg-danger"
                                                                        name="title_en"
                                                                        placeholder="{{__('admin/services.service-name-en')}}"
                                                                        aria-describedby="basic-addon1"
                                                                        value="{{ old('title_en') }}">

                                                                </div>
                                                            </fieldset>
                                                            @error("title_en")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="form-group">
                                                            <label class="blue" for="inputDanger"> {{__('admin/services.meta-d-en')}} </label>
                                                            <fieldset>
                                                                <div class="input-group">
                                                                    <textarea name="meta_description_en"
                                                                        class="form-control bg-blue black"
                                                                        id="tareaColor1" rows="3" placeholder="{{__('admin/services.meta-d-en-p')}}"></textarea>
                                                                </div>
                                                            </fieldset>
                                                            @error("meta_description_en")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-12">
                                                        <div class="form-group">
                                                            <label class="blue" for="inputDanger"> {{__('admin/services.meta-k-en')}} </label>
                                                            <fieldset>

                                                                <textarea name="meta_keywords_en"
                                                                    class="form-control bg-blue black"
                                                                    id="tareaColor1" rows="3" placeholder="{{__('admin/services.meta-k-en-p')}}"></textarea>

                                                            </fieldset>
                                                            @error("meta_keywords_en")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12">
                                                        <div class="form-group">
                                                            <label class="" for="inputDanger">{{__('admin/services.service-description-en')}} </label>
                                                            <fieldset>
                                                                <textarea name="description_en"
                                                                    id="description_en"
                                                                    class="ckeditor" cols="10"
                                                                    rows="10">{{ old('description_en') }}</textarea>

                                                            </fieldset>

                                                            @error("description_en")
                                                            <p class="badge badge-default badge-danger block-tag">
                                                                <small class="block-area white">{{$message}}</small>
                                                            </p>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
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