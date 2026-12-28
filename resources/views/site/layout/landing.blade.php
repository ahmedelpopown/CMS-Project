{{--
    Shared hero band. Pass the page title (and optionally a sub title):
    @include('site.layout.landing', ['title' => 'Articles'])
--}}
<section class="LandingPage col-12">
    <section class="landing col-12">
        <div class="col-12 col-lg-6">
            <span class="title">
                <h1>{{ $title }}</h1>
            </span>
            @isset($subTitle)
            <span class="subTitle">
                <p>{{ $subTitle }}</p>
            </span>
            @endisset
        </div>
    </section>
</section>
