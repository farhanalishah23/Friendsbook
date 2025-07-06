@section('title', __('messages.site.title', ['title' => __('messages.notifications')]))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/ad-post.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/custom/notification.css') }}"> --}}
    <style>
        .mark-as-read:hover {
            text-decoration: underline !important;
        }

        .read-notification {
            background-color: #f1f1f1 !important;
            border-right: 5px solid #4caf50 !important;
        }

        #notifications-container {
            max-height: 500px;
            overflow-y: auto;
            overflow-x: hidden;
        }
    </style>
@endpush

<section class="adpost-part">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="adpost-card pb-3">
                    <div class="adpost-title d-flex justify-content-between">
                        <h3>@lang('messages.notifications')</h3>
                        <a href="javascript:void(0);" id="markAllAsRead" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-check-double fa-sm text-white-50"></i> @lang('messages.mark_all_as_read')
                        </a>
                    </div>
                    <div id="notifications-container" class="list-group">
                        <!-- Notifications will be appended here -->
                    </div>
                    <div class="text-center">
                        <button id="load-more-btn" class="btn btn-primary mt-3 d-none" onclick="loadMoreNotifications()">
                            @lang('messages.load_more')
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        let page = 1;

        function loadMoreNotifications() {
            var button = $('#load-more-btn');

            $.ajax({
                url: "{{ route('seller.loadmoreNotifications') }}",
                method: "GET",
                data: {
                    page: page
                },
                beforeSend: function() {
                    button.html('Loading...').prop('disabled', true);
                },
                success: function(data) {
                    let container = $('#notifications-container');
                    container.append(data.html);
                    page++;

                    if (data.hasMore) {
                        $('#load-more-btn').removeClass('d-none');
                    } else {
                        $('#load-more-btn').addClass('d-none');
                    }
                },
                error: function(xhr) {
                    showAlert('error', null, 'Failed to load notifications');
                },
                complete: function() {
                    button.text('Load More').prop('disabled', false);
                }
            });
        }

        // Load first page on page load
        $(document).ready(function() {
            loadMoreNotifications();
        });

        $(document).on('click', '.mark-as-read', function(e) {
            e.preventDefault();
            const id = $(this).data('id');

            $.ajax({
                url: "{{ route('markNotificationAsRead') }}",
                method: "POST",
                data: {
                    id: id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                success: function(response) {
                    if (response.status === 'success') {
                        // $('a[data-id="' + id + '"]').closest('.list-group-item').fadeOut();
                        $('a[data-id="' + id + '"]').closest('.list-group-item').addClass(
                            'read-notification');
                        $('a[data-id="' + id + '"]').addClass('d-none');
                    }
                },
                error: function(xhr) {
                    showAlert('error', null, 'Failed to mark notification as read');
                }
            });

        });

        function showTextDetails(text) {
            showAlert('', 'Info', text);
        }

        $('#markAllAsRead').click(function() {
            if (confirm('Are you sure you want to mark all notifications as read?')) {
                $.ajax({
                    url: '{{ route('markAllNotificationsAsRead') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        showAlert('success', null, response.message);
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    },
                    error: function(xhr) {
                        let errorMessage = 'Something went wrong. Please try again.';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        showAlert('error', null, errorMessage);
                    }
                });
            }
        });
    </script>
@endpush
