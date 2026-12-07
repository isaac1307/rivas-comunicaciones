{{-- Transiciones discretas de interfaz --}}
<style>
    :root {
        --ease-out: cubic-bezier(0.22, 1, 0.36, 1);
        --duration-ui: 180ms;
    }

    .btn {
        transition:
            color var(--duration-ui) ease,
            background-color var(--duration-ui) ease,
            border-color var(--duration-ui) ease,
            box-shadow var(--duration-ui) ease;
        -webkit-tap-highlight-color: transparent;
    }

    .dropdown-menu {
        transition: opacity 150ms var(--ease-out);
    }

    .collapsing {
        transition: height 200ms var(--ease-out);
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            transition-duration: 0.01ms !important;
            animation-duration: 0.01ms !important;
        }
    }
</style>
