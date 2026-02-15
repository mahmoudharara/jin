@extends('layouts.new_layout_admin')

@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>عرض رسائل الزبون {{ $customer->first_name.' '.$customer->last_name }} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>
        @foreach($data as $row)
        <div class="page-tabs mb-3">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">

                    <div class="edit-bar d-flex">
                        <p class="mt-2">{{trans('panel.messageTime')}}:
                            <b>{{ $row->created_at }}</b></p>
                        <p class="mt-2"> {{trans('panel.messageTitel')}}:
                            <b>{{ $row->title }}</b>
                        </p>
                        <p class="mt-2">{{trans('panel.smsText')}} :
                            <b>{{ $row->body }}</b>
                        </p>
                    </div>


                </div>

            </div>

        </div>
        @endforeach
    </section>
@endsection


