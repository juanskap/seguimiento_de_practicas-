{{-- Estilos globales del layout: navegación, tarjetas, formularios y pie de página. --}}
<style>
    /* Estilos base del documento. */
    body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        color: #1f2937;
        background:
            radial-gradient(900px 380px at 0% -10%, rgba(37, 99, 235, .10), transparent 60%),
            radial-gradient(760px 360px at 100% 0%, rgba(13, 148, 136, .10), transparent 60%),
            linear-gradient(180deg, #f5f8fc 0%, #f8fafc 55%, #eef8f5 100%);
        background-attachment: fixed;
    }

    main.app-content { flex: 1 0 auto; }

    /* Barra de navegación principal. */
    .app-navbar {
        background: linear-gradient(135deg, #14324f 0%, #1f4e79 52%, #1e6f67 100%);
        box-shadow: 0 .6rem 1.5rem rgba(15, 23, 42, .18);
    }

    .app-navbar .navbar-brand {
        font-weight: 600;
        letter-spacing: .2px;
    }

    .app-navbar .navbar-brand img {
        height: 34px;
        filter: drop-shadow(0 2px 6px rgba(0, 0, 0, .25));
    }

    .app-navbar .nav-link {
        display: flex;
        align-items: center;
        gap: .4rem;
        padding: .5rem .75rem;
        border-radius: .6rem;
        color: rgba(255, 255, 255, .88);
        transition: background .15s ease, color .15s ease;
    }

    .app-navbar .nav-link:hover,
    .app-navbar .nav-link:focus {
        color: #fff;
        background: rgba(255, 255, 255, .13);
    }

    .app-navbar .nav-link i { font-size: 1.05rem; }

    .app-navbar .nav-link.active {
        color: #fff;
        background: rgba(255, 255, 255, .18);
        font-weight: 600;
    }

    /* Migas de pan. */
    .app-breadcrumb-wrap { margin-bottom: 1.25rem; }

    .app-breadcrumb {
        background: rgba(255, 255, 255, .72);
        border: 1px solid rgba(15, 23, 42, .06);
        border-radius: .75rem;
        padding: .5rem .85rem;
        margin-bottom: 0;
        font-size: .85rem;
        box-shadow: 0 .35rem 1rem rgba(15, 23, 42, .04);
    }

    .app-breadcrumb a {
        color: #1f4e79;
        font-weight: 600;
        text-decoration: none;
    }

    .app-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
        content: '›';
        color: #94a3b8;
    }

    body.auth-page .app-breadcrumb-wrap { display: none; }

    /* Menú desplegable del usuario. */
    .app-navbar .dropdown-menu {
        border: 0;
        border-radius: .85rem;
        box-shadow: 0 1rem 2.5rem rgba(15, 23, 42, .16);
        padding: .5rem;
    }

    .app-navbar .dropdown-item {
        border-radius: .55rem;
        padding: .5rem .75rem;
    }

    .app-navbar .dropdown-item i {
        color: #1f4e79;
        margin-right: .35rem;
    }

    .app-content { padding-top: 2rem; padding-bottom: 3rem; }

    /* Tarjetas y botones. */
    .card {
        border: 0;
        border-radius: 1rem;
        box-shadow: 0 .75rem 2rem rgba(15, 23, 42, .07);
    }

    .card-header {
        border-bottom: 1px solid rgba(15, 23, 42, .06);
        background: rgba(248, 250, 252, .8);
    }

    .btn { border-radius: .6rem; }

    .btn-primary {
        border: 0;
        background: linear-gradient(135deg, #1f4e79, #1e6f67);
        box-shadow: 0 .45rem 1.1rem rgba(31, 78, 121, .2);
    }

    .btn-primary:hover,
    .btn-primary:focus {
        filter: brightness(1.05);
        background: linear-gradient(135deg, #1f4e79, #1e6f67);
    }

    .btn-outline-primary {
        color: #1f4e79;
        border-color: #1f4e79;
    }

    .btn-outline-primary:hover {
        background: #1f4e79;
        border-color: #1f4e79;
    }

    /* Campos de formulario. */
    .form-control,
    .form-select {
        border-color: #d7e0ea;
        border-radius: .6rem;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #2f6f9f;
        box-shadow: 0 0 0 .2rem rgba(47, 111, 159, .15);
    }

    /* Tablas. */
    .table > :not(caption) > * > * { padding: .7rem .75rem; }

    .table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        border-bottom: 1px solid #e2e8f0;
    }

    /* Alertas, insignias y barras de progreso. */
    .alert,
    .badge { border-radius: .75rem; }

    .progress { border-radius: 1rem; }

    /* Pie de página. */
    .app-footer {
        color: #64748b;
        background: rgba(255, 255, 255, .55);
        border-top: 1px solid rgba(15, 23, 42, .06);
        font-size: .85rem;
    }

    .app-footer a {
        color: #1f4e79;
        font-weight: 600;
        text-decoration: none;
    }

    body.auth-page .app-footer { display: none; }
</style>
