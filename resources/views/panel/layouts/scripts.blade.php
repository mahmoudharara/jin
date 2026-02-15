<!-- begin::Global Config(global config for global JS sciprts) -->
<script>
    var KTAppOptions = {
        "colors": {
            "state": {
                "brand": "#22b9ff",
                "light": "#ffffff",
                "dark": "#282a3c",
                "primary": "#5867dd",
                "success": "#34bfa3",
                "info": "#36a3f7",
                "warning": "#ffb822",
                "danger": "#fd3995"
            },
            "base": {
                "label": ["#c5cbe3", "#a1a8c3", "#3d4465", "#3e4466"],
                "shape": ["#f0f3ff", "#d9dffa", "#afb4d4", "#646c9a"]
            }
        }
    };
</script>

<!-- end::Global Config -->

<!--begin:: Global Mandatory Vendors -->
<script src="{{asset('panel/js/jquery.js')}}" type="text/javascript"></script>
<script src="{{asset('panel/js/jquery.blockUI.js')}}" type="text/javascript"></script>
<script src="{{asset('panel/js/popper.js')}}" type="text/javascript"></script>
<script src="{{asset('panel/js/bootstrap.min.js')}}" type="text/javascript"></script>
<script src="{{asset('panel/js/js.cookie.js')}}" type="text/javascript"></script>
<script src="{{asset('panel/js/moment.min.js')}}" type="text/javascript"></script>
<script src="{{asset('panel/js/tooltip.min.js')}}" type="text/javascript"></script>
<script src="{{asset('panel/js/perfect-scrollbar.js')}}" type="text/javascript"></script>
<script src="{{asset('panel/js/sticky.min.js')}}" type="text/javascript"></script>
<script src="{{asset('panel/js/wNumb.js')}}" type="text/javascript"></script>
<script src="{{asset('panel/js/sweetalert2.min.js')}}" type="text/javascript"></script>
<script src="{{asset('panel/js/jquery.validate.js')}}" type="text/javascript"></script>
<script src="{{ asset('panel/js/toastr.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('panel/js/toastr.js') }}" type="text/javascript"></script>

<!--end:: Global Mandatory Vendors -->

<!--begin::Global Theme Bundle(used by all pages) -->
<script src="{{asset('panel/js/scripts.bundle.js')}}" type="text/javascript"></script>
<script src="{{asset('panel/js/bootstrap-select.js')}}" type="text/javascript"></script>

<!--end::Global Theme Bundle -->
<script src={{asset('panel/js/custom.sweet.js')}} type="text/javascript"></script>

<script src="https://www.gstatic.com/firebasejs/7.8.2/firebase-app.js"></script>
<script src="https://www.gstatic.com/firebasejs/7.8.2/firebase-firestore.js"></script>


<script>
    $.ajaxSetup({

        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }

    });
</script>

<script>
    function showLoader() {
        var loading = new KTDialog({
            'type': 'loader',
            'placement': 'top center',
            'message': 'جار التحميل ...'
        });
        loading.show();
    }

    function hideLoader() {
        var loading = new KTDialog({
            'type': 'loader',
            'placement': 'top center',
            'message': 'جار التحميل ...'
        });
        loading.hide();
    }
