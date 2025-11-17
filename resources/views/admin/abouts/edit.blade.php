@extends('admin.layout.app')
@section('title')
{{__('admin/abouts.abouts')}}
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
                            <li class="breadcrumb-item text-bold-600"><a href="{{ route('aboutus.index') }}">{{__('admin/sidebar.main about')}}</a>
                            </li>
                            <li class="breadcrumb-item text-bold-600"><a href="javascript:;">{{__('admin/btn.update')}}</a>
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
                                <h4 class="card-title">{{__('admin/sidebar.main about')}}</h4>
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
                                @if(Session::has('error_message'))
                                <div id="msg"
                                    class="row mr-2 ml-2 alert bg-danger alert-icon-left alert-arrow-left alert-dismissible mb-2"
                                    role="alert">
                                    <span class="alert-icon"><i class="la la-thumbs-o-down"></i></span>
                                    <button id="type-error" type="button" class="close" data-dismiss="alert"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <strong>{{Session::get('error_message')}}</strong>
                                </div>
                                @endif
                                @if(Session::has('success_message'))
                                <div id="msg"
                                    class="row mr-2 ml-2 alert bg-success alert-icon-left alert-arrow-left alert-dismissible mb-2"
                                    role="alert">
                                    <span class="alert-icon"><i class="la la-thumbs-o-up"></i></span>
                                    <button id="type-error" type="button" class="close" data-dismiss="alert"
                                        aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <strong>{{Session::get('success_message')}}</strong>
                                </div>
                                @endif
                            </div>
                            <form class="form-horizontal" action="{{ route('aboutus.update') }}" method="post" novalidate enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id" value="{{ $about->id }}" class="form-control">
                                <div class="card-content">
                                    <div class="card-body">
                                        <div class="row match-height">

                                            <!-- <div class="col-xl-4 col-lg-4 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/projects.image')}}<code>*</code></label>
                                                    <div class="controls">
                                                        <input type="file" name="image" id="image"
                                                            class="form-control border-success info">
                                                    </div>
                                                    @if($about->image!= null ||$about->image!= '')
                                                    @if(File::exists(public_path($about->image)))
                                                    <img src="{{ url($about->image) }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @else
                                                    <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @endif
                                                    @else
                                                    <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @endif
                                                    @error("logo")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror

                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/projects.image2')}}<code>*</code></label>
                                                    <div class="controls">
                                                        <input type="file" name="image2" id="image2"
                                                            class="form-control border-success info">
                                                    </div>
                                                    @if($about->image2!= null ||$about->image2!= '')
                                                    @if(File::exists(public_path($about->image2)))
                                                    <img src="{{ url($about->image2) }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @else
                                                    <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @endif
                                                    @else
                                                    <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @endif
                                                    @error("image2")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror

                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/projects.image3')}}<code>*</code></label>
                                                    <div class="controls">
                                                        <input type="file" name="image3" id="image3"
                                                            class="form-control border-success info">
                                                    </div>
                                                    @if($about->image3!= null ||$about->image3!= '')
                                                    @if(File::exists(public_path($about->image3)))
                                                    <img src="{{ url($about->image3) }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @else
                                                    <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @endif
                                                    @else
                                                    <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="rounded-circle  height-150"
                                                        alt="image">
                                                    @endif
                                                    @error("image3")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror

                                                </fieldset>
                                            </div> -->
                                            <div class="col-xl-12 col-lg-12 col-md-12">
                                                <fieldset class="form-group">
                                                <div class="form-group">
                                                    <label class="danger" for="inputDanger"> {{__('admin/home.youtubelink')}} </label>
                                                    <input type="text"
                                                        class="form-control"
                                                        name="vurl"
                                                        placeholder="{{__('admin/home.youtubelink')}}"
                                                        aria-describedby="basic-addon1"
                                                        @if(empty($about->vurl)) value="{{ old('vurl') }}"
                                                    @else
                                                    value="{{ $about->vurl }}"
                                                    @endif>

                                                </div>
                                                </fieldset>
                                                @error("vurl")
                                                <p class="badge badge-default badge-danger block-tag">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </div>

                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                <div class="form-group">
                                                    <label class="danger" for="inputDanger"> {{__('admin/home.workfrom')}} </label>
                                                    <input type="text"
                                                        class="form-control"
                                                        name="workfrom"
                                                        placeholder="{{__('admin/home.workfrom')}}"
                                                        aria-describedby="basic-addon1"
                                                        @if(empty($about->workfrom)) value="{{ old('workfrom') }}"
                                                    @else
                                                    value="{{ $about->workfrom }}"
                                                    @endif>

                                                </div>
                                                </fieldset>
                                                @error("workfrom")
                                                <p class="badge badge-default badge-danger block-tag">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                <div class="form-group">
                                                    <label class="danger" for="inputDanger"> {{__('admin/home.proends')}} </label>
                                                    <input type="text"
                                                        class="form-control"
                                                        name="endprojects"
                                                        placeholder="{{__('admin/home.proends')}}"
                                                        aria-describedby="basic-addon1"
                                                        @if(empty($about->endprojects)) value="{{ old('endprojects') }}"
                                                    @else
                                                    value="{{ $about->endprojects }}"
                                                    @endif>

                                                </div>
                                                </fieldset>
                                                @error("endprojects")
                                                <p class="badge badge-default badge-danger block-tag">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                <div class="form-group">
                                                    <label class="danger" for="inputDanger"> {{__('admin/home.pronew')}} </label>
                                                    <input type="text"
                                                        class="form-control"
                                                        name="newprojects"
                                                        placeholder="{{__('admin/home.pronew')}}"
                                                        aria-describedby="basic-addon1"
                                                        @if(empty($about->newprojects)) value="{{ old('newprojects') }}"
                                                    @else
                                                    value="{{ $about->newprojects }}"
                                                    @endif>

                                                </div>
                                                </fieldset>
                                                @error("newprojects")
                                                <p class="badge badge-default badge-danger block-tag">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                <div class="form-group">
                                                    <label class="danger" for="inputDanger"> {{__('admin/home.staf')}} </label>
                                                    <input type="text"
                                                        class="form-control"
                                                        name="staf"
                                                        placeholder="{{__('admin/home.staf')}}"
                                                        aria-describedby="basic-addon1"
                                                        @if(empty($about->staf)) value="{{ old('staf') }}"
                                                    @else
                                                    value="{{ $about->staf }}"
                                                    @endif>

                                                </div>
                                                </fieldset>
                                                @error("staf")
                                                <p class="badge badge-default badge-danger block-tag">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </div>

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
                                            <div class="col-lg-6 col-md-12">
                                                <div class="form-group">
                                                    <label class="danger" for="inputDanger"> {{__('admin/home.aboutNameAr')}} </label>
                                                    <fieldset>
                                                        <div class="input-group">

                                                            <input type="text"
                                                                class="form-control bg-danger"
                                                                name="about_title_ar"
                                                                placeholder="{{__('admin/home.aboutNameAr')}}"
                                                                aria-describedby="basic-addon1"
                                                                @if(empty($about->getTranslation('about_title', 'ar'))) value="{{ old('about_title_ar') }}"
                                                            @else
                                                            value="{{ $about->getTranslation('about_title', 'ar') }}"
                                                            @endif>

                                                        </div>
                                                    </fieldset>
                                                    @error("about_title_ar")
                                                    <p class="badge badge-default badge-danger block-tag">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12">
                                                <!-- <div class="form-group">
                                                    <label class="danger" for="inputDanger"> {{__('admin/home.aboutNameAr')}} </label>
                                                    <fieldset>
                                                        <div class="input-group">

                                                            <input type="text"
                                                                class="form-control bg-danger"
                                                                name="about_title2_ar"
                                                                placeholder="{{__('admin/home.aboutNameAr')}}"
                                                                aria-describedby="basic-addon1"
                                                                @if(empty($about->getTranslation('about_title2', 'ar'))) value="{{ old('about_title2_ar') }}"
                                                            @else
                                                            value="{{ $about->getTranslation('about_title2', 'ar') }}"
                                                            @endif>

                                                        </div>
                                                    </fieldset>
                                                    @error("about_title2_ar")
                                                    <p class="badge badge-default badge-danger block-tag">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </div> -->
                                            </div>

                                            <div class="col-lg-6 col-md-12">
                                                <div class="form-group">
                                                    <h5></h5>
                                                    <label class="blue" for="inputDanger"> {{__('admin/products.meta-d-ar')}} </label>
                                                    <fieldset>
                                                        <div class="input-group">
                                                            <textarea name="meta_description_ar"
                                                                class="form-control bg-blue black"
                                                                id="tareaColor1" rows="3"
                                                                placeholder="{{__('admin/products.meta-d-ar-p')}}">
                                                                        @if(empty($about->getTranslation('meta_description', 'ar'))) {{ old('meta_description_ar') }}
                                                                    @else
                                                                    {{ $about->getTranslation('meta_description', 'ar') }}
                                                                    @endif
                                                                    </textarea>
                                                        </div>
                                                    </fieldset>
                                                    @error("meta_description_ar")
                                                    <p class="badge badge-default badge-danger block-tag">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12">
                                                <div class="form-group">
                                                    <label class="blue" for="inputDanger"> {{__('admin/products.meta-k-ar')}} </label>
                                                    <fieldset>
                                                        <fieldset class="form-group position-relative">
                                                            <textarea class="form-control bg-blue black" name="meta_keywords_ar" id="tareaColor1" rows="3" placeholder="{{__('admin/products.meta-k-ar-p')}}">
                                                                    @if(empty($about->getTranslation('meta_keywords', 'ar'))) {{ old('meta_keywords_ar') }}
                                                                    @else
                                                                    {{ $about->getTranslation('meta_keywords', 'ar') }}
                                                                    @endif
                                                                    </textarea>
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
                                                    <label class="" for="inputDanger"> {{__('admin/home.aboutDescriptionAr')}} </label>
                                                    <fieldset>
                                                        <textarea name="description_ar"
                                                            id="description_ar"
                                                            class="ckeditor" cols="10"
                                                            rows="10">
                                                                    @if(empty($about->getTranslation('about_description', 'ar'))) {{ old('description_ar') }}
                                                                    @else
                                                                    {{ $about->getTranslation('about_description', 'ar') }}
                                                                    @endif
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
                                            <div class="col-lg-6 col-md-12">
                                                <div class="form-group">
                                                    <label class="danger" for="inputDanger"> {{__('admin/home.aboutNameEn')}} </label>
                                                    <fieldset>
                                                        <div class="input-group">

                                                            <input type="text"
                                                                class="form-control bg-danger"
                                                                name="about_title_en"
                                                                placeholder="{{__('admin/home.aboutNameEn')}}"
                                                                aria-describedby="basic-addon1"
                                                                @if(empty($about->getTranslation('about_title', 'en'))) value="{{ old('about_title_en') }}"
                                                            @else
                                                            value="{{ $about->getTranslation('about_title', 'en') }}"
                                                            @endif>

                                                        </div>
                                                    </fieldset>
                                                    @error("about_title_en")
                                                    <p class="badge badge-default badge-danger block-tag">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12">
                                                <!-- <div class="form-group">
                                                    <label class="danger" for="inputDanger"> {{__('admin/home.aboutNameEn')}} </label>
                                                    <fieldset>
                                                        <div class="input-group">

                                                            <input type="text"
                                                                class="form-control bg-danger"
                                                                name="about_title2_en"
                                                                placeholder="{{__('admin/home.aboutNameEn')}}"
                                                                aria-describedby="basic-addon1"
                                                                @if(empty($about->getTranslation('about_title2', 'en'))) value="{{ old('about_title2_en') }}"
                                                            @else
                                                            value="{{ $about->getTranslation('about_title2', 'en') }}"
                                                            @endif>

                                                        </div>
                                                    </fieldset>
                                                    @error("about_title2_en")
                                                    <p class="badge badge-default badge-danger block-tag">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </div> -->
                                            </div>

                                            <div class="col-lg-6 col-md-12">
                                                <div class="form-group">
                                                    <label class="blue" for="inputDanger"> {{__('admin/products.meta-d-en')}} </label>
                                                    <fieldset>
                                                        <div class="input-group">
                                                            <textarea name="meta_description_en"
                                                                class="form-control bg-blue black"
                                                                id="tareaColor1" rows="3" placeholder="{{__('admin/products.meta-d-en-p')}}"> @if(empty($about->getTranslation('meta_description', 'en'))) {{ old('meta_description_en') }}
                                                                    @else
                                                                    {{ $about->getTranslation('meta_description', 'en') }}
                                                                    @endif</textarea>
                                                        </div>
                                                    </fieldset>
                                                    @error("meta_description_en")
                                                    <p class="badge badge-default badge-danger block-tag">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12">
                                                <div class="form-group">
                                                    <label class="blue" for="inputDanger"> {{__('admin/products.meta-k-en')}} </label>
                                                    <fieldset>

                                                        <textarea name="meta_keywords_en"
                                                            class="form-control bg-blue black"
                                                            id="tareaColor1" rows="3" placeholder="{{__('admin/products.meta-k-en-p')}}">
                                                                    @if(empty($about->getTranslation('meta_keywords', 'en'))) {{ old('meta_keywords_en') }}
                                                                    @else
                                                                    {{ $about->getTranslation('meta_keywords', 'en') }}
                                                                    @endif</textarea>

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
                                                    <label class="" for="inputDanger"> {{__('admin/home.aboutDescriptionEn')}} </label>
                                                    <fieldset>
                                                        <textarea name="description_en"
                                                            id="description_en"
                                                            class="ckeditor" cols="10"
                                                            rows="10">@if(empty($about->getTranslation('about_description', 'en'))) {{ old('description_en') }}
                                                                    @else
                                                                    {{ $about->getTranslation('about_description', 'en') }}
                                                                    @endif</textarea>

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
            </section>
        </div>
    </div>
</div>
<script>
    setTimeout(() => {
        const box = document.getElementById('msg');
        // 👇️ removes element from DOM
        box.style.display = 'none';
        // box.fadeOut('slow');
        // 👇️ hides element (still takes up space on page)
        // box.style.visibility = 'hidden';
    }, 3000); // 👈️ time in milliseconds
</script>
@endsection