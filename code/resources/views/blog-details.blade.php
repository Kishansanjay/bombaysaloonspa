@extends('layouts.app')
@section('title') <?php echo ucwords("{$data[0]->blog_title}"); ?>   @endsection
@section('metatag')
<link rel="canonical" href="http://bombaysalonspa.test/blog/{!! str_replace(' ', '-', $data[0]->blog_title) !!}" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="keywords" content="{{$data[0]->meta_keyword}}">
<meta name="description" content="{{$data[0]->meta_desc}}">
<meta name="author" content="{{$data[0]->author}}">
<meta name='robots' content='index, follow' />
<style>
    a{
    color: #aa0315!important;
    }
    ol{
        color: #231f20;
        font-size: 18px;
        margin-top: 20px!important;
    }
    .btn-outline-maincolor{
        max-width:370px!important;
    }
    .post ol, .post ul {
        margin-bottom: 10px!important;
    }
    .entry-content img{
        
        margin-top: 15px;        
    }
    .entry-content h2{ 
        margin-top: 15px;
        font-size: 24px;
        margin-bottom: 0px;        
    }
    .entry-content h3{ 
        margin-top: 15px;
        font-size: 20px;
        margin-bottom: 0px;        
    }
    .entry-content h1{ 
        font-size: 30px;
        line-height: 1.3;
    }
    .entry-content p{ 
        color: #231f20;
        font-size: 18px;
    }
    .post ul {
        margin-bottom: 15px!important;
        color: #231f20;
        font-size: 18px;
        margin-top: 20px;
    }
    .c-gutter-60 [class*=col-], .row.c-gutter-60>[class*=col-] {
        padding-left: 40px!important;
        padding-right: 40px!important;
    }
    @media only screen and (max-width: 800px){
        .entry-content{
            text-align: left;
        }
        .entry-content img{
            width :100%!important;
        }
        .entry-content h1 {
            font-size: 20px;
            line-height: 1.3;
        }
        .entry-content p {
            color: #231f20;
            font-size: 15px;
            line-height: 24px;
        }
        .entry-content h2 {
            margin-top: 15px;
            font-size: 19px;
            margin-bottom: 10px;
            line-height: 24px;
        }
        .entry-content h3 {
            margin-top: 15px;
            font-size: 17px;
            margin-bottom: 10px;
            line-height: 24px;
        }
        .post ul {
            color: #231f20;
            font-size: 15px;
            line-height: 24px;
        }
    }
</style>
@endsection
@section('content')
<section class="page_title bg-blogs s-overlay ls title-overlay s-py-25">
   <div class="container">
      <div class="row">
         <div class="fw-divider-space hidden-below-lg mt-130"></div>
         <div class="fw-divider-space hidden-above-lg mt-60"></div>
         <div class="col-md-12 text-center">
            <span>Blogs</span>
            <ol class="breadcrumb">
               <li class="breadcrumb-item">
                  <a href="{{url('/')}}">Home</a>
               </li>
               <li class="breadcrumb-item active">
                  Latest From Us
               </li>
            </ol>
         </div>
         <div class="fw-divider-space hidden-below-lg mt-130"></div>
         <div class="fw-divider-space hidden-above-lg mt-60"></div>
      </div>
   </div>
</section>
<section class="ls s-pt-70 s-pb-20 s-pb-sm-70 s-py-lg-100 s-py-xl-160 c-gutter-60">
   <div class="container">
      <div class="row">
         <main class="col-lg-9 col-xl-9 order-lg-2">
            <article class="vertical-item post text-left type-post status-publish format-standard has-post-thumbnail">
               <div class="item-media post-thumbnail">
                  <img src="{{asset('uploads/blog/'.$data[0]->blog_photo)}}" title="{{$data[0]->img_title}}" alt="{{$data[0]->img_alt}}" class="blogimg">
               </div>
               <div class="item-content border-0 text-center text-lg-left">
                  <div class="entry-content">
                     <h1 class="entry-title">
                        <?php echo ucwords("{$data[0]->blog_title}"); ?>
                     </h1>
                     <div class="entry-meta-head">
                        <div class="entery-views">
                           <span>Admin</span>
                        </div>
                        <div class="entry-date">
                           <div class="entry-author">
                              <i class="flaticon-profile"></i>
                              <span>{{date("d",strtotime($data[0]->blog_date))}}{{date("F",strtotime($data[0]->blog_date))}}</span>
                           </div>
                        </div>
                     </div>
                     <p class="blogdetailsdesc text-justify">
                        <?php echo $data[0]->blog_text; ?>
                     </p>
                     <a href="{{'/'}}#appointment" class="btn btn-outline-maincolor nav-btn">BOOK AN APPOINTMENT</a>
                  </div>
               </div>
            </article>
         </main>
         <aside class="col-lg-3 col-xl-3 order-lg-1">
            <div class="widget widget_categories">
               <h3 class="widget-title">RECENT POSTS</h3>
               <ul>
                  @if(isset($data2))
                  @foreach($data2 as $bg)
                  <li><a href="{{route('blog.detail',['name'=>str_replace(" ","-",$bg->blog_title)])}}"> <?php echo ucwords("{$bg->blog_title}"); ?></a></li>
                  @endforeach
                  @endif
               </ul>
            </div>
            <div class="widget widget_apsc_widget">
               <h3 class="widget-title">Share</h3>
               <div class="apsc-icons-wrapper clearfix apsc-theme-4">
                  <div class="apsc-each-profile">
                     <a class="apsc-facebook-icon clearfix" href="https://www.facebook.com/sharer/sharer.php?u=@if(isset($data)) {{route('blog.detail',['id'=>$data[0]->id,'name'=>str_replace(" ","-",$data[0]->blog_title)])}} @endif" target="_blank">
                     <div class="apsc-inner-block">
                        <span class="social-icon">
                        <i class="fa fa-facebook apsc-facebook"></i>
                        <span class="media-name">Facebook</span>
                        </span>
                     </div>
                     </a>
                  </div>
               </div>
            </div>
         </aside>
      </div>
   </div>
</section>
@endsection