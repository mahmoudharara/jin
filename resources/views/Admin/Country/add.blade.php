@extends('layouts.new_layout_admin')

@section('css')
    <link rel="stylesheet" href="{{ asset('global/vendor/select2/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/dropify/dropify.css') }}">
@endsection



@section('content')

    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1> {{trans('panel.AddAcountry')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('country.insert')}}" method="POST" enctype="multipart/form-data">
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
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameAr">{{trans('panel.nameArabic')}}</label>
                                            <input type="text" class="form-control" id="nameAr" name="name_ar" value="{{ old('name_ar') }}" aria-describedby="nameHelp" placeholder="{{trans('panel.nameArabic')}}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameTr">{{trans('panel.nameTurkish')}}</label>
                                            <input type="text" class="form-control" id="nameTr" name="name_tr"  value="{{ old('name_tr') }}" aria-describedby="nameHelp" placeholder="{{trans('panel.nameTurkish')}}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="short_name"> {{trans('panel.CountryAbbreviation')}}</label>
                                            <input type="text" class="form-control" id="short_name" name="short_name"  value="{{old('short_name')}}" aria-describedby="nameHelp" placeholder="{{trans('panel.CountryAbbreviation')}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameAr">{{trans('panel.IntroductionToTheState')}}</label>
                                            <input type="text" class="form-control" id="nameAr" name="intro_state" value="{{ old('intro_state') }}" aria-describedby="nameHelp" placeholder="{{trans('panel.IntroductionToTheState')}}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameTr">{{trans('panel.TheBaseCurrency')}}</label>
                                            <input type="text" class="form-control" id="nameTr" name="p_currency"  value="{{ old('p_currency') }}" aria-describedby="nameHelp" placeholder="{{trans('panel.TheBaseCurrency')}}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameTr">{{trans('panel.SecondaryCurrency')}}</label>
                                            <input type="text" class="form-control" id="nameTr" name="s_currency"  value="{{ old('s_currency') }}" aria-describedby="nameHelp" placeholder="{{trans('panel.SecondaryCurrency')}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <label for="app_id">{{trans('panel.apps')}}</label>
                                        <div class="form-group">
                                            <select name="app_id" id="app_id" class="form-control">
                                               @foreach($apps as $apps)
                                                   <option value="{{ $apps->id }}">{{ $apps->name }}</option>
                                               @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label for="p_lang">{{trans('panel.p_language')}}</label>
                                        <div class="form-group">
                                            <select name="p_lang" id="p_lang" class="form-control">
                                                <option value="ar">{{trans('panel.ar')}}</option>
                                                <option value="tr">{{trans('panel.tr')}}</option>
                                                <option value="en">{{trans('panel.en')}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label for="s_lang">{{trans('panel.s_language')}}</label>
                                        <div class="form-group">
                                            <select name="s_lang" id="s_lang" class="form-control">
                                                <option value=" ">{{trans('panel.notFount')}}</option>
                                                <option value="ar">{{trans('panel.ar')}}</option>
                                                <option value="tr">{{trans('panel.tr')}}</option>
                                                <option value="en">{{trans('panel.en')}}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12">
                                        <p class="mb-2">{{trans('panel.Places')}}</p>
                                        <div class="form-group">

                                            @foreach($places as $row)
                                               <input
                                                        name="places[]"
                                                        type="checkbox"
                                                        value="{{ $row->id }}"> {{ $row->name_ar }}
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <h3>{{trans('panel.ClosingData')}}</h3>
                                <hr>
                                <div class="row">
                                    <div class="col">
                                        <div class="upload-image">
                                            <h4>{{trans('panel.uplodeImage')}}</h4>
                                            <div class="form-group">
                                                <input type="file" name="image" id="input-file-now" class="dropify" value=""
                                                       data-plugin="dropify" data-default-file=""/>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameAr">{{trans('panel.link')}}</label>
                                            <input type="url" class="form-control" id="nameAr" name="link" value="{{ old('link') }}" aria-describedby="nameHelp" placeholder="{{trans('panel.link')}}">
                                        </div>

                                    </div>
                                    <div class="col">
                                        <div class="activation">
                                            <h4 class="mb-4">{{trans('panel.active')}}</h4>
                                            <div class="form-group">
                                                <label class="switch toggle-switch">
                                                    <input @if(old('status') == 1) {{ "checked='checked'" }} @endif type="checkbox" name="status" >
                                                    <span class="slider round"></span>
                                                </label>
                                                <?php /* <input data-plugin="switchery" data-color="#00897b" name="active"
                                               checked
                                               value="1" data-switchery="true" type="checkbox"> */ ?>
                                            </div>
                                            {{--<button type="button" class="btn btn-toggle" data-toggle="button" aria-pressed="false" autocomplete="off">
                                                <div class="handle"></div>
                                            </button>--}}
                                        </div>
                                    </div>

                                </div>




                            </div>
                            <div class="col-md-4">

                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.publishing')}}</h4>
                                    <input type="submit" name="" class="btn btn-primary btn-block" value="{{trans('panel.send')}}"/>
                                    <a href="{{route('country.view')}}" class="btn btn-danger btn-block" >{{trans('panel.back')}}</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


@endsection

