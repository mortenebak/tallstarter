<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    window.showAlert = ({ type, message }) => {
        if (typeof Swal === 'undefined') {
            return;
        }

        Swal.fire({
            icon: type,
            title: message,
            toast: true,
            position: 'top-end',
            timer: 3000,
            showConfirmButton: false,
        });
    };

    document.addEventListener('livewire:init', () => {
        Livewire.on('alert', (event) => window.showAlert(event));
    });
</script>
