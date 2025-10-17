<?php

namespace App\Http\Controllers;

use App\Models\Blog_post;
use App\Models\BlogComment;
use Illuminate\Http\Request;
use App\Models\Blog_category;
use RealRashid\SweetAlert\Facades\Alert;

class BloggingController extends Controller
{
    public function index()
    {
        $data['blog'] = Blog_post::where('status', 0)->paginate(10);
        return view('frontend.blog_listing', $data);
    }

    public function single_post($id)
    {

        $data['blog_post'] = Blog_post::find($id);
        $data['blog_comment'] = BlogComment::where('blog_id', $id)->get();
        $data['recent_posts'] = Blog_post::where('id', '!=', $id)->latest()->get();
        $data['blog_categories'] = Blog_category::where('status', 0)->get();
        return view('frontend.single_post', $data);
    }
    public function blog_comment(request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'comment' => 'required',
        ]);

        $count_comment = BlogComment::where([
            'name' => $request->name,
            'email' => $request->email,
        ])->count();

        if ($count_comment > 0) {
            Alert::info('Oops!', 'You already have been commented');
            return redirect()->back();
        }

        $blogComment = new BlogComment();
        $blogComment->name = $request->name;
        $blogComment->email = $request->email;
        $blogComment->comment = $request->comment;
        $blogComment->web_url = $request->web_url;
        $blogComment->blog_id = $request->blog_id;


        $blogComment->save();

        Alert::success('Well Done!', 'You have commented successfully');
        return redirect()->back();
    }

    public function replyToComment(Request $request, $comment_id)
    {
        $request->validate([
            'reply_comment' => 'required',
        ]);

        $comment = BlogComment::find($comment_id);

        if (!$comment) {
            // Handle not found comment.
            return redirect()->back()->with('error', 'Comment not found.');
        }

        $reply = new BlogComment();
        $reply->name = 'Anonymous';
        $reply->email = '';
        $reply->comment = $request->input('reply_comment');
        $reply->web_url = '';
        $reply->blog_id = $comment->blog_id;
        $reply->parent_id = $comment_id;
        $reply->save();

        return redirect()->back()->with('success', 'Reply added successfully.');
    }
}