</script>
<script>
    $(document).on('click', '.delete2', function (event) {
        var delete_url = $(this).data('url');
        event.preventDefault();
        swal({
            title: '<span class="info">هل أنت متأكد من حذف العنصر المحدد ؟</span>',
            type: 'question',
            showCloseButton: true,
            showCancelButton: true,
            confirmButtonText: 'حذف',
            cancelButtonText: 'إغلاق',
            confirmButtonColor: '#56ace0',
            allowOutsideClick: false
        }).then(function (result) {
            if (result.value) {
                $.ajax({
                    url: delete_url,
                    method: 'delete',
                    type: 'json',
                    success: function (response) {
                        if (response.status) {
                            customSweetAlert(
                                'success',
                                response.message,
                                response.item,
                                function (event) {
                                    tbl.reload()
                                }
                            );
                        } else {
                            customSweetAlert(
                                'error',
                                response.message,
                                response.errors_object
                            );
                        }
                    },
                    error: function (response) {
                        errorCustomSweet();
                    }
                });
            }
        });
    });
    $(document).on('click', '.deletes', function () {

        var checkedItems = [];
        var ids = [];
        var url = $(this).data('url');

        checkedItems = tbl.getSelectedRecords();
        $.each(checkedItems, function () {
            ids.push($(this).find('input').val());
        });
        // checkedNames.splice(0, 1);
        if (checkedItems.length != 0) {
            swal.fire({
                title: 'هل أنت متأكد من حذف العنصر المحدد ؟ ',
                type: 'warning',
                showCancelButton: true,
                cancelButtonText: 'الغاء',
                confirmButtonText: 'تأكيد '
            }).then(function (result) {
                if (result.value) {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        url: url,
                        method: 'post',
                        type: 'json',
                        data: {items: ids},
                        success: function (response) {
                            if (response.status) {
                                customSweetAlert(
                                    'success',
                                    response.message,
                                    response.item,
                                    function (event) {
                                        tbl.reload()
                                    }
                                );
                            } else {
                                customSweetAlert(
                                    'error',
                                    response.message,
                                    response.errors_object
                                );
                            }
                        },
                        error: function (response) {
                            errorCustomSweet();
                        }
                    });

                }
            });


        } else {
            swal.fire({
                title: 'الرجاء اختيار حقل على الاقل للحذف ',
                type: 'error',
                showCancelButton: false,
                confirmButtonText: 'اغلاق ',
                dismiss: false
            }).then(function (result) {

            });
        }

    });
    $(document).on('change', '.active', function (event) {
        var active_url = $(this).data('url');
        if (active_url) {
            event.preventDefault();
            $.ajax({
                url: active_url,
                method: 'put',
                type: 'json',
                success: function (response) {
                    if (response.status) {
                        customSweetAlert(
                            'success',
                            response.message,
                            response.item,
                            function (event) {
                                tbl.reload()
                            }
                        );
                    } else {
                        customSweetAlert(
                            'error',
                            response.message,
                            response.errors_object
                        );
                    }
                },
                error: function (response) {
                    errorCustomSweet();
                }
            });
        }

    });
    $('.kt-selectpicker').selectpicker();
    $('#exampleSelect1').selectpicker();

</script>

@if(url()->current() != url('login'))
{{--<script>--}}

{{--    // Your web app's Firebase configuration--}}
{{--    var firebaseConfig = {--}}
{{--        apiKey: "AIzaSyCEnYeQ9ALHRWDihBQ72awITtlQefEpabk",--}}
{{--        authDomain: "ziar-33281.firebaseapp.com",--}}
{{--        databaseURL: "https://ziar-33281.firebaseio.com",--}}
{{--        projectId: "ziar-33281",--}}
{{--        storageBucket: "ziar-33281.appspot.com",--}}
{{--        messagingSenderId: "166629272019",--}}
{{--        appId: "1:166629272019:web:886714a09edab6d538a726",--}}
{{--        measurementId: "G-61JD2WYZCG"--}}
{{--    };--}}
{{--    // Initialize Firebase--}}
{{--    var user = "{{auth()->id()??0}}";--}}
{{--    firebase.initializeApp(firebaseConfig);--}}
{{--    firebase.firestore().collection("Notifications").onSnapshot(function (snapshot) {--}}
{{--        snapshot.docChanges().forEach(function (change) {--}}
{{--            if (change.type === "added") {--}}
{{--                var notificcation = JSON.parse(change.doc.data().data);--}}

{{--                var url;--}}

{{--                if (notificcation.type === 0 || notificcation.type === 1) {--}}
{{--                    url = "{{ url('admin/users/edit/') }}/" + notificcation.data.id + '?notification=' + notificcation.id;--}}
{{--                }  else {--}}
{{--                    url = "{{ url('admin/orders/edit/') }}/" + notificcation.data.id + '?notification=' + notificcation.id;--}}
{{--                }--}}

{{--                if (notificcation.is_new){--}}
{{--                    $('#unreaded_notification').text(parseInt($('#unreaded_notification').text()) + 1);--}}
{{--                }--}}

{{--                var message = notificcation.data.message;--}}
{{--                toastr.options.onclick = function () {--}}
{{--                    window.location = url;--}}
{{--                };--}}
{{--                toastr.success(message);--}}


{{--                $.ajax({--}}
{{--                    url: "{{ route('panel.notifications.fitch') }}",--}}
{{--                    method: "get",--}}
{{--                    success: function (response) {--}}
{{--                        $('#kt-notification').html(response.html);--}}
{{--                    },--}}
{{--                });--}}

{{--                $('#to_notification').append(`<span class="kt-badge kt-badge--dot kt-badge--notify kt-badge--sm kt-badge--brand"></span>`);--}}
{{--                $('#to_notification').append(`<span class="kt-pulse__ring"></span>`);--}}
{{--                firebase.firestore().collection("Notifications").doc(change.doc.id).delete();--}}

{{--            }--}}
{{--        });--}}

{{--    });--}}


{{--</script>--}}
@endif


<!--end::Page Scripts -->
@stack('panel_js')

