<?php

namespace App\Http\Controllers;

use App\Http\Resources\ShowPostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Finder\Finder;

class PostController extends Controller
{
    public function createPost(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'title' => 'required|string',
            'content' => 'required|string'
        ]);

        if ($validated->fails()) {
            return response()->json($validated->errors(), 403);
        }

        try {

            $post = new Post();

            $post->title = $request->title;
            $post->content = $request->content;
            $post->user_id = Auth::user()->id;
            $post->save();

            return response()->json([
                'messsage' => 'Post created successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }
    }

    public function editPost(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'title' => 'required|string',
            'content' => 'required|string',
            'post_id' => 'required|integer',
        ]);

        if ($validated->fails()) {
            return response()->json($validated->errors(), 403);
        }

        try {

            $post_data = Post::find($request->post_id);

            $updatePost = $post_data->update([
                'title' => $request->title,
                'content' => $request->content
            ]);

            return response()->json([
                'messsage' => 'Post updated successfully.',
                'update_post' => $updatePost
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }
    }

    public function updatePost(Request $request, $post_id)
    {
        $validated = Validator::make($request->all(), [
            'title' => 'required|string',
            'content' => 'required|string'
        ]);

        if ($validated->fails()) {
            return response()->json($validated->errors(), 403);
        }

        try {

            $post_data = Post::find($post_id);

            $updatePost = $post_data->update([
                'title' => $request->title,
                'content' => $request->content
            ]);

            return response()->json([
                'messsage' => 'Post updated successfully.',
                'update_post' => $updatePost
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }
    }

    public function allPost()
    {
        try {
            $posts = Post::all();

            return response()->json([
                'posts' => $posts
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }
    }

    public function getPost($post_id)
    {
        try {

            $post = Post::find($post_id);
            // $post = Post::with('user', 'comment', 'likes')->where('id', $post_id)->first();

            $post_data = new ShowPostResource($post);

            return response()->json([
                'post' => $post_data
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }
    }

    public function deletePost(Request $request, $post_id)
    {
        try {
            $post = Post::find($post_id);
            $post->delete();

            return response()->json([
                'message' => 'Post deleted successfully.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }
    }
}
