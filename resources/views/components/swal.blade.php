{{-- SweetAlert2 + Reusable swal.js Utilities --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/swal.js') }}"></script>

{{-- Auto-Trigger Flash Messages --}}
@if (session('success'))
    <script>
        showSuccess("{{ session('success') }}");
    </script>
@endif

@if (session('error'))
    <script>
        showError("{{ session('error') }}");
    </script>
@endif

@if (session('warning'))
    <script>
        showWarning("{{ session('warning') }}");
    </script>
@endif

@if (session('info'))
    <script>
        showInfo("{{ session('info') }}");
    </script>
@endif
