<ul class="kt-menu__nav ">
    {{--    <li class="kt-menu__item  kt-menu__item--open kt-menu__item--here kt-menu__item--submenu kt-menu__item--rel kt-menu__item--open kt-menu__item--here"--}}
    {{--        data-ktmenu-submenu-toggle="click" aria-haspopup="true"><a href="javascript:;"--}}
    {{--                                                                   class="kt-menu__link "><span--}}
    {{--                class="kt-menu__link-text">@lang('panel.main') </span> </a>--}}
    {{--    --}}
    {{--    </li>--}}
    <li class="kt-menu__item  kt-menu__item--submenu kt-menu__item--rel {{@$is_active == 'ActiveItem' ? 'kt-menu__item--open kt-menu__item--here': ''}}"
        data-ktmenu-submenu-toggle="click"
        aria-haspopup="true"><a href="{{route('panel.items.all.index')}}" class="kt-menu__link "><span
                    class="kt-menu__link-text">@lang('panel.itemManagement')</span> </a>

    <li class="kt-menu__item  kt-menu__item--submenu kt-menu__item--rel {{@$is_active == 'category' ? 'kt-menu__item--open kt-menu__item--here': ''}}"
        data-ktmenu-submenu-toggle="click"
        aria-haspopup="true"><a href="{{route('panel.category.all.index')}}" class="kt-menu__link "><span
                    class="kt-menu__link-text">@lang('panel.categoryManagement')</span> </a>

    </li>
    <li class="kt-menu__item  kt-menu__item--submenu kt-menu__item--rel {{@$is_active == 'orders' ? 'kt-menu__item--open kt-menu__item--here': ''}}"
        data-ktmenu-submenu-toggle="click"
        aria-haspopup="true"><a href="{{route('panel.orders.all.index')}}" class="kt-menu__link "><span
                    class="kt-menu__link-text">@lang('panel.OrderDailyManagement')</span> </a>

    </li>
    <li class="kt-menu__item  kt-menu__item--submenu kt-menu__item--rel" data-ktmenu-submenu-toggle="click"
        aria-haspopup="true"><a href="#" class="kt-menu__link "><span
                    class="kt-menu__link-text">@lang('panel.orderAndDistribution')</span> </a>

    </li>
    <li class="kt-menu__item  kt-menu__item--submenu kt-menu__item--rel {{@$is_active == 'customer' ? 'kt-menu__item--open kt-menu__item--here': ''}}"
        data-ktmenu-submenu-toggle="click"
        aria-haspopup="true"><a href="{{route('panel.custmoer.all.index')}}" class="kt-menu__link "><span
                    class="kt-menu__link-text">@lang('panel.customerManagement')</span> </a>

    </li>

    <li class="kt-menu__item  kt-menu__item--submenu kt-menu__item--rel{{@$is_active == 'Stors' ? 'kt-menu__item--open kt-menu__item--here': ''}}"
        data-ktmenu-submenu-toggle="click"
        aria-haspopup="true"><a href="{{route('panel.stors.all.index')}}" class="kt-menu__link "><span
                    class="kt-menu__link-text">@lang('panel.StoreManagement')</span> </a>

    </li>
    <li class="kt-menu__item  kt-menu__item--submenu kt-menu__item--rel {{@$is_active == 'DeliveryTeam' ? 'kt-menu__item--open kt-menu__item--here': ''}}"
        data-ktmenu-submenu-toggle="click"
        aria-haspopup="true"><a href="{{route('panel.delivery.all.index')}}" class="kt-menu__link "><span
                    class="kt-menu__link-text">@lang('panel.DeliveryManagement')</span> </a>

    </li>
    <li class="kt-menu__item  kt-menu__item--submenu kt-menu__item--rel {{@$is_active == 'Role' ? 'kt-menu__item--open kt-menu__item--here': ''}}"
        data-ktmenu-submenu-toggle="click"
        aria-haspopup="true"><a href="{{route('panel.roles.all.index')}}" class="kt-menu__link "><span
                    class="kt-menu__link-text">@lang('panel.AuthorityManagement')</span> </a>

    </li>
    <li class="kt-menu__item  kt-menu__item--submenu kt-menu__item--rel {{@$is_active == 'group' ? 'kt-menu__item--open kt-menu__item--here': ''}}"
        data-ktmenu-submenu-toggle="click"
        aria-haspopup="true"><a href="{{route('panel.group.index')}}" class="kt-menu__link "><span
                    class="kt-menu__link-text">@lang('panel.GroupManagement')</span> </a>

    </li>

    <li class="kt-menu__item  kt-menu__item--submenu kt-menu__item--rel {{@$is_active == 'piece' ? 'kt-menu__item--open kt-menu__item--here': ''}}"
        data-ktmenu-submenu-toggle="click"
        aria-haspopup="true"><a href="{{route('panel.piece.index')}}" class="kt-menu__link "><span
                    class="kt-menu__link-text">@lang('panel.PiecesManagement')</span> </a>

    </li>
</ul>
