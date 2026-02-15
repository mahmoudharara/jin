@extends('layouts.new_layout_admin')

@section('content')

    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.linksOfSocialNetworkingPages')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{ route('app.update.social') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(count($errors) > 0 )
                            <div class='alert alert-danger'>
                                <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                                <ol>
                                    @foreach($errors->all() as $error)
                                        <li>{{$error}}</li>
                                    @endforeach
                                </ol>
                            </div>
                        @endif
                        @if(\Session::has('success'))
                            <div class='alert alert-success'>
                                <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                                {{ Session::get('success')}}
                            </div>
                        @endif
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="fb">{{trans('panel.facbook')}}</label>
                                            <input type="url" id="fb" name="fb" value="{{ $config->fb }}" title="" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="tw">{{trans('panel.twiter')}}</label>
                                            <input type="url" id="tw"  name="tw" value="{{ $config->tw }}" title="" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="yt">{{trans('panel.instagram')}}</label>
                                            <input type="url" id="yt"  name="yt" value="{{ $config->yt }}" title="" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="yt">واتس اب </label>
                                            <input type="text" id="wt"  name="wt" value="{{ $config->wt }}" title="" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="how_to">كيف يعمل التطبيق </label>
                                            <input type="text" id="how_to"  name="how_to" value="{{ $config->how_to }}" title="" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.publishing')}}</h4>
                                    <input type="submit" name="" class="btn btn-primary btn-block" value="{{trans('panel.send')}}"/>
                                    <a href="{{route('home')}}" class="btn btn-danger btn-block" >{{trans('panel.back')}}</a>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>

@endsection


@section('js')

@endsection

