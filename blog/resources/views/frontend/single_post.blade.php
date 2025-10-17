@extends('frontend.front-layouts.layout')
@section('title', 'Blog ')

@section('content')
    <section class="singl-blog-post-area section_padding_100_50">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 ">
                    <!-- Blog Details Area -->
                    <div class="blog-details-area mb-50">
                        <!-- Image -->
                        <img class="mb-30" src="{{ asset('storage/' . $blog_post->featured_image) }}"style="width:100%"
                            alt="blog-img">

                        <!-- Blog Title -->
                        <h3 class="mb-30">{{ $blog_post->meta_title }}</h3>

                        <!-- Bar Area -->
                        <div class="status-bar mb-15">
                            <a href="#"><i class="icofont-user-male"></i> admin</a>
                            <a href="#"><i class="icofont-ui-clock"></i>
                                {{ $blog_post->created_at->diffForHumans() }}</a>

                        </div>

                        {!! $blog_post->long_description !!}
                    </div>

                    <div class="comments-area">
                        <div class="comment_area mb-50 clearfix">
                            <h5 class="mb-4">{{ count($blog_comment) }} Comments</h5>
                            <ul class="comment-list">
                                @foreach ($blog_comment as $comment)
                                    <li class="comment">
                                        <div class="comment-wrapper clearfix">
                                            @if ($comment->parent_id == 0)
                                                <div class="comment-meta">
                                                    <div class="comment-author-img">
                                                        <img class="img-circle"
                                                            src="{{ asset('frontend/img/no-profile.png') }}" alt="">
                                                    </div>
                                                </div>
                                                <div class="comment-content">
                                                    <h5 class="comment-author">{{ $comment->name }}</h5>
                                                    <p>{{ $comment->comment }}</p>
                                                    <a href="#" class="reply-button">Reply</a>
                                                </div>
                                            @endif
                                        </div>

                                        @if ($comment->parent_id != 0)
                                            <ul class="children">
                                                <li class="single_comment_area">
                                                    <div class="comment-wrapper clearfix">
                                                        <div class="comment-meta">
                                                            <div class="comment-author-img">
                                                                <img class="img-circle"
                                                                    src="{{ asset('frontend/img/no-profile.png') }}"
                                                                    alt="">
                                                            </div>
                                                        </div>
                                                        <div class="comment-content">
                                                            <h5 class="comment-author">{{ $comment->name }}
                                                            </h5>
                                                            <p>{{ $comment->comment }}</p>
                                                            <a href="#" class="reply-button">Reply</a>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        @endif

                                        <!-- Reply Form (Initially hidden) -->
                                        <div class="reply-form" style="display: none;">
                                            <div class="comment-wrapper clearfix">
                                                <div class="comment-meta">
                                                    <div class="comment-author-img">
                                                        <img class="img-circle"
                                                            src="{{ asset('frontend/img/no-profile.png') }}"
                                                            alt="">
                                                    </div>
                                                </div>
                                                <div class="comment-content">
                                                    <form class="reply-comment-form"
                                                        action="{{ route('reply_to_comment', ['comment_id' => $comment->id]) }}"
                                                        method="post">
                                                        @csrf
                                                        <div class="form-group mb-30">
                                                            <textarea class="form-control" name="reply_comment" cols="30" rows="3" placeholder="Reply to this comment"></textarea>
                                                        </div>
                                                        <button class="btn btn-primary" type="submit">Submit
                                                            Reply</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="contact_from mb-50">
                            <h5 class="mb-4">Leave a Comment</h5>

                            <form action="{{ route('blog_comment') }}" method="post">
                                @csrf
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group mb-30">
                                            <input type="text" class="form-control" name="name" value=""
                                                placeholder="Name" tabindex="1">
                                        </div>
                                        <input type="hidden" class="form-control" name="blog_id"
                                            value="{{ $blog_post->id }}">
                                    </div>

                                    <div class="col-12 col-lg-6">
                                        <div class="form-group mb-30">
                                            <input type="text" class="form-control" name="email" value=""
                                                placeholder="Email" tabindex="2">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group mb-30">
                                            <input type="text" class="form-control" name="web_url" value=""
                                                placeholder="Website (Optional)" tabindex="3">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group mb-30">
                                            <textarea class="form-control" name="comment" cols="30" rows="7" placeholder="Comment" tabindex="4"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button class="btn btn-primary" type="submit">Submit Comment</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>

                <div class=" col-lg-4">
                    <div class="blog_sidebar">
                        <!-- Search Post -->
                        {{-- <div class="widget-area search_post mb-30">
                            <h6>Search Post</h6>
                            <form action="#" method="get">
                                <input type="search" class="form-control" placeholder="Enter Keyword...">
                                <button type="submit" class="btn d-none">Submit</button>
                            </form>
                        </div> --}}

                        @if ($recent_posts->isNotEmpty())
                            <!-- Latest Post -->
                            <div class="widget-area latest_post mb-30">
                                <h6>Recent Post</h6>
                                @foreach ($recent_posts as $item)
                                    <div class="single_latest_post">
                                        <div class="post-thumbnail">
                                            <img src="{{ asset('storage/' . $item->featured_image) }}" alt="">
                                        </div>
                                        <div class="post-content">
                                            <a href="{{ $item->id }}">{{ $item->meta_title }}</a>
                                            <p>{{ $item->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif



                        <!-- Catagory -->
                        <div class="widget-area
                                                catagory_section mb-30">
                            <h6>Catagory</h6>
                            <ul>
                                @foreach ($blog_categories as $blog_category)
                                    <li><a href="#">{{ $blog_category->name }}<span
                                                class="text-muted">({{ $blog_category->posts->count() }})</span></a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>


                        <!-- Tages -->
                        @if (!empty($blog_post->meta_keywords))
                            <div class="widget-area tag_section mb-30">
                                <h6>Post Tags</h6>
                                @php
                                    $tags = json_decode($blog_post->meta_keywords);
                                @endphp
                                @if (is_array($tags) && count($tags) > 0)
                                    <ul>
                                        @foreach ($tags as $tag)
                                            <li class="px-2">{{ ucwords(str_replace('-', ' ', $tag->value)) }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p>No tags available.</p>
                                @endif
                            </div>
                        @endif


                    </div>
                </div>
            </div>
        </div>
    </section>
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('.reply-button').on('click', function(e) {
                    e.preventDefault();
                    // Toggle the visibility of the closest reply form
                    $(this).closest('.comment').find('.reply-form').toggle();
                });
            });
        </script>
    @endpush
@endsection
