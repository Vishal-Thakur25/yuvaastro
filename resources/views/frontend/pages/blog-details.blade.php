@extends('frontend.layout.master')

@section('content')

<div class="blog-details-page">
    <div class="container blog-details-shell">
        <div class="blog-hero mb-4">
            <span class="blog-hero-kicker">Insight Article</span>
            <h1 class="blog-hero-title">{{ $blog->title }}</h1>
        </div>

        <div class="row blog-details-row">

        <!-- Main Blog Section -->
        <div class="col-lg-8 col-12 mb-4 mb-lg-0">

            <article class="blog-article-card">
            <!-- Blog Image/Video -->
            <div class="blog-media-frame mb-4">
                @php
                    $extension = pathinfo($blog->blogImage, PATHINFO_EXTENSION);
                    $videoExtensions = ['mp4', 'webm', 'ogg'];
                @endphp

                @if(in_array($extension, $videoExtensions))
                    <video class="w-100 blog-media" controls>
                        <source src="{{ full_asset_path($blog->blogImage) }}" type="video/{{ $extension }}">
                        Your browser does not support the video tag.
                    </video>
                @else
                    <img src="{{ full_asset_path($blog->blogImage) }}" 
                         onerror="this.onerror=null;this.src='/build/assets/images/person.png';" 
                         class="img-fluid w-100 blog-media" 
                         onclick="openImage('{{ full_asset_path($blog->blogImage) }}')" alt="{{ $blog->title }}">
                @endif
            </div>

            <!-- Blog Description -->
            <div class="blog-article-body">
                {!! $blog->description !!}
            </div>
            </article>
        </div>

        <!-- Sidebar Section -->
        <div class="col-lg-4 col-12">

            <div class="sticky-top blog-sidebar-sticky">
                <aside class="blog-sidebar-card">
                    <h2 class="blog-sidebar-title">
                        Explore More
                    </h2>

                    @foreach ($latestBlogs as $index => $latest)
                        @php
                            $extension = pathinfo($latest->blogImage, PATHINFO_EXTENSION);
                            $videoExtensions = ['mp4', 'webm', 'ogg'];
                        @endphp

                        <div class="blog-related-item">
                            @if(in_array($extension, $videoExtensions))
                                <video class="blog-related-thumb" width="72" height="72" muted>
                                    <source src="{{ full_asset_path($latest->blogImage) }}" type="video/{{ $extension }}">
                                </video>
                            @else
                                <img src="{{ full_asset_path($latest->blogImage) }}" 
                                     onerror="this.onerror=null;this.src='/build/assets/images/person.png';" 
                                     class="blog-related-thumb" width="72" height="72" 
                                     onclick="openImage('{{ full_asset_path($latest->blogImage) }}')" alt="{{ $latest->title }}">
                            @endif

                            <div class="flex-grow-1">
                                <a href="{{ route('front.getBlogDetails', $latest->slug) }}" 
                                   class="blog-related-link">
                                   {{ $latest->title }}
                                </a>
                                <small class="blog-related-meta">Read more &rarr;</small>
                            </div>
                        </div>
                    @endforeach

                </aside>
            </div>

        </div>

    </div>
</div>
</div>

