<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\BlogRequest;
use App\Models\Blogs;
use App\Models\Comments;
use App\Models\Rate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BlogController extends Controller
{
    public $successStatus=200;
    /**
     * Display a listing of the resource.
     */
    public function list_member()
    {
        $getBlogListComment=Blogs::orderByDesc('id')->paginate(3);
        return response()->json([
            'success' => 'success',
            'blog'=> $getBlogListComment
        ],$this->successStatus);
    }
    public function list_member_detail($id)
    {
        $blog=Blogs::find($id);
        $prev=Blogs::where('id','>',$id)->orderBy('id','asc')->first();
        $next=Blogs::where('id','<',$id)->orderBy('id','desc')->first();
        $avgRate=Rate::where('id_blog',$id)->avg('rate');
        $avgRate=round($avgRate);
        $countVote=Rate::where('id_blog',$id)->count();
        $comments=Comments::where('id_blog',$id)->get();
        $sort=collect();
        foreach($comments->where('level',0) as $parent ){
            $sort->push($parent);
            foreach($comments->where('level',$parent->id) as $child){
                $sort->push($child);
            }
        }
        $comments=$sort;
        return response()->json([
            'success'=> 'success',
            'blog'=> $blog,
            'avgRate'=>$avgRate,
            'countVote'=> $countVote,
            'comments'=> $comments,
            'prev'=> $prev,
            'next'=> $next,
        ],$this->successStatus);
    }
    /**
     * Show the form for creating a new resource.
     */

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
