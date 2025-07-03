let editingPostId = null;

$(document).on("click", ".edit-post", function (e) {
    e.preventDefault();
    editingPostId = $(this).data("post-id");
    let content = $(this).data("content");

    $("#edit-post-content").val(content);
    UIkit.modal("#edit-post-modal").show();

    // hide dropdown if open
    $(`#post-options-${editingPostId}`).removeClass("uk-open").hide();
});

$("#update-post-btn").on("click", function () {
    const content = $("#edit-post-content").val().trim();

    if (!content) {
        showToast("Content cannot be empty.");
        return;
    }

    $.ajax({
        url: `/posts/${editingPostId}`,
        method: "PUT",
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
            content,
        },
        success: function (res) {
            if (res.success) {
                // ✅ Update content in DOM
                $(`.post-content-${editingPostId}`).text(content);

                // Also update the data-content on edit button (optional)
                $(`.edit-post[data-post-id="${editingPostId}"]`).data(
                    "content",
                    content
                );

                UIkit.modal("#edit-post-modal").hide();
                showToast("Post updated successfully.", "success");
            } else {
                showToast("Failed to update post.");
            }
        },
        error: function () {
            showToast("An error occurred while updating the post.");
        },
    });
});

$(document).on("click", ".edit-post-btn", function (e) {
    e.preventDefault();

    // Hide any open dropdowns
    UIkit.dropdown($(".uk-open")[0])?.hide(); // This closes the open dropdown

    // Get post ID and content
    const postId = $(this).data("post-id");
    const postContent = $(this).data("content");

    // Set modal values
    $("#edit-post-content").val(postContent);
    $("#update-post-btn").data("post-id", postId);

    // Show the edit modal
    UIkit.modal("#edit-post-modal").show();
});

$(document).on("click", ".like-button", function () {
    const postId = $(this).data("post-id");
    $.post(`/posts/${postId}/like`, {}, function (res) {
        if (res.success) {
            $(`.like-count-${postId}`).text(res.likes);
        }
    });
});

$(document).on("click", ".comment-toggle", function () {
    const postId = $(this).data("post-id");
    $(`.comments-container-${postId}`).toggleClass("hidden");
});

$(document).on("submit", ".add-comment-form", function (e) {
    e.preventDefault();
    const postId = $(this).data("post-id");
    const comment = $(this).find('input[name="comment"]').val();
    const form = $(this);

    $.post(
        `/posts/${postId}/comment`,
        {
            comment,
        },
        function (res) {
            if (res.success) {
                form.prev(".space-y-3").append(`
                    <div class="flex gap-2 items-start">
                        <img src="{{ getUserProfileImage(auth()->user(), 'profile_image') }}" class="w-6 h-6 rounded-full">
                        <div>
                            <div class="font-medium text-black dark:text-white">{{ auth()->user()->name }}</div>
                            <div>${res.comment.body}</div>
                        </div>
                    </div>
                `);
                form.find('input[name="comment"]').val("");
            }
        }
    );
});

$(document).on("click", ".delete-post", function (e) {
    e.preventDefault();
    let postId = $(this).data("post-id");
    if (!confirm("Are you sure you want to delete this post?")) return;

    $.ajax({
        url: `/posts/${postId}`,
        method: "DELETE",
        data: {},
        success: function (res) {
            if (res.success) {
                $(`#post-${postId}`).remove();
                showToast("Post deleted", "success");
            } else {
                showToast("Delete failed");
            }
        },
        error: () => showToast("Error deleting post."),
    });
});