<style>
    .blog-details-page {
        background:
            radial-gradient(circle at top left, rgba(111, 66, 193, 0.16), transparent 22%),
            linear-gradient(180deg, #fbf8ff 0%, #f4effd 100%);
        min-height: 100vh;
    }

    .blog-details-shell {
        max-width: 1320px;
    }

    .blog-hero {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #7c4ac7 100%);
        border-radius: 28px;
        margin-top:1rem;
        padding: 1.5rem 1.5rem 1.35rem;
        box-shadow: 0 18px 44px rgba(67, 36, 110, 0.18);
    }

    .blog-hero-kicker {
        display: inline-block;
        padding: .35rem .7rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        color: rgba(255, 255, 255, 0.88);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .blog-hero-title {
        margin: .95rem 0 0;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: clamp(1rem, 4vw, 2rem);
        line-height: 1.05;
        font-weight: 800;
        
    }

    .blog-details-row {
        row-gap: 1.5rem;
    }

    .blog-article-card,
    .blog-sidebar-card {
        background: #fff;
        border: 1px solid rgba(111, 66, 193, 0.12);
        border-radius: 24px;
        box-shadow: 0 16px 40px rgba(47, 22, 85, 0.08);
    }

    .blog-article-card {
        padding: 1.1rem;
    }

    .blog-media-frame {
        overflow: hidden;
        border-radius: 20px;
        background: #f5f0fc;
    }

    .blog-media {
        display: block;
        width: 100%;
        max-height: 470px;
        object-fit: cover;
        cursor: pointer;
        transition: transform 0.35s ease;
    }

    .blog-media:hover {
        transform: scale(1.02);
    }

    .blog-article-body {
        color: #43385a;
        font-size: 1.05rem;
        line-height: 1.85;
        font-family: 'Roboto', sans-serif;
        padding: .25rem .2rem .4rem;
    }

    .blog-article-body h1,
    .blog-article-body h2,
    .blog-article-body h3,
    .blog-article-body h4,
    .blog-article-body h5,
    .blog-article-body h6 {
        color: var(--theme-purple-dark);
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        margin-top: 1.4rem;
        margin-bottom: .75rem;
    }

    .blog-article-body a {
        color: var(--theme-purple-dark);
        font-weight: 600;
    }

    .blog-article-body img,
    .blog-article-body video,
    .blog-article-body iframe {
        max-width: 100%;
        height: auto;
        border-radius: 16px;
    }

    .blog-sidebar-sticky {
        top: 100px;
    }

    .blog-sidebar-card {
        padding: 1.25rem;
    }

    .blog-sidebar-title {
        margin: 0 0 1rem;
        font-size: 1.45rem;
        font-weight: 800;
        color: var(--theme-purple-dark);
        font-family: 'Poppins', sans-serif;
    }

    .blog-related-item {
        display: flex;
        align-items: center;
        gap: .9rem;
        padding: .85rem 0;
        border-bottom: 1px solid rgba(111, 66, 193, 0.10);
        transition: transform 0.25s ease, background-color 0.25s ease;
    }

    .blog-related-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .blog-related-item:hover {
        transform: translateX(4px);
    }

    .blog-related-thumb {
        width: 72px;
        height: 72px;
        flex: 0 0 72px;
        object-fit: cover;
        border-radius: 16px;
        display: block;
        background: #f5f0fc;
        cursor: pointer;
    }

    .blog-related-link {
        display: block;
        margin-bottom: .35rem;
        color: #231d32;
        font-weight: 700;
        line-height: 1.35;
        text-decoration: none;
        transition: color 0.25s ease;
    }

    .blog-related-link:hover {
        color: var(--theme-purple-dark);
        text-decoration: none;
    }

    .blog-related-meta {
        color: #7f7395;
    }

    @media (max-width: 991.98px) {
       
        .blog-hero {
            border-radius: 22px;
            padding: 1.25rem;
            margin-top:0;
        }

        .blog-hero-title {
            max-width: none;
        }

        .blog-sidebar-sticky {
            position: static !important;
        }
    }

    @media (max-width: 575.98px) {
        .blog-hero {
            border-radius: 22px;
            padding: 1.25rem;
            margin-top:0;
        }
        .blog-article-card,
        .blog-sidebar-card {
            border-radius: 20px;
        }

        .blog-article-card {
            padding: .85rem;
        }

        .blog-media-frame {
            border-radius: 16px;
        }

        .blog-related-thumb {
            width: 64px;
            height: 64px;
            flex-basis: 64px;
        }

        .blog-article-body {
            font-size: .98rem;
            line-height: 1.75;
        }
    }
</style>

@endsection
