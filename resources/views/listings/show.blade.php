@extends('layouts.app') @section('title',$listing->name) @section('content')<section class="wrap detail-wrap"><a class="back-link" href="{{ url()->previous() }}">← Back to listings</a><div class="detail-grid"><div class="detail-image">@if($listing->image_path)<img src="{{ asset('storage/'.$listing->image_path) }}" alt="{{ $listing->name }}">@else<span>{{ $listing->type==='service'?'🛠️':'📦' }}</span>@endif</div><article class="detail-card"><div class="eyebrow">{{ $listing->category->name }} · {{ ucfirst($listing->type) }}</div><div class="detail-price">{{ $listing->price!==null?'₹'.number_format((float)$listing->price):'Price on request' }}</div><h1>{{ $listing->name }}</h1><p class="muted">📍 {{ $listing->area ? $listing->area.', ' : '' }}{{ $listing->city }}, {{ $listing->state }}, {{ $listing->country }}</p><hr><h3>Description</h3><p class="description">{{ $listing->detail }}</p><div class="seller"><div class="avatar">{{ strtoupper(substr($listing->user->name,0,1)) }}</div><div><b>{{ $listing->user->name }}</b><small>Member since {{ $listing->user->created_at->format('M Y') }}</small></div></div>@if(auth()->id()===$listing->user_id)<div class="owner-actions"><a class="btn" href="{{ route('listings.edit',$listing) }}">Edit listing</a><form method="POST" action="{{ route('listings.destroy',$listing) }}" onsubmit="return confirm('Delete this listing?')">@csrf @method('DELETE')<button class="btn btn-danger">Delete</button></form></div>@else<a class="btn contact-btn" href="mailto:{{ $listing->user->email }}?subject={{ rawurlencode('Enquiry about '.$listing->name) }}">Contact seller →</a>@if($listing->user->phone)<p class="muted">Phone: {{ $listing->user->phone }}</p>@endif@endif</article></div>@if($related->count())<div class="section"><h2>You may also like</h2><div class="listing-grid">@foreach($related as $item)<a class="listing-card" href="{{ route('listings.show',$item) }}"><div class="listing-photo"><span>📦</span></div><div class="listing-info"><div class="listing-price">{{ $item->price!==null?'₹'.number_format((float)$item->price):'Price on request' }}</div><h3>{{ $item->name }}</h3><p>{{ $item->city }}</p></div></a>@endforeach</div></div>@endif</section>@endsection
@extends('layouts.app')

@section('title', $listing->name)

@section('content')

<section class="wrap detail-wrap">

    <a class="back-link" href="{{ url()->previous() }}">
        ← Back to listings
    </a>

    <div class="detail-grid">

        <div class="detail-image">
            @if($listing->image_path)
                <img
                    src="{{ asset('storage/'.$listing->image_path) }}"
                    alt="{{ $listing->name }}"
                >
            @else
                <span>
                    {{ $listing->type === 'service' ? '🛠️' : '📦' }}
                </span>
            @endif
        </div>

        <article class="detail-card">

            <div class="eyebrow">
                {{ $listing->category->name }} · {{ ucfirst($listing->type) }}
            </div>

            <div class="detail-price">
                {{ $listing->price !== null
                    ? '₹'.number_format((float)$listing->price)
                    : 'Price on request' }}
            </div>

            <h1>{{ $listing->name }}</h1>

            <p class="muted">
                📍 {{ $listing->area ? $listing->area.', ' : '' }}
                {{ $listing->city }},
                {{ $listing->state }},
                {{ $listing->country }}
            </p>

            <hr>

            <h3>Description</h3>

            <p class="description">
                {{ $listing->detail }}
            </p>

            <div class="seller">

                <div class="avatar">
                    {{ strtoupper(substr($listing->user->name, 0, 1)) }}
                </div>

                <div>
                    <b>{{ $listing->user->name }}</b>
                    <small>
                        Member since {{ $listing->user->created_at->format('M Y') }}
                    </small>
                </div>

            </div>

            @if(auth()->id() === $listing->user_id)

                <div class="owner-actions">

                    <a class="btn" href="{{ route('listings.edit', $listing) }}">
                        Edit listing
                    </a>

                    <form
                        method="POST"
                        action="{{ route('listings.destroy', $listing) }}"
                        onsubmit="return confirm('Delete this listing?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger">
                            Delete
                        </button>
                    </form>

                </div>

            @else

                <a
                    class="btn contact-btn"
                    href="mailto:{{ $listing->user->email }}?subject={{ rawurlencode('Enquiry about '.$listing->name) }}"
                >
                    Contact seller →
                </a>

                @if($listing->user->phone)
                    <p class="muted">
                        Phone: {{ $listing->user->phone }}
                    </p>
                @endif

            @endif

        </article>

    </div>

    @if($related->count())

        <div class="section">

            <h2>You may also like</h2>

            <div class="listing-grid">

                @foreach($related as $item)

                    <a
                        class="listing-card"
                        href="{{ route('listings.show', $item) }}"
                    >

                        <div class="listing-photo">
                            <span>📦</span>
                        </div>

                        <div class="listing-info">

                            <div class="listing-price">
                                {{ $item->price !== null
                                    ? '₹'.number_format((float)$item->price)
                                    : 'Price on request' }}
                            </div>

                            <h3>{{ $item->name }}</h3>

                            <p>{{ $item->city }}</p>

                        </div>

                    </a>

                @endforeach

            </div>

        </div>

    @endif

</section>

@endsection
