<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;
use Alert;

class HomeController extends Controller
{
    Public function index()
    {
        if(Auth::id())
        {
            $post = Post::where('post_status','=','active')->get();
            
            $usertype = Auth::user()->usertype;

            if($usertype == 'user'){
                return view('home.homepage',compact('post'));
            }
            else if($usertype == 'admin'){
                return view('admin.adminhome');
            }
            else{
                return redirect()->back();
            }
        }    
    }

    public function homepage()
    {

        $post = Post::where('post_status','=', 'active')->get();

        return view('home.homepage',compact('post')); //compact('post') = Send all the post data to the homepage
    }


    // Post details
    public function post_details($id){
        $post = Post::find($id);
        
        return view('home.post_details',compact('post'));
    }

    public function create_post(){
        return view('home.create_post');
    }

    public function user_post(Request $request){

        // User table data
        $user = Auth()->user();
        $userid = $user->id;
        $username = $user->name;
        $usertype = $user->usertype;
        
        // Post table data
        $post = new Post;

        $post->title = $request->title;
        $post->description = $request->description;

        // User table data
        $post->user_id = $userid;
        $post->name = $username;
        $post->usertype = $usertype;
        $post->post_status = 'pending';

        $image = $request->image;

        if($image){
            $imagename = time().'.'.$image->getClientOriginalExtension();
            $request->image->move('postimage',$imagename);
            $post->image = $imagename;
        }

        $post->save();

        Alert::success('Confrats','Post Added Successfully, Wait for Admin approval');

        return redirect()->back()->with('message','Post Added Successfully, Wait for Admin approval');
    }
    
// user Created posts
    public function my_post(){

        $user = Auth::user();
        $userid = $user->id;

        $data = Post::where('user_id','=', $userid)->get();

        return view('home.my_post',compact('data'));
    }


// User all posts

    public function userPosts($userId)
    {
        $user = User::find($userId);
        if (!$user) {
            abort(404); // User not found
        }

        $posts = Post::where('user_id', $userId)->latest()->paginate(5);

        return view('my_post', compact('user', 'posts'));
    }

// Delete user post
    public function my_post_delete($id){

        $data = Post::find($id);

        $data->delete();

        Alert::error('Deleted','Post Deleted Successfully!');

        return redirect()->back()->with('message','Your Post Deleted Successfully!');
    }

// Show the update form
    public function post_update_data($id){
        $data = Post::find($id);

        if (!$data) {
            return redirect()->back()->with('message', 'Post not found!');
        }

        return view('home.post_update', compact('data'));
    }

// Handle the form submission and update the post
    public function update_post(Request $request, $id){
        $data = Post::find($id);

        if (!$data) {
            return redirect()->back()->with('message', 'Post not found!');
        }

        $data->title = $request->title;
        $data->description = $request->description;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('postimage'), $imageName);
            $data->image = $imageName;
        }

        $data->save();

        Alert::success('Success','Post Updated Successfully!');

        return redirect()->route('post_update_data', ['id' => $id])->with('message', 'Post updated successfully!');
    }



}
