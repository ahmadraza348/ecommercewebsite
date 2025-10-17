<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Blog_category;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Blog_post;
use RealRashid\SweetAlert\Facades\Alert;

class BlogController extends Controller
{

    public function show_blog_category()
    {
        $data['blog_category'] = Blog_category::all();
        return view('admin.blog.category.show', $data);
    }

    public function add_blog_category()
    {
        return view('admin.blog.category.add');
    }

    public function submit_blog_category(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'slug' => 'required|min:3',
        ]);

        $count_category = DB::table('blog_categories')->where([
            'name' => $request['name'],
            'slug' => $request['slug'],
        ])->count();

        if ($count_category > 0) {
            Alert::error('Oops!', 'Category already exists');
            return redirect()->back();
        }

        Blog_category::create([
            'name' => $request->name,
            'slug' => $request->slug,
        ]);

        Alert::success('Well Done!', 'Category added successfully');
        return redirect()->route('blog.category.show');
    }

    public function edit_blog_category($id)
    {
        $data['blog_category'] = Blog_category::find($id);
        return view('admin.blog.category.edit', $data);
    }

    public function update_blog_category(Request $request, $id)
    {
        $category = Blog_category::findOrFail($id);

        $request->validate([
            'name' => 'required|min:3',
            'slug' => 'required|min:3',
        ]);

        $updated_category = [
            'name' => $request->name,
            'slug' => $request->slug,
        ];

        if ($category->name === $updated_category['name'] && $category->slug === $updated_category['slug']) {
            Alert::info('No Changes Updated', 'You have not made any changes.');
            return redirect(route('blog.category.show'));
        }

        $count_category = Blog_category::where([
            'name' => $updated_category['name'],
            'slug' => $updated_category['slug'],
        ])->where('id', '!=', $category->id)->count();

        if ($count_category > 0) {
            Alert::error('Oops!', 'Category already exists');
            return redirect()->back();
        }

        $category->fill(array_filter($updated_category));
        $category->save();

        Alert::success('Well Done!', 'Category Updated Successfully!');
        return redirect(route('blog.category.show'));
    }

    public function delete_blog_category($id)
    {
        $category = Blog_category::findOrFail($id);
        if (!$category) {
            Alert::error('What are you doing!', 'Category not found');
            return redirect()->back();
        }
        $category->delete();
        Alert::success('Well Done!', 'Category Deleted Successfully!');
        return redirect()->back();
    }

    public function status_blog_category($id)
    {
        $getStatus = Blog_category::select('status')->where('id', $id)->first();
        if ($getStatus->status == 1) {
            $status = 0;
        } else {
            $status = 1;
        }
        Blog_category::where('id', $id)->update(['status' => $status]);
        Alert::success('Well Done!', 'Status Changed Successfully!');
        return redirect()->back();
    }


    // blog posts

    public function show_blog_post()
    {
        $data['posts'] = Blog_post::all();
        return view('admin.blog.posts.show', $data);
    }
    public  function add_blog_post()
    {
        $data['blog_category'] = Blog_category::where('status', 0)->get();
        return view('admin.blog.posts.add', $data);
    }

    public function submit_blog_post(Request $request) // Make sure 'Request' is capitalized
    {
        $request->validate([
            'meta_title' => 'required',
            'meta_description' => 'required',
            'featured_image' => 'required|image', // Ensure that 'featured_image' is an image
            'long_description' => 'required',
            'category_id' => 'required',
        ]);

        $count_category = Blog_post::where([
            'meta_title' => $request->meta_title,
            'category_id' => $request->category_id,
        ])->count();

        if ($count_category > 0) {
            Alert::error('Oops!', 'Post already exists');
            return redirect()->back();
        }

        // Create a new Blog_post instance and assign values
        $blogPost = new Blog_post();
        $blogPost->meta_title = $request->meta_title;
        $blogPost->meta_description = $request->meta_description;
        $blogPost->meta_tags = $request->post_tags;
        $blogPost->meta_keywords = $request->meta_keywords;
        $blogPost->long_description = $request->long_description;
        $blogPost->category_id = $request->category_id;

        if ($request->hasFile('featured_image')) {
            $image = $request->file('featured_image');
            $imagePath = $image->store('images/post', 'public');
            $blogPost->featured_image = $imagePath; // Correct the variable name
        }

        $blogPost->save(); // Save the blog post

        Alert::success('Well Done!', 'Post added successfully');
        return redirect()->route('blog.post.show');
    }
    public function edit_blog_post($id)
    {
        $data['categories'] = Blog_category::where('status', 0)->get();
        $data['blog_post'] = Blog_post::find($id);
        return view('admin.blog.posts.edit', $data);
    }
    public function update_blog_post(Request $request, $id)
    {

        $blogPost =  Blog_post::findOrFail($id);

        $request->validate([
            'meta_title' => 'required',
            'meta_description' => 'required',
            'category_id' => 'required',
            'long_description' => 'required',

        ]);

        $blogPost->meta_title = $request->meta_title;
        $blogPost->meta_description = $request->meta_description;
        $blogPost->meta_keywords = $request->meta_keywords;
        $blogPost->long_description = $request->long_description;
        $blogPost->category_id = $request->category_id;


        if ($request->hasFile('featured_image')) {
            $image = $request->file('featured_image');
            $imagePath = $image->store('images/posts', 'public');
            $blogPost->featured_image = $imagePath;
        }


        $blogPost->save();

        return redirect(route('blog.post.show'))->with('message', 'Post Updated Successfully!');
    }


    public function status_blog_post($id)
    {
        $getStatus = Blog_post::select('status')->where('id', $id)->first();
        if ($getStatus->status == 1) {
            $status = 0;
        } else {
            $status = 1;
        }
        Blog_post::where('id', $id)->update(['status' => $status]);
        Alert::success('Well Done!', 'Status Changed Successfully!');
        return redirect()->back();
    }

    public function delete_blog_post($id)
    {
        $post = Blog_post::findOrFail($id);
        if (!$post) {
            Alert::error('What are you doing!', 'Post not found');
            return redirect()->back();
        }
        $post->delete();
        Alert::success('Well Done!', 'Post Deleted Successfully!');
        return redirect()->back();
    }
}
