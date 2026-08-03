<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\BlogRequest;
use App\Models\Comments;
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
    public function list_member_detail($id)
    {
        $blog = DB::table('blogs')->find($id);
        $prev = DB::table('blogs')->where('id', '>', $id)->orderBy('id', 'asc')->first();
        $next = DB::table('blogs')->where('id', '<', $id)->orderBy('id', 'desc')->first();
        $countRate = Rate::where('id_blog', $id)->count();
        $avgRate = Rate::where('id_blog', $id)->avg('rate');
        $avgRate = round($avgRate); // Làm tròn về số sao gần nhất 
        //Comments
        $comments= Comments::where('id_blog',$id)->get();
        $sorted=collect();
        foreach($comments->where('level',0) as $parent){
            $sorted->push($parent);
            foreach($comments->where('level',$parent->id) as $child){
                $sorted->push($child);
            }
        }
        $comments=$sorted;
        return view('frontend.blog.blogDetails', compact('blog', 'prev', 'next', 'countRate', 'avgRate','comments'));
    }
    public function list_member()
    {
        $blogs = DB::table('blogs')->orderByDesc('id')->paginate(3);
        return view('frontend.blog.blog', compact('blogs'));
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
