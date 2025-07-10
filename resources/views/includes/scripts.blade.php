{{-- <script src='{{ asset('js/vendor/all_plugins.js') }}'></script> --}}
{{-- <script src="{{ asset('admin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin/js/demo/datatables-demo.js') }}"></script> --}}

{{-- <script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/form-validator.min.js') }}"></script> --}}
{{-- <script src="{{ asset('js/contact-form-script.js') }}"></script> --}}
{{-- <script src="{{ asset('js/aos.js') }}"></script>
<script src="{{ asset('js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('js/jquery.appear.js') }}"></script>
<script src="{{ asset('js/odometer.min.js') }}"></script>
<script src="{{ asset('js/fslightbox.js') }}"></script>
<script src="{{ asset('js/tweenmax.min.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/rte.js') }}"></script>
<script src="{{ asset('js/sweetalert2@11.js') }}"></script>
 --}}




<!-- Local JS -->
<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/uikit.min.js') }}"></script>
<script src="{{ asset('assets/js/simplebar.js') }}"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>
<script src="{{ asset('assets/js/toastr.min.js') }}"></script>
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
{{-- <script src="{{ asset('assets/js/posts.js') }}"></script> --}}
<!-- Ionicons -->
{{-- <script src="{{ asset('assets/js/ionicons.esm.js') }}"></script>
<script src="{{ asset('assets/js/ionicons.js') }}"></script> --}}
<!-- Ionicons -->
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

<!-- Dark mode -->
<script>
    // initialize select2
    $(document).ready(function() {
        $('.select2').select2();
    });

    // // On page load or when changing themes, best to add inline in `head` to avoid FOUC
    // if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia(
    //         '(prefers-color-scheme: dark)').matches)) {
    //     document.documentElement.classList.add('dark')
    // } else {
    //     document.documentElement.classList.remove('dark')
    // }

    // // Whenever the user explicitly chooses light mode
    // localStorage.theme = 'light'

    // // Whenever the user explicitly chooses dark mode
    // localStorage.theme = 'dark'

    // // Whenever the user explicitly chooses to respect the OS preference
    // localStorage.removeItem('theme')
</script>


<script>
    $(document).ready(function() {
        $(document).ajaxStart(function() {
            $('#global-loader').fadeIn();
        });
        $(document).ajaxStop(function() {
            $('#global-loader').fadeOut();
        });

        refreshTextEditor();
        // loadSwiperJs();
    });

    function refreshTextEditor() {
        RTE_DefaultConfig.url_base = 'richtexteditor'
        var editorConfig = {
            tabSpaces: "&nbsp;&nbsp;&nbsp;"
        };
        // var editor1 = new RichTextEditor(".rte", editor1cfg);
        document.querySelectorAll("textarea.rte").forEach(function(el) {
            new RichTextEditor(el, editorConfig);
        });
    }

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            const btn = event.target.closest('button');
            btn.setAttribute('title', 'Copied!');
            btn.classList.add('btn-success');
            setTimeout(() => {
                btn.setAttribute('title', 'Copy Link');
                btn.classList.remove('btn-success');
            }, 2000);
        });
    }

    $('#newsletter-form').submit(function(e) {
        e.preventDefault();
        let email = $('#newsletter-email').val();

        $.ajax({
            url: "{{ route('newsletter.subscribe') }}",
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
            data: {
                email: email
            },
            success: function(response) {
                showAlert('success', null, response.message);
                $('#newsletter-email').val('');
            },
            error: function(xhr) {
                let errorMessage = 'Something went wrong. Please try again.';

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }

                showAlert('error', null, errorMessage);
            }
        });
    });

    function showToast(message, status = 'error') {
        toastr.options = {
            "positionClass": "toast-top-right",
            "timeOut": "3000",
        };

        if (status === 'success') {
            toastr.success(message);
        } else if (status === 'warning') {
            toastr.warning(message);
        } else {
            toastr.error(message);
        }
    }
</script>
