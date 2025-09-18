<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;

class AdminController extends Controller
{

// To show the total users on admin dashboard
    public function index()
    {
        $totalAdmins = User::where('usertype', 'admin')->count(); // Count total admins
        $totalUsers = User::where('usertype', 'user')->count(); // Count total users
        $activeBlogs = Post::where('post_status', 'active')->count(); // Count active blogs
        $pendingBlogs = Post::where('post_status', 'pending')->count(); // Count pending blogs
        $rejectedBlogs = Post::where('post_status', 'rejected')->count(); // Count rejected blogs

        return view('admin.adminhome', compact('totalAdmins','totalUsers','pendingBlogs','rejectedBlogs','activeBlogs')); // Pass to admin view
    }


// To show the post creation page
    public function post_page()
    {
        return view('admin.post_page'); 
    }

    public function add_post(Request $request)
    {
        // To get the user logged in id
        $user = Auth()->user();

        $userid = $user->id;
        $name = $user->name;
        $userType = $user->usertype;


    // Validate the incoming request data
        $post = new Post();
        $post->title = $request->title;
        $post->description = $request->description;

        $post->post_status = 'active';

        $post->user_id = $userid;
        $post->name = $name;
        $post->usertype = $userType;
        
    // Keeping image in the public folder
        $image = $request->image;

        if($image){
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $request->image->move('postimage', $imageName);

            // Storing the image in the database
            $post->image = $imageName;

        }

        $post->save();

        return redirect()->back()->with('message', 'Post added successfully!');
    }    
    

    // Show All the Posts
    public function show_post()
    {
        $posts = Post::all();

        return view('admin.show_post',compact('posts')); 
    }


    // Delete Post
    public function delete_post($id){
        $post = Post::find($id);

        $post->delete();

        return redirect()->back()->with('message', 'Post Deleted successfully!');
    }


    // Edit Post
    public function edit_post($id){

        $post = Post::find($id);

        return view('admin.edit_post',compact('post'));
    }

    // Update Post
    public function update_post(Request $request, $id){

        $data = Post::find($id);
        $data->title = $request->title;
        $data->description = $request->description;

        $image = $request->image;
        if($image){
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $request->image->move('postimage', $imageName);

            // Storing the image in the database
            $data->image = $imageName;

        }

        $data->save();

        return redirect()->back()->with('message', 'Post Updated successfully!');
    }


    // Accept Post By Admin
    public function accept_post($id){
        $post = Post::find($id);
        $post->post_status = 'active';

        $post->save();

        return redirect()->back()->with('message', 'Post Accepted successfully!');
    }

    // Reject Post By Admin
    public function reject_post($id){
        $post = Post::find($id);
        $post->post_status = 'rejected';

        $post->save();

        return redirect()->back()->with('danger', 'Post Changed to Rejected!');
    }

}
