<?php

use App\Models\Service; ?>
@extends('admin.layout.app')
@section('title')
{{ __('dashboard.home')}}
@endsection
@section('content')
<div class="app-content content">
  <div class="content-wrapper">
    <div class="content-header row">
    </div>
    <div class="content-body">
      <div class="row">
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
        <div class="col-xl-3 col-lg-6 col-12">
          <div class="card pull-up">
            <div class="card-content">
              <div class="card-body">
                <div class="media d-flex">
                  <div class="media-body text-left">
                    <h3 class="info">{{\App\Models\Service::where('status', 'active')->count()}}</h3>
                    <h6>{{__('admin/sidebar.sections')}}</h6>
                  </div>
                  <div>
                    <i class="icon-basket-loaded info font-large-2 float-right"></i>
                  </div>
                </div>
                <div class="progress progress-sm mt-1 mb-0 box-shadow-2">
                  <div class="progress-bar bg-gradient-x-info" role="progressbar" style="width: 80%"
                    aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-12">
          <div class="card pull-up">
            <div class="card-content">
              <div class="card-body">
                <div class="media d-flex">
                  <div class="media-body text-left">
                    <h3 class="warning">{{\App\Models\Service::where('status', 'active')->count()}}</h3>
                    <h6>{{__('admin/sidebar.services')}}</h6>
                  </div>
                  <div>
                    <i class="icon-pie-chart warning font-large-2 float-right"></i>
                  </div>
                </div>
                <div class="progress progress-sm mt-1 mb-0 box-shadow-2">
                  <div class="progress-bar bg-gradient-x-warning" role="progressbar" style="width: 65%"
                    aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-12">
          <div class="card pull-up">
            <div class="card-content">
              <div class="card-body">
                <div class="media d-flex">
                  <div class="media-body text-left">
                    <h3 class="success">{{\App\Models\Service::where('status', 'active')->count()}}</h3>
                    <h6>{{__('admin/sidebar.clients')}}</h6>
                  </div>
                  <div>
                    <i class="icon-user-follow success font-large-2 float-right"></i>
                  </div>
                </div>
                <div class="progress progress-sm mt-1 mb-0 box-shadow-2">
                  <div class="progress-bar bg-gradient-x-success" role="progressbar" style="width: 75%"
                    aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-12">
          <div class="card pull-up">
            <div class="card-content">
              <div class="card-body">
                <div class="media d-flex">
                  <div class="media-body text-left">
                    <h3 class="danger">{{\App\Models\Service::where('status', 'active')->count()}}</h3>
                    <h6>{{__('admin/sidebar.projects-manage')}}</h6>
                  </div>
                  <div>
                    <i class="icon-heart danger font-large-2 float-right"></i>
                  </div>
                </div>
                <div class="progress progress-sm mt-1 mb-0 box-shadow-2">
                  <div class="progress-bar bg-gradient-x-danger" role="progressbar" style="width: 85%"
                    aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-xl-12 col-lg-12 col-12">
          <div class="table-responsive">
            <table class="table table-striped table-bordered zero-configuration">
              <thead class="bg-info">
                <tr class="white">
                  <th>name</th>
                  <th>email</th>
                  <th>last seen</th>
                  <th>status</th>
                </tr>
              </thead>
              <tbody>
                @foreach($usersOnline as $online)
                <tr class="border-bottom-teal border-bottom-darken-2 border-custom-color">
                  <td>{{ $online->name }}</td>
                  <td>{{ $online->email }}</td>
                  <td>{{ Carbon\Carbon::parse($online->last_seen)->diffForHumans() }}</td>
                  <td>{{ $online->last_seen >= now()->subMinutes(2) ? 'online' : 'offline' }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>

      </div>

    </div>
  </div>
</div>
@endsection