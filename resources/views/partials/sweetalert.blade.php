{{--
    Partial SweetAlert2 Global (resources/views/partials/sweetalert.blade.php)
    --------------------------------------------------------------------------
    Menyediakan:
    1. Library SweetAlert2 (CDN) dengan styling selaras tema Restoran Rasa Nusantara
    2. Toast otomatis untuk session('success')
    3. Dialog otomatis untuk session('error') & error validasi ($errors)
    4. Interceptor konfirmasi otomatis untuk form dengan atribut `data-confirm`
--}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function () {
        if (typeof Swal === 'undefined') return;

        // Preset toast notifikasi ringan di pojok kanan atas
        const SwalToast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            background: '#FFFFFF',
            color: '#1F1B18',
            customClass: {
                popup: 'swal-rn-toast'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        window.SwalToast = SwalToast;

        // Flash message sukses -> toast ringkas
        @if(session('success'))
            SwalToast.fire({
                icon: 'success',
                title: @json(session('success'))
            });
        @endif

        // Flash message error / peringatan -> dialog peringatan
        @if(session('error'))
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: @json(session('error')),
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#1B5E3F',
                background: '#FFFFFF',
                color: '#211B16',
                customClass: {
                    popup: 'swal-rn-popup',
                    confirmButton: 'swal-rn-btn'
                }
            });
        @endif

        // Error validasi form -> dialog ringkas daftar pesan
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Periksa kembali data Anda',
                html: '<ul class="text-start mb-0 ps-3" style="font-size:0.9rem;line-height:1.6;">' +
                    @json($errors->all()).map(function (msg) {
                        const div = document.createElement('div');
                        div.textContent = msg;
                        return '<li>' + div.innerHTML + '</li>';
                    }).join('') +
                    '</ul>',
                confirmButtonText: 'Perbaiki',
                confirmButtonColor: '#1B5E3F',
                background: '#FFFFFF',
                color: '#211B16',
                customClass: {
                    popup: 'swal-rn-popup',
                    confirmButton: 'swal-rn-btn'
                }
            });
        @endif

        // Interceptor konfirmasi untuk semua form yang memakai atribut data-confirm
        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (!form.hasAttribute('data-confirm')) return;
            if (form.dataset.swalConfirmed === 'true') return;

            event.preventDefault();

            const title = form.getAttribute('data-confirm-title') || 'Konfirmasi tindakan';
            const text = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan?';
            const confirmText = form.getAttribute('data-confirm-btn') || 'Ya, Lanjutkan';
            const cancelText = form.getAttribute('data-confirm-cancel') || 'Batal';
            const icon = form.getAttribute('data-confirm-icon') || 'warning';
            const isDanger = form.getAttribute('data-confirm-style') !== 'primary';

            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                showCancelButton: true,
                confirmButtonText: confirmText,
                cancelButtonText: cancelText,
                confirmButtonColor: isDanger ? '#B9382C' : '#1B5E3F',
                cancelButtonColor: '#65584C',
                reverseButtons: true,
                focusCancel: true,
                background: '#FFFFFF',
                color: '#211B16',
                customClass: {
                    popup: 'swal-rn-popup',
                    confirmButton: 'swal-rn-btn',
                    cancelButton: 'swal-rn-btn'
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.dataset.swalConfirmed = 'true';
                    form.submit();
                }
            });
        });
    })();
</script>
