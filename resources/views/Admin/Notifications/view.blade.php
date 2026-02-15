@extends('layouts.new_layout_admin')

@section('css')
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
@endsection

@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.Notifications')}} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">
            <nav class="page-nav">

{{--                <div class="btn-top mr-auto mb-2">--}}
{{--                    <a href="{{route('apps.add')}}" class="btn btn-primary">{{trans('panel.NewApps')}}</a>--}}

{{--                </div>--}}
            </nav>
            <div class="tab-content" id="nav-tabContent">

                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable" cellspacing="10">
                            <thead>
                            <tr>
                                <th scope="col">
                                    <div class="table-header">
                                        #
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.Details')}}
                                    </div>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            @php $i = 1; @endphp
                            @if(empty($data))
                                <tr class="text-center"><td colspan="6"> {{trans('panel.noDataToShow')}}</td></tr>
                            @else
                                @foreach($data as $notfiy)
                                        <tr>
                                            <td>{{ ($i++) }}</td>
                                            <td>
                                                @if(isset($notfiy->data['type']) and $notfiy->data['type'] == 1)
                                                    {!! $notfiy->data['title_ar'] !!}
                                                    {{ $notfiy->data['data']['created_at'] }}
                                                @elseif(isset($notfiy->data['type']) and $notfiy->data['type'] == 2)
                                                    {!! $notfiy->data['title_ar'] !!}
                                                    &nbsp;
                                                    {{ $notfiy->data['data']['created_at'] }}
                                                @else
                                                    {!! $notfiy->data['title_ar'] !!}
                                                    &nbsp;
                                                    {{ $notfiy->data['data']['created_at'] }}
                                                @endif
                                            </td>

                                        </tr>


                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection


@section('js')
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="application/javascript"></script>
    <script>
        $(document).ready( function () {
            $('.dataTable').DataTable({
                "language": {

                    "decimal":        "",
                    "emptyTable":     "{{trans('panel.noDataToShow')}}",
                    "info":           "{{trans('panel.show')}} _START_ {{trans('panel.to')}} _END_ {{trans('panel.from')}} _TOTAL_ {{trans('panel.element')}}",
                    "infoEmpty":      "{{trans('panel.show')}} 0 {{trans('panel.to')}} 0 {{trans('panel.from')}} 0 {{trans('panel.element')}}",
                    "infoFiltered":   "(filtered from _MAX_ total entries)",
                    "infoPostFix":    "",
                    "thousands":      ",",
                    "lengthMenu":     "{{trans('panel.show')}} _MENU_ {{trans('panel.fromTheElements')}}",
                    "loadingRecords": "Loading...",
                    "processing":     "Processing...",
                    "search":         "{{trans('panel.search')}}:",
                    "zeroRecords":    "{{trans('panel.noSimilarItems')}}",
                    "paginate": {
                        "first":      "{{trans('panel.first')}}",
                        "last":       "{{trans('panel.last')}}",
                        "next":       "{{trans('panel.next')}}",
                        "previous":   "{{trans('panel.previous')}}"
                    },
                    "aria": {
                        "sortAscending":  ": activate to sort column ascending",
                        "sortDescending": ": activate to sort column descending"
                    }

                }
            });
        });
    </script>

    <script>


    </script>
@endsection
