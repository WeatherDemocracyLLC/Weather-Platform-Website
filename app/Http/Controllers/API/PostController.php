<?php

namespace App\Http\Controllers\API;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;
use App\Post_likes;
use App\Comment;
use App\Push_notifications;
use App\Post;
use Validator;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            $user = Auth::user();
            $validator_user = Validator::make($request->all(), [
                /* 'post_image' => 'required',
                'post_image.*' => 'mimes:jpeg,png,jpg,gif,svg', */
                'description' => 'required',
            ]);
            
            if ($validator_user->fails()) {
                return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
            }

            $post = Post::find($id);
            $post->description = $request->input('description');
            $post->user_id = $user->id;
            
            /* $post_images = array();
            if(!empty($request->hasfile('post_image'))){
                $path  = array();
                if ($image = $request->file('post_image')) {
                    foreach ($image as $files) {
                        $filenameWithExt = $files->getClientOriginalName();
                        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                        $extension = $files->getClientOriginalExtension();
                        $mimeType = $files->getClientMimeType();
                        $fileNameToStore = str_replace(" ", "-", $filename) . '_' . time() . '.' . $extension;
                        $filePath = $files->storeAs('post', $fileNameToStore);

                        $post_images[] = $filePath;
                    }
                    
                    $post_images = json_encode($post_images, JSON_FORCE_OBJECT);
                }else{
                    $post_images = '';
                }
            }
            $post->post = $post_images; */

            if ($post->save()) {
                return response()->json(['success' => true,'message' => 'Post updated successfully!'], 200);
            } else {
                return response()->json(['success' => false,'message' => 'Failed to update post!'], 404);
            }
        } catch (\Exception $e){
           return response()->json(['success' => false,'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $post = Post::where(['id' => $id])->delete();

            Push_notifications::where(['post_id' => $id])->delete();

            return response()->json(['success' => true, 'message' => 'Post deleted successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 409);
        }
    }

    public function likeDislike(Request $request) {
		$data = $request->all();
        $id = Auth::user()->id;
		$request->validate([
			'post_id' => 'required',
		]);

		try {
            if($data['like'] == 1){
                $data_insert = [
                    'user_id' => $id,
                    'post_id' => $data['post_id']
                ];
                $post = Post_likes::create($data_insert);
                $count = Post_likes::where(['post_id' => $data['post_id']])->count();
                $msg = 'Post liked!';

                $post = Post::where('id',$data['post_id'])->first();

                $rcvMsg = User::find($post->user_id);
                $title = Auth::user()->name." liked your post!";
                $fcm_key = env('FCM_KEY');
                $type = 10;
                $device_type = $rcvMsg->device_type;

                if(Auth::id() != $post->user_id){
                    $data = array('post_id' => $data['post_id'], 'user_type' => Auth::user()->user_type);

                    $push = new Push_notifications;
                    $push->user_id              = $post->user_id;
                    $push->message              = $title;
                    $push->notification_data    = json_encode($data);
                    $push->post_id              = $data['post_id'];
                    $push->notification_type    = 10;
                    $push->sender_id            = null;
                    $push->save();
    
                    $badge = Push_notifications::where(['user_id' => $post->user_id, 'status' => null])->count();
                    
                    sendPushnotification($rcvMsg->device_token, $title, 'You have get one new like on your post.', $fcm_key, $type, $data, $device_type,$badge);
                }
            }else{
                // 2 for dislike or delete like
                $post = Post_likes::where(['post_id' => $data['post_id'], 'user_id' => $id])->delete();
                $count = Post_likes::where(['post_id' => $data['post_id']])->count();
                $msg = 'Post disliked!';
            }

			return response()->json(['success' => true, 'message' => $msg, 'post_count' => $count], 200);
		} catch (Exception $e) {
			return response()->json(['success' => false, 'message' => 'Failed to liked post!'], 409);
		}
	}

    public function post_comment(Request $request)
    {
        $data = $request->all();
        $id = Auth::user()->id;
		$request->validate([
			'post_id' => 'required',
			'comment' => 'required',
		]);

		try {
            $data_insert = [
                'user_id' => $id,
                'post_id' => $data['post_id'],
                'comment' => $data['comment'],
            ];
            $post = Comment::create($data_insert);
            $count = Comment::where(['post_id' => $data['post_id']])->count();

            $post = Post::where('id',$data['post_id'])->first();

            $rcvMsg = User::find($post->user_id);
            $title = Auth::user()->name." comment on your post!";
            $fcm_key = env('FCM_KEY');
            $type = 9;
            $device_type = $rcvMsg->device_type;
            $data = array('post_id' => $data['post_id'], 'user_type' => Auth::user()->user_type);


            if(Auth::id() != $post->user_id){
                $push = new Push_notifications;
                $push->user_id              = $post->user_id;
                $push->message              = $title;
                $push->notification_data    = json_encode($data);
                $push->post_id              = $data['post_id'];
                $push->notification_type    = 9;
                $push->sender_id            = null;
                $push->save();

                $badge = Push_notifications::where(['user_id' => $post->user_id, 'status' => null])->count();
                sendPushnotification($rcvMsg->device_token, $title, $message = 'You have get one new comment on your post.', $fcm_key, $type, $data, $device_type,$badge);
            }

            
			return response()->json(['success' => true, 'message' => "You have commented successfully!", 'comment' => $post, 'post_count' => $count], 200);
		} catch (Exception $e) {
			return response()->json(['success' => false, 'message' => 'Failed to comment on post!'], 409);
		}
    }

    public function get_post_comment(Request $request)
    {
        $data = $request->all();
        $id = Auth::user()->id;
		$request->validate([
			'post_id' => 'required',
			// 'comment' => 'required',
		]);

		try {
            $post_comment = Comment::with('user')->where(['post_id' => $request->post_id])->get();
            $like_count = Post_likes::where(['post_id' => $request->post_id])->count();
            $comment_count = Comment::where(['post_id' => $request->post_id])->count();
            
			return response()->json(['success' => true, 'message' => "Comment fetched successfully!", 'comment' => $post_comment,'like_couunt' => $like_count, 'comment_count' => $comment_count], 200);
		} catch (Exception $e) {
			return response()->json(['success' => false, 'message' => 'Failed to comment on post!'], 409);
		}
    }
}
