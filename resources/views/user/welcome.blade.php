<?php 
use App\Models\Campaign; 
use App\Models\Report; 
?>
@extends('user.layout.app')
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
        <div class="col-xl-6 col-lg-6 col-12">
          <div class="card pull-up">
            <div class="card-content">
              <div class="card-body">
                <div class="media d-flex">
                  <div class="media-body text-left">
                    <h3 class="info">{{\App\Models\Campaign::where('user_id', Auth::guard('web')->user()->id)->count()}}</h3>
                    <h6>{{__('admin/clients.campaigns')}}</h6>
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
        <div class="col-xl-6 col-lg-6 col-12">
          <div class="card pull-up">
            <div class="card-content">
              <div class="card-body">
                <div class="media d-flex">
                  <div class="media-body text-left">
                    <h3 class="warning">{{\App\Models\Report::where('user_id', Auth::guard('web')->user()->id)->count()}}</h3>
                    <h6>{{__('admin/clients.reports')}}</h6>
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
        
        
      </div>

     
     
    </div>
  </div>
</div>
@endsection