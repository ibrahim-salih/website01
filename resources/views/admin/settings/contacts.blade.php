@extends('admin.layout.app')
@section('title')
{{__('admin/settings.settings')}}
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
                            <li class="breadcrumb-item"><a href="{{ route('admin.welcome') }}">{{__('admin/main.dashboard')}}</a>
                            </li>
                            <li class="breadcrumb-item"><a href="javascript:;">{{__('admin/sidebar.messages')}} </a>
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
                                <h4 class="card-title">{{__('admin/sidebar.messages')}} </h4>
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
                                    @if($userContacts->count())
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered dom-jQuery-events dataex-res-configuration">
                                            <thead class="bg-success white">
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{__('admin/teams.name')}}</th>
                                                    <th>{{__('site/home.email')}}</th>
                                                    <th>{{__('site/home.y-sub')}}</th>
                                                    <th>{{__('site/home.y-msg')}}</th>
                                                    <th>{{__('admin/table.Actions')}}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 0; ?>
                                                @foreach($userContacts as $msg)
                                                <tr class="border-bottom-teal border-bottom-darken-2 border-custom-color">
                                                    <?php $i++; ?>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{!! Str::limit(preg_replace('%<p(.*?)>|</p>%s','',$msg->name), 30, $end=' ...') !!}</td>
                                                    <td>
                                                        <div class="badge badge-secondary">{!! html_entity_decode ($msg->email) !!}</div>
                                                    </td>
                                                    <td>
                                                        <div class="badge badge-success">{!! html_entity_decode ($msg->subject) !!}</div>
                                                    </td>
                                                    <td>{!! html_entity_decode ($msg->message) !!}</td>

                                                    <td>
                                                        <a title="{{__('admin/table.delete')}} - {{ $msg->name }}" class="confirmDelete btn btn-sm btn-outline-warning" href="javascript:void(0)" sec="settings" module="delete-contacts" moduleid="{{ $msg->id }}"><i
                                                                class="la la-bitbucket-square"></i></a>

                                                        @endforeach
                                            </tbody>
                                            <tfoot class="bg-success white">
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{__('admin/teams.name')}}</th>
                                                    <th>{{__('site/home.email')}}</th>
                                                    <th>{{__('site/home.y-sub')}}</th>
                                                    <th>{{__('site/home.y-msg')}}</th>
                                                    <th>{{__('admin/table.Actions')}}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    {{ $userContacts->links('pagination::simple-bootstrap-5') }}
                                    @else
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="text-center">{{__('admin/table.Sorry')}}</h4>
                                        </div>
                                        <div class="card-content">
                                            <div class="card-body text-center">
                                                <p>{{__('admin/table.nothing')}} <code>.{{__('admin/sidebar.messages')}}</code> {{__('admin/table.now')}}</p>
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