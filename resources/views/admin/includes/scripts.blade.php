<!-- Bootstrap core JavaScript -->
<script src="{{ asset('admin/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- Core plugin JavaScript -->
<script src="{{ asset('admin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

<!-- Custom scripts for all pages -->
<script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>

<!-- Page level plugins -->
<script src="{{ asset('admin/vendor/chart.js/Chart.min.js') }}"></script>

<!-- Page level custom scripts -->
<script src="{{ asset('admin/js/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('admin/js/demo/chart-pie-demo.js') }}"></script>
<script src="{{ asset('admin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin/js/demo/datatables-demo.js') }}"></script>

<script src="{{ asset('js/rte.js') }}"></script>
<script src="{{ asset('js/sweetalert2@11.js') }}"></script>



<script>
    $(document).ready(function() {
        $(document).ajaxStart(function() {
            $('#global-loader').fadeIn();
        });
        $(document).ajaxStop(function() {
            $('#global-loader').fadeOut();
        });

        refreshTextEditor();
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

    function showAlert(type, title, message, options = {}) {
        const defaultOptions = {
            confirmButtonColor: type === 'success' ? '#3085d6' : '#d33',
            confirmButtonText: type === 'success' ? 'OK' : 'Close'
        };

        const finalOptions = {
            ...defaultOptions,
            ...options
        };

        Swal.fire({
            icon: type,
            title: title,
            html: message,
            ...finalOptions
        });
    }
</script>
