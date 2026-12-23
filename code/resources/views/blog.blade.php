@extends('layouts.app')
@section('title') Blog - Bombay Salon & Spa @endsection
@section('metatag')
<!-- Meta Name & Property Starts Here  -->

<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="Bombay Salon & Spa" />
<meta name="robots" content="index, follow">
<link rel='canonical' href="http://bombaysalonspa.test/blog" />
<meta property="og:url" content="http://bombaysalonspa.test/blog" />
<meta name="title" content="Blog - Bombay Salon & Spa">
<meta property="og:title" content="Blog - Bombay Salon & Spa" />

<!-- Meta Name & Property Ends Here -->

@endsection
@section('content')
<section class="page_title bg-blogs s-overlay ls title-overlay s-py-25" >
   <div class="container">
   <div class="row">
      <div class="fw-divider-space hidden-below-lg mt-130"></div>
      <div class="fw-divider-space hidden-above-lg mt-60"></div>
      <div class="col-md-12 text-center">
         @if(isset($name))
         <h1>{{$name}}</h1>
         @else
         <h1>Blogs</h1>
         @endif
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
<section class=" s-pt-70 s-pb-20 s-pb-sm-70 s-py-lg-100 s-pt-xl-160 s-pb-xl-70 c-gutter-5">
   <div class="container">
      <div class="row mb-4">
         <div class="col-12">
            <div class="bss-blog-toolbar">
               <div class="bss-blog-search-wrap">
                  <i class="fa fa-search" aria-hidden="true"></i>
                  <input type="search" id="blogSearchInput" name="search" class="form-control bss-blog-search"
                     placeholder="Search blog articles, beauty tips, or author..."
                     value="{{ $search ?? request('search', '') }}" aria-label="Search blog posts">
               </div>
               @if(isset($data))
               <div class="bss-blog-count" id="blogResultCount">
                  Showing {{ $data->firstItem() ?? 0 }}–{{ $data->lastItem() ?? 0 }} of {{ $data->total() }} articles
               </div>
               @endif
            </div>
         </div>
      </div>

      <div id="blogResults">
         <div class="row c-mb-40">
            <main class="col-12">
               @if(isset($data) && $data->count() > 0)
               <div class="row">
                  @foreach($data as $dt)
                  <div class="col-md-6 mb-4">
                     <article class="text-center text-md-left vertical-item post type-post status-publish format-standard h-100">
                        <div class="item-media post-thumbnail">
                           <a href="{{route('blog.detail',['name'=>str_replace(" ","-",$dt->blog_title)])}}">
                           <img src="{{asset('uploads/blog/'.$dt->blog_photo)}}" alt="{{ $dt->img_alt ?? $dt->blog_title }}" loading="lazy">
                           </a>
                        </div>
                        <div class="item-content">
                           <div class="entry-content">
                              <h3 class="entry-title">
                                 <a rel="bookmark" class="blogtitle" href="{{route('blog.detail',['name'=>str_replace(" ","-",$dt->blog_title)])}}">{{$dt->blog_title}}</a>
                              </h3>
                              <p class="blogdesc">{{substr(strip_tags($dt->blog_text),0,150)."...."}}</p>
                           </div>
                           <div class="entry-meta">
                              <span>{{date("d",strtotime($dt->blog_date))}} {{date("F",strtotime($dt->blog_date))}}</span>
                              <a href="{{route('blog.detail',['name'=>str_replace(" ","-",$dt->blog_title)])}}">read more</a>
                           </div>
                        </div>
                     </article>
                  </div>
                  @endforeach
               </div>

               @if($data->lastPage() > 1)
               <div class="row mt-4">
                  <div class="col-sm-12 d-flex justify-content-center">
                     <nav class="bss-blog-pagination" aria-label="Blog pagination">
                        {{ $data->links() }}
                     </nav>
                  </div>
               </div>
               @endif
               @else
               <div class="bss-blog-empty text-center py-5">
                  <h4>No blog articles found</h4>
                  <p class="text-muted mb-0">Try searching with a different keyword.</p>
               </div>
               @endif
            </main>
         </div>
      </div>
   </div>
