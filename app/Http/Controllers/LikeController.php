<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LikeController extends Controller
{
    public function postLike(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'post_id' => 'required|integer'
        ]);

        if ($validated->fails()) {

            return response()->json($validated->errors(), 403);

        }

        try {
            $userLikdePostBefore = Like::where('user_id', Auth::user()->id)
            ->where('post_id', $request->post_id)
            ->first();

            if ($userLikdePostBefore) {
                return response()->json([
                    'message' => 'You can not like a post twice'
                ], 403);
            }
            else {

                $comment = new Like();
                $comment->post_id = $request->post_id;
                $comment->user_id = Auth::user()->id;
                $comment->save();

                return response()->json([
                    'message' => 'Post liked successfully.'
                ], 200);
            }

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }
    }
}
