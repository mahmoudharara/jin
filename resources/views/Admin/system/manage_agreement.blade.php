@extends('layouts.new_layout_admin')

@section('content')

    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.usagePolicy')}} /{{trans('panel.updateUsagePolicy')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('agreement.update')}}" method="POST" enctype="multipart/form-data">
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
                                            <label for="deatialAr">{{trans('panel.usagePolicyInAr')}}</label>
                                            <textarea dir="rtl" id="deatialAr" name="details_ar"  class="cke form-control" rows="5">
                                                {!! ($data->details_ar)  !!}
                                            </textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="deatialTR">{{trans('panel.usagePolicyInTr')}}</label>
                                            <textarea dir="rtl" id="deatialTR" name="details_tr" class="cke form-control" rows="5">
                                                {!! ($data->details_tr)  !!}
                                            </textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="deatialEN">{{trans('panel.usagePolicyInEN')}}</label>
                                            <textarea dir="rtl" id="deatialEN" name="details_en" class="cke form-control" rows="5">
                                                {!! ($data->details_en)  !!}
                                            </textarea>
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
    <!-- CK Editor -->
    <script src="https://cdn.ckeditor.com/4.7.3/full/ckeditor.js"></script>
    <script>
        $('.cke').each( function () {
            CKEDITOR.replace( this.id,{
                contentsLangDirection : 'rtl',
                language: 'ar',
                contentsCss: "{{asset('assets/css/editor.css')}}')}}",
            });

        });
    </script>
@endsection

