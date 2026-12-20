@extends('layouts.public')
@section('title', 'Unsubscribed | Core Four Roofing')
@section('description', 'You are unsubscribed from Core Four Roofing follow-up email.')
@section('content')
<section class="review-hero">
    <div class="wrap review-wrap">
        <h1>You are unsubscribed</h1>
        <p class="review-lede">We will not send more follow-up email to {{ $email }}. If you want an inspection, call <a href="tel:+12815410027">(281) 541-0027</a>.</p>
    </div>
</section>
@endsection
