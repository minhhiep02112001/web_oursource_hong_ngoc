@php
    $v = 17;
@endphp
<!DOCTYPE html>
<html>


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin</title>

    <meta name="csrf_token" content="{{ csrf_token() }}">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet"
        href="{{ asset('/theme_admin/bower_components/bootstrap/dist/css/bootstrap.min.css') }}{{ "?v=$v" }}">
    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="{{ asset('/theme_admin/bower_components/font-awesome/css/font-awesome.min.css') }}{{ "?v=$v" }}">
    <!-- Ionicons -->
    <link rel="stylesheet"
        href="{{ asset('/theme_admin/bower_components/Ionicons/css/ionicons.min.css') }}{{ "?v=$v" }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('/theme_admin/dist/css/AdminLTE.min.css') }}{{ "?v=$v" }}">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="{{ asset('/theme_admin/dist/css/skins/_all-skins.min.css') }}{{ "?v=$v" }}">
    <!-- Morris chart -->
    <link rel="stylesheet"
        href="{{ asset('/theme_admin/bower_components/morris.js/morris.css') }}{{ "?v=$v" }}">
    <!-- jvectormap -->
    <link rel="stylesheet"
        href="{{ asset('/theme_admin/bower_components/jvectormap/jquery-jvectormap.css') }}{{ "?v=$v" }}">
    <!-- Date Picker -->
    <link rel="stylesheet"
        href="{{ asset('/theme_admin/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}{{ "?v=$v" }}">
    <!-- Daterange picker -->
    <link rel="stylesheet"
        href="{{ asset('/theme_admin/bower_components/bootstrap-daterangepicker/daterangepicker.css') }}{{ "?v=$v" }}">
    <!-- bootstrap wysihtml5 - text editor -->
    <link rel="stylesheet"
        href="{{ asset('/theme_admin/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css') }}{{ "?v=$v" }}">

    <script>
        // setting const url
        window.APP_URL = "{{ url('/') }}";
        window.MEDIA_URL = "{{ url('/') }}";
        window.SERVICE_UPLOAD_FILE = "{{ route('admin.upload.file') }}";
    </script>


    <meta http-equiv='cache-control' content='no-cache'>
    <meta http-equiv='expires' content='0'>
    <meta http-equiv='pragma' content='no-cache'>

    <!-- Google Font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <style>
        .badge-success,
        .badge.bg-success {
            background-color: green !important;
        }

        .swal2-container .filepond--root {
            display: none;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('/theme_admin/css/customer.css') }}">
    @yield('style_css')
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
        {{-- header  --}}
        @include('admin.layout.header')
        {{-- end header  --}}
        <!-- Left side column. contains the logo and sidebar -->
        <aside class="main-sidebar">
            <!-- sidebar: style can be found in sidebar.less -->
            @include('admin.layout.sidebar')
            <!-- /.sidebar -->
        </aside>
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            @yield('content')
        </div>
        <!-- /.content-wrapper -->

        {{-- <footer> --}}
        @include('admin.layout.footer')
        {{-- </footer> --}}

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark" style="display: none;">
            <!-- Create the tabs -->
            <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
                <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
                <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
            </ul>
            <!-- Tab panes -->
            <div class="tab-content">
                <!-- Home tab content -->
                <div class="tab-pane" id="control-sidebar-home-tab">
                    <h3 class="control-sidebar-heading">Recent Activity</h3>
                    <ul class="control-sidebar-menu">
                        <li>
                            <a href="javascript:void(0)">
                                <i class="menu-icon fa fa-birthday-cake bg-red"></i>

                                <div class="menu-info">
                                    <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>

                                    <p>Will be 23 on April 24th</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)">
                                <i class="menu-icon fa fa-user bg-yellow"></i>

                                <div class="menu-info">
                                    <h4 class="control-sidebar-subheading">Frodo Updated His Profile</h4>

                                    <p>New phone +1(800)555-1234</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)">
                                <i class="menu-icon fa fa-envelope-o bg-light-blue"></i>

                                <div class="menu-info">
                                    <h4 class="control-sidebar-subheading">Nora Joined Mailing List</h4>

                                    <p>nora@example.com</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)">
                                <i class="menu-icon fa fa-file-code-o bg-green"></i>

                                <div class="menu-info">
                                    <h4 class="control-sidebar-subheading">Cron Job 254 Executed</h4>

                                    <p>Execution time 5 seconds</p>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <!-- /.control-sidebar-menu -->

                    <h3 class="control-sidebar-heading">Tasks Progress</h3>
                    <ul class="control-sidebar-menu">
                        <li>
                            <a href="javascript:void(0)">
                                <h4 class="control-sidebar-subheading">
                                    Custom Template Design
                                    <span class="label label-danger pull-right">70%</span>
                                </h4>

                                <div class="progress progress-xxs">
                                    <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)">
                                <h4 class="control-sidebar-subheading">
                                    Update Resume
                                    <span class="label label-success pull-right">95%</span>
                                </h4>

                                <div class="progress progress-xxs">
                                    <div class="progress-bar progress-bar-success" style="width: 95%"></div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)">
                                <h4 class="control-sidebar-subheading">
                                    Laravel Integration
                                    <span class="label label-warning pull-right">50%</span>
                                </h4>

                                <div class="progress progress-xxs">
                                    <div class="progress-bar progress-bar-warning" style="width: 50%"></div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)">
                                <h4 class="control-sidebar-subheading">
                                    Back End Framework
                                    <span class="label label-primary pull-right">68%</span>
                                </h4>

                                <div class="progress progress-xxs">
                                    <div class="progress-bar progress-bar-primary" style="width: 68%"></div>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <!-- /.control-sidebar-menu -->

                </div>
                <!-- /.tab-pane -->
                <!-- Stats tab content -->
                <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>
                <!-- /.tab-pane -->
                <!-- Settings tab content -->
                <div class="tab-pane" id="control-sidebar-settings-tab">
                    <form method="post">
                        <h3 class="control-sidebar-heading">General Settings</h3>

                        <div class="form-group">
                            <label class="control-sidebar-subheading">
                                Report panel usage
                                <input type="checkbox" class="pull-right" checked>
                            </label>

                            <p>
                                Some information about this general settings option
                            </p>
                        </div>
                        <!-- /.form-group -->

                        <div class="form-group">
                            <label class="control-sidebar-subheading">
                                Allow mail redirect
                                <input type="checkbox" class="pull-right" checked>
                            </label>

                            <p>
                                Other sets of options are available
                            </p>
                        </div>
                        <!-- /.form-group -->

                        <div class="form-group">
                            <label class="control-sidebar-subheading">
                                Expose author name in posts
                                <input type="checkbox" class="pull-right" checked>
                            </label>

                            <p>
                                Allow the user to show his name in blog posts
                            </p>
                        </div>
                        <!-- /.form-group -->

                        <h3 class="control-sidebar-heading">Chat Settings</h3>

                        <div class="form-group">
                            <label class="control-sidebar-subheading">
                                Show me as online
                                <input type="checkbox" class="pull-right" checked>
                            </label>
                        </div>
                        <!-- /.form-group -->

                        <div class="form-group">
                            <label class="control-sidebar-subheading">
                                Turn off notifications
                                <input type="checkbox" class="pull-right">
                            </label>
                        </div>
                        <!-- /.form-group -->

                        <div class="form-group">
                            <label class="control-sidebar-subheading">
                                Delete chat history
                                <a href="javascript:void(0)" class="text-red pull-right"><i
                                        class="fa fa-trash-o"></i></a>
                            </label>
                        </div>
                        <!-- /.form-group -->
                    </form>
                </div>
                <!-- /.tab-pane -->
            </div>
        </aside>
        <!-- /.control-sidebar -->
        <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
        <div class="control-sidebar-bg"></div>
    </div>
    <!-- ./wrapper -->

    <!-- jQuery 3 -->
    <script src="/theme_admin/bower_components/jquery/dist/jquery.min.js{{ "?v=$v" }}"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="/theme_admin/bower_components/jquery-ui/jquery-ui.min.js{{ "?v=$v" }}"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button);
    </script>
    <!-- Bootstrap 3.3.7 -->
    <script src="/theme_admin/bower_components/bootstrap/dist/js/bootstrap.min.js{{ "?v=$v" }}"></script>
    <!-- AdminLTE App -->



    <!-- Thêm jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Thêm DataTables -->
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>

    <!-- Thêm Responsive extension -->
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>



    <script src="{{ asset('theme_admin/plugins/tinymce/tinymce.min.js') }}{{ "?v=$v" }}"></script>

    {{--
    <!-- jQuery 3 -->
    <script src="{{ asset('/theme_admin/bower_components/jquery/dist/jquery.min.js') }}"></script> --}}

    <script src="{{ asset('/theme_admin/js/vendor.js') }}{{ "?v=$v" }}"></script>
    <script src="{{ asset('/theme_admin/plugins/filepond/filepond.js') }}{{ "?v=$v" }}"></script>
    <script src="{{ asset('/theme_admin/plugins/filepond/filepond.jquery.js') }}{{ "?v=$v" }}"></script>
    <script src="{{ asset('/theme_admin/plugins/filepond/filepond-plugin-image-preview.js') }}{{ "?v=$v" }}">
    </script>
    <script src="{{ asset('/theme_admin/plugins/filepond/filepond-plugin-media-preview.js') }}{{ "?v=$v" }}">
    </script>


    
    <script src="{{ asset('theme_admin/plugins/tinymce/tinymce.min.js') }}"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="{{ asset('/theme_admin/js/main.js') }}{{ "?v=$v" }}"></script>
    <script src="{{ asset('/theme_admin/js/event_dom.js') }}{{ "?v=$v" }}"></script>



    <style>
        @media (min-width: 1200px) {
            .modal-lg {
                width: calc(100% - 100px) !important;
                max-width: 1500px;
            }
        }
    </style>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
            }
        });
        $(document).ready(function () {
            $(".user-menu").on('click', function(){
                $(this).toggleClass('open');
            })
        });
    </script>

    @yield('scripts')

    @if (session('notification_success'))
        <script type="text/javascript">
            Notification_Static.success(@json(session('notification_success')))
        </script>
    @endif
    @if (session('notification_error'))
        <script type="text/javascript">
            Notification_Static.errors(@json(session('notification_error')))
        </script>
    @endif
</body>

</html>
