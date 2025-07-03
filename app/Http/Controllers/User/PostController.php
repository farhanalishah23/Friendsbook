<?php

namespace App\Http\Controllers\User;

use App\Models\Post;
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
            ]);

            $post = Post::create([
                'user_id' => auth()->user()->id,
                'content' => $request->content,
            ]);

            foreach (['images', 'videos'] as $type) {
                if ($request->hasFile($type)) {
                    foreach ($request->file($type) as $file) {
                        $post->addMedia($file)->toMediaCollection($type);
                    }
                }
            }

            $postHtml = view('user.components.timeline-post', compact('post'))->render();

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
        $posts = Post::with('user', 'media')
            ->latest()
            ->skip($offset)
            ->take(10)
            ->get();

        $postsHtml = "";
        foreach ($posts as $key => $post) {
            $postsHtml .= view('user.components.timeline-post', compact('post'))->render();
        }

        return response()->json([
            'html' =>   $postsHtml,
            'has_more' => $posts->count() === 10
        ]);
    }
}
