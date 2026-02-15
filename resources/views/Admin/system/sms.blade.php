@extends('layouts.new_layout_admin')

@section('content')

    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.sms')}} /{{trans('panel.sendSMS')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('system.sms.post.send')}}" method="POST" enctype="multipart/form-data">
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
                        @if(\Session::has('sms_error'))
                            <div class='alert alert-danger'>
                                <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                                <ol>
                                    <li>{{ \Session::get('sms_error') }}</li>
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
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col">
                                        <label for="sms_mobile">{{trans('panel.mobiles')}}</label>
                                        <input type="text"  id="sms_mobile" name="sms_mobile" value="{{ old('sms_mobile') }}" class="form-control">
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="sms_text">{{trans('panel.smsText')}}</label>
                                            <textarea dir="rtl" id="sms_text" name="sms_text"  class="form-control" rows="5">{{ old('sms_text') }}</textarea>
                                        </div>
                                        <div id="sms-counter">
                                            <span>{{trans('panel.language')}} : <span class="encoding"></span></span>
                                            &nbsp;
                                            <span>{{trans('panel.smsNumber')}} : <span class="messages"></span></span>
                                            &nbsp;
                                            <span>{{trans('panel.remainingCharacters')}} : <span class="remaining"></span></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-4 offset-4">
                                        <div class="activation mt-5">
                                            <input type="submit" name="" class="btn btn-primary btn-block" value="{{trans('panel.send2')}}"/>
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

@endsection


@section('js')
    <!-- CK Editor -->
    <script src="{{ asset('new_assets/js/messageCount.js') }}"></script>
    <script>
        $('#sms_text').countSms('#sms-counter');
    </script>
@endsection

