<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CreatePost;
use App\Models\Group;

class CreatePostController extends Controller
{
    public function index()
    {
        $posts = CreatePost::with('group')->latest()->get();
        $groups = Group::all();
        return view('dd_menu.create_post', compact('posts', 'groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'group_id' => 'required|string|exists:groups,group_id',
            'user' => 'required|string',
            'description' => 'nullable|string',
        ]);

        CreatePost::create([
            'group_id' => $request->group_id,
            'user' => $request->user,
            'description' => $request->description,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('create_post.index')->with('success', 'Post added successfully!');
    }

    public function update(Request $request, $id)
    {
        $post = CreatePost::findOrFail($id);

        $request->validate([
            'group_id' => 'required|string|exists:groups,group_id',
            'user' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $post->update([
            'group_id' => $request->group_id,
            'user' => $request->user,
            'description' => $request->description,
        ]);

        return response()->json(true);
    }

    public function destroy($id)
    {
        $post = CreatePost::findOrFail($id);
        $post->delete();
        return redirect()->route('create_post.index')->with('success', 'Post deleted successfully');
    }
}
