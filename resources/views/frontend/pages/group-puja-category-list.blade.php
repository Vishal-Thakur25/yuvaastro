@extends('frontend.layout.master')

@section('content')
<style>
    :root {
        --group-puja-bg: #f7f3ff;
        --group-puja-card-shadow: 0 18px 45px rgba(42, 28, 64, 0.16);
        --group-puja-accent: #2a1c40;
        --group-puja-ribbon: #6b4ca0;
    }

    .group-puja-categories-page {
        padding: 18px 0 48px;
        background:
            radial-gradient(circle at top right, rgba(107, 76, 160, 0.12), transparent 22%),
            linear-gradient(180deg, rgba(42, 28, 64, 0.04) 0%, #ffffff 28%);
    }

    .group-puja-categories-sec {
        padding: 26px 0 20px;
    }

    .group-puja-heading-main {
        margin: 0;
        font-size: 32px;
        font-weight: 800;
        color: var(--group-puja-accent);
        letter-spacing: -0.03em;
    }

    .group-puja-subtitle {
        margin: 10px 0 0;
        color: #6f6486;
        font-size: 0.98rem;
        max-width: 760px;
    }

    .group-puja-list-container {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 22px;
        padding: 10px 0 8px;
    }

    .group-puja-category-card {
        position: relative;
        aspect-ratio: 1 / 1;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--group-puja-card-shadow);
        background: #d7c2b8;
        transition: transform 0.28s ease, box-shadow 0.28s ease;
    }

    .group-puja-category-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 24px 52px rgba(42, 28, 64, 0.22);
    }

    .group-puja-category-link {
        position: relative;
        display: block;
        width: 100%;
        height: 100%;
        text-decoration: none !important;
        color: inherit;
    }

    .group-puja-img-wrapper {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background: linear-gradient(135deg, #ead7cb, #c9967f);
    }

    .group-puja-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
        transition: transform 0.45s ease;
    }

    .group-puja-category-card:hover .group-puja-img-wrapper img {
        transform: scale(1.06);
    }

    .group-puja-img-wrapper::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at left top, rgba(255, 243, 238, 0.85), transparent 38%),
            linear-gradient(180deg, rgba(42, 14, 7, 0) 30%, rgba(24, 8, 4, 0.18) 56%, rgba(10, 3, 1, 0.94) 100%);
        z-index: 1;
    }

    .group-puja-ribbon {
        position: absolute;
        top: 0;
        left: 0;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        padding: 7px 12px 8px;
        background: var(--group-puja-ribbon);
        color: #fff;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-radius: 0 0 12px 0;
        box-shadow: 0 10px 20px rgba(107, 76, 160, 0.28);
    }

    .group-puja-card-body {
        position: absolute;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 2;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        gap: 6px;
        padding: 18px 16px 14px;
    }

    .group-puja-title {
        margin: 0;
        color: #fff;
        font-size: 1.18rem;
        font-weight: 800;
        line-height: 1.25;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .group-puja-description {
        margin: 0;
        color: rgba(255, 255, 255, 0.88);
        font-size: 0.94rem;
        line-height: 1.45;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.28);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @media (max-width: 1199.98px) {
        .group-puja-list-container {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 991.98px) {
        .group-puja-list-container {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .group-puja-heading-main {
            font-size: 28px;
        }
    }

    @media (max-width: 575.98px) {
        .group-puja-categories-sec {
            padding: 32px 0 16px;
        }

        .group-puja-list-container {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .group-puja-heading-main {
            font-size: 26px;
        }

        .group-puja-card-body {
            padding: 16px;
        }

        .group-puja-category-card,
        .group-puja-category-link {
            aspect-ratio: 1 / 1;
        }
    }
</style>

@if($pujaCategories->isEmpty())
<div class="container mt-5 mb-5 justify-content-center">
    <div class="text-center">
        <img src="{{ asset('frontend/homeimage/360.png') }}" alt="No Group Puja Found" class="img-fluid" style="max-width: 250px;" />
        <h3 class="mt-4" style="color: var(--theme-purple-dark); font-weight: 700;">No Group Puja Category Found!</h3>
    </div>
</div>
@else
<div class="group-puja-categories-page">
    <div class="group-puja-categories-sec">
        <div class="container">
            <h2 class="text-center text-md-left text-capitalize group-puja-heading-main">Browse Group Puja Categories</h2>
            <p class="group-puja-subtitle text-center text-md-left">Explore group pujas by category and find the right session for your intention.</p>
        </div>
    </div>

    <div class="container">
        <div class="group-puja-list-container">
            @foreach ($pujaCategories as $category)
            <div class="group-puja-category-card">
                @php
                    $image = $category->image;
                    $displayImage = !empty($image) ? $image : 'build/assets/images/person.png';
                    $displayImageUrl = \Illuminate\Support\Str::startsWith($displayImage, ['http://', 'https://']) ? $displayImage : '/' . ltrim($displayImage, '/');
                    $categoryRibbon = $category->card_badge_text ?: 'Group Puja';
                    $categorySummary = $category->card_description ?: 'Explore group puja options in this category.';
                @endphp

                <a href="{{ route('front.groupPujaList', $category->id) }}" class="group-puja-category-link">
                    <span class="group-puja-ribbon">{{ $categoryRibbon }}</span>
                    <div class="group-puja-img-wrapper">
                        <img src="{{ $displayImageUrl }}"
                            onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                            alt="{{ $category->name }}">
                    </div>

                    <div class="group-puja-card-body">
                        <h3 class="group-puja-title">{{ $category->name }}</h3>
                        {{-- <p class="group-puja-description">{{ \Illuminate\Support\Str::limit($categorySummary, 62) }}</p> --}}
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<div class="mt-4 text-center pb-5">
    {{ $pujaCategories->links() }}
</div>
@endsection
