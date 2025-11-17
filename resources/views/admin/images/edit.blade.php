@extends('admin.layout.app')
@section('title')
{{__('admin/clients.posts')}}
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
                            <li class="breadcrumb-item text-bold-600"><a href="{{ url('dashboard/clients') }}">{{__('admin/calenders.posts')}}</a>
                            </li>
                            <li class="breadcrumb-item text-bold-600"><a href="javascript:;">{{__('admin/calenders.edit-post')}}</a>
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
                                <h4 class="card-title">{{__('admin/calenders.edit-post')}}</h4>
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
                            <form class="form-horizontal" action="{{ route('clients.post.update') }}" method="post" novalidate enctype="multipart/form-data">
                                @csrf
                                <div class="card-content">
                                    <div class="card-body">
                                        <input type="hidden" name="id" value="{{ $post->id }}">
                                        <input type="hidden" name="user_id" value="{{ $post->user_id }}">
                                        <input type="hidden" name="calender_id" value="{{ $post->calender_id }}">
                                        <div class="row match-height">

                                            <!-- <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/posts.post-name')}}<code>*</code></label>
                                                    <input type="text" disabled class="form-control border-success info" name="name"
                                                        id="name"
                                                        @if(empty($post->title)) value="{{ old('name') }}"
                                                    @else
                                                    value="{{ $post->title }}"
                                                    @endif>
                                                    @error("name")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div> -->
                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/calenders.calender-name')}}<code>*</code></label>
                                                    <input type="text" disabled class="form-control border-success info" name="name"
                                                        id="name"
                                                        value="{{ $calender->title }}">
                                                    @error("name")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>

                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/clients.client-name')}}<code>*</code></label>
                                                    <input type="text" disabled class="form-control border-success info" name="cname"
                                                        id="cname"
                                                        value="{{ $client->name }}">
                                                    @error("cname")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>

                                            <div class="col-xl-6 col-lg-6 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/calenders.post-name')}}<code>*</code></label>
                                                    <input type="text" class="form-control border-success info" name="title"
                                                        id="title"
                                                        @if(empty($post->title)) value="{{ old('title') }}"
                                                    @else
                                                    value="{{ $post->title }}"
                                                    @endif>
                                                    @error("title")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/home.youtubelink')}}<code>*</code></label>
                                                <fieldset>
                                                    <div class="input-group">
                                                        <input type="text"
                                                            class="form-control"
                                                            name="video"
                                                            aria-describedby="basic-addon1"
                                                            @if(empty($post->video)) value="{{ old('video') }}"
                                                    @else
                                                    value="{{ $post->video }}"
                                                    @endif>
                                                    </div>
                                                    @error("video")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/calenders.post-type')}}<code>*</code></label>
                                                    <select name="platform" id="platform"
                                                        class="select2 form-control bg-danger">
                                                        <option value="">{{__('admin/btn.select')}}</option>
                                                        <option value="facebook" @if($post->type=='facebook') selected @endif>facebook</option>
                                                        <option value="instgram" @if($post->type=='instgram') selected @endif>instagram</option>
                                                        <option value="tiktok" @if($post->type=='tiktok') selected @endif>tiktok</option>
                                                        <option value="snap" @if($post->type=='snap') selected @endif>snapchat</option>
                                                        <option value="linkdin" @if($post->type=='linkdin') selected @endif>linkdin</option>
                                                        <option value="x" @if($post->type=='x') selected @endif>x</option>
                                                    </select>
                                                    @error("platform")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/calenders.images')}}<code>*</code></label>
                                                    @foreach($post->images as $img)
                                                        <img style="width: 50px;height: 50px;"
                                                                 src="{{ asset($img->image) }}">
                                                        @endforeach
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-12 col-lg-12 col-md-12">
                                                <div class="form-group">
                                                    <label class="card-title success" for="inputDanger"> {{__('admin/calenders.description')}} </label>
                                                    <fieldset>
                                                        <textarea name="description"
                                                            id="description"
                                                            class="ckeditor" cols="10"
                                                            rows="10">
                                                        {{ old('description') }}
                                                        @if(empty($post->description)) {{ old('description') }}
                                                    @else
                                                    {{ $post->description }}
                                                    @endif
                                                        </textarea>
                                                    </fieldset>
                                                    @error("description")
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