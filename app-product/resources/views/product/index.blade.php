@extends('layouts.product')

@section('title', $portfolio['name'] . ' - Portfolio')

@section('content')

<!-- Hero Section -->
        <section id="main" class="py-5">
                <div class="container">
                    <div class="row align-items-center">
                    <div class="col-12 col-md-6 text-center text-md-start">
                    <h1>{{ $portfolio['name'] }}</h1>
                    <h3 class="mb-4">{{ $portfolio['title'] }}</h3>
                    <p>{{ $portfolio['bio'] }}</p>
                    </div>
                <div class="col-12 col-md-6 text-center right">
                <img src="{{ $portfolio['profile_image'] }}" alt="your-image" class="img-fluid rounded" />
                </div>
                </div>
                </div>
        </section>

<!-- About / Projects -->
<section id="abouts">
<div class="container">
        <h1>PROJECTS</h1>
        @foreach($portfolio['abouts'] as $project)
        <div class="abouts">
        <img src="{{ $project['image'] }}" alt="project">
        <h3>{{ $project['name'] }}</h3>
        <p>{{ $project['description'] }}</p>
        </div>
        @endforeach
</div>
</section>

<!-- Testimonials -->
<section id="testimonials">
<div class="container">
<h2>Testimonials</h2>
@foreach ($portfolio['testimonials'] as $exp)
<div class="testimonials">
<img src="{{ $exp['image'] }}" alt="testimonial">
<p>{{ $exp['description'] }}</p>
</div>
@endforeach
</div>
</section>

<!-- Contact Section -->
<section id="contacts">
<div class="container">
<h1>CONTACT ME</h1>
<form action="your-email@example.com" method="post" enctype="text/plain">
<label for="name">Name</label><br>
<input type="text" id="name" name="name" placeholder="Enter your name" required><br><br>

<label for="phone">Mobile Number</label><br>
<input type="tel" id="phone" name="phone" placeholder="+1 234 567 8901" required><br><br>

<label for="message">Message</label><br>
<textarea id="message" name="message" rows="5" placeholder="Type your message here..." required></textarea><br><br>

<button type="submit">Send</button>
</form>
</div>
</section>

<footer>
<div class="container">
<p>&copy; 2025 Charlie — All rights reserved</p>
</div>
</footer>

@endsection