</section>
@endsection

@section('stylesheetsection')
<style>
   .bss-blog-toolbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      padding: 16px 20px;
      background: #fdf9f4;
      border: 1px solid #eadfd2;
      border-radius: 14px;
   }
   .bss-blog-search-wrap {
      position: relative;
      flex: 1 1 320px;
      max-width: 480px;
   }
   .bss-blog-search-wrap i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #810b1b;
      font-size: 14px;
      pointer-events: none;
   }
   .bss-blog-search {
      height: 44px;
      padding: 8px 16px 8px 40px !important;
      border-radius: 999px !important;
      border: 1px solid #dccab8 !important;
      background: #ffffff !important;
      font-size: 14px;
      color: #2c1d1f;
      box-shadow: 0 2px 8px rgba(129, 11, 27, 0.05);
   }
   .bss-blog-search:focus {
      border-color: #810b1b !important;
      box-shadow: 0 0 0 3px rgba(129, 11, 27, 0.12) !important;
   }
   .bss-blog-count {
      font-size: 13px;
      font-weight: 600;
      color: #6b4e52;
   }
   .bss-blog-pagination .pagination {
      display: inline-flex;
      flex-wrap: wrap;
      gap: 6px;
      margin: 0;
      padding: 0;
      list-style: none;
   }
   .bss-blog-pagination .page-item .page-link {
      min-width: 40px;
      height: 40px;
      padding: 0 14px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 999px !important;
      border: 1px solid #e2d5c8;
      background: #ffffff;
      color: #5f0713;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.2s ease;
   }
   .bss-blog-pagination .page-item .page-link:hover {
      background: #faefe3;
      border-color: #810b1b;
      color: #810b1b;
   }
   .bss-blog-pagination .page-item.active .page-link {
      background: #810b1b !important;
      border-color: #810b1b !important;
      color: #ffffff !important;
      box-shadow: 0 4px 12px rgba(129, 11, 27, 0.25);
   }
   .bss-blog-pagination .page-item.disabled .page-link {
      opacity: 0.45;
      pointer-events: none;
   }
   .bss-blog-empty {
      background: #fdf9f4;
      border: 1px dashed #dccab8;
      border-radius: 14px;
   }
</style>
@endsection

@section('scriptcontent')
<script>
   (function() {
      var $input = $('#blogSearchInput');
      var $results = $('#blogResults');
      var debounceTimer = null;

      function loadBlogPage(url) {
         $results.css('opacity', '0.55');
         $.ajax({
            url: url,
            type: 'GET',
            success: function(html) {
               var $parsed = $('<div>').append($.parseHTML(html));
               var newResults = $parsed.find('#blogResults').html();
               var newCount = $parsed.find('#blogResultCount').html();
               if (newResults !== undefined) {
                  $results.html(newResults);
               }
               if (newCount !== undefined) {
                  $('#blogResultCount').html(newCount);
               }
               if (window.history && window.history.replaceState) {
                  window.history.replaceState({}, '', url);
               }
            },
            complete: function() {
               $results.css('opacity', '1');
            }
         });
      }

      function triggerSearch() {
         var q = $.trim($input.val() || '');
         var baseUrl = '{{ route("blog.show") }}';
         var targetUrl = q ? (baseUrl + '?search=' + encodeURIComponent(q)) : baseUrl;
         loadBlogPage(targetUrl);
      }

      $input.on('change', function() {
         clearTimeout(debounceTimer);
         triggerSearch();
      });

      $input.on('input', function() {
         clearTimeout(debounceTimer);
         debounceTimer = setTimeout(triggerSearch, 350);
      });

      $(document).on('click', '.bss-blog-pagination a.page-link', function(e) {
         var href = $(this).attr('href');
         if (!href || href === '#') return;
         e.preventDefault();
         loadBlogPage(href);
         $('html, body').animate({
            scrollTop: $('.bss-blog-toolbar').offset().top - 90
         }, 300);
      });
   })();
</script>
@endsection