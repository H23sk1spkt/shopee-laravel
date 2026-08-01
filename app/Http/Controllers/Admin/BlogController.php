<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\BlogRequest;
use App\Models\Rate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $blogs = DB::table('blogs')->get();
        return view('admin.blog.blog', compact('blogs'));
    }
    public function list_update($id)
    {
        $blog = DB::table('blogs')->find($id);
        return view('admin.blog.blogEdit', compact('blog'));
    }
    public function list_member_detail($id)
    {
        $blog = DB::table('blogs')->find($id);
        $prev = DB::table('blogs')->where('id', '>', $id)->orderBy('id', 'asc')->first();
        $next = DB::table('blogs')->where('id', '<', $id)->orderBy('id', 'desc')->first();
        $countRate = Rate::where('id_blog', $id)->count();
        $avgRate = Rate::where('id_blog', $id)->avg('rate');
        $avgRate = round($avgRate); // Làm tròn về số sao gần nhất  
        $check= Rate::where('id_blog',$id)->where('id_user',Auth::id())->exists();
        return view('frontend.blog.blogDetails', compact('blog', 'prev', 'next', 'countRate', 'avgRate','check'));
    }
    public function list_member()
    {
        $blogs = DB::table('blogs')->orderByDesc('id')->paginate(3);
        return view('frontend.blog.blog', compact('blogs'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function add(BlogRequest $request)
    {
        $file = $request->file('image');
        $fileName = $file->getClientOriginalName();
        if (!empty($file)) {
            $file->move('uploads/user/avatar', $file->getClientOriginalName());
        }
        DB::table('blogs')->insert([
            'title' => $request->title,
            'image' => $request->$fileName,
            'description' => $request->description,
            'content' => $request->content
        ]);
        return redirect('/blog');
    }
    public function update(BlogRequest $request, $id)
    {
        $blog = DB::table('blogs')->where('id', $id);
        $file = $request->file('image');
        $data = $request->only([
            'title',
            'image',
            'description',
            'content',
        ]);
        if (!empty($file)) {
            $data['image'] = $file->getClientOriginalName();
        }
        if ($blog->update($data)) {
            if (!empty($file)) {
                $file->move('uploads/user/avatar', $file->getClientOriginalName());
            }
            return redirect('/blog');
        }
        return redirect()->back()->withErrors("Update thất bại");
    }
    public function remove($id)
    {
        DB::table('blogs')->where('id', $id)->delete();
        return redirect('/blog');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
