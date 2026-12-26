@foreach ($reviews as $review)
<article class="review" data-id="{{ $review->id }}"><b>{{ $review->name }}</b><small>{{ format_date($review->created_at, 'd/m/Y') }}@if ($showPlace) · tại <a href="{{ route('place', $review->place->slug) }}">{{ $review->place->title }}</a>@endif</small><p>{{ $review->content }}</p></article>
@endforeach
