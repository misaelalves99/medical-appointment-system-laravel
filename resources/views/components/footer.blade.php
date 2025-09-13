<!-- resources/views/components/footer.blade.php -->

@push('styles')
    @vite(['resources/css/components/footer.css'])
@endpush

<footer class="footer">
    MedicalAppointmentSystem &copy; {{ date('Y') }}
</footer>

