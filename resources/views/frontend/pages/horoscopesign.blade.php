@extends('frontend.layout.master')
@section('content')
<style>
    /* ── Horoscope Page Redesign ── */
    :root {
        --theme-purple: #6f42c1;
        --theme-purple-dark: #5a32a3;
        --theme-purple-light: #f3f0ff;
        --accent-yellow: #ffbc00;
        --text-dark: #2c3e50;
        --text-muted: #6c757d;
        --border-color: #eaeaea;
    }

    /* Breadcrumbs */
    .ib-km-breadcrumb { background: var(--theme-purple-dark); padding: 12px 0; }
    .ib-km-breadcrumb .breadcrumbtext, .ib-km-breadcrumb .fa-home, .ib-km-breadcrumb a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; }
    .ib-km-breadcrumb a:hover { color: #fff; }

    /* Page Header */
    .ib-page-header { background: #fff; padding: 50px 0; border-bottom: 1px solid var(--border-color); text-align: center; }
    .ib-page-heading { font-size: 36px; font-weight: 800; color: var(--text-dark); margin-bottom: 15px; }
    .ib-page-heading span { color: var(--theme-purple); }
    .ib-page-desc { font-size: 16px; color: var(--text-muted); line-height: 1.6; max-width: 800px; margin: 0 auto; }

    /* Zodiac Grid & Cards */
    .ib-zodiac-section { padding: 60px 0; background: #fff; }
    .ib-zodiac-card {
        background: #fff; border-radius: 24px; padding: 30px 15px; text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04); border: 1px solid var(--border-color);
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none !important;
    }
    .ib-zodiac-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(111,66,193,0.12); border-color: var(--theme-purple-light); }
    
    .ib-zodiac-img-wrapper { 
        width: 110px; height: 110px; border-radius: 50%; background: var(--theme-purple-light); 
        display: flex; align-items: center; justify-content: center; margin-bottom: 20px; 
        transition: all 0.4s ease; padding: 15px; box-shadow: inset 0 0 20px rgba(255,255,255,0.5);
    }
    .ib-zodiac-card:hover .ib-zodiac-img-wrapper { background: var(--theme-purple); transform: scale(1.05); }
    .ib-zodiac-img { width: 100%; height: 100%; object-fit: contain; transition: transform 0.4s ease; }
    .ib-zodiac-card:hover .ib-zodiac-img { transform: scale(1.1); }
    
    .ib-zodiac-name { font-size: 18px; font-weight: 800; color: var(--text-dark); margin: 0; text-transform: uppercase; letter-spacing: 1px; transition: color 0.3s; }
    .ib-zodiac-card:hover .ib-zodiac-name { color: var(--theme-purple); }

    /* Content Area */
    .ib-content-section { background: var(--theme-purple-light); padding: 60px 0; border-top: 1px solid rgba(111,66,193,0.1); border-bottom: 1px solid rgba(111,66,193,0.1); }
    .ib-content-heading { font-size: 32px; font-weight: 800; color: var(--theme-purple-dark); margin-bottom: 30px; text-align: center; }
    .ib-content-text p { font-size: 16px; color: var(--text-dark); line-height: 1.8; margin-bottom: 20px; }

    /* CTA Banner */
    .ib-cta-container { padding: 60px 0; background: #fff; }
    .ib-cta-banner {
        background: linear-gradient(135deg, var(--theme-purple) 0%, var(--theme-purple-dark) 100%);
        border-radius: 30px; padding: 50px; color: #fff; position: relative; overflow: hidden;
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 40px;
        box-shadow: 0 20px 50px rgba(111,66,193,0.2);
    }
    .ib-cta-banner::before { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%); pointer-events: none; }
    .ib-cta-content { flex: 1; min-width: 300px; position: relative; z-index: 2; }
    .ib-cta-content h3 { font-size: 40px; font-weight: 800; margin-bottom: 15px; line-height: 1.2; text-transform: uppercase; }
    .ib-cta-content h3 span { color: var(--accent-yellow); }
    .ib-cta-content p { font-size: 20px; opacity: 0.9; margin-bottom: 30px; font-weight: 500; }
    
    .ib-cta-btn {
        background: var(--accent-yellow); color: var(--theme-purple-dark) !important; padding: 15px 35px; border-radius: 50px;
        font-weight: 800; font-size: 18px; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; transition: all 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .ib-cta-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(0,0,0,0.3); background: #fff; text-decoration: none; }
    .ib-cta-img-wrapper { position: relative; z-index: 2; flex: 0 0 auto; text-align: center; display: flex; justify-content: center; }
    .ib-cta-img-wrapper img { width: 100%; max-width: 280px; height: auto; object-fit: contain; filter: drop-shadow(0 15px 25px rgba(0,0,0,0.2)); }
    
    @media (max-width: 768px) {
        .ib-cta-banner { padding: 40px 30px; text-align: center; justify-content: center; flex-direction: column-reverse; }
        .ib-cta-content h3 { font-size: 32px; }
        .ib-cta-btn { justify-content: center; width: 100%; }
        .ib-cta-img-wrapper img { max-width: 220px; }
    }
</style>

    <div class="ib-km-breadcrumb d-none d-md-block">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span style="text-transform: capitalize;">
                        <span class="breadcrumbs">
                            <a href="/"><i class="fa fa-home"></i> Home</a>
                            <i class="fa fa-chevron-right text-white opacity-50 mx-2" style="font-size: 10px;"></i>
                            <a href="#">Horoscope</a>
                            <i class="fa fa-chevron-right text-white opacity-50 mx-2" style="font-size: 10px;"></i>
                            <span class="breadcrumbtext text-white">Daily Horoscope</span>
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="ib-page-header">
        <div class="container">
            <h1 class="ib-page-heading">Today’s <span>Horoscope</span></h1>
            <p class="ib-page-desc">
                Confused about how your day would turn out to be? Find out if today is the day to
                make big decisions. Read your Daily Horoscope forecast and get insights regarding different aspects
                of your life to plan your day better.
            </p>
        </div>
    </div>

    <div class="ib-zodiac-section">
        <div class="container">
            <div class="row justify-content-center">
                @foreach ($gethoroscopesign['recordList'] as $horoscopesign)
                    <div class="col-6 col-md-4 col-lg-3 col-xl-2 mb-4">
                        <a href="{{route('front.dailyHoroscope',['slug' => $horoscopesign['slug']])}}" title="{{$horoscopesign['name']}}" class="ib-zodiac-card">
                            <div class="ib-zodiac-img-wrapper">
                                <img class="ib-zodiac-img" src="{{ $horoscopesign['image'] }}" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="{{ $horoscopesign['name'] }}" />
                            </div>
                            <h3 class="ib-zodiac-name">{{$horoscopesign['name']}}</h3>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>


    <div class="ib-content-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h2 class="ib-content-heading">Why Should You Check Your Horoscope Daily?</h2>
                    <div class="ib-content-text">
                        <p>If today is the right day for new beginnings? Or if this day will have opportunities or challenges in store?</p>
                        <p>Every day is like a new page in the book of our life. While some days are for hustle, on some days all you need to do is take a back seat and let situations reveal their outcome. What if there is a way from which you can get clarity about your day ahead and know what needs to be done. The daily Horoscope of an individual is a prediction about what different situations in your life such as regarding career, health, relationship, etc. are going to be like.</p>
                        <p>The position of celestial bodies like the Sun, the Moon, and planets change frequently and they often enter into new Houses and Zodiac signs leaving the former ones. With this movement, the life situations of an individual also get affected.</p>
                        <p>Daily Horoscope is created by deeply analyzing the position and effect of the celestial bodies on a particular day and how it affects different aspects of the life of an individual.</p>
                        <p>Your Daily Horoscope can help you decipher upcoming challenges and reveal opportunities coming towards you. You get better clarity about the roadblocks that are restricting you to get peace of mind and success. These predictions give you greater confidence about your day ahead and help you steer your life in the right direction by making the right decisions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ib-cta-container">
        <div class="container">
            <div class="ib-cta-banner">
                <div class="ib-cta-content">
                    <h3>Will you be <span>Rich</span> and <span>Successful</span> in future?</h3>
                    <p>Know what's written in your stars! Connect with expert {{ucfirst($professionTitle)}}s directly.</p>
                    <a href="{{route('front.talkList')}}" class="ib-cta-btn">
                        Talk to an {{ucfirst($professionTitle)}} <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <div class="ib-cta-img-wrapper">
                    <img src="{{asset('frontend/homeimage/sucess.jpeg')}}" alt="Success Future" style="width:70%;border-radius:10%" >
                </div>
            </div>
        </div>
    </div>
@endsection
