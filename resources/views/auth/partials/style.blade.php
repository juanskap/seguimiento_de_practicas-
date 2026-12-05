{{-- Estilos de las pantallas de autenticación. --}}
<style>
    /* Fondo y estructura de la pantalla de acceso. */
    body.auth-page {
        min-height: 100vh;
        background:
            radial-gradient(1000px 420px at 8% -8%, rgba(37, 99, 235, .22), transparent 62%),
            radial-gradient(820px 420px at 100% 0%, rgba(13, 148, 136, .20), transparent 60%),
            radial-gradient(700px 380px at 50% 110%, rgba(99, 102, 241, .14), transparent 65%),
            linear-gradient(160deg, #eef4fb 0%, #f8fafc 48%, #edf8f4 100%);
        background-attachment: fixed;
    }

    .auth-shell {
        min-height: calc(100vh - 2rem);
        display: flex;
        align-items: center;
    }

    /* Marca institucional. */
    .auth-brand { margin-bottom: 1.5rem; }

    .auth-logo {
        height: 56px;
        width: auto;
        object-fit: contain;
        filter: drop-shadow(0 6px 12px rgba(15, 23, 42, .12));
    }

    /* Tarjeta del formulario. */
    .auth-card {
        border: 0;
        border-radius: 1.25rem;
        overflow: hidden;
        background: rgba(255, 255, 255, .96);
        box-shadow: 0 1.5rem 3.5rem rgba(15, 23, 42, .14);
        backdrop-filter: blur(8px);
    }

    .auth-card .card-header {
        position: relative;
        border-bottom: 0;
        padding: 1.5rem;
        background: linear-gradient(135deg, #14324f 0%, #1f4e79 52%, #1e6f67 100%);
    }

    .auth-card .card-header::after {
        content: '';
        position: absolute;
        inset: auto 0 0;
        height: 4px;
        background: linear-gradient(90deg, #f59e0b, #22c55e);
        opacity: .85;
    }

    .auth-card .card-body { padding: 2rem; }

    /* Campos y botones del formulario. */
    .auth-card .form-control {
        border-color: #d7e0ea;
        border-radius: .65rem;
        padding: .7rem .9rem;
    }

    .auth-card .form-control:focus {
        border-color: #2f6f9f;
        box-shadow: 0 0 0 .2rem rgba(47, 111, 159, .15);
    }

    .auth-card .input-group > .form-control { border-radius: 0; }

    .auth-card .input-group > .input-group-text:first-child {
        border-color: #d7e0ea;
        border-radius: .65rem 0 0 .65rem;
        background: #f8fafc;
        color: #1f4e79;
    }

    .auth-card .auth-toggle {
        border-color: #d7e0ea;
        border-radius: 0 .65rem .65rem 0;
        background: #fff;
        color: #1f4e79;
    }

    .auth-card .auth-toggle:hover {
        background: #eef4fb;
        color: #1e6f67;
    }

    .auth-card .form-select:focus {
        border-color: #2f6f9f;
        box-shadow: 0 0 0 .2rem rgba(47, 111, 159, .15);
    }

    .auth-card .form-check-input:checked {
        background-color: #1e6f67;
        border-color: #1e6f67;
    }

    .auth-btn {
        border: 0;
        border-radius: .7rem;
        padding: .75rem 1rem;
        font-weight: 600;
        background: linear-gradient(135deg, #1f4e79, #1e6f67);
        box-shadow: 0 .5rem 1.2rem rgba(31, 78, 121, .22);
    }

    .auth-btn:hover { filter: brightness(1.05); }

    .auth-links a {
        color: #1f4e79;
        font-weight: 600;
        text-decoration: none;
    }

    .auth-links a:hover { text-decoration: underline; }

    .auth-footer { color: #64748b; }

    /* Ajustes para pantallas pequeñas. */
    @media (max-width: 575.98px) {
        .auth-shell { min-height: auto; padding: 2rem 0; }
        .auth-card .card-body { padding: 1.5rem; }
    }
</style>
