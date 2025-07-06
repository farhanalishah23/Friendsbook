let editingPostId = null;

$(document).on("click", ".edit-post", function () {
    const postId = $(this).data("post-id");

    // Optional: pre-fill textarea if needed
    const content = $(this).data("content");
    if (content !== undefined) {
        $(`#edit-post-content-${postId}`).val(content);
    }

    // ✅ Close the UK dropdown manually
    const dropdownId = `#post-options-${postId}`;
    UIkit.dropdown(dropdownId).hide(0); // hide immediately
});

$(document).on("click", ".update-post-btn", function () {
    const postId = $(this).data("post-id");
    const modalId = `#edit-post-modal-${postId}`;
    const textareaId = `#edit-post-content-${postId}`;
    const content = $(textareaId).val().trim();

    if (!content) {
        showToast("Content cannot be empty.");
        return;
    }

    $.ajax({
        url: `/posts/${postId}`,
        method: "PUT",
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
            content,
        },
        success: function (res) {
            if (res.success) {
                // ✅ Update post content in DOM
                $(`.post-content-${postId}`).text(content);

                // Optional: update data-content on the edit button
                $(`.edit-post[data-post-id="${postId}"]`).data(
                    "content",
                    content
                );

                // Hide modal
                UIkit.modal(modalId).hide();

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
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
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
    const postId = $(this).data("post-id");
    const url = $(this).data("url");
    const container = $(`#all-comments-content-${postId}`);
    const modal = UIkit.modal(`#all-comments-modal-${postId}`);

    // Show loading UI
    container.html(`
        <div class="text-center py-4 text-gray-500 dark:text-white/70">
            <span uk-spinner="ratio: 1"></span> Loading comments...
        </div>
    `);

    // Show modal immediately
    modal.show();

    // Fetch full comments
    $.get(url, function (res) {
        if (res.html) {
            container.html(res.html); // Make sure controller returns JSON
        } else {
            container.html(
                '<div class="text-red-500">No comments found.</div>'
            );
        }
    }).fail(function () {
        container.html(
            '<div class="text-red-500">Failed to load comments. Please try again later.</div>'
        );
    });
});

$(document).on("click", ".load-more-comments", function () {
    const btn = $(this);
    const url = btn.data("url");
    const postId = btn.data("post-id");
    const listContainer = $(`#full-comments-list-${postId}`);

    btn.prop("disabled", true).text("Loading...");

    $.get(url, function (res) {
        if (res.html) {
            listContainer.append(
                $(res.html).find(`#full-comments-list-${postId}`).html()
            );
        }

        if (res.hasMorePages && res.nextPageUrl) {
            btn.data("url", res.nextPageUrl)
                .text("Load more comments")
                .prop("disabled", false);
        } else {
            btn.remove(); // No more pages
        }
    }).fail(function () {
        showToast("Failed to load more comments.");
        btn.text("Load more comments").prop("disabled", false);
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

// Tip send button click handler
$(document).on("click", ".send-tip-button", function () {
    var postId = $(this).data("post-id");
    var userId = $(this).data("user-id");
    var amount = parseFloat($("#tip-amount-" + postId).val());
    var balanceEl = $("#user-balance-" + postId);

    if (!amount || amount <= 0) {
        showToast("Enter a valid amount.", "error");
        return;
    }

    $.ajax({
        url: `/posts/${postId}/tip`,
        type: "POST",
        data: {
            amount: amount,
            user_id: userId,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            if (response.success) {
                showToast(response.message, "success");
                balanceEl.text(parseFloat(response.new_balance).toFixed(2));
                $("#tip-amount-" + postId).val("");
                UIkit.modal(`#tip-modal-${postId}`).hide(); // Close modal after success
            } else {
                showToast(response.message, "error");
            }
        },
        error: function (xhr) {
            if (xhr.responseJSON && xhr.responseJSON.message) {
                showToast(xhr.responseJSON.message, "error");
            } else {
                showToast("Something went wrong.", "error");
            }
        },
    });
});
