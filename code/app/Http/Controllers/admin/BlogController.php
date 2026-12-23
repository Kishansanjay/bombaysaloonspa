<?php

namespace App\Http\Controllers\admin;

use App\admin\Blog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;


class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = DB::table('blog')->orderBy('id','desc')->get();
        return view('admin.blogList',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.blog');
    }

    /**
     * Compress and save an uploaded JPEG, PNG, or WEBP image as a lightweight .webp file.
     */
    private function saveCompressedWebp($file, $destinationPath)
    {
        $mime = $file->getMimeType();
        $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (!in_array($mime, $allowed, true)) {
            return null;
        }

        if (!is_dir($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $filename = time() . '_' . uniqid() . '.webp';
        $targetPath = rtrim($destinationPath, '/') . '/' . $filename;
        $tmpPath = $file->getPathname();

        if (!function_exists('imagewebp')) {
            $ext = $file->getClientOriginalExtension() ?: 'webp';
            $filename = time() . '_' . uniqid() . '.' . $ext;
            $file->move($destinationPath, $filename);
            return $filename;
        }

        $src = null;
        if ($mime === 'image/png') {
            $src = @imagecreatefrompng($tmpPath);
            if ($src) {
                imagepalettetotruecolor($src);
                imagealphablending($src, false);
                imagesavealpha($src, true);
            }
        } elseif ($mime === 'image/webp') {
            $src = @imagecreatefromwebp($tmpPath);
        } else {
            $src = @imagecreatefromjpeg($tmpPath);
        }

        if (!$src) {
            return null;
        }

        $origW = imagesx($src);
        $origH = imagesy($src);
        $maxDim = 1600;

        if ($origW > $maxDim || $origH > $maxDim) {
            if ($origW >= $origH) {
                $newW = $maxDim;
                $newH = (int) round(($origH * $maxDim) / $origW);
            } else {
                $newH = $maxDim;
                $newW = (int) round(($origW * $maxDim) / $origH);
            }
            $dst = imagecreatetruecolor($newW, $newH);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($src);
            $src = $dst;
        }

        $saved = imagewebp($src, $targetPath, 80);
        imagedestroy($src);

        return $saved ? $filename : null;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'title' => 'required',
            'blogFile' => 'required|image|mimes:jpeg,jpg,png,webp|max:10240',
            'description' => 'required',
        ],[
            'title.required' => 'Enter Blog Title !!!<br>',
            'blogFile.required' => 'Enter Blog Image !!!<br>',
            'blogFile.mimes' => 'Upload JPEG, JPG, PNG, or WEBP Image !!!<br>',
            'blogFile.max' => 'Blog Image must not be greater than 10 MB !!!<br>',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{
            $data = new Blog();

            $destinationPath = 'uploads/blog';
            $status = true;
            if ($request->hasFile('blogFile')) {
                $savedName = $this->saveCompressedWebp($request->file('blogFile'), $destinationPath);
                if ($savedName) {
                    $data->blog_photo = $savedName;
                } else {
                    $status = false;
                }
            }

            if($status){

                $data->blog_cat = $request->main_id;
                $data->author = $request->author;
                $data->img_alt = $request->img_alt;
                $data->img_title = $request->img_title;
                $data->meta_title = $request->meta_title;
                $data->meta_desc = $request->meta_desc;
                $data->meta_keyword = $request->meta_keyword;
                $data->schema_script = $request->schema_script;
                $data->blog_date = $request->date;
                $data->blog_title = $request->title;
                $data->blog_text = $request->description;
                $data->status = 1;

                $data->created_by = Auth::user()->id;
                $data->updated_by = Auth::user()->id;
                //print_r($data);

                if($data->save()){
                    return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Added!'));
                }else{
                    return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
                }
            }else {
                return (array("status" => false,"statusCode"=>'103', "data" => '', "message" => 'Upload JPEG, JPG, PNG, or WEBP Image!'));
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Blog::find($id);
        return view('admin.blog',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = \Validator::make($request->all(), [
            'title' => 'required',
            'blogFile' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:10240',
            'description' => 'required',
        ],[
            'title.required' => 'Enter Blog Title !!!<br>',
            'blogFile.mimes' => 'Upload JPEG, JPG, PNG, or WEBP Image !!!<br>',
            'blogFile.max' => 'Blog Image must not be greater than 10 MB !!!<br>',
        ]);

        if ($validator->fails())
        {
            return(array("status"=>false,"statusCode"=>'101',"data"=>'','message'=>$validator->errors()->all()));
        }else{

            $data = Blog::find($id);

            $destinationPath = 'uploads/blog';
            $status = true;
            if ($request->hasFile('blogFile')) {
                $savedName = $this->saveCompressedWebp($request->file('blogFile'), $destinationPath);
                if ($savedName) {
                    if (!empty($data->blog_photo) && file_exists($destinationPath . '/' . $data->blog_photo)) {
                        @unlink($destinationPath . '/' . $data->blog_photo);
                    }
                    $data->blog_photo = $savedName;
                } else {
                    $status = false;
                }
            }

            if($status){

                $data->blog_cat = $request->main_id;
                $data->author = $request->author;
                $data->img_alt = $request->img_alt;
                $data->img_title = $request->img_title;
                $data->meta_title = $request->meta_title;
                $data->meta_desc = $request->meta_desc;
                $data->meta_keyword = $request->meta_keyword;
                $data->schema_script = $request->schema_script;
                $data->blog_date = $request->date;
                $data->blog_title = $request->title;
                $data->blog_text = $request->description;

                $data->created_by = Auth::user()->id;
                $data->updated_by = Auth::user()->id;

                if($data->save()){
                    return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Edited Details!'));
                }else{
                    return(array("status"=>false,"statusCode"=>'104',"data"=>'','message'=>'Something Wrong! Try Again'));
                }
            }else {
                return (array("status" => false,"statusCode"=>'103', "data" => '', "message" => 'Upload JPEG, JPG, PNG, or WEBP Image!'));
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = DB::table('blog')->whereNull('deleted_at')->where(['id'=>$id])->delete();
        if($data){
            return(array("status"=>true,"statusCode"=>'100',"data"=>'',"message"=>'Successfully Deleted Details!'));
        }else{
            return(array("status"=>false,"statusCode"=>'1040',"data"=>'',"message"=>'Something went wrong! Try Again!'));
        }
    }

    public function status(Request $request){
        $data = Blog::find($request->id);
        if($data->status == 0){
            $data->status = 1;
        }else{
            $data->status = 0;
        }
        $data->save();
    }

    public function blogSearch(Request $request){
        if($request->ajax())
        {
            $query = DB::table('blog')->whereNull('deleted_at');

            $arr1 = $request->filter ? explode(",", $request->filter) : [];
            $date1 = isset($arr1[0]) ? trim($arr1[0]) : '';
            $date2 = isset($arr1[1]) ? trim($arr1[1]) : '';
            $category = trim((string) $request->category);
            $search = trim((string) $request->search);

            if ($category !== '') {
                $query->where('blog_cat', $category);
            }

            if ($date1 !== '' && $date2 !== '') {
                $query->whereBetween('blog_date', [$date1, $date2]);
            } elseif ($date1 !== '') {
                $query->where('blog_date', '>=', $date1);
            } elseif ($date2 !== '') {
                $query->where('blog_date', '<=', $date2);
            }

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('blog_title', 'like', '%' . $search . '%')
                      ->orWhere('author', 'like', '%' . $search . '%');
                });
            }

            $data = $query->orderBy('id', 'desc')->paginate('15');
            return view('admin.forms.BlogSearch', compact('data'))->render();
        }
    }
}
