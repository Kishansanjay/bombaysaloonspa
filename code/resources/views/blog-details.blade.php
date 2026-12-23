@extends('layouts.app')
@section('title')
    <?php echo ucwords("{$data[0]->blog_title}"); ?>
@endsection
@section('metatag')
    <link rel="canonical" href="http://bombaysalonspa.test/blog/{!! str_replace(' ', '-', $data[0]->blog_title) !!}" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="{{ $data[0]->meta_keyword }}">
    <meta name="description" content="{{ $data[0]->meta_desc }}">
    <meta name="author" content="{{ $data[0]->author }}">
    <meta name='robots' content='index, follow' />
    <style>
        a {
            color: #aa0315 !important;
        }

        ol {
            color: #231f20;
            font-size: 18px;
            margin-top: 20px !important;
        }

        .btn-outline-maincolor {
            max-width: 370px !important;
        }

        .post ol,
        .post ul {
            margin-bottom: 10px !important;
        }

        .entry-content img {

            margin-top: 15px;
        }

        .entry-content h2 {
            margin-top: 15px;
            font-size: 24px;
            margin-bottom: 0px;
        }

        .entry-content h3 {
            margin-top: 15px;
            font-size: 20px;
            margin-bottom: 0px;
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
                            <a href="{{ url('/') }}">Home</a>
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
    <section class="ls s-pt-70 s-pb-20 blogdetailepage s-pb-sm-70 s-py-lg-100 s-py-xl-160 c-gutter-10">
        <div class="container">
            <div class="row">
                <main class="col-lg-9 col-xl-9 order-lg-2">
                    <article
                        class="vertical-item post text-left type-post status-publish format-standard has-post-thumbnail">
                        <div class="item-media post-thumbnail">
                            <img src="{{ asset('uploads/blog/' . $data[0]->blog_photo) }}" title="{{ $data[0]->img_title }}"
                                alt="{{ $data[0]->img_alt }}" class="blogimg" loading="lazy">
                        </div>
                        <div class="item-content bss-article-content border-0 text-left">
                            <div class="entry-content">
                                <div class="bss-article-meta">
                                    <span class="bss-meta-item">
                                        <i class="fab fa-user-o" aria-hidden="true"></i>
                                        <span>Admin</span>
                                    </span>
                                    <span class="bss-meta-sep" aria-hidden="true">&bull;</span>
                                    <span class="bss-meta-item">
                                        <i class="fa fa-calendar-o" aria-hidden="true"></i>
                                        <span>{{ date('d F Y', strtotime($data[0]->blog_date)) }}</span>
                                    </span>
                                </div>

                                <h1 class="entry-title bss-article-title">
                                    {{ ucwords($data[0]->blog_title) }}
                                </h1>

                                <div class="blogdetailsdesc bss-article-body">
                                    {!! $data[0]->blog_text !!}
                                </div>

                                <div class="bss-article-cta">
                                    <a href="{{ url('/') }}#appointment" class="bss-apply-btn">
                                        Book an Appointment <i class="fa fa-angle-right ml-2" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                </main>
                <aside class="col-lg-3 col-xl-3 order-lg-1 bss-blog-sidebar">
                    <div class="bss-sidebar-card mb-4">
                        <h3 class="bss-sidebar-title">Recent Posts</h3>
                        <ul class="bss-recent-list">
                            @if (isset($data2) && count($data2) > 0)
                                @foreach ($data2 as $bg)
                                    <li>
                                        <a
                                            href="{{ route('blog.detail', ['name' => str_replace(' ', '-', $bg->blog_title)]) }}">
                                            <span class="bss-recent-text">{{ ucwords($bg->blog_title) }}</span>
                                            <i class="fa fa-angle-right bss-recent-arrow" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                @endforeach
                            @else
                                <li class="text-muted py-2" style="font-size: 13.5px;">No recent posts available.</li>
                            @endif
                        </ul>
                    </div>

                    @php
                        $shareUrl =
                            isset($data) && count($data) > 0
                                ? route('blog.detail', [
                                    'id' => $data[0]->id,
                                    'name' => str_replace(' ', '-', $data[0]->blog_title),
                                ])
                                : url()->current();
                        $shareTitle = isset($data) && count($data) > 0 ? $data[0]->blog_title : 'Bombay Salon & Spa';
                    @endphp

                    <div class="bss-sidebar-card">
                        <h3 class="bss-sidebar-title">Share</h3>
                        <div class="bss-share-grid">
                            <a class="bss-share-btn bss-share-fb"
                                href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                                target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-facebook" aria-hidden="true"></i>
                                <span>Facebook</span>
                            </a>
                            <a class="bss-share-btn bss-share-wa"
                                href="https://api.whatsapp.com/send?text={{ urlencode($shareTitle . ' - ' . $shareUrl) }}"
                                target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                                <span>WhatsApp</span>
                            </a>
                            <button type="button" class="bss-share-btn bss-share-copy"
                                onclick="navigator.clipboard && navigator.clipboard.writeText('{{ $shareUrl }}'); this.querySelector('span').textContent='Copied!'; var el=this; setTimeout(function(){ el.querySelector('span').textContent='Copy Link'; }, 1800);">
                                <i class="fa fa-link" aria-hidden="true"></i>
                                <span>Copy Link</span>
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
