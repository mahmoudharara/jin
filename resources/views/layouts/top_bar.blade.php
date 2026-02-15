<div class="mr-auto user-list  ">
    @if(count($countries_data) > 1)
        <select name="countries_data" class="form-control">
            @foreach($countries_data as $country)
                <option {{ $country->id == auth()->user()->current_country ? 'selected' : '' }} value="{{ $country->id }}">{{ $country->name_ar }}</option>
            @endforeach
        </select>
        @endif


</div>




<div class=" user-list menuUser  row">


  @if(count(explode(',',auth()->user()->langs)) > 1)
  <div class="col-sm-6">
      <div class="dropdown">
          <button class="btn dropdown-toggle btn-lg text-blues" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fa fa-language"></i>
          </button>
          <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" id="notfiyHtml">
              @foreach (Config::get('languages') as $lang => $language)
                  @if(in_array($lang,explode(',',auth()->user()->langs)))
                  <a class="dropdown-item"   href="{{ route('lang.switch', $lang) }}">
                      <span class="flag-icon flag-icon-gb"></span>
                      {{$language}}
                  </a>
                  @endif
              @endforeach
          </div>
      </div>
  </div>
    @endif
  <div class="col-sm-6">
      <div class="dropdown">
          <button class="btn dropdown-toggle btn-lg text-blues" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              @if(count(auth()->user()->unreadNotifications) > 0)
                  <span id="countNotify">{{ count(auth()->user()->unreadNotifications) }}</span>
              @endif
              <i class="fa fa-bell fa-fw"></i>
          </button>
          <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" id="notfiyHtml">
              @if(count(auth()->user()->Notifications) == 0)
                  <p class="text-center">{{ trans('panel.NoNotify') }}</p>
              @else
                  @foreach(auth()->user()->Notifications()->take(5)->get() as $notfiy)
                      @if(isset($notfiy->data['type']) and $notfiy->data['type'] == 1 )
                          <a @if(is_null($notfiy->read_at)) style="background: #f8f9f9" @endif class="dropdown-item" href="{{ route('customer.edit',$notfiy->data['id'])}}">
                              {!! $notfiy->data['title_ar'] !!}
                              &nbsp;
                              {{ $notfiy->data['data']['created_at'] }}
                          </a>
                      @elseif(isset($notfiy->data['type']) and $notfiy->data['type'] == 2 )

                          <a @if(is_null($notfiy->read_at)) style="background: #f8f9f9" @endif class="dropdown-item" href="{{ route('contacts.view')}}">
                              {!! $notfiy->data['title_ar'] !!}
                              &nbsp;
                              {{ $notfiy->data['data']['created_at'] }}
                          </a>
                      @else

                          <a @if(is_null($notfiy->read_at)) style="background: #f8f9f9" @endif  class="dropdown-item" href="{{ route('orders.show.items',$notfiy->data['id'])}}">
                              {!! $notfiy->data['title_ar'] !!}
                              &nbsp;
                              {{ $notfiy->data['data']['created_at'] }}
                          </a>

                      @endif


                    @php $notfiy->markAsRead(); @endphp
                  @endforeach

                      <a class="dropdown-item" href="{{ route('notification.view') }}">
                          {{ trans('panel.showMore') }}
                      </a>
              @endif
          </div>
      </div>
  </div>


</div>

<div class="user-list menuUser">
    <div class="dropdown">
        <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <img src="{{env('USER_UPLOAD_URL').'/user.jpg'}}" alt="User Name" />
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">

{{--            <a class="dropdown-item" href="#">{{trans('panel.prfile')}}</a>--}}
            @if(auth()->id() == 1)
                <a class="dropdown-item" href="{{ route('apps.view') }}">{{trans('panel.Apps')}}</a>
                <a class="dropdown-item" href="{{ route('country.view') }}">{{trans('panel.Country')}}</a>
            @endif
            @if (Auth::user()->can('countries_admins'))
                <a class="dropdown-item" href="{{ route('userCountry.index') }}">{{trans('panel.CountryAdmin')}}</a>

            @endif

            @if (Auth::user()->can('district_management'))
                <a class="dropdown-item" href="{{ route('system.locations.view') }}">{{trans('panel.areas')}}</a>
            @endif

            @if (Auth::user()->can('slider_image_management'))
                <a class="dropdown-item" href="{{ route('sliders.view') }}">{{trans('panel.imageSlider')}}</a>

            @endif
            @if(Auth::user()->role_id == 4 || Auth::user()->role_id == 5)
                <a class="dropdown-item" href="{{ route('app.view.social') }}">{{trans('panel.linkApp')}}</a>
                <a class="dropdown-item" href="{{ route('agreement.edit') }}">{{trans('panel.usagePolicy')}}</a>
{{--
                <a class="dropdown-item" href="{{ route('timeWorkingDailyView') }}">{{trans('panel.deliveryTimes')}}</a>
--}}


            @endif


            <a class="dropdown-item" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                {{ trans('panel.Logout') }}
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>
</div>
