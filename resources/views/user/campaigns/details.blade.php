@extends('user.layout.app')
@section('title')
{{ __('dashboard.home')}}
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
                            <li class="breadcrumb-item text-bold-600"><a href="{{ route('user.welcome') }}">{{__('admin/main.dashboard')}}</a>
                            </li>
                            <li class="breadcrumb-item text-bold-600"><a href="{{ route('user.campaigns') }}">{{__('admin/clients.campaigns')}}</a>
                            </li>
                            <li class="breadcrumb-item text-bold-600"><a href="javascript:;">{{__('admin/table.show')}}</a>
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
                                <h4 class="card-title">{{__('admin/table.show')}}</h4>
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
                            <!-- <form class="form-horizontal" action="#" method="post" novalidate enctype="multipart/form-data"> -->
                            <!-- @csrf -->
                            <div class="card-content">
                                <div class="card-body">
                                    <!-- <input type="hidden" name="id" value="{{ $campaign->id }}"> -->
                                    <div class="row match-height">
                                        <!-- <input type="hidden" name="user_id" value="{{ $campaign->user_id }}"> -->
                                        <div class="col-xl-6 col-lg-6 col-md-12">
                                            <fieldset class="form-group">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/clients.campaign-name')}}<code>*</code></label>
                                                <input type="text" class="form-control border-success info" name="name"
                                                    id="name"
                                                    placeholder="{{__('admin/clients.campaign-name')}}" @if(empty($campaign->title)) value="{{ old('name') }}"
                                                @else
                                                value="{{ $campaign->title }}"
                                                @endif>
                                                @error("name")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </fieldset>
                                        </div>

                                        <div class="col-xl-6 col-lg-6 col-md-12">
                                            <fieldset class="form-group">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/clients.campaign-type')}}<code>*</code></label>
                                                <input type="text" class="form-control border-success info" name="type"
                                                    id="type"
                                                    placeholder="{{__('admin/clients.campaign-type')}}" @if(empty($campaign->type)) value="{{ old('type') }}"
                                                @else
                                                value="{{ $campaign->type }}"
                                                @endif>
                                                @error("type")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </fieldset>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-md-12">
                                            <fieldset class="form-group">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/clients.image')}}<code>*</code></label>
                                                <div class="input-group">
                                                    <div class="controls">
                                                        <input type="file" name="image"
                                                            id="image"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                                <br>
                                                @if($campaign->image!= null || $campaign->image!= '')
                                                @if(File::exists(public_path($campaign->image)))
                                                <!-- <img src="{{ url($campaign->image) }}" class="height-150"
                                                    alt="{{ $campaign->image }}" title="{{ $campaign->image }}"> -->

                                                <div class="row">
                                                    <figure class="col-md-3 col-sm-6 col-12" itemprop="associatedMedia" itemscope itemtype="http://schema.org/ImageObject">
                                                        <a target="_blank" href="{{ url($campaign->image) }}" itemprop="contentUrl" data-size="480x360">
                                                            <img class="img-thumbnail img-fluid" src="{{ url($campaign->image) }}"
                                                                itemprop="thumbnail" alt="Image description" />
                                                        </a>
                                                    </figure>
                                                </div>
                                                @else
                                                <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="height-150"
                                                    alt="{{ $campaign->image }}">
                                                @endif
                                                @else
                                                <img src="{{ url('dashboard/app-assets/images/portrait/medium/avatar-m-4.png') }}" class="height-150"
                                                    alt="{{ $campaign->image }}">
                                                @endif
                                                @error("image")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </fieldset>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-md-12">
                                            <fieldset class="form-group">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/clients.title-res')}}<code>*</code></label>
                                                <input type="text" class="form-control border-success info" name="titleres"
                                                    id="titleres"
                                                    placeholder="{{__('admin/clients.title-res')}}" @if(empty($campaign->titleofresult)) value="{{ old('title-res') }}"
                                                @else
                                                value="{{ $campaign->titleofresult }}"
                                                @endif>
                                                @error("titleres")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </fieldset>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-md-12">
                                            <fieldset class="form-group">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/clients.cost1res')}}<code>*</code></label>
                                                <input type="text" class="form-control border-success info" name="costres"
                                                    id="costres"
                                                    placeholder="{{__('admin/clients.cost1res')}}" @if(empty($campaign->costofresult)) value="{{ old('costres') }}"
                                                @else
                                                value="{{ $campaign->costofresult }}"
                                                @endif>
                                                <!-- <div class="input-group">
                                                        <input type="text" class="touchspin" data-bts-min="0" data-bts-max="100000000" name="costres" id="costres" @if(empty($campaign->costofresult)) value="{{ old('costres') }}"
                                                        @else
                                                        value="{{ $campaign->costofresult }}"
                                                        @endif>
                                                    </div> -->
                                                @error("costres")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </fieldset>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-md-12">
                                            <fieldset class="form-group">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/clients.totalcost')}}<code>*</code></label>
                                                <input type="text" class="form-control border-success info" name="totalcost"
                                                    id="totalcost"
                                                    placeholder="{{__('admin/clients.totalcost')}}" @if(empty($campaign->total)) value="{{ old('totalcost') }}"
                                                @else
                                                value="{{ $campaign->total }}"
                                                @endif>
                                                <!-- <div class="input-group">
                                                        <input type="text" class="touchspin" data-bts-min="0" data-bts-max="100000000" name="totalcost" id="totalcost" @if(empty($campaign->total)) value="{{ old('totalcost') }}"
                                                        @else
                                                        value="{{ $campaign->total }}"
                                                        @endif>
                                                    </div> -->
                                                @error("totalcost")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </fieldset>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-md-12">
                                            <fieldset class="form-group">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/clients.bank')}}<code>*</code></label>
                                                <input type="text" class="form-control border-success info" name="bank"
                                                    id="bank"
                                                    placeholder="{{__('admin/clients.bank')}}" @if(empty($campaign->bank)) value="{{ old('bank') }}"
                                                @else
                                                value="{{ $campaign->bank }}"
                                                @endif>
                                                <!-- <div class="input-group">
                                                        <input type="text" class="touchspin" data-bts-min="0" data-bts-max="100000000" name="bank" id="bank" @if(empty($campaign->bank)) value="{{ old('bank') }}"
                                                        @else
                                                        value="{{ $campaign->bank }}"
                                                        @endif>
                                                    </div> -->
                                                @error("bank")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </fieldset>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-md-12">
                                            <fieldset class="form-group">
                                                <label class="card-title success" for="inputSuccess">{{__('admin/clients.taxes')}}<code>*</code></label>
                                                <input type="text" class="form-control border-success info" name="taxes"
                                                    id="taxes"
                                                    placeholder="{{__('admin/clients.taxes')}}" @if(empty($campaign->tax)) value="{{ old('taxes') }}"
                                                @else
                                                value="{{ $campaign->tax }}"
                                                @endif>
                                                <!-- <div class="input-group">
                                                        <input type="text" class="touchspin" data-bts-min="0" data-bts-max="100000000" name="taxes" id="taxes" @if(empty($campaign->tax)) value="{{ old('taxes') }}"
                                                        @else
                                                        value="{{ $campaign->tax }}"
                                                        @endif>
                                                    </div> -->
                                                @error("taxes")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                            </fieldset>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- <div class="card-content">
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
                                </div> -->

                            <!-- </form> -->
                        </div>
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