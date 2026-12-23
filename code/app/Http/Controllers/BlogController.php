<?php

namespace App\Http\Controllers;

use App\admin\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function showBlog(Request $request){
        $search = trim((string) $request->get('search', ''));

        $query = DB::table('blog')
            ->whereNull('deleted_at')
            ->where('blog_date', '<=', date('Y-m-d'))
            ->where(['status' => 1]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('blog_title', 'like', '%' . $search . '%')
                  ->orWhere('blog_text', 'like', '%' . $search . '%')
                  ->orWhere('author', 'like', '%' . $search . '%');
            });
        }

        $data = $query->orderBy('blog_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->appends($search !== '' ? ['search' => $search] : []);

        $blog = DB::table('blog')
            ->whereNull('deleted_at')
            ->where('blog_date', '<=', date('Y-m-d'))
            ->where(['status' => 1])
            ->limit(10)
            ->orderBy('blog_date', 'desc')
            ->get();

        if ($search === '' && $data->total() === 0) {
            return redirect('/');
        }

        return view('blog', compact('data', 'blog', 'search'));
    }

    public function DetailView($id){
        //echo $id;
        //$string = str_replace("-"," ",$name);

        $url =str_replace("-"," ",$id);
        // dd($url);

        $data = DB::table('blog')->where('blog_title','=',$url)->get();
        $datand = DB::table('blog')->whereNotNull('deleted_at')->where('blog_title','=',$url)->get();
        
        $data2 = DB::table('blog')->whereNull('deleted_at')->where('blog_date','<=',date('Y-m-d'))->where(['status'=>1])->orderBy('id','desc')->limit(6)->get();

        $blog = DB::table('blog')->whereNull('deleted_at')->where('blog_date','<=',date('Y-m-d'))->where(['status'=>1])->limit(3)->orderBy('blog_date','desc')->get();
        
        $blogcount = count($data);
        $blogcount2 = count($datand);
            // dd($blogcount2);
        if($blogcount == 0){
            return redirect('/404');
        }
        else
        {
            if($blogcount2 == 1)
            {
                // dd($blogcount2);
                return view('/404');
            }
            else
            {
                return view('blog-details',compact('data','data2','blog'));
            }
        }
    }

    public function CategoryView($id,$name){

        //$string = str_replace("-"," ",$id);

        $data_cate = DB::table('blog')->whereNull('deleted_at')->where(['blog_cat' => $id, 'status'=>1])->where('blog_date','<=',date('Y-m-d'))->orderBy('blog_date','desc')->paginate(6);

        $blog = DB::table('blog')->whereNull('deleted_at')->where('blog_date','<=',date('Y-m-d'))->where(['status'=>1])->limit(6)->orderBy('blog_date','desc')->get();

        return view('blog',compact('data_cate','blog','name'));
    }

}
