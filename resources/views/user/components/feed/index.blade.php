<div id="feed-container">
    @foreach ($posts as $post)
        @include('user.components.timeline-post', ['post' => $post])
    @endforeach
</div>

<!-- Placeholder for loading -->
<div id="loading-placeholder" style="display: none">
    @include('user.components.timeline-placeholder')
</div>

@push('scripts')
    <script>
        let offset = 10;
        let loading = false;
        let hasMore = true;

        function loadMorePosts() {
            if (loading || !hasMore) return;

            loading = true;
            $('#loading-placeholder').show();

            $.ajax({
                url: '/feed/load-more',
                type: 'GET',
                data: {
                    offset: offset
                },
                success: function(response) {
                    if (response.html) {
                        $('#feed-container').append(response.html);
                        offset += 10;
                        hasMore = response.has_more;
                    } else {
                        hasMore = false;
                    }
                },
                error: function() {
                    console.error('Failed to load more posts.');
                },
                complete: function() {
                    loading = false;
                    $('#loading-placeholder').hide();
                }
            });
        }

        $(window).on('scroll', function() {
            if ($(window).scrollTop() + window.innerHeight >= document.body.scrollHeight - 300) {
                loadMorePosts();
            }
        });
    </script>
@endpush
