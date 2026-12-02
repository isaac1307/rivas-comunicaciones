{{-- Tokens de transición sobrios y precisos (200ms). Sin animaciones constantes. --}}
<style>
    :root {
        --ease-out: cubic-bezier(0.23, 1, 0.32, 1);
        --ease-drawer: cubic-bezier(0.32, 0.72, 0, 1);
        --duration-ui: 200ms;
    }

    .btn {
        transition:
            color var(--duration-ui) ease,
            background-color var(--duration-ui) ease,
            border-color var(--duration-ui) ease,
            box-shadow var(--duration-ui) ease;
        -webkit-tap-highlight-color: transparent;
    }

    /* Estado de conexión RIVAS Green (#8BC53F) — estático, sin parpadeo constante */
    .status-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 9999px;
        background-color: #8BC53F;
        flex-shrink: 0;
    }

    .dropdown-menu {
        transition: opacity 160ms var(--ease-out);
    }

    .collapsing {
        transition: height 220ms var(--ease-out);
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            transition-duration: 0.01ms !important;
            animation-duration: 0.01ms !important;
        }
    }
</style>
