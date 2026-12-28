@extends('site.app')

@section('title' , 'Home')

@section('content')

@include('site.layout.landing', [
    'title' => "Let's do it together.",
    'subTitle' => 'We travel the world in search of stories. Come along for the ride.',
])
    <div class="categories col-12 ">
        <!-- sm 10 -->
        <ul class="col-12 col-lg-7">
            @foreach ($categories as $category)
            <button class="btn_2">
                <a href="{{route('category.article', $category->id)}}">{{$category->name}}</a>
            </button>
            @endforeach
        </ul>
    </div>
</section>
<main class="container col-12">

    <div class="row col-12">
        <span class="title_featured col-12 col-md-auto">
            <h1>Most Viewed Article</h1>
        </span>
        <section class="featured">
            @foreach ($Most_viewed_article as $article)
            <div class="post col-12 col-md-6 col-lg-5">
                <img src="{{FileHelper::articleimage($article->image) }}" alt="">
                <div class="post_body col-12">
                    <span class="title_category col-3">
                        @foreach ($article->categories as $category)
                        <h6 class="mb-2">{{ $category->name }}</h6>
                        @endforeach
                    </span>
                    <a href="{{route('article.show', $article->id)}}">
                        <div class="body_">
                            <div class="col-12 title_post">
                                <h3>{{$article->title}}</h3>
                            </div>
                            <div class="owner col-12">
                                <span class="col-12">
                                    <span class=" img_name gap-2">
                                        <img src="{{FileHelper::authorimage($article->author->image) }}"
                                            class="card-img-top" alt="...">
                                        <p>{{ $article->author->name }}</p>
                                    </span>
                                    <div class="post_date">
                                        <p>{{$article->created_at}} </p>
                                    </div>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </section>
    </div>





    <div class="recent col-12 col-lg-10">

        <div class="container col-12">
            <div class="row  col-12">


                <div class="title2">

                    <h1 class="col-3">View Latest Post</h1>
                </div>


                <div class="col-12   row-2s">
                    @foreach ($articles as $Post)
                    <div class="col-sm-12 col-md-6 col-lg-12">
                        <div class="card h-100">
                            <a href="{{route('article.show', $Post->id)}}">
                                <div class="image-container">
                                    <img src="{{FileHelper::articleimage($Post->image)}}" class="card-img-top"
                                        alt="...">
                                </div>
                                <div class="card-body">
                                    <div class="text-center mb-2">
                                        @include('site.layout.Rating.rating', ['article'=>$Post])
                                    </div>
                                    <h5 class="card-title">{{$Post->title}}</h5>
                                </div>
                            </a>
                            <div class="card-footer">
                                <div class="img_name col-auto">
                                    <img src="{{FileHelper::authorimage($Post->author->image)}}" class="card-img-top" alt="...">
                                    <p>{{$Post->author->name}}</p>
                                </div>
                                <span class="date">
                                    <p>{{$Post->created_at}}</p>
                                </span>
                            </div>

                        </div>
                    </div>
                    @endforeach
                </div>

            </div>

        </div>
    </div>
</main>
@endsection