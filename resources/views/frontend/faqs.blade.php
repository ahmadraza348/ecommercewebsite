@extends('frontend.front-layouts.layout')
@section('title', 'Faqs')

@section('content')
    <!-- Search Question Area -->
    <section class="faq_quesition_search_area section_padding_100 bg-img bg-overlay"
        style="background-image: url(img/bg-img/1.jpg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-9 col-lg-6">
                    <div class="faq_quesition_search_form">
                        <h2>How can help you?</h2>
                        <form action="{{ route('faqs') }}" method="get" class="faq_form">
                            @csrf
                            <input type="search" class="form-control" name="search" id="search-question"
                                placeholder="Ask a Question"value="{{ Request::get('search') }}">
                            <button type="button" class="btn"><i class="icofont-search-2"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Search Question Area -->

    <!-- FAQ Area -->
    <section class="faq--area section_padding_100_70">
        <div class="container">
            <div class="row">
                <!-- Single FAQ Area -->

                @foreach ($faqs as $item)
                    <div class="col-12 col-md-6">
                        <div class="single-faq mb-30">
                            <h6>{{ $item->question }}</h6>
                            <p>{{ $item->answer }}</p>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>
    <!-- FAQ Area End -->

    <section class="cannot_find_answer section_padding_100 bg-gray">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="cannot_find_text text-center">
                        <h3 class="mb-3">Cann't find answer? Submit a Request.</h3>
                        <i class="icofont-live-support"></i>
                        <a href="{{ route('contact') }}" class="btn btn-primary">Submit A Request</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
