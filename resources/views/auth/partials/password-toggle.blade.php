{{-- Script reutilizable para mostrar u ocultar campos de contraseña. --}}
<script>
    {{-- Alterna el tipo de input y el icono del botón. --}}
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
            const target = document.querySelector(button.dataset.togglePassword);
            if (!target) {
                return;
            }

            button.addEventListener('click', function () {
                const visible = target.type === 'password';
                target.type = visible ? 'text' : 'password';

                const icon = button.querySelector('i');
                if (icon) {
                    icon.className = visible ? 'bi bi-eye-slash' : 'bi bi-eye';
                }

                const label = visible ? 'Ocultar contraseña' : 'Mostrar contraseña';
                button.setAttribute('aria-label', label);
                button.setAttribute('title', label);
            });
        });
    });
</script>
