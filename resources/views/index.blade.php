@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
        <section class="section">
            <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/hero.jpg') }}" alt="">
            <div class="container py-5">
                <h1 class="mb-3">The day starts on the trail</h1>
                <p>Action is an outdoor club for people who run dirt, ride ridgelines, and climb rock before the week fills in.</p>
                <p>See the routes</p>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">Three ways out</h2>
                <div class="row gy-4">
                    <div class="col-md-4">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/hero.jpg') }}" alt="">
                        <h3 class="h4">Trail run</h3>
                        <p>Dawn miles on packed dirt, with the hills still quiet and the path marked by last week's footprints.</p>
                    </div>
                    <div class="col-md-4">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/second.jpg') }}" alt="">
                        <h3 class="h4">Ridge ride</h3>
                        <p>A mountain bike on open rock, where the line is the ridge and the descent is the reward.</p>
                    </div>
                    <div class="col-md-4">
                        <img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/content/third.jpg') }}" alt="">
                        <h3 class="h4">Rock face</h3>
                        <p>Hands on stone, a slow climb, and a view that arrives only after the hard moves.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/content/second.jpg') }}" alt="">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="mb-3">Leave the pavement</h2>
                        <p>The club meets where the road ends. Members keep a regular morning. Guests can join one outing before they sign on.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">Pick a season</h2>
                <div class="row gy-4">
                    <div class="col-md-4">
                        <h3 class="h4">Day out</h3>
                        <p>One guided route, with a gear check at the trailhead.</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="h4">Monthly</h3>
                        <p>Unlimited club outings on the trail, the ridge, and the rock.</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="h4">Crew</h3>
                        <p>A fixed group that trains the same hills together.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">Meet at the trailhead</h2>
                <p>Runs leave at dawn. Rides follow the ridge. Climbs take the afternoon light.</p>
            </div>
        </section>
    </div>

@endsection
