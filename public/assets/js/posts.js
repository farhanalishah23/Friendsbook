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

$(document).on("click", ".comment-toggle", function () {
    let postId = $(this).data("post-id");
    $(`.comments-container-${postId}`).toggleClass("hidden");
});

$(document).on("click", ".like-button", function () {
    const postId = $(this).data("post-id");
    $.post(
        `/posts/${postId}/like`,
        { _token: $('meta[name="csrf-token"]').attr("content") },
        function (response) {
            $(`.like-count-${postId}`).text(response.likes_count);
            const icon = button.querySelector("ion-icon");
            if (response.liked) {
                icon.setAttribute("name", "thumbs-up");
                button.classList.remove("text-gray-500", "bg-gray-100");
                button.classList.add("text-blue-500", "bg-blue-100");
            } else {
                icon.setAttribute("name", "thumbs-up-outline");
                button.classList.remove("text-blue-500", "bg-blue-100");
                button.classList.add("text-gray-500", "bg-gray-100");
            }
        }
    );
});

$(document).on("submit", ".add-comment-form", function (e) {
    e.preventDefault();
    const postId = $(this).data("post-id");
    const input = $(this).find('input[name="comment"]');
    const comment = input.val();

    if (!comment.trim()) return;

    $.post(
        `/posts/${postId}/comment`,
        {
            _token: $('meta[name="csrf-token"]').attr("content"),
            comment: comment,
        },
        function (res) {
            $(`.comments-container-${postId} .space-y-3`).append(
                res.comment_html
            );
            input.val("");
        }
    );
});

$(document).on("click", ".show-all-comments", function () {
    const url = $(this).data("url");

    $.get(url, function (res) {
        $("#all-comments-content").html(res.html);
        UIkit.modal("#all-comments-modal").show();
    });
});

$(document).on("click", ".load-more-comments", function () {
    let btn = $(this);
    let url = btn.data("url");
    let postId = btn.data("post-id");

    $.get(url, function (response) {
        $("#full-comments-list-" + postId).append(
            $(response.html)
                .find("#full-comments-list-" + postId)
                .html()
        );

        if (!response.hasMorePages) {
            btn.remove();
        } else {
            btn.data("url", response.nextPageUrl);
        }
    });
});

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".share-button").forEach((button) => {
        button.addEventListener("click", function () {
            const url = this.dataset.postUrl;

            // Try native share (on mobile)
            if (navigator.share) {
                navigator
                    .share({
                        title: "Check this post!",
                        url: url,
                    })
                    .catch(console.error);
            } else {
                // Fallback: copy to clipboard
                navigator.clipboard.writeText(url).then(() => {
                    UIkit.notification({
                        message: "Link copied to clipboard!",
                        status: "primary",
                        timeout: 2000,
                    });
                });
            }
        });
    });
});
