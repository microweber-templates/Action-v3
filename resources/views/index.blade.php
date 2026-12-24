@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
<style>
    body.Action .navigation-holder,
    body.Action #footer-layout,
    body.Action .mw-powered-by {
        display: none !important;
    }
    .dm-page {
        background: #fff;
        color: #161616;
        font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
    }
    .dm-page h1,
    .dm-page h2,
    .dm-page h3,
    .dm-page h4,
    .dm-page h5,
    .dm-page h6,
    .dm-page p,
    .dm-page a,
    .dm-page li {
        font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
    }
    .dm-page h1,
    .dm-page h2,
    .dm-page h3,
    .dm-page h4,
    .dm-page h5,
    .dm-page h6 {
        color: #161616;
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    .dm-page a {
        text-decoration: none;
    }
    .dm-header {
        background: #fff;
        border-bottom: 1px solid #f2f2f2;
    }
    .dm-header-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        min-height: 84px;
        padding: 12px 8px;
    }
    .dm-wordmark {
        color: #111;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 0;
        white-space: nowrap;
    }
    .dm-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 22px;
        margin: 0;
        padding: 0;
        list-style: none;
        justify-content: center;
    }
    .dm-nav a {
        color: #222;
        font-size: 15px;
    }
    .dm-tools {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .dm-login {
        color: #111;
        font-weight: 700;
        font-size: 15px;
    }
    .dm-menu {
        display: none;
    }
    .dm-signup,
    .dm-btn,
    .dm-btn-ghost,
    .dm-contact {
        display: inline-block;
        border-radius: 4px;
        font-weight: 600;
        line-height: 1;
    }
    .dm-signup,
    .dm-btn,
    .dm-btn-ghost {
        padding: 14px 26px;
        font-size: 16px;
    }
    .dm-signup {
        background: #ff5670;
        color: #fff;
    }
    .dm-signup:hover {
        background: #000;
        color: #ff5670;
    }
    .dm-hero {
        padding: 72px 0 28px;
    }
    .dm-hero h1 {
        font-size: 52px;
        line-height: 1.12;
        margin: 0;
    }
    .dm-hero p {
        color: #8c93a4;
        font-size: 18px;
        line-height: 1.6;
        margin-bottom: 28px;
    }
    .dm-btn {
        background: #000;
        color: #fff;
        margin-right: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        white-space: normal;
        box-sizing: border-box;
        width: 157px;
        min-height: 70px;
        font-size: 18px;
        line-height: 18px;
        padding: 0.9em 2em;
    }
    .dm-btn:hover {
        background: #ff5670;
        color: #fff;
    }
    .dm-btn-ghost {
        background: #fff;
        color: #ff5670;
        border: 1px solid #ff5670;
    }
    .dm-btn-ghost:hover {
        background: #000;
        color: #fff;
        border-color: #fff;
    }
    .dm-hero-photos {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        margin-top: 48px;
    }
    .dm-hero-photos img,
    .dm-shot,
    .dm-blog-photos img {
        width: 100%;
        object-fit: cover;
        display: block;
    }
    .dm-hero-photos img {
        height: auto;
    }
    .dm-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-top: 28px;
    }
    .dm-stat {
        color: #fff;
        text-align: center;
        padding: 42px 16px;
        min-height: 210px;
    }
    .dm-stat h3,
    .dm-stat p,
    .dm-stat span {
        color: #fff;
    }
    .dm-stat h3 {
        font-size: 48px;
        margin: 0 0 8px;
    }
    .dm-stat span {
        display: block;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 10px;
    }
    .dm-stat p {
        color: #e1e1e1;
        margin: 0;
        font-size: 14px;
    }
    .dm-stat-blue { background: #3641b7; }
    .dm-stat-pink { background: #ff5670; }
    .dm-stat-gold { background: #fdb400; }
    .dm-stat-black { background: #000; }
    .dm-features {
        background: #f9fafb;
        padding: 88px 0;
    }
    .dm-features h2,
    .dm-block h2 {
        font-size: 36px;
        text-align: center;
        margin-bottom: 36px;
    }
    .dm-feature {
        background: #fff;
        padding: 36px 32px 28px;
        height: 100%;
    }
    .dm-icon {
        width: 70px;
        height: 70px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;
    }
    .dm-icon svg {
        width: 28px;
        height: 28px;
        fill: currentColor;
    }
    .dm-feature h3 {
        font-size: 20px;
        margin-bottom: 14px;
    }
    .dm-feature p,
    .dm-muted {
        color: #8c93a4;
        line-height: 1.7;
    }
    .dm-more {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 28px;
        font-weight: 600;
    }
    .dm-more svg {
        width: 18px;
        height: 18px;
        fill: currentColor;
    }
    .dm-block {
        padding: 88px 0;
    }
    .dm-block h2 {
        text-align: left;
        margin-bottom: 12px;
    }
    .dm-shot {
        height: auto;
    }
    .dm-specialist-visual {
        position: relative;
    }
    .dm-chart {
        position: absolute;
        width: 46%;
        height: auto;
        left: -6%;
        bottom: -8%;
    }
    .dm-says {
        position: relative;
    }
    .dm-says > input {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0 0 0 0);
    }
    .dm-say-1 {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
        gap: 32px;
        align-items: center;
    }
    .dm-say-2,
    .dm-say-clone {
        display: grid;
        grid-template-columns: 432px minmax(180px, 280px);
        gap: 28px;
        align-items: center;
        margin-top: 36px;
    }
    .dm-say-2 .dm-shot,
    .dm-say-clone .dm-shot {
        width: 432px;
        height: 500px;
        max-width: none;
        object-fit: cover;
    }
    .dm-say-nav {
        display: flex;
        gap: 8px;
        margin-top: 16px;
    }
    .dm-say-nav label {
        width: 40px;
        height: 40px;
        border: 1px solid #ffa028;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffa028;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
    }
    .dm-service {
        display: grid;
        grid-template-columns: 72px 1fr;
        gap: 8px 18px;
        padding: 18px 0;
        border-bottom: 1px solid #eee;
    }
    .dm-service strong {
        font-size: 22px;
        color: #c5c9d4;
    }
    .dm-service h3 {
        font-size: 22px;
        margin: 0 0 8px;
    }
    .dm-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 22px;
        margin: 0;
        padding: 0;
        list-style: none;
        color: #8c93a4;
    }
    .dm-step {
        display: flex;
        gap: 14px;
        margin-top: 22px;
    }
    .dm-step h3 {
        font-size: 18px;
        margin: 0 0 6px;
    }
    .dm-step p {
        color: #8c93a4;
        margin: 0;
    }
    .dm-quote {
        padding: 8px 8px 8px 0;
    }
    .dm-quote h3 {
        font-size: 26px;
        line-height: 1.25;
        margin: 8px 0 14px;
    }
    .dm-quote p {
        color: #8c93a4;
        line-height: 1.7;
    }
    .dm-stars {
        color: #fdb400;
        letter-spacing: 2px;
    }
    .dm-person {
        font-weight: 700;
        margin: 0;
    }
    .dm-role {
        color: #8c93a4;
        margin: 0;
    }
    .dm-post {
        padding: 18px 0 28px;
        border-bottom: 1px solid #f0f0f0;
    }
    .dm-post time {
        color: #8c93a4;
        font-size: 14px;
    }
    .dm-post h3 {
        font-size: 24px;
        margin: 8px 0 12px;
    }
    .dm-blog-photos {
        display: grid;
        gap: 18px;
    }
    .dm-blog-photos img {
        height: auto;
    }
    .dm-cta-wrap {
        padding: 10px 0 72px;
    }
    .dm-cta {
        background: #ffa028;
        padding: 72px 48px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }
    .dm-cta h2,
    .dm-cta p {
        color: #fff;
    }
    .dm-cta h2 {
        font-size: 32px;
        margin: 0 0 10px;
    }
    .dm-cta p {
        margin: 0;
        max-width: 640px;
    }
    .dm-contact {
        background: #fff;
        color: #ffa028;
        padding: 16px 32px;
        font-size: 18px;
        white-space: nowrap;
    }
    .dm-footer {
        padding: 56px 0 28px;
        border-top: 1px solid #f3f3f3;
    }
    .dm-footer h2 {
        font-size: 22px;
        margin-bottom: 12px;
    }
    .dm-footer h3 {
        font-size: 16px;
        margin-bottom: 14px;
    }
    .dm-footer p,
    .dm-footer a {
        color: #555;
    }
    .dm-footer ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .dm-footer li {
        margin-bottom: 10px;
    }
    .dm-social {
        display: flex;
        gap: 10px;
        margin-top: 16px;
    }
    .dm-social a {
        width: 34px;
        height: 34px;
        border-radius: 999px;
        background: #ff5670;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
    }
    .dm-fineprint {
        border-top: 1px solid #eee;
        margin-top: 28px;
        padding-top: 16px;
        color: #888;
        font-size: 13px;
    }
    @media (max-width: 991px) {
        .dm-cta,
        .dm-hero-photos,
        .dm-stats {
            display: block;
        }
        .dm-header {
            border-bottom: 0;
        }
        .dm-header-bar {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            gap: 0;
            min-height: 0;
            padding: 22px 0 16px;
        }
        .dm-wordmark {
            display: block;
            padding: 5px 0;
            line-height: 22px;
            letter-spacing: 0.7px;
            color: #000;
        }
        .dm-header nav,
        .dm-nav {
            display: none;
            margin: 0;
        }
        .dm-header.is-open nav {
            display: block;
            margin-top: 12px;
        }
        .dm-header.is-open .dm-nav {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }
        .dm-tools {
            justify-content: center;
            margin-top: 12px;
        }
        .dm-login {
            font-size: 16px;
            font-weight: 600;
            line-height: 23px;
            color: #000;
        }
        .dm-header .dm-signup {
            width: 157px;
            height: 58px;
            padding: 0;
            font-size: 20px;
            font-weight: 500;
            line-height: 20px;
            border-radius: 0;
            border: 1px solid #ff5670;
            box-sizing: border-box;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .dm-menu {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 49px;
            margin-top: 16px;
            padding: 0;
            border: 1px solid #ff5670;
            border-radius: 0;
            background: transparent;
            box-sizing: border-box;
            cursor: pointer;
            line-height: 1;
        }
        .dm-menu .mdi,
        .dm-menu .mdi:before {
            font-family: "Material Design Icons";
            font-size: 24px;
            line-height: 24px;
            width: 24px;
            height: 24px;
            color: #ff5670;
            font-style: normal;
            font-weight: normal;
        }
        .dm-hero h1 {
            font-size: 36px;
        }
        .dm-hero-photos img,
        .dm-stat {
            margin-top: 16px;
        }
        .dm-chart {
            display: none;
        }
        #service .dm-shot {
            width: 307px;
            height: 259px;
            object-fit: cover;
        }
        .dm-specialist-visual > .dm-shot {
            width: 251px;
            height: 278px;
            object-fit: cover;
        }
        .dm-say-1,
        .dm-say-2,
        .dm-say-clone {
            grid-template-columns: 1fr;
        }
        .dm-say-2 .dm-shot,
        .dm-say-clone .dm-shot {
            width: 266px;
            height: 500px;
            max-width: 100%;
        }
        .dm-cta {
            padding: 36px 22px;
        }
        .dm-contact {
            margin-top: 18px;
        }
    }
    @media (min-width: 992px) {
        #service .dm-shot {
            width: 356px;
            height: 553px;
            object-fit: cover;
        }
        .dm-specialist-visual {
            width: 432px;
            min-height: 1166px;
            margin-left: auto;
        }
        .dm-specialist-visual > .dm-shot {
            width: 432px;
            height: 1166px;
            object-fit: cover;
        }
        .dm-chart {
            width: 428px;
            height: 402px;
            left: -147px;
            top: 896px;
            bottom: auto;
        }
    }
/* mw-menu-close */
.dm-header.is-open .dm-menu { position: relative; }
.dm-header.is-open .dm-menu span { visibility: hidden; }
.dm-header.is-open .dm-menu::before {
    content: "\00d7";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ff5670;
    font-size: 32px;
    line-height: 1;
    font-weight: 300;
    pointer-events: none;
}

</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">

    <div class="dm-page" id="top">
        <header class="dm-header">
            <div class="container">
                <div class="dm-header-bar">
                    <a class="dm-wordmark" href="#top">DM. Agency</a>
                    <nav aria-label="Primary">
                        <ul class="dm-nav">
                            <li><a href="#top">Home</a></li>
                            <li><a href="#service">Service</a></li>
                            <li><a href="#about">About</a></li>
                            <li><a href="#blog">Blog</a></li>
                        </ul>
                    </nav>
                    <div class="dm-tools">
                        <a class="dm-login" href="#signup">Log In</a>
                        <a class="dm-signup" id="signup" href="#analysis">Sign Up</a>
                    </div>
                    <button class="dm-menu" type="button" aria-label="Toggle navigation" aria-expanded="false" onclick="var h=this.closest('.dm-header'); h.classList.toggle('is-open'); this.setAttribute('aria-expanded', h.classList.contains('is-open') ? 'true' : 'false');">
                        <span class="mdi mdi-text" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </header>

        <section class="dm-hero">
            <div class="container">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-7">
                        <h1>You've Got A Business,<br>We Have Got Brilliant<br>Minds</h1>
                    </div>
                    <div class="col-lg-5">
                        <p>Founded in 2022 by a team of professional designers, developers &amp; creative thinkers</p>
                        <a class="dm-btn" href="#service">Get Started</a>
                        <a class="dm-btn-ghost" href="#about">Play Video</a>
                    </div>
                </div>
                <div class="dm-hero-photos">
                    <img src="{{ template_asset('img/agency/hero-1.png') }}" alt="">
                    <img src="{{ template_asset('img/agency/hero-2.png') }}" alt="">
                    <img src="{{ template_asset('img/agency/hero-3.png') }}" alt="">
                </div>
                <div class="dm-stats">
                    <div class="dm-stat dm-stat-blue">
                        <h3>99%</h3>
                        <span>Client retetion</span>
                        <p>100% satisfy clients in Our Work</p>
                    </div>
                    <div class="dm-stat dm-stat-pink">
                        <h3>12+</h3>
                        <span>Years of experience</span>
                        <p>The world wide best experience</p>
                    </div>
                    <div class="dm-stat dm-stat-gold">
                        <h3>80+</h3>
                        <span>Professionals</span>
                        <p>Best and professional our work</p>
                    </div>
                    <div class="dm-stat dm-stat-black">
                        <h3>60M</h3>
                        <span>Project done</span>
                        <p>99% succesfully all Project done</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="dm-features" id="about">
            <div class="container">
                <h2>The Best Features We Present</h2>
                <div class="row gy-4">
                    <div class="col-lg-6">
                        <article class="dm-feature">
                            <div class="dm-icon" style="background: rgba(54, 65, 183, 0.2); color: #3641b7;">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.6l2.4 6.3 6.7.4-5.2 4.2 1.8 6.5L12 16.8 6.3 20l1.8-6.5L2.9 9.3l6.7-.4L12 2.6z"/></svg>
                            </div>
                            <h3>Best Technology Tools</h3>
                            <p>Finding the perfect learning tool for Flash is a daunting task to any novice web developer. One can find help in a number of ways through books, friends and private tutors.</p>
                            <a class="dm-more" style="color:#3641b7;" href="#service">Know More <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h12m0 0-5-5m5 5-5 5" stroke="currentColor" stroke-width="2" fill="none"/></svg></a>
                        </article>
                    </div>
                    <div class="col-lg-6">
                        <article class="dm-feature">
                            <div class="dm-icon" style="background: rgba(255, 86, 112, 0.2); color: #ff5670;">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13 2 4 14h7l-1 8 10-14h-7l0-6z"/></svg>
                            </div>
                            <h3>Fast &amp; Responsive Result</h3>
                            <p>Finding the perfect learning tool for Flash is a daunting task to any novice web developer. One can find help in a number of ways through books, friends and private tutors.</p>
                            <a class="dm-more" style="color:#ff5670;" href="#service">Know More <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h12m0 0-5-5m5 5-5 5" stroke="currentColor" stroke-width="2" fill="none"/></svg></a>
                        </article>
                    </div>
                    <div class="col-lg-6">
                        <article class="dm-feature">
                            <div class="dm-icon" style="background: rgba(253, 180, 0, 0.25); color: #fdb400;">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 10V7a5 5 0 0 1 10 0v3h1a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h1zm2 0h6V7a3 3 0 0 0-6 0v3z"/></svg>
                            </div>
                            <h3>Data Security Guarantee</h3>
                            <p>Finding the perfect learning tool for Flash is a daunting task to any novice web developer. One can find help in a number of ways through books, friends and private tutors.</p>
                            <a class="dm-more" style="color:#fdb400;" href="#service">Know More <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h12m0 0-5-5m5 5-5 5" stroke="currentColor" stroke-width="2" fill="none"/></svg></a>
                        </article>
                    </div>
                    <div class="col-lg-6">
                        <article class="dm-feature">
                            <div class="dm-icon" style="background: rgba(22, 22, 22, 0.08); color: #222;">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7a2 2 0 0 1 2-2h7l2 2h3a2 2 0 0 1 2 2v2H4V7zm0 4h18v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-6z"/></svg>
                            </div>
                            <h3>More Flexible Pricing</h3>
                            <p>Finding the perfect learning tool for Flash is a daunting task to any novice web developer. One can find help in a number of ways through books, friends and private tutors.</p>
                            <a class="dm-more" style="color:#222;" href="#service">Know More <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h12m0 0-5-5m5 5-5 5" stroke="currentColor" stroke-width="2" fill="none"/></svg></a>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="dm-block" id="service">
            <div class="container">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <h2>Our Best Service</h2>
                        <p class="dm-muted">We present the best digital marketing service carried out professionally</p>
                        <img class="dm-shot" src="{{ template_asset('img/agency/service-keyboard.png') }}" alt="">
                    </div>
                    <div class="col-lg-6">
                        <article class="dm-service">
                            <strong>01</strong>
                            <div>
                                <h3>Research</h3>
                                <ul class="dm-chips">
                                    <li>Prototyping</li>
                                    <li>User Journey Design</li>
                                    <li>User Research</li>
                                </ul>
                            </div>
                        </article>
                        <article class="dm-service">
                            <strong>02</strong>
                            <div>
                                <h3>Product Design</h3>
                                <ul class="dm-chips">
                                    <li>Platform Architecture</li>
                                    <li>Web &amp; Mobile Applications</li>
                                    <li>Service here</li>
                                </ul>
                            </div>
                        </article>
                        <article class="dm-service">
                            <strong>03</strong>
                            <div>
                                <h3>Visual Design</h3>
                                <ul class="dm-chips">
                                    <li>Design Systems Analysis</li>
                                    <li>Communication Design</li>
                                    <li>Nice Design</li>
                                </ul>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="dm-block" style="padding-top: 10px;">
            <div class="container">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <h2>Specialist In Avoiding Clients<br>On Financial Challenges</h2>
                        <p class="dm-muted">We are idea generators, goal seekers, challenge-thirty professionals, creators of unique internet projects, We deliver uncover.</p>
                        <div class="dm-step">
                            <div class="dm-icon" style="background:#fff3e6; color:#ffa028; width:48px; height:48px; flex:0 0 48px;">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 11h5v-2h-4V6h-2v7z"/></svg>
                            </div>
                            <div>
                                <h3>First Working Process</h3>
                                <p>We are idea generators, goal seekers, challenge-thirty professionals, creators of unique internet project</p>
                            </div>
                        </div>
                        <div class="dm-step">
                            <div class="dm-icon" style="background:#fff3e6; color:#ffa028; width:48px; height:48px; flex:0 0 48px;">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 11a3 3 0 1 0-3-3 3 3 0 0 0 3 3zm8 0a3 3 0 1 0-3-3 3 3 0 0 0 3 3zM8 13c-2.7 0-6 1.3-6 4v2h8v-2c0-1.2.5-2.2 1.3-3.1A9 9 0 0 0 8 13zm8 0c-.5 0-1 0-1.5.1 1.5.9 2.5 2.2 2.5 3.9v2h7v-2c0-2.7-3.3-4-6-4z"/></svg>
                            </div>
                            <div>
                                <h3>Dedicated Team</h3>
                                <p>We are idea generators, goal seekers, challenge-thirty professionals, creators of unique internet project</p>
                            </div>
                        </div>
                        <div class="dm-step">
                            <div class="dm-icon" style="background:#fff3e6; color:#ffa028; width:48px; height:48px; flex:0 0 48px;">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 4 6v6c0 5 3.4 8.4 8 10 4.6-1.6 8-5 8-10V6l-8-4z"/></svg>
                            </div>
                            <div>
                                <h3>24/7 Hours Support</h3>
                                <p>We are idea generators, goal seekers, challenge-thirty professionals, creators of unique internet project</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="dm-specialist-visual">
                            <img class="dm-shot" src="{{ template_asset('img/agency/specialist-laptop.png') }}" alt="">
                            <img class="dm-chart" src="{{ template_asset('img/agency/specialist-chart.png') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="dm-block" style="padding-top: 20px;">
            <div class="container">
                <h2>Don't Believe<br>Me Check Client Says</h2>
                <div class="dm-says">
                    <input type="radio" name="dm-say" id="dm-say-1" checked>
                    <input type="radio" name="dm-say" id="dm-say-2">
                    <div class="dm-say dm-say-1">
                        <img class="dm-shot" src="{{ template_asset('img/agency/quote-mohammed.jpg') }}" alt="">
                        <article class="dm-quote">
                            <div class="dm-stars" aria-hidden="true">★★★★★</div>
                            <h3>Save Time Managing Social Media For Business</h3>
                            <p>There are many variations passages of Lorem Ipsum available, but the majority have suffered alteratiomn in some form, by injected or randomised. words which don't look even slightly believable if you are going to use</p>
                            <p class="dm-person">Mohammed Fahim</p>
                            <p class="dm-role">UI/UX Designer</p>
                        </article>
                    </div>
                    <div class="dm-say dm-say-2">
                        <img class="dm-shot" src="{{ template_asset('img/agency/quote-dominic.jpg') }}" alt="">
                        <article class="dm-quote">
                            <div class="dm-stars" aria-hidden="true">★★★★★</div>
                            <h3>Save Time Managing Social Media For Business</h3>
                            <p>There are many variations passages of Lorem Ipsum available, but the majority have suffered alteratiomn in some form, by injected or randomised. words which don't look even slightly believable if you are going to use</p>
                            <p class="dm-person">Mr Dominic Torres</p>
                            <p class="dm-role">UI/UX Designer</p>
                        </article>
                    </div>
                    <div class="dm-say dm-say-clone">
                        <img class="dm-shot" src="{{ template_asset('img/agency/quote-mohammed.jpg') }}" alt="">
                        <article class="dm-quote">
                            <div class="dm-stars" aria-hidden="true">★★★★★</div>
                            <h3>Save Time Managing Social Media For Business</h3>
                            <p>There are many variations passages of Lorem Ipsum available, but the majority have suffered alteratiomn in some form, by injected or randomised. words which don't look even slightly believable if you are going to use</p>
                            <p class="dm-person">Mohammed Fahim</p>
                            <p class="dm-role">UI/UX Designer</p>
                        </article>
                    </div>
                    <div class="dm-say-nav">
                        <label for="dm-say-1">‹</label>
                        <label for="dm-say-2">›</label>
                    </div>
                </div>
            </div>
        </section>

        <section class="dm-block" id="blog" style="padding-top: 10px;">
            <div class="container">
                <h2>Our Latest Blog</h2>
                <div class="row gy-4">
                    <div class="col-lg-7">
                        <article class="dm-post">
                            <time datetime="2022-12-01">01 Dec 2022</time>
                            <h3>7 Best Call Recording Software Options for Your company</h3>
                            <p class="dm-muted">Amcorper usique ac dolor nec nisi ptqe . Bulum sed uiltersc mi morbi dim puru . Lorem ipsum dolor sit amet, et postiulart…</p>
                            <a class="dm-more" style="color:#ff5670;" href="#analysis">Read More</a>
                        </article>
                        <article class="dm-post">
                            <time datetime="2022-12-01">01 Dec 2022</time>
                            <h3>Your Guide to Awesome Automated Marketing Campaigns</h3>
                            <p class="dm-muted">Amcorper usique ac dolor nec nisi ptqe . Bulum sed uiltersc mi morbi dim puru . Lorem ipsum dolor sit amet, et postiulart…</p>
                            <a class="dm-more" style="color:#ff5670;" href="#analysis">Read More</a>
                        </article>
                    </div>
                    <div class="col-lg-5">
                        <div class="dm-blog-photos">
                            <img src="{{ template_asset('img/agency/blog-recording.jpg') }}" alt="">
                            <img src="{{ template_asset('img/agency/blog-campaign.jpg') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="dm-cta-wrap" id="analysis">
            <div class="container">
                <div class="dm-cta">
                    <div>
                        <h2>Get Free Marketing Analysis</h2>
                        <p>Amet minim mallit non desnit Lorem Ipsum ast sit aliqua dolor do amet sit velit lorem ipsum velit</p>
                    </div>
                    <a class="dm-contact" href="#signup">Contact</a>
                </div>
            </div>
        </section>

        <footer class="dm-footer">
            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-3">
                        <h2>DM. Agency</h2>
                        <p>Leading digital agency with solid design and development expertise. We build readymade websites, mobile applications, and elaborate online business services.</p>
                        <div class="dm-social">
                            <a href="https://facebook.com/" aria-label="Facebook">f</a>
                            <a href="https://twitter.com/" aria-label="Twitter">t</a>
                            <a href="https://instagram.com/" aria-label="Instagram">i</a>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <h3>Company</h3>
                        <ul>
                            <li><a href="#service">Our Service</a></li>
                            <li><a href="#service">Categories</a></li>
                            <li><a href="#about">Portfolio</a></li>
                            <li><a href="#about">Best Features</a></li>
                            <li><a href="#signup">Premium Member</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3">
                        <h3>Support</h3>
                        <ul>
                            <li><a href="#signup">Sign Up</a></li>
                            <li><a href="#analysis">Contact</a></li>
                            <li><a href="#about">Office Map</a></li>
                            <li><a href="#blog">FAQs</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3">
                        <h3>Contact</h3>
                        <ul>
                            <li><a href="#analysis">Newsletter</a></li>
                            <li><a href="#about">Software Tools</a></li>
                            <li><a href="#service">Partnership</a></li>
                            <li><a href="#service">Brand Product</a></li>
                            <li><a href="#signup">Get The App</a></li>
                        </ul>
                    </div>
                </div>
                <p class="dm-fineprint">© All Rights Reserved. DM. Agency</p>
            </div>
        </footer>
    </div>

<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.dm-header');
    var btn = document.querySelector('.dm-menu');
    var nav = document.querySelector('.dm-nav');
    if (!root || !nav) return;
    function isOpen() { return root.classList.contains('is-open'); }
    function closeMenu() {
        root.classList.remove('is-open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</div>
@endsection
