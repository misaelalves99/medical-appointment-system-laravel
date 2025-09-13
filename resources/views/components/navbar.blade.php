<!-- resources/views/components/navbar.blade.php -->

@push('styles')
    @vite(['resources/css/components/navbar.css'])
@endpush

<nav class="navbar" role="navigation" aria-label="Navegação principal">
    <a href="{{ url('/') }}" class="navbarLogo" aria-label="Página inicial">
        Medical
    </a>

    <button class="navbarToggle" id="navbarToggle" aria-label="Abrir menu">
        ☰
    </button>

    <div class="navbarLinks" id="navbarLinks">
        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'activeLink' : '' }}">Home</a>
        <a href="{{ url('/patients') }}" class="{{ request()->is('patients*') ? 'activeLink' : '' }}">Pacientes</a>
        <a href="{{ url('/doctors') }}" class="{{ request()->is('doctors*') ? 'activeLink' : '' }}">Médicos</a>
        <a href="{{ url('/specialties') }}" class="{{ request()->is('specialties*') ? 'activeLink' : '' }}">Especialidades</a>
        <a href="{{ url('/appointments') }}" class="{{ request()->is('appointments*') ? 'activeLink' : '' }}">Consultas</a>
    </div>
</nav>

@push('scripts')
<script>
    const toggleButton = document.getElementById('navbarToggle');
    const navbarLinks = document.getElementById('navbarLinks');

    toggleButton.addEventListener('click', () => {
        const expanded = toggleButton.getAttribute('aria-expanded') === 'true' || false;
        toggleButton.setAttribute('aria-expanded', !expanded);
        toggleButton.setAttribute('aria-label', !expanded ? 'Fechar menu' : 'Abrir menu');
        navbarLinks.classList.toggle('active');
    });
</script>
@endpush
