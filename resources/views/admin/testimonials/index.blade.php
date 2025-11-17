@extends('admin.layout.app')
@section('title')
{{__('admin/testimonials.testimonials')}}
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
                            <li class="breadcrumb-item text-bold-600"><a href="javascript:;">{{__('admin/sidebar.testimonials')}}</a>
                            </li>
                            @can('testimonial-create')
                            <li class="breadcrumb-item text-bold-600"><a href="{{ route('testimonials.create') }}">{{__('admin/sidebar.add-new-testimonial')}}</a>
                            </li>
                            @endcan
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
                                <h4 class="card-title">{{__('admin/sidebar.testimonials')}}</h4>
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
                            <div class="card-content collapse show">
                                <div class="card-body card-dashboard">
                                    @if($testimonials->count())
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered zero-configuration">
                                            <thead class="bg-info">
                                                <tr class="white">
                                                    <th>#</th>
                                                    <th>{{__('admin/testmonials.name')}}</th>
                                                     <th>{{__('admin/posts.image')}}</th>
                                                    <th>{{__('admin/table.Status')}}</th>
                                                    <th>{{__('admin/table.Actions')}}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 0; ?>
                                                @foreach($testimonials as $testimonial)
                                                <tr class="border-bottom-teal border-bottom-darken-2 border-custom-color">
                                                    <?php $i++; ?>
                                                    <td class="text-bold-600">{{ $testimonials->firstItem()+$loop->index }}</td>
                                                    <td class="text-bold-600">{!! html_entity_decode ($testimonial->fullname) !!}</td>
                                                    <td>
                                                        @if(!empty($testimonial->image))
                                                            
                                                                 @if(File::exists(public_path($testimonial->image)))
                                                                 <img style="width: 50px;height: 50px;"
                                                                 src="{{ asset($testimonial->image) }}">
                                                                 @else
                                                                 <img style="width: 50px;height: 50px;"
                                                                 src="{{ asset('uploads/small/no-image.png') }}">
                                                                 @endif
                                                        @else
                                                            <img style="width: 50px;height: 50px;"
                                                                 src="{{ asset('uploads/small/no-image.png') }}">
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @can('testimonial-edit')
                                                        <fieldset>
                                                            <input type="checkbox" data-toggle="switchbutton" name="toogleTestimonial" value="{{ $testimonial->id }}" {{ $testimonial->status=='active' ? 'checked' : '' }} data-onlabel="{{__('admin/table.active')}}" data-offlabel="{{__('admin/table.disActive')}}" data-onstyle="outline-success" data-offstyle="outline-warning">
                                                        </fieldset>
                                                        @else
                                                        <fieldset>
                                                            <input type="checkbox" data-toggle="switchbutton" {{ $testimonial->status=='active' ? 'checked' : '' }} data-onlabel="{{__('admin/table.active')}}" data-offlabel="{{__('admin/table.disActive')}}" data-onstyle="outline-success" data-offstyle="outline-warning">
                                                        </fieldset>
                                                        @endcan
                                                    </td>
                                                    <td>
                                                        @can('testimonial-delete')
                                                        <a title="{{__('admin/table.delete')}} - {{ $testimonial->fullname }}" class="confirmDeleteTrashe " href="javascript:void(0)" sec="testimonials" module="softDelete" moduleid="{{ $testimonial->id }}"><i
                                                                class="ft-delete btn btn-sm btn-outline-danger"></i></a>
                                                                @endcan
                                                        @can('testimonial-edit')
                                                        <a title="{{__('admin/table.update')}} - {{ $testimonial->fullname }}" href="{{ route('testimonials.edit', $testimonial->id) }}" ><i
                                                                class="ft-edit btn btn-sm btn-outline-warning"></i></a>
                                                                @endcan
                                                        @endforeach
                                                    </td>
                                                </tr>

                                            </tbody>
                                            <tfoot class="bg-info">
                                                <tr class="white">
                                                    <th>#</th>
                                                    <th>{{__('admin/testmonials.name')}}</th>
                                                     <th>{{__('admin/posts.image')}}</th>
                                                    <th>{{__('admin/table.Status')}}</th>
                                                    <th>{{__('admin/table.Actions')}}</th>
                                                </tr>
                                            </tfoot>
                                        </table>

                                    </div>
                                    {{ $testimonials->links('pagination::simple-bootstrap-5') }}
                                    @else
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="text-center">{{__('admin/table.Sorry')}}</h4>
                                        </div>
                                        <div class="card-content">
                                            <div class="card-body text-center">
                                                <p>{{__('admin/table.nothing')}} <code>.{{__('admin/sidebar.testimonials')}}</code> {{__('admin/table.now')}}</p>
                                                @can('testimonial-create')
                                                <div class="badge badge-success"><a href="{{ route('testimonials.create') }}">{{__('admin/sidebar.add-new-testimonial')}}</a></div>
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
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