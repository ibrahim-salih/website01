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
                            <!-- <form class="form-horizontal" action="#" method="post" novalidate enctype="multipart/form-data">
                                @csrf -->
                                <div class="card-content">
                                    <div class="card-body">
                                        <input type="hidden" name="id" value="{{ $report->id }}">
                                        <div class="row match-height">
                                            <input type="hidden" name="user_id" value="{{ $report->client->id }}">
                                            <div class="col-xl-6 col-lg-6 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/clients.campaign-name')}}<code>*</code></label>
                                                    <input type="text" class="form-control border-success info" name="campaign"
                                                        id="campaign" value="{{ $report->campaign->title }}" >
                                                    @error("campaign")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>

                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/clients.themonth')}}<code>*</code></label>
                                                    <input type="text" class="form-control border-success info" name="themonth"
                                                        id="themonth" @if(empty($report->themonth)) value="{{ old('themonth') }}"
                                                                    @else
                                                                    value="{{ \Carbon\Carbon::parse($report->themonth)->format('F Y') }}"
                                                                    @endif>
                                                    @error("themonth")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-3 col-lg-3 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/clients.rich')}}<code>*</code></label>
                                                    <input type="text" class="form-control border-success info" name="rich"
                                                        id="rich"
                                                        placeholder="{{__('admin/clients.rich')}}" @if(empty($report->rich)) value="{{ old('rich') }}"
                                                                    @else
                                                                    value="{{ $report->rich }}"
                                                                    @endif>
                                                    @error("rich")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/clients.interaction')}}<code>*</code></label>
                                                    <input type="text" class="form-control border-success info" name="interaction"
                                                        id="interaction"
                                                        placeholder="{{__('admin/clients.interaction')}}" @if(empty($report->interaction)) value="{{ old('interaction') }}"
                                                                    @else
                                                                    value="{{ $report->interaction }}"
                                                                    @endif>
                                                    @error("interaction")
                                                    <p class="badge-default badge-danger block-tag text-center">
                                                        <small class="block-area white">{{$message}}</small>
                                                    </p>
                                                    @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/clients.followersBefore')}}<code>*</code></label>
                                                    <input type="text" class="form-control  border-success info" name="followersBefore"
                                                        id="followersBefore"
                                                        placeholder="{{__('admin/clients.followersBefore')}}" @if(empty($report->followersBefore)) value="0"
                                                                    @else
                                                                    value="{{ $report->followersBefore }}"
                                                                    @endif>
                                                        <fieldset>
                                                    <!-- <div class="input-group">
                                                        <input type="text" class="touchspin"  name="followersBefore" data-bts-min="1" data-bts-max="100000000"  @if(empty($report->followersBefore)) value="0"
                                                                    @else
                                                                    value="{{ $report->followersBefore }}"
                                                                    @endif>
                                                    </div> -->
                                                </fieldset>
                                                @error("followersBefore")
                                                <p class="badge-default badge-danger block-tag text-center">
                                                    <small class="block-area white">{{$message}}</small>
                                                </p>
                                                @enderror
                                                </fieldset>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12">
                                                <fieldset class="form-group">
                                                    <label class="card-title success" for="inputSuccess">{{__('admin/clients.followersAfter')}}<code>*</code></label>
                                                    <input type="text" class="form-control border-success info" name="followersAfter"
                                                        id="followersAfter"
                                                        placeholder="{{__('admin/clients.followersAfter')}}" @if(empty($report->followersAfter)) value="0"
                                                                    @else
                                                                    value="{{ $report->followersAfter }}"
                                                                    @endif>
                                                    <!-- <div class="input-group">
                                                        <input type="text" class="touchspin" name="followersAfter" data-bts-min="1" data-bts-max="100000000"  @if(empty($report->followersAfter)) value="0"
                                                                    @else
                                                                    value="{{ $report->followersAfter }}"
                                                                    @endif>
                                                    </div> -->
                                                    @error("followersAfter")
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
                                </div>
                            </form> -->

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