<?php

namespace App\Http\Controllers;

use App\Models\MainPage;
use App\Models\Post;
use App\Models\SubPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $data = [
            'posts' => Post::latest()->paginate(10),
            'mainpages' => MainPage::all(),
            'subpages' => SubPage::all(),
        ];

        return view('admin.post.index')->with($data);
    }

    public function create()
    {
        $data = [
            'posts' => Post::all(),
            'mainpages' => MainPage::all(),
            'subpages' => SubPage::all(),
        ];
        return view('admin.post.create')->with($data);
    }
    public function store(Request $request)
    {

        $request->validate([
            'main_page_id' => 'nullable|integer|exists:main_pages,id',
            'sub_page_id' => 'nullable|integer|exists:sub_pages,id',
            'title' => 'required|string',
            'status' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload if present
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        // Create the post using the schema fields
        Post::create([
            'main_page_id' => $request->main_page_id,
            'sub_page_id' => $request->sub_page_id,
            'title' => $request->title,
            'content' => $request->input('content'),
            'user_id' => Auth::user()->id,
            'status' => $request->status,
            'image' => $imagePath,
        ]);

        $notification = [
            'message' => 'Post Created Successfully!',
            'alert-type' => 'success',
        ];
        return redirect()->route('post.index')->with($notification);
    }

    public function edit($id)
    {
        $data = [
            'posts' => Post::findOrFail($id),
            'mainpages' => MainPage::all(),
            'subpages' => SubPage::all(),
        ];
        return view('admin.post.edit')->with($data);
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'main_page_id' => 'nullable|integer|exists:main_pages,id',
            'sub_page_id' => 'nullable|integer|exists:sub_pages,id',
            'title' => 'required|string',
            'status' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $post->image;
        if ($request->hasFile('image')) {
            if ($post->image && file_exists(public_path('storage/' . $post->image))) {
                unlink(public_path('storage/' . $post->image));
            }
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $post->update([
            'main_page_id' => $request->main_page_id,
            'sub_page_id' => $request->sub_page_id,
            'title' => $request->title,
            'content' => $request->input('content'),
            'status' => $request->status,
            'image' => $imagePath,
        ]);

        $notification = [
            'message' => 'Post Updated Successfully!',
            'alert-type' => 'success',
        ];

        return redirect()->route('post.index')->with($notification);
    }

    public function getSubpage($id)
    {
        //logic to get subpage by mainpage ID
        $subpages = SubPage::where('main_page_id', $id)->get();
        return response()->json($subpages);
    }

    public function delete($id)
    {
        $posts = Post::findOrFail($id);
        $posts->delete();

        $notification = [
            'message' => 'Post Updated Successfully!',
            'alert-type' => 'success',
        ];
        return redirect()->route('post.index')->with($notification);
    }
}
