@extends('frontend.layout.master')
<style>
    /* ── Blogs List Page (Master Redesign) ── */
    .ib-blog-page-section {
        background: #fdfdfd;
        margin-top:1rem;
    }
    
    /* Featured Card (Left) */
    .ib-featured-card {
        background: #fff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        transition: transform 0.3s;
        border: 1px solid #f0f0f0;
        margin-bottom: 30px;
    }
    .ib-featured-card:hover { transform: translateY(-5px); }
    
    .ib-featured-img-wrapper {
        position: relative;
        width: 100%;
        padding-top: 55%; /* Cinematic Wide */
        overflow: hidden;
    }
    .ib-featured-img {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        object-fit: cover;
    }
    .ib-featured-overlay {
        position: absolute;
        bottom: 0; left: 0; width: 100%;
        padding: 40px 20px 20px;
        background: linear-gradient(transparent, rgba(0,0,0,0.85));
        color: #fff;
    }
    .ib-featured-overlay-title {
        font-size: 28px;
        font-weight: 800;
        margin: 0;
        color: #ffbc00; /* Signature accent */
    }
    
    .ib-featured-meta {
        padding: 20px;
        background: #fff;
    }
    .ib-author-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
        font-size: 14px;
        color: #555;
    }
    .ib-author-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #eee;
        overflow: hidden;
    }
    .ib-author-avatar img { width: 100%; height: 100%; object-fit: cover; }
    
    .ib-featured-main-title {
        font-size: 22px;
        font-weight: 800;
        color: #111;
        line-height: 1.4;
    }

    /* Sidebar List (Right) */
    .ib-sidebar-blog-card {
        display: flex;
        gap: 15px;
        background: #fff;
        border-radius: 16px;
        padding: 12px;
        margin-bottom: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        border: 1px solid #f5f5f5;
        transition: all 0.3s;
    }
    .ib-sidebar-blog-card:hover { 
        border-color: var(--theme-purple);
        box-shadow: 0 6px 15px rgba(0,0,0,0.08);
    }
    
    .ib-sidebar-thumb {
        width: 100px;
        height: 75px;
        min-width: 100px;
        border-radius: 12px;
        overflow: hidden;
    }
    .ib-sidebar-thumb img { width: 100%; height: 100%; object-fit: cover; }
    
    .ib-sidebar-info {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ib-sidebar-title {
        font-size: 14px;
        font-weight: 700;
        color: #222;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .ib-sidebar-date {
        font-size: 11px;
        color: #888;
        margin-top: 5px;
    }
    
    /* Accent Override */
    .ib-featured-overlay-title { color: #ffbc00; }
    .text-theme { color: var(--theme-purple); }
    
    @media (max-width: 768px) {
        .ib-featured-overlay-title { font-size: 20px; }
    }
</style>

@section('content')
<section class="ib-blog-page-section">
    <div class="container">
        @if (isset($bloglist) && count($bloglist) > 0)
            <div class="row">
                <!-- Featured Side (Left) -->
                @php $featured = $bloglist->first(); @endphp
                <div class="col-lg-8">
                    <a href="{{ route('front.getBlogDetails', ['slug' => $featured->slug]) }}" class="text-decoration-none">
                        <div class="ib-featured-card">
                            <div class="ib-featured-img-wrapper">
                                <img class="ib-featured-img" src="{{ full_asset_path($featured->blogImage) }}" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" />
                                <div class="ib-featured-overlay">
                                    <h2 class="ib-featured-overlay-title">{{ $featured->title }}</h2>
                                </div>
                            </div>
                            <div class="ib-featured-meta">
                                <div class="ib-author-row">
                                    <div class="ib-author-avatar">
                                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="author">
                                    </div>
                                    <span>{{ $featured->author ?: 'Yuva Astro Team' }} | {{ date('D, M d, Y h:i A', strtotime($featured->postedOn ?: $featured->created_at)) }}</span>
                                </div>
                                <h3 class="ib-featured-main-title">
                                    Still Confused About {{ $featured->title }}? Read Rituals & Benefits Inside!
                                </h3>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- List Side (Right) -->
                <div class="col-lg-4">
                    <div class="ib-sidebar-list">
                        @foreach ($bloglist->slice(1) as $blog)
                            <a href="{{ route('front.getBlogDetails', ['slug' => $blog->slug]) }}" class="text-decoration-none">
                                <div class="ib-sidebar-blog-card">
                                    <div class="ib-sidebar-thumb">
                                        <img src="{{ full_asset_path($blog->blogImage) }}" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" />
                                    </div>
                                    <div class="ib-sidebar-info">
                                        <h4 class="ib-sidebar-title">{{ $blog->title }}</h4>
                                        <div class="ib-author-row m-0" style="font-size: 10px;">
                                            <div class="ib-author-avatar" style="width:16px; height:16px;">
                                                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="author">
                                            </div>
                                            <span>{{ $blog->author ?: 'Yuva Astro Team' }}</span>
                                        </div>
                                        <span class="ib-sidebar-date">{{ date('D, M d, Y h:i A', strtotime($blog->postedOn ?: $blog->created_at)) }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Pagination Controls -->
            <div class="mt-5 d-flex justify-content-center">
                {{ $bloglist->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <img src="/build/assets/images/no-data.png" alt="No data" width="200" class="mb-4">
                <h3 class="text-muted">No Blog Available At The Moment</h3>
                <a href="{{ route('front.home') }}" class="btn btn-primary mt-3" style="background: var(--theme-purple); border: none;">Go To Home</a>
            </div>
        @endif
    </div>
</section>
@endsection

