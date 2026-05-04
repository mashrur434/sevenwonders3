@extends('layouts.app')

@section('title', $blog->title)

@push('styles')
    <style>
        .blog-detail-page {
            background: #050505;
            color: #f7f7f7;
            min-height: 100vh;
        }

        .blog-detail-hero {
            position: relative;
            min-height: 460px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.65)),
                url('{{ asset('images/h.jpg') }}') center/cover no-repeat;
        }

        .blog-detail-hero .hero-title {
            color: #fff;
            margin-bottom: 0;
        }

        .blog-detail-wrap {
            display: block;
            max-width: 1100px;
            margin: 0 auto;
            padding: 48px 24px 64px;
            text-align: center;
        }

        .blog-detail-label {
            color: #fff;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .blog-detail-title {
            color: #fff;
            font-size: 2.1rem;
            line-height: 1.2;
            text-transform: none;
            margin-bottom: 16px;
        }

        .blog-detail-date {
            color: #d2d2d2;
            font-style: italic;
            margin-bottom: 28px;
        }

        .blog-detail-content {
            color: #d4d4d4;
            font-size: 1rem;
            line-height: 1.9;
            white-space: normal;
            text-align: center;
            max-width: 1000px;
            margin: 0 auto;
        }

        .blog-detail-back {
            margin-top: 28px;
            display: inline-block;
            color: #dab263;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
    </style>
@endpush

@section('content')
    <div class="blog-detail-page">
        <section class="blog-detail-hero">
            <div class="hero-overlay">
                <h2 class="hero-title">SEVENTH WONDER</h2>
                <h5 class="hero-subtitle">PERFORMS</h5>
                <h1 class="hero-main">FLEETWOOD MAC</h1>
            </div>
        </section>

        <section class="blog-detail-wrap">
            <div class="blog-detail-label">Blog</div>
            <h1 class="blog-detail-title">{{ $blog->title }}</h1>
            <div class="blog-detail-date">{{ $blog->formatted_date }}</div>

            <div class="blog-detail-content">
                {!! nl2br(e($blog->description)) !!}
            </div>

            <a class="blog-detail-back" href="{{ url('/#blog') }}">Back to Blogs</a>
        </section>
    </div>
@endsection
