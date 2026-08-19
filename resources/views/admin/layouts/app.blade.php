<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ setting('site_name', 'Go On Vacations') }} Admin</title>

    @if (setting('favicon'))
        <link rel="icon" href="{{ media(setting('favicon')) }}">
    @endif

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/all-fontawesome.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

 
    <style>
    :root {
        --primary: #C9A227;
        --primary-dark: #9C7A1C;
        --primary-light: #FAF3DD;
        --primary-grad: linear-gradient(135deg, #E0C158, #B8892D);

        --sidebar-bg: #FCFBF8;
        --page-bg: #F4F3EF;
        --card-bg: #FFFFFF;

        --heading: #1B1B1B;
        --text: #58585A;
        --muted: #8F8F8F;

        --border: #EAE3D3;
        --shadow: rgba(201, 162, 39, .18);
        --shadow-soft: rgba(30, 30, 30, .05);

        --radius-lg: 20px;
        --radius-md: 6px;
        --radius-sm: 9px;
        --transition: .25s cubic-bezier(.4,0,.2,1);

        --c-primary: #C9A227; --c-primary-bg: #FBF3DA;
        --c-info: #2E86AB;    --c-info-bg: #E7F1F7;
        --c-success: #2F9E5B; --c-success-bg: #E7F6ED;
        --c-warning: #C9822A; --c-warning-bg: #FBF0E1;
        --c-danger: #D1495B;  --c-danger-bg: #FBE9EC;
        --c-secondary: #6B6B6B; --c-secondary-bg: #EFEFEF;
        --c-dark: #1B1B1B;    --c-dark-bg: #ECECEC;

        --white: #fff;
    }

    /*================================================*/

    body {
        background: var(--page-bg);
        font-family: Inter, system-ui, sans-serif;
        font-size: 15.5px;
        line-height: 1.6;
        color: var(--text);
        letter-spacing: -.005em;
    }

    h1, h2, h3, h4, h5, h6 { color: var(--heading); font-weight: 700; letter-spacing: -.012em; }

    a { transition: var(--transition); }

    /*================================================*/
    /* SIDEBAR */
    /*================================================*/

    .admin-sidebar {
        position: fixed;
        top: 0; left: 0; bottom: 0;
        width: 290px;
        overflow-y: auto;
        background: var(--sidebar-bg);
        border-right: 1px solid var(--border);
        box-shadow: 0 15px 40px var(--shadow-soft);
        z-index: 1050;
    }

    .admin-sidebar::-webkit-scrollbar { width: 5px; }
    .admin-sidebar::-webkit-scrollbar-thumb { background: #ddd; border-radius: 50px; }
    .admin-sidebar::-webkit-scrollbar-track { background: transparent; }

    /*================================================*/
    /* BRAND */
    /*================================================*/

    .admin-sidebar .brand { padding: 22px; border-bottom: 1px solid var(--border); }

    .admin-sidebar .brand a {
        display: flex;
        justify-content: center;
        align-items: center;
        background: #fff;
        border-radius: var(--radius-lg);
        padding: 16px;
        border: 1px solid var(--border);
        box-shadow: 0 8px 22px var(--shadow-soft);
        transition: var(--transition);
    }

    .admin-sidebar .brand a:hover {
        box-shadow: 0 12px 28px var(--shadow);
        transform: translateY(-1px);
    }

    .admin-sidebar .brand img { max-height: 60px; }

    /*================================================*/
    /* NAV */
    /*================================================*/

    .admin-sidebar .nav { padding: 14px; }

    .admin-sidebar .nav-heading {
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 1.6px;
        color: #B7963F;
        font-weight: 700;
        margin: 20px 0 10px;
        padding-left: 14px;
    }

    .admin-sidebar .nav-item { margin-bottom: 4px; }

    .admin-sidebar .nav-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 12px 16px;
        border-radius: var(--radius-md);
        color: var(--text);
        font-weight: 600;
        font-size: 14.5px;
        transition: var(--transition);
    }

    .admin-sidebar .nav-link i {
        width: 20px;
        text-align: center;
        color: var(--primary);
        font-size: 17px;
        transition: var(--transition);
    }

    .admin-sidebar .nav-link:hover {
        background: var(--primary-light);
        color: var(--primary-dark);
        padding-left: 20px;
    }

    .admin-sidebar .nav-link.active {
        background: var(--primary-grad);
        color: #fff;
        box-shadow: 0 8px 20px var(--shadow);
    }

    .admin-sidebar .nav-link.active::before {
        content: "";
        position: absolute;
        left: -14px; top: 50%; transform: translateY(-50%);
        width: 4px; height: 60%;
        background: var(--primary-dark);
        border-radius: 4px;
    }

    .admin-sidebar .nav-link.active i { color: #fff; }

    /*================================================*/
    /* MAIN / TOPBAR */
    /*================================================*/

    .admin-main { margin-left: 290px; min-height: 100vh; }

    .admin-topbar {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: rgba(255,255,255,.9);
        backdrop-filter: blur(8px);
        padding: 18px 30px;
        border-bottom: 1px solid var(--border);
        box-shadow: 0 4px 16px var(--shadow-soft);
        font-size: 15.5px;
    }

    .admin-content { padding: 28px 30px 36px; }

    /*================================================*/
    /* CARDS */
    /*================================================*/

    .card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        box-shadow: 0 8px 24px var(--shadow-soft);
        transition: var(--transition);
    }

    .card-header {
        background: #fff;
        border-bottom: 1px solid var(--border);
        padding: 18px 24px;
        font-weight: 700;
        font-size: 16px;
        color: var(--heading);
        border-radius: var(--radius-lg) var(--radius-lg) 0 0 !important;
    }

    .stat-card {
        position: relative;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 22px;
        box-shadow: 0 8px 22px var(--shadow-soft);
        transition: var(--transition);
        overflow: hidden;
    }

    .stat-card::after {
        content: "";
        position: absolute;
        top: 0; right: 0;
        width: 90px; height: 90px;
        background: radial-gradient(circle, var(--shadow), transparent 70%);
        opacity: .5;
        pointer-events: none;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 34px var(--shadow-soft);
        border-color: #DED2A0;
    }

    .stat-card .icon {
        width: 56px; height: 56px;
        border-radius: 15px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        box-shadow: inset 0 0 0 1px rgba(0,0,0,.03);
    }

    .stat-card .icon.bg-primary   { background: var(--c-primary-bg);   color: var(--c-primary); }
    .stat-card .icon.bg-info      { background: var(--c-info-bg);      color: var(--c-info); }
    .stat-card .icon.bg-success   { background: var(--c-success-bg);   color: var(--c-success); }
    .stat-card .icon.bg-warning   { background: var(--c-warning-bg);   color: var(--c-warning); }
    .stat-card .icon.bg-danger    { background: var(--c-danger-bg);    color: var(--c-danger); }
    .stat-card .icon.bg-secondary { background: var(--c-secondary-bg); color: var(--c-secondary); }
    .stat-card .icon.bg-dark      { background: var(--c-dark-bg);      color: var(--c-dark); }

    .stat-card .h4 { font-size: 24px; font-weight: 800; color: var(--heading); letter-spacing: -.02em; }
    .stat-card .small { font-size: 13.5px; font-weight: 500; }

    /*================================================*/
    /* TABLE */
    /*================================================*/

    .table { color: var(--text); font-size: 14.5px; margin-bottom: 0; }

    .table thead { background: #FBF8F0; }

    .table thead th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .7px;
        color: var(--muted);
        font-weight: 700;
        border-bottom: 1px solid var(--border);
    }

    .table > :not(caption) > * > * {
        padding: 1rem 1.1rem;
        border-color: var(--border);
        vertical-align: middle;
    }

    .table-hover tbody tr { transition: var(--transition); }
    .table-hover tbody tr:hover { background: var(--primary-light); }

    .table a { color: var(--primary-dark); font-weight: 600; text-decoration: none; }
    .table a:hover { text-decoration: underline; }

    /*================================================*/
    /* BADGES */
    /*================================================*/

    .badge {
        font-weight: 600;
        font-size: 12px;
        letter-spacing: .3px;
        padding: .55em .9em;
        border-radius: 20px;
    }

    .badge.bg-primary   { background: var(--c-primary-bg) !important;   color: var(--c-primary) !important; }
    .badge.bg-info      { background: var(--c-info-bg) !important;      color: var(--c-info) !important; }
    .badge.bg-success   { background: var(--c-success-bg) !important;   color: var(--c-success) !important; }
    .badge.bg-warning   { background: var(--c-warning-bg) !important;   color: var(--c-warning) !important; }
    .badge.bg-danger    { background: var(--c-danger-bg) !important;    color: var(--c-danger) !important; }
    .badge.bg-secondary { background: var(--c-secondary-bg) !important; color: var(--c-secondary) !important; }
    .badge.bg-dark      { background: var(--c-dark-bg) !important;      color: var(--c-dark) !important; }

    /*================================================*/
    /* FORM */
    /*================================================*/

    .form-label { font-weight: 600; font-size: 14px; color: var(--heading); margin-bottom: 7px; }

    .form-control, .form-select {
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: .75rem 1rem;
        font-size: 14.5px;
        box-shadow: none;
        transition: var(--transition);
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 .2rem var(--shadow);
    }

    /*================================================*/
    /* BUTTON */
    /*================================================*/

    .btn-brand {
        background: var(--primary-grad);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        padding: .72rem 1.6rem;
        font-weight: 600;
        font-size: 14.5px;
        transition: var(--transition);
    }

    .btn-brand:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px var(--shadow);
    }

    .btn-outline-secondary {
        border-radius: var(--radius-md);
        font-size: 13.5px;
        font-weight: 600;
        border-color: var(--border);
    }

    .btn-outline-secondary:hover { background: var(--primary-light); border-color: var(--primary); color: var(--primary-dark); }

    /*================================================*/
    /* LIST GROUP */
    /*================================================*/

    .list-group-item {
        border-color: var(--border);
        padding: 15px 24px;
        font-size: 14.5px;
        transition: var(--transition);
    }

    .list-group-item strong { font-size: 15px; }
    .list-group-item .small { font-size: 13px; }

    .list-group-item:hover { background: #FCFAF3; }

    /*================================================*/
    /* CKEDITOR */
    /*================================================*/

    .ck-editor__editable_inline { min-height: 260px; font-size: 14.5px; }

    /*================================================*/
    /* MOBILE */
    /*================================================*/

    @media(max-width:991px) {
        .admin-sidebar { transform: translateX(-100%); transition: .35s; }
        .admin-sidebar.show { transform: translateX(0); }
        .admin-main { margin-left: 0; }
        .admin-content { padding: 20px; }
        body { font-size: 15px; }
    }
</style>


    @stack('styles')
</head>

<body>

    @include('admin.partials.sidebar')

    <div class="admin-main">
        <div class="admin-topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-light d-lg-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <h5 class="mb-0">@yield('title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i
                        class="far fa-globe me-1"></i>View Site</a>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle"
                        data-bs-toggle="dropdown">
                        <span class="me-2">{{ auth('admin')->user()->name }}</span>
                        <i class="far fa-circle-user fs-5"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.profile') }}"><i
                                    class="far fa-user me-2"></i>My Profile</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">@csrf
                                <button class="dropdown-item text-danger" type="submit"><i
                                        class="far fa-arrow-right-from-bracket me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="admin-content">
            @include('admin.partials.alerts')
            @yield('content')
        </div>
    </div>

    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.querySelector('.admin-sidebar').classList.toggle('show');
        });

        // DataTables on any table marked .datatable
        $(function() {
            $('.datatable').DataTable({
                pageLength: 25,
                order: [],
                lengthChange: false
            });
        });

        // CKEditor 5 on any textarea marked .ckeditor
        document.querySelectorAll('textarea.ckeditor').forEach(function(el) {
            ClassicEditor.create(el).catch(function(e) {
                console.error(e);
            });
        });

        // Confirm before destructive actions
        document.querySelectorAll('form[data-confirm]').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                if (!window.confirm(form.getAttribute('data-confirm'))) {
                    e.preventDefault();
                }
            });
        });

        // Generic repeater: add / remove rows
        document.querySelectorAll('[data-repeater]').forEach(function(wrap) {
            var list = wrap.querySelector('[data-repeater-list]');
            var tpl = wrap.querySelector('template');

            wrap.querySelector('[data-repeater-add]')?.addEventListener('click', function() {
                var index = list.querySelectorAll('.repeater-row').length;
                var html = tpl.innerHTML.replace(/__INDEX__/g, index);
                list.insertAdjacentHTML('beforeend', html);
            });

            list.addEventListener('click', function(e) {
                var btn = e.target.closest('[data-repeater-remove]');
                if (btn) {
                    btn.closest('.repeater-row').remove();
                }
            });
        });

        // Image preview on file inputs
        document.querySelectorAll('input[type=file][data-preview]').forEach(function(input) {
            input.addEventListener('change', function() {
                var target = document.querySelector(input.getAttribute('data-preview'));
                if (target && input.files[0]) {
                    target.src = URL.createObjectURL(input.files[0]);
                    target.classList.remove('d-none');
                }
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
