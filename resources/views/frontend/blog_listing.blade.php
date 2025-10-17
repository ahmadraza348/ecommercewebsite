@extends('frontend.front-layouts.layout')
@section('title', 'Blog')

@section('content')
    <!-- Blog Area -->
    <section class="blog_area section_padding_100">
        <div class="container">
            <div class="row">
                @foreach ($blog as $item)
                    <div class="col-md-4 col-sm-12">
                        <div class="single_blog_area">
                            <div class="blog_post_thumb">
                                <a href="blogs/{{ $item->id }}"><img
                                        src="{{ asset('storage/' . $item->featured_image) }}"style="width:100%"
                                        alt="blog-post-thumb"></a>

                            </div>
                            <div class="blog_post_content">
                                <a href="blogs/{{ $item->id }}" class="blog_title">{{ $item->meta_title }}</a>
                                <p>{{ $item->meta_description }}...</p>
                                <a href="blogs/{{ $item->id }}">Continue Reading <i class="fa fa-angle-double-right"
                                        aria-hidden="true"></i></a>
                            </div>
                        </div>

                    </div>
                @endforeach


            </div>
            <div class="shop_pagination_area mt-30">
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm justify-content-center">
                        {{ $blog->links('pagination::bootstrap-4') }}
                    </ul>
                </nav>
            </div>


        </div>
    </section>
    <!-- Blog Area End -->


@endsection
