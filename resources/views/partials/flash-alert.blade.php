@if (session()->has('alert'))
    <script>
        window.showAlert(@js(session('alert')));
    </script>
@endif
