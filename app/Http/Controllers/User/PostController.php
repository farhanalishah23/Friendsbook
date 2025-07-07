<?php

namespace App\Http\Controllers\User;

use App\Models\Ad;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PostController extends Controller
{
    public function index(Request $request) {}

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'content' => 'nullable|string|max:1000',
                'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
                'videos.*' => 'nullable|mimetypes:video/mp4,video/avi,video/mov|max:51200',
                'enable_tips' => 'nullable|boolean',
                'is_ad' => 'nullable|boolean',
            ]);

            $post = Post::create([
                'user_id' => auth()->user()->id,
                'content' => $request->content,
                'enable_tips' => $request->enable_tips,
                'is_ad' => $request->is_ad
            ]);

            foreach (['images', 'videos'] as $type) {
                if ($request->hasFile($type)) {
                    foreach ($request->file($type) as $file) {
                        $post->addMedia($file)->toMediaCollection($type);
                    }
                }
            }

            // Optionally save Ad details
            if ($post->is_ad) {
                $post->ad()->create([
                    'post_id' => $post->id,
                    'target_url' => $request->target_url, // optional
                    'button_text' => $request->button_text, // optional
                ]);

                if (auth()->user()->fields->balance < 10) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You need to have at least $10 balance to post an ad.',
                    ]);
                }
            }

            $postHtml = view('components.timeline-post', compact('post'))->render();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Post created successfully.',
                'post_html' => $postHtml
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function show(Post $post)
    {
        return view('components.timeline-post', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $post->update([
            'content' => $request->content,
        ]);

        return response()->json(['success' => true, 'content' => $post->content]);
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json(['success' => true]);
    }

    public function loadMoreFeed(Request $request)
    {
        $offset = $request->get('offset', 0);

        $posts = Post::with(['user', 'media', 'comments.user', 'ad'])
            ->withCount(['likes', 'comments'])
            ->latest()
            ->skip($offset)
            ->take(10)
            ->get();

        $posts->each(function ($post) {
            $post->is_liked_by_auth = $post->likes->contains('user_id', auth()->id());
        });

        $postsHtml = "";
        foreach ($posts as $post) {
            $postsHtml .= view('components.timeline-post', compact('post'))->render();
        }

        return response()->json([
            'html' => $postsHtml,
            'has_more' => $posts->count() === 10
        ]);
    }

    public function like(Post $post)
    {
        $user = auth()->user();

        $existing = $post->likes()->where('user_id', $user->id)->first();
        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            $post->likes()->create(['user_id' => $user->id]);
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'likes_count' => $post->likes()->count(),
        ]);
    }

    // Comment on post
    public function comment(Request $request, Post $post)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $comment = $post->comments()->create([
            'user_id' => auth()->id(),
            'body' => $request->comment,
        ]);

        return response()->json([
            'comment_html' => view('components.single-comment', compact('comment'))->render(),
            'comments_count' => $post->comments()->count(),
        ]);
    }

    public function allComments(Post $post)
    {
        $comments = $post->comments()
            ->with('user')
            ->latest()
            ->paginate(10); // paginate 10 comments per page

        $html = view('components.post.full-comments', compact('comments', 'post'))->render();

        return response()->json([
            'html' => $html,
            'hasMorePages' => $comments->hasMorePages(),
            'nextPageUrl' => $comments->nextPageUrl()
        ]);
    }

    public function sendTip(Request $request, $uuid)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'user_id' => 'required|exists:users,id',
        ]);

        $post = Post::where('uuid', $uuid)->firstOrFail();
        $sender = auth()->user();
        $receiver = User::findOrFail($request->user_id);
        $amount = $request->amount;

        // Check if sender has enough balance
        if ($sender->fields->balance < $amount) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient balance.',
            ]);
        }

        // Deduct from sender
        $sender->fields->balance -= $amount;
        $sender->save();

        // Add to receiver
        $receiver->fields->balance += $amount;
        $receiver->save();

        return response()->json([
            'success' => true,
            'message' => 'Tip sent successfully!',
            'new_balance' => $sender->fields->balance,
        ]);
    }

    public function toggleStatus(Post $post)
    {
        if ($post->user_id !== auth()->id() || !$post->is_ad) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.']);
        }

        $balance = auth()->user()->fields->balance ?? 0;

        if (!$post->status && $balance < 10) {
            return response()->json(['success' => false, 'message' => 'Minimum $10 balance required to activate ad.']);
        }

        $post->status = !$post->status;
        $post->save();

        return response()->json(['success' => true, 'message' => 'Ad status updated.']);
    }

    public function partial(Post $post)
    {
        $post->loadCount(['likes', 'comments'])
            ->load(['comments.user', 'user', 'media', 'ad']);

        $html = view('components.timeline-post', compact('post'))->render();

        return response()->json([
            'success' => true,
            'html' => $html,
        ]);
    }
}
