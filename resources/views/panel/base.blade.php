<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="description" content="{{ $datawebsite->meta }}">
    <meta name="keywords" content="{{ $datawebsite->meta }}">
    <meta name="author" content="{{ $datawebsite->meta }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ $datawebsite->icon }}">

    <title>{{ $page_title }} | {{ $datawebsite->title }}</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Google Font: Source Sans Pro -->
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <!-- <link rel="stylesheet" href="<?= asset('assets/panel') ?>/plugins/fontawesome-free/css/all.min.css"> -->
    <link rel="stylesheet" href="<?= asset('vendor/fontawesome-free-5.15.4-web/css/all.min.css') ?>">
    <!-- Ionicons -->
    <link
        rel="stylesheet"
        href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link
        rel="stylesheet"
        href="<?= asset('assets/panel') ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?= asset('assets/panel') ?>/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="<?= asset('assets/panel') ?>/plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= asset('assets/panel') ?>/dist/css/adminlte.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?= asset('assets/panel') ?>/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="<?= asset('assets/panel') ?>/plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="<?= asset('assets/panel') ?>/plugins/summernote/summernote-bs4.min.css">
    <!-- Ekko Lightbox -->
    <link rel="stylesheet" href="<?= asset('assets/panel') ?>/plugins/ekko-lightbox/ekko-lightbox.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="<?= asset('assets/panel') ?>/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?= asset('assets/panel') ?>/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/theme-colors.css') }}">
    <style>
        :root {
            --primary-color: {{ \App\Helpers\Theme::getPrimaryColor() }};
            --secondary-color: {{ \App\Helpers\Theme::getSecondaryColor() }};
            --text-color: {{ \App\Helpers\Theme::getTextColor() }};
        }

        /* Additional custom styles */
        .theme-selector-wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            padding: 10px;
        }

        .theme-selector {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid transparent;
            transition: transform 0.2s, border-color 0.2s;
        }

        .theme-selector:hover {
            transform: scale(1.1);
        }

        .theme-selector.active {
            border-color: #fff;
            box-shadow: 0 0 0 2px #000;
        }

        .theme-dropdown-header {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
            color: var(--primary-color);
        }


        @media only screen and (max-width: 800px) {

            .card-header,
            .card-tools {
                margin-top: 13px !important;
                width: 100% !important;
                margin-right: 0px !important;
            }
        }

        .grid-2 {
            display: grid;
            grid-template-columns: auto auto;
        }

        .blink_me {
            animation: blinker 1s linear infinite;
        }

        @keyframes blinker {
            50% {
                opacity: 0;
            }
        }

        .alert-custom {
            background-color: #faf9f9;
            border: 2px solid #dddd;
            color: #000;
            padding: 13px;
            border-radius: 10px;
            margin-top: 11px;
            margin-bottom: 11px;
        }

        input[type="file"]::-webkit-file-upload-button {
            display: none;
        }
    </style>
    @yield('css')
    <script src="https://unpkg.com/imask"></script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img
                class="animation__shake"
                src="{{ $datawebsite->icon }}"
                alt="{{ $datawebsite->title }}"
                height="60"
                width="60">
        </div>

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">

                <!-- Notifications Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#" id="active_notif">
                        <i class="far fa-bell"></i>
                        <blink>
                            <span class="badge badge-danger navbar-badge" id="count_notif"></span>
                        </blink>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <span class="dropdown-item dropdown-header text-center" style="cursor:pointer;" id="title_notif" onclick="cleanAllNotif()"></span>
                        <div class="dropdown-divider"></div>
                        <div id="data_notif"></div>
                        <!-- <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a> -->
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="fas fa-palette"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right p-2" style="min-width: 250px;">
                        <div class="theme-dropdown-header">Change Theme Color</div>
                        <div class="theme-selector-wrapper">
                            <a href="#" class="theme-selector{{ \App\Helpers\Theme::getCurrentTheme() == 'default' ? ' active' : '' }}" data-theme="default" style="background-color: #8D0880;" title="Default (Purple)"></a>
                            <a href="#" class="theme-selector{{ \App\Helpers\Theme::getCurrentTheme() == 'dark' ? ' active' : '' }}" data-theme="dark" style="background-color: #212529;" title="Dark"></a>
                            <a href="#" class="theme-selector{{ \App\Helpers\Theme::getCurrentTheme() == 'blue' ? ' active' : '' }}" data-theme="blue" style="background-color: #0D6EFD;" title="Blue"></a>
                            <a href="#" class="theme-selector{{ \App\Helpers\Theme::getCurrentTheme() == 'green' ? ' active' : '' }}" data-theme="green" style="background-color: #198754;" title="Green"></a>
                            <a href="#" class="theme-selector{{ \App\Helpers\Theme::getCurrentTheme() == 'red' ? ' active' : '' }}" data-theme="red" style="background-color: #DC3545;" title="Red"></a>
                        </div>
                        <div class="dropdown-divider"></div>
                        <div class="text-center small text-muted">Click a color to change the theme</div>
                    </div>
                </li>
                <!-- <li class="nav-item">
                        <a
                            class="nav-link"
                            data-widget="control-sidebar"
                            data-controlsidebar-slide="true"
                            href="#"
                            role="button">
                            <i class="fas fa-th-large"></i>
                        </a>
                    </li> -->
                @if(@session()->get('login_panel')['back_login'])
                <li class="nav-item">
                    <a class="nav-link" style="cursor:pointer;">
                        <i class="fas fa-users-cog" onclick="loginToAdmin($(this))" title="Back To Admin"></i>
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('panel.logout') }}">
                        <i class="fas fa-sign-out-alt" title="Sign Out"></i>
                    </a>
                </li>


            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: #1e293b !important;">
            <!-- Brand Logo -->
            <a class="brand-link">
                <img
                    src="{{ $datawebsite->icon }}"
                    alt="{{ $datawebsite->title }}"
                    class="brand-image img-circle elevation-3"
                    style="opacity: .8">
                <span class="brand-text font-weight-light">{{ $datawebsite->title }}</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img
                            src="{{ session()->get('login_panel')['avatar'] }}"
                            class="img-circle elevation-2"
                            style="width:33px;height:33px;"
                            alt="User Image">
                    </div>
                    <div class="info">
                        <a href="{{ route('panel.editprofile') }}" class="d-block">
                            <i class="far fa-edit"></i> <i class="ion-key"></i>
                            {{ substr(strtoupper(session()->get('login_panel')['name']),0,12) }}
                            {{ strlen(session()->get('login_panel')['name'])>12?'...':''  }}
                        </a>
                    </div>
                </div>


                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul
                        class="nav nav-pills nav-sidebar flex-column"
                        data-widget="treeview"
                        role="menu"
                        data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class with font-awesome or any
                            other icon font library -->
                        <!-- <li class="nav-item menu-open">
                                <a href="#" class="nav-link active">
                                    <i class="nav-icon fas fa-tachometer-alt"></i>
                                    <p>
                                        Dashboard
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="./index.html" class="nav-link active">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Dashboard v1</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./index2.html" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Dashboard v2</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./index3.html" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Dashboard v3</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="pages/widgets.html" class="nav-link">
                                    <i class="nav-icon fas fa-th"></i>
                                    <p>
                                        Widgets
                                        <span class="right badge badge-danger">New</span>
                                    </p>
                                </a>
                            </li> -->
                        <li class="nav-item">
                            <a href="{{ route('panel.dashboard') }}" class="nav-link {{ request()->segment(2)=='dashboard'?'active':'' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>
                                    Dashboard
                                </p>
                            </a>
                        </li>
                        @if(session()->get('login_panel')['is_admin'])
                        <li class="nav-item">
                            <a href="{{ route('panel.asset') }}" class="nav-link {{ request()->segment(2)=='asset'?'active':'' }} {{ request()->segment(2)=='users'?'active':'' }}">
                                <i class="nav-icon fas fa-solid fa-music"></i>
                                <p>
                                    Data Composer
                                </p>
                            </a>
                        </li>


                        <li class="nav-item">
                            <a href="{{ route('panel.pendapatan') }}" class="nav-link
                                        @if(request()->segment(2)=='pendapatan' and !request()->get('action')) active @endif
                                    ">
                                <i class="nav-icon fas fa-money-check-alt"></i>
                                <p>
                                    Pendapatan
                                </p>
                            </a>
                        </li>
                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link {{request()->segment(2)=='withdraw'?'active':'' }}">
                                <i class="nav-icon fas fa-money-check-alt"></i>
                                <p>
                                    Withdraw
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('panel.withdraw.permintaan') }}" class="nav-link
                                                @if(request()->segment(2)=='withdraw' and request()->segment(3)=='permintaan') active @endif
                                            " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-money-check-alt ml-4"></i>
                                                </td>
                                                <td>
                                                    Permintaan Withdraw
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('panel.withdraw.dokumenBuktiTransfer') }}" class="nav-link
                                                @if(request()->segment(2)=='withdraw' and request()->segment(3)=='dokumen-bukti-transfer') active @endif
                                            " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-money-check-alt ml-4"></i>
                                                </td>
                                                <td>
                                                    Dokumen Bukti Transfer
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('panel.withdraw.dokumenPajak') }}" class="nav-link
                                                @if(request()->segment(2)=='withdraw' and request()->segment(3)=='dokumen-pajak') active @endif
                                            " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-money-check-alt ml-4"></i>
                                                </td>
                                                <td>
                                                    Dokumen Pajak
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link {{request()->segment(2)=='report'?'active':'' }}">
                                <i class="nav-icon fas fa-solid fa-file"></i>
                                <p>
                                    Report
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('panel.report.keuntungan') }}" class="nav-link
                                                @if(request()->segment(2)=='report' and request()->segment(3)=='keuntungan') active @endif
                                            " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-solid fa-file ml-4"></i>
                                                </td>
                                                <td>
                                                    Report Keuntungan
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                                @if(session()->get('login_panel')['level'] == 'superadmin')
                                <li class="nav-item">
                                    <a href="{{ route('panel.report.withdraw') }}" class="nav-link
                                                    @if(request()->segment(2)=='report' and request()->segment(3)=='withdraw') active @endif
                                                " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-solid fa-file ml-4"></i>
                                                </td>
                                                <td>
                                                    Report Withdraw
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                                @endif
                                <li class="nav-item">
                                    <a href="{{ route('panel.report.pajak') }}" class="nav-link
                                                @if(request()->segment(2)=='report' and request()->segment(3)=='pajak') active @endif
                                            " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-solid fa-file ml-4"></i>
                                                </td>
                                                <td>
                                                    Report Pajak
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('panel.report.register') }}" class="nav-link
                                                @if(request()->segment(2)=='report' and request()->segment(3)=='register') active @endif
                                            " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-solid fa-file ml-4"></i>
                                                </td>
                                                <td>
                                                    Report Register
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('panel.report.asset') }}" class="nav-link
                                                @if(request()->segment(2)=='report' and request()->segment(3)=='asset') active @endif
                                            " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-solid fa-file ml-4"></i>
                                                </td>
                                                <td>
                                                    Report Asset
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link
                                        {{request()->segment(2)=='settings-pendapatan'?'active':'' }}
                                        {{request()->segment(2)=='data-param-kontrak'?'active':'' }}
                                        {{request()->segment(2)=='users-management'?'active':'' }}
                                        {{request()->segment(2)=='settings-code'?'active':'' }}
                                        {{request()->segment(2)=='data-website'?'active':'' }}
                                        {{request()->segment(2)=='sliders'?'active':'' }}
                                        {{request()->segment(2)=='articles'?'active':'' }}
                                        {{request()->segment(2)=='videos'?'active':'' }}
                                        {{request()->segment(2)=='upload-csv-pendapatan-composer'?'active':'' }}">
                                <i class="nav-icon fas fa-user-cog"></i>
                                <p>
                                    Settings
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                @if(session()->get('login_panel')['level'] == 'superadmin')
                                <li class="nav-item">
                                    <a href="{{ route('panel.settingsemail') }}" class="nav-link text-white {{ request()->segment(2)=='settings-email'?'active':'' }}">
                                        <i class="nav-icon ml-4 fas fa-align-left"></i>
                                        <p>
                                            Settings Email
                                        </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('panel.usersmanagement') }}" class="nav-link text-white {{ request()->segment(2)=='users-management'?'active':'' }}">
                                        <i class="nav-icon ml-4 fas fa-users"></i>
                                        <p>
                                            Users Management
                                        </p>
                                    </a>
                                </li>
                                @endif
                                @if(session()->get('login_panel')['level'] == 'admin')
                                <li class="nav-item">
                                    <a href="{{ route('panel.usersmanagement') }}" class="nav-link text-white {{ request()->segment(2)=='users-management'?'active':'' }}">
                                        <i class="nav-icon ml-4 fas fa-users"></i>
                                        <p>
                                            Users Management
                                        </p>
                                    </a>
                                </li>
                                @endif
                                <li class="nav-item">
                                    <a href="{{ route('panel.paramkontrak') }}" class="nav-link text-white {{ request()->segment(2)=='data-param-kontrak'?'active':'' }}">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon ml-4 fas fa-file-contract"></i>
                                                </td>
                                                <td>
                                                    Kontrak
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('panel.settings_code') }}" class="nav-link text-white {{ request()->segment(2)=='settings-code'?'active':'' }}" style="color:#fff;">
                                        <i class="nav-icon ml-4 fas fa-cog"></i>
                                        <p>
                                            Code Default
                                        </p>
                                    </a>
                                </li>
                                @if(session()->get('login_panel')['level'] == 'superadmin')
                                <li class="nav-item">
                                    <a href="{{ route('panel.settings_pendapatan.withdraw') }}" class="nav-link text-white {{ request()->segment(2)=='settings-pendapatan'? request()->segment(3)=='withdraw'?'active':'':'' }}" style="color:#fff;">
                                        <i class="nav-icon ml-4 fas fa-cog"></i>
                                        <p>
                                            Withdraw
                                        </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('panel.settings_pendapatan.percentDefault') }}"
                                        class="nav-link text-white {{ request()->segment(2)=='settings-pendapatan'? request()->segment(3)=='percent-default'?'active':'':'' }}" style="color:#fff;">
                                        <i class="nav-icon ml-4 fas fa-cog"></i>
                                        <p>
                                            Percent Default
                                        </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('panel.settings_pendapatan.percentComposer') }}" class="nav-link text-white {{ request()->segment(2)=='settings-pendapatan'? request()->segment(3)=='percent-composer'?'active':'':'' }}" style="color:#fff;">
                                        <i class="nav-icon ml-4 fas fa-solid fa-music"></i>
                                        <p>
                                            Percent Composer
                                        </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('panel.uploadCSVPendapatanComposer') }}" class="nav-link text-white {{ request()->segment(2)=='upload-csv-pendapatan-composer'?'active':'' }}">
                                        <table>
                                            <tr>
                                                <td><i class="nav-icon ml-4 fas fa-file-csv"></i></td>
                                                <td>
                                                    Import Pendapatan
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                                @else
                                <li class="nav-item">
                                    <a href="{{ route('panel.settings_pendapatan.percentDefault') }}" class="nav-link text-white {{ request()->segment(2)=='settings-pendapatan'? request()->segment(3)=='percent-default'?'active':'':'' }}" style="color:#fff;">
                                        <i class="nav-icon ml-4  fas fa-cog"></i>
                                        <p>
                                            Percent Default
                                        </p>
                                    </a>
                                </li>
                                @endif
                                <li class="nav-item menu-open">
                                    <a href="#" class="nav-link text-white
                                                {{request()->segment(2)=='data-website'?'active':'' }}
                                                {{request()->segment(2)=='sliders'?'active':'' }}
                                                {{request()->segment(2)=='articles'?'active':'' }}
                                                {{request()->segment(2)=='videos'?'active':'' }}">
                                        <i class="nav-icon ml-4 fas fa-user-cog"></i>
                                        <p>
                                            Website
                                            <i class="right fas fa-angle-left"></i>
                                        </p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        <li class="nav-item">
                                            <a href="{{ route('panel.datawebsite') }}" class="nav-link text-white {{ request()->segment(2)=='data-website'?'active':'' }}">
                                                <i style="margin-left:54px;" class="nav-icon fas fa-solid fa-list"></i>
                                                <p>
                                                    Data Website
                                                </p>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('panel.sliders') }}" class="nav-link text-white {{ request()->segment(2)=='sliders'?'active':'' }}">
                                                <i style="margin-left:54px;" class="nav-icon fas fa-sliders-h"></i>
                                                <p>
                                                    Slider
                                                </p>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('panel.articles') }}" class="nav-link text-white {{ request()->segment(2)=='articles'?'active':'' }}">
                                                <i style="margin-left:54px;" class="nav-icon fas fa-solid fa-newspaper"></i>
                                                <p>
                                                    Artikel
                                                </p>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('panel.videos') }}" class="nav-link text-white {{ request()->segment(2)=='videos'?'active':'' }}">
                                                <i style="margin-left:54px;" class="nav-icon fas fa-solid fa-video"></i>
                                                <p>
                                                    Video
                                                </p>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        @else
                        <li class="nav-item">
                            <a href="{{ route('panel.myprofile') }}" class="nav-link {{ request()->segment(2)=='myprofile'?'active':'' }}">
                                <i class="nav-icon fas fa-file-contract"></i>
                                <p>
                                    My Profile
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('panel.asset') }}" class="nav-link {{ request()->segment(2)=='asset'?'active':'' }}">
                                <i class="nav-icon fas fa-solid fa-music"></i>
                                <p>
                                    Asset
                                </p>
                            </a>
                        </li>
                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link {{request()->segment(2)=='withdraw'?'active':'' }}">
                                <i class="nav-icon fas fa-money-check-alt"></i>
                                <p>
                                    Withdraw
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('panel.withdraw.permintaan') }}" class="nav-link
                                                @if(request()->segment(2)=='withdraw' and request()->segment(3)=='permintaan') active @endif
                                            " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-money-check-alt ml-4"></i>
                                                </td>
                                                <td>
                                                    Permintaan Withdraw
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('panel.withdraw.dokumenBuktiTransfer') }}" class="nav-link
                                                @if(request()->segment(2)=='withdraw' and request()->segment(3)=='dokumen-bukti-transfer') active @endif
                                            " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-money-check-alt ml-4"></i>
                                                </td>
                                                <td>
                                                    Dokumen Bukti Transfer
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('panel.withdraw.dokumenPajak') }}" class="nav-link
                                                @if(request()->segment(2)=='withdraw' and request()->segment(3)=='dokumen-pajak') active @endif
                                            " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-money-check-alt ml-4"></i>
                                                </td>
                                                <td>
                                                    Dokumen Pajak
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                            </ul>
                        </li>


                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link {{request()->segment(2)=='report'?'active':'' }}">
                                <i class="nav-icon fas fa-solid fa-file"></i>
                                <p>
                                    Report
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">

                                <li class="nav-item">
                                    <a href="{{ route('panel.report.withdraw') }}" class="nav-link
                                                @if(request()->segment(2)=='report' and request()->segment(3)=='withdraw') active @endif
                                            " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-solid fa-file ml-4"></i>
                                                </td>
                                                <td>
                                                    Report Withdraw
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('panel.report.pajak') }}" class="nav-link
                                                @if(request()->segment(2)=='report' and request()->segment(3)=='pajak') active @endif
                                            " style="color:#fff;">
                                        <table>
                                            <tr>
                                                <td>
                                                    <i class="nav-icon fas fa-solid fa-file ml-4"></i>
                                                </td>
                                                <td>
                                                    Report Pajak
                                                </td>
                                            </tr>
                                        </table>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif

                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <div class="container-fluid mt-2" id="alert_confirm_email"></div>

            <!-- Main content -->
            @yield('contents')
            <form action="{{ route('panel.myprofile.prosesBantuan') }}" method="post" enctype="multipart/form-data" id="form_bantuan">
                {{ csrf_field() }}
                <!-- Modal -->
                <div class="modal fade" id="modal_bantuan" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="ion-help-circled"></i> Bantuan</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="">
                                            <b>Judul</b>
                                        </label>
                                        <input type="text" name="judul" class="form-control" required>
                                    </div>
                                    <div class="col-md-12 mt-2">
                                        <label for="">
                                            <b>Pesan</b>
                                        </label>
                                        <textarea name="pesan" class="form-control" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger mr-auto" data-dismiss="modal"><i class="ion-close-circled"></i> Close</button>
                                <button type="submit" class="btn btn-success"><i class="ion-android-send"></i> Kirim</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- /.content-wrapper -->
        <footer class="main-footer">
            <strong>{{ $datawebsite->footer }}</strong>
        </footer>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="<?= asset('assets/panel') ?>/plugins/jquery/jquery.min.js"></script>
    <script src="<?= asset('vendor/fontawesome-free-5.15.4-web/js/all.min.js') ?>"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="<?= asset('assets/panel') ?>/plugins/jquery-ui/jquery-ui.min.js"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="<?= asset('assets/panel') ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- ChartJS -->
    <script src="<?= asset('assets/panel') ?>/plugins/chart.js/Chart.min.js"></script>
    <!-- Sparkline -->
    <script src="<?= asset('assets/panel') ?>/plugins/sparklines/sparkline.js"></script>
    <!-- JQVMap -->
    <script src="<?= asset('assets/panel') ?>/plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="<?= asset('assets/panel') ?>/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
    <!-- jQuery Knob Chart -->
    <script src="<?= asset('assets/panel') ?>/plugins/jquery-knob/jquery.knob.min.js"></script>
    <!-- daterangepicker -->
    <script src="<?= asset('assets/panel') ?>/plugins/moment/moment.min.js"></script>
    <script src="<?= asset('assets/panel') ?>/plugins/daterangepicker/daterangepicker.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script
        src="<?= asset('assets/panel') ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <!-- Summernote -->
    <script src="<?= asset('assets/panel') ?>/plugins/summernote/summernote-bs4.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="<?= asset('assets/panel') ?>/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?= asset('assets/panel') ?>/dist/js/adminlte.js"></script>
    <!-- Ekko Lightbox -->
    <script src="<?= asset('assets/panel') ?>/plugins/ekko-lightbox/ekko-lightbox.min.js"></script>
    <!-- Filterizr-->
    <script src="<?= asset('assets/panel') ?>/plugins/filterizr/jquery.filterizr.min.js"></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="<?= asset('assets/panel') ?>/dist/js/pages/dashboard.js"></script>
    <!-- Select2 -->
    <script src="<?= asset('assets/panel') ?>/plugins/select2/js/select2.full.min.js"></script>

    <script>
        let sess_is_admin = `{{ session()->get('login_panel')['is_admin'] }}`;
        let get_action = `{{ request()->get('action') }}`;
        if (get_action == 'reload') {
            setTimeout(() => {
                location = '/panel/myprofile';
            }, 3000);
        }

        $(document).on('click', '[data-toggle="lightbox"]', function(event) {
            event.preventDefault();
            $(this).ekkoLightbox({
                alwaysShowClose: true
            });
        });

        function resendAktivasi(self) {
            self.attr('disabled', 'disabled');
            self.html(`<i class="fas fa-spin fa-spinner"></i> Loading..`);
            $.ajax({
                'url': `{{ route('panel.resendAktivasi') }}`,
                'type': 'POST',
                'data': {
                    '_token': '{{ csrf_token() }}'
                },
                'success': function(result) {
                    self.removeAttr('disabled');
                    self.html(`Aktivasi`);
                    alertToatstr(result.status, result.messages);
                },
                'error': function(err) {
                    self.removeAttr('disabled');
                    self.html(`Aktivasi`);
                    alertToatstr(500, 'Error Sistem');
                }
            });
        }

        if (sess_is_admin != 1) {
            labelStatusVerif();

            function labelStatusVerif() {
                var object_ajax = {
                    'url': `{{ route('panel.myprofile.labelStatusVerif') }}`
                };
                object_ajax['type'] = 'GET';
                var alert_confirm_email = $('#alert_confirm_email');
                alert_confirm_email.html(`<div class="alert alert-info"><i class="fas fa-spin fa-spinner"></i> Loading...</div>`);
                object_ajax['success'] = function(result) {
                    if (result.status == 500) {
                        alert_confirm_email.html(`
                                <div class="alert alert-info">
                                    <i class="ion-close-circled"></i> ${result.messages}
                                    <button class="btn btn-sm btn-danger float-right" style="margin-top: -3px;" type="button" onclick="resendAktivasi($(this))">
                                        <i class="ion-email"></i>
                                        Aktivasi
                                    </button>
                                    <button class="btn btn-sm btn-info float-right mr-4" style="margin-top: -3px;" type="button" onclick="bantuan()">
                                        <i class="ion-help-circled"></i> Bantuan
                                    </button>
                                </div>
                            `);
                    } else if (result.status == 201) {
                        alert_confirm_email.html(`
                                <div class="alert alert-warning">
                                    <i class="ion-close-circled"></i> ${result.messages}
                                    <button class="btn btn-sm btn-info float-right" style="margin-top: -3px;" type="button" onclick="bantuan()">
                                        <i class="ion-help-circled"></i> Bantuan
                                    </button>
                                </div>
                            `);
                    } else {
                        alert_confirm_email.html(`
                                <div class="alert alert-success">
                                    <i class="fas fa-solid fa-check"></i> ${result.messages}
                                    <button class="btn btn-sm btn-info float-right" style="margin-top: -3px;" type="button" onclick="bantuan()">
                                        <i class="ion-help-circled"></i> Bantuan
                                    </button>
                                </div>
                            `);
                    }

                    if (result.messages_admin) {
                        alert_confirm_email.append(`
                                <div class="alert alert-info">
                                    <i class="ion-ios-email-outline"></i> Pesan Dari Admin : ${result.messages_admin}
                                </div>
                            `);
                    }
                };
                object_ajax['error'] = function(err) {
                    alert_confirm_email.html(`
                            <div class="alert alert-danger">Terjadi Kesalahan Koneksi Internet / Kesalahan Sistem</div>
                        `);
                }
                $.ajax(object_ajax);
            }
        }

        function bantuan() {
            $('#form_bantuan').trigger('reset');
            $('#modal_bantuan').modal('show');
        }


        $('#form_bantuan').on('submit', function(e) {
            e.preventDefault();
            var btn_submit = $(this).find('button[type="submit"]');
            btn_submit.attr('disabled', 'disabled');
            btn_submit.html(`<i class="fas fa-spin fa-spinner"></i>`);
            var send_form = new FormData(this);
            send_form.append('_method', $(this).attr('method'));
            $.ajax({
                method: 'POST',
                processData: false,
                contentType: false,
                cache: false,
                url: $(this).attr('action'),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: send_form,
                success: function(result) {
                    btn_submit.removeAttr('disabled');
                    btn_submit.html(`<i class="ion-android-send"></i> Kirim`);
                    alertToatstr(result.status, result.messages);
                    if (result.status == 200) {
                        $('#modal_bantuan').modal('hide');
                    }
                },
                error: function(err) {
                    btn_submit.removeAttr('disabled');
                    btn_submit.html(`<i class="ion-android-send"></i> Kirim`);
                    alertToatstr(500, 'Error Sistem');
                }
            });
        });
    </script>

    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script>
        function alertToatstr(status, messages) {
            toastr.options = {
                "closeButton": false,
                "debug": false,
                "newestOnTop": false,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            }
            if (status == 200) {
                toastr.success(messages);
            } else {
                toastr.error(messages);
            }
        }

        mask('nik');
        mask('npwp');
        mask('telp');

        function mask(id, limit = 20) {
            const element = document.getElementById(id);
            var append_limit = '';
            for ($i = 1; $i <= limit; $i++) {
                append_limit += '0';
            }
            const maskOptions = {
                mask: append_limit
            };
            const mask = IMask(element, maskOptions);
        }

        // currencyForm('minimal_withdraw');
        function currencyForm(id) {
            var currencyInput = document.getElementById(currencyForm);

            var maskOptions = {
                mask: Number, // Format angka
                radix: ',', // Gunakan koma sebagai pemisah desimal (bisa diganti dengan '.')
                thousandsSeparator: '.', // Pisahkan ribuan dengan titik
                scale: 2, // 2 digit setelah koma/desimal
                padFractionalZeros: true, // Tambahkan nol di belakang desimal
                normalizeZeros: true,
                min: 0, // Minimal 0
                max: 1000000000, // Maksimal 1 miliar (bisa diubah)
            };

            var mask = IMask(currencyInput, maskOptions);
        }

        function formatRupiah(angka) {
            if (angka == 0) {
                return '-';
            }
            var angka = Math.ceil(angka);
            var angka = angka.toString().replaceAll('.', ',');
            let number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            return split[1] !== undefined ? '' + rupiah + ',' + split[1].substr(0, 2) : '' + rupiah;
        }
    </script>

    <script>
        dataNotif();

        function dataNotif() {
            var data_notif = $('#data_notif');
            data_notif.html(`<a class="dropdown-item"><i class="fas fa-spin fa-spinner"></i> Loading...<div class="dropdown-divider"></div></a>`);
            var count_notif = $('#count_notif');
            count_notif.html('<i class="fas fa-spin fa-spinner"></i>');
            var title_notif = $('#title_notif');
            title_notif.html('<i class="fas fa-spin fa-spinner"></i>');
            $.ajax({
                'url': `{{ route('panel.notif.data') }}`,
                'type': 'GET',
                'success': function(result) {

                    count_notif.html(result.count);
                    if (result.data.length > 0) {
                        title_notif.html(`<b><i class="fas fa-solid fa-trash"></i> Clean ${result.count} Notifications</b>`);
                        $('#active_notif').addClass('blink_me');
                        data_notif.html('');
                    } else {
                        $('#active_notif').removeClass('blink_me');
                        title_notif.html('');
                        data_notif.html('<a class="dropdown-item text-center">Notifikasi Tidak Ditemukan<div class="dropdown-divider"></div></a>');
                    }
                    $.each(result.data, function(key, val) {
                        data_notif.append(`
                                <a href="${val['url']}" class="dropdown-item" onclick="cleanData($(this))" data-id="${val['id']}">
                                    <p>
                                        <b><i class="fas fa-regular fa-envelope"></i> From : ${val['from']['name']}</b>
                                        <br>
                                        <span style="font-size:11px;"><i class="fas fa-regular fa-clock"></i> ${val['label_date']}</span>
                                    </p>
                                    <p>
                                        ${val['keterangan']}
                                    </p>
                                </a>
                                <div class="dropdown-divider"></div>
                            `);
                    });
                },
                'error': function(err) {
                    data_notif.html(`
                            <a class="dropdown-item">
                            <b>Terjadi Kesalahan Internal Server</b>
                            <div class="dropdown-divider"></div>
                            </a>
                        `);
                    count_notif.html('0');
                    title_notif.html('0');
                }
            });

        }

        function cleanData(self) {
            var id = self.attr('data-id');
            $.ajax({
                'url': `{{ route('panel.notif.cleanData',-1) }}`.replace(-1, id),
                'type': 'POST',
                'data': {
                    '_token': '{{ csrf_token() }}',
                    '_method': 'put'
                }
            });
        }

        function cleanAllNotif() {
            $.ajax({
                'url': `{{ route('panel.notif.cleanAll') }}`,
                'type': 'POST',
                'data': {
                    '_token': '{{ csrf_token() }}',
                    '_method': 'put'
                },
                'success': function(result) {
                    alertToatstr(result.status, result.messages);
                    dataNotif();
                },
                'error': function(err) {
                    alertToatstr(500, 'Error Sistem');
                }
            });
        }
    </script>
    <!-- Theme Switcher Script -->
    <script src="{{ asset('assets/js/theme-switcher.js') }}"></script>
    @if(!session()->get('login_panel')['is_admin'])
    <script>
        // Available themes (must match with theme-switcher.js)
        const themes = {
            default: {
                primaryColor: '#212529',
                secondaryColor: '#495057',
                textColor: '#FFFFFF',
                name: 'Default (Purple)'
            },
            dark: {
                primaryColor: '#212529',
                secondaryColor: '#495057',
                textColor: '#FFFFFF',
                name: 'Dark'
            },
            blue: {
                primaryColor: '#0D6EFD',
                secondaryColor: '#6C757D',
                textColor: '#FFFFFF',
                name: 'Blue'
            },
            green: {
                primaryColor: '#198754',
                secondaryColor: '#6C757D',
                textColor: '#FFFFFF',
                name: 'Green'
            },
            red: {
                primaryColor: '#DC3545',
                secondaryColor: '#6C757D',
                textColor: '#FFFFFF',
                name: 'Red'
            }
        };

        // Theme switcher
        $('.theme-selector').on('click', function(e) {
            e.preventDefault();
            var theme = $(this).data('theme');

            // Update active class immediately for better UX
            $('.theme-selector').removeClass('active');
            $(this).addClass('active');

            // Apply theme colors immediately
            document.documentElement.style.setProperty('--primary-color', themes[theme].primaryColor);
            document.documentElement.style.setProperty('--secondary-color', themes[theme].secondaryColor);
            document.documentElement.style.setProperty('--text-color', themes[theme].textColor);

            // Store theme preference in localStorage for persistence
            localStorage.setItem('theme', theme);

            // Also save to server session
            $.ajax({
                url: '{{ route("panel.theme.change") }}',
                type: 'POST',
                data: {
                    theme: theme,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status === 200) {
                        alertToatstr('success', 'Theme changed successfully');
                    } else {
                        alertToatstr('error', 'Failed to change theme');
                    }
                },
                error: function() {
                    alertToatstr('error', 'Failed to change theme');
                }
            });
        });

        function loginToAdmin(self) {
            self.attr('disabled', 'disabled');
            self.removeClass('fa-users-cog');
            self.addClass('fa-spin fa-spinner');
            $.ajax({
                'url': `{{ route('panel.proses.loginToAdmin') }}`,
                'headers': {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                'type': 'POST',
                'success': function(result) {
                    alertToatstr(result.status, result.messages);
                    self.removeAttr('disabled');
                    self.removeClass('fa-spin fa-spinner');
                    self.addClass('fa-users-cog');
                    if (result.status == 200) {
                        setTimeout(() => {
                            location = '/panel/asset/'
                        }, 1000);
                    }
                },
                'error': function(err) {
                    self.removeAttr('disabled');
                    self.removeClass('fa-spin fa-spinner');
                    self.addClass('fa-users-cog');
                    alertToatstr(500, 'Error Sistem');
                }
            });
        }
    </script>
    @endif
    <!-- <script>
        $('input[type="file"]').on('click', function(event) {
            event.target.removeAttribute('capture'); // Hapus atribut capture sebelum file picker muncul
        });

        $('input[type="file"]').on('change', function(event) {
            let file = event.target.files[0];
            if (file && !file.type.startsWith('image/')) {
                alert('Harap unggah file gambar!');
                $(this).val('');
            }
        });
        $('input[type="file"]').attr('accept', "image/*");
        $('input[type="file"]').attr('capture', "filesystem");
    </script> -->

    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>


    <script src="<?= asset('vendor/mask/js/jquery.mask.min.js') ?>"></script>
    @yield('js')
</body>

</html>
