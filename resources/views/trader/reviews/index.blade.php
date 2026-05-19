@extends('layouts.app')

@section('title', 'Reviews - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div class="trader-layout">
        @include('trader.partials.sidebar', ['shop' => $shop])

        <div>
            <h1 style="font-size:24px;margin-bottom:16px;">Reviews</h1>

            @if($shopReviews->isNotEmpty())
                <h2 style="font-size:18px;margin-bottom:12px;">Shop Reviews</h2>
                <div style="display:grid;gap:12px;margin-bottom:32px;">
                    @foreach($shopReviews as $review)
                        <div style="border:1px solid var(--border);border-radius:12px;padding:14px;{{ $review->status !== 'Approved' ? 'opacity:0.5;' : '' }}">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <span style="font-weight:700;">Shop Review</span>
                                    @if($review->status !== 'Approved')
                                        <span style="font-size:11px;background:#FEE2E2;color:#DC2626;padding:2px 8px;border-radius:4px;font-weight:600;">Pending</span>
                                    @endif
                                </div>
                            </div>
                            <div style="font-size:12px;color:var(--text-light);margin-bottom:6px;">{{ $review->customer->firstname ?? 'Customer' }} | {{ $review->createdat?->format('M d, Y') }}</div>
                            <div style="font-size:13px;">{{ $review->review_text ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            <h2 style="font-size:18px;margin-bottom:12px;">Product Reviews</h2>

            @if($productReviews->isEmpty())
                <div style="color:var(--text-light);">No product reviews yet.</div>
            @else
                <div style="display:grid;gap:12px;">
                    @foreach($productReviews as $review)
                        <div style="border:1px solid var(--border);border-radius:12px;padding:14px;{{ $review->status !== 'Approved' ? 'opacity:0.5;' : '' }}">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <span style="font-weight:700;">{{ $review->product->product_name ?? 'Product' }}</span>
                                    @if($review->status !== 'Approved')
                                        <span style="font-size:11px;background:#FEE2E2;color:#DC2626;padding:2px 8px;border-radius:4px;font-weight:600;">Pending</span>
                                    @endif
                                </div>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <span style="font-size:12px;color:var(--text-light);">{{ $review->rating }}/5</span>
                                </div>
                            </div>
                            <div style="font-size:12px;color:var(--text-light);margin-bottom:6px;">{{ $review->customer->firstname ?? 'Customer' }} | {{ $review->createdat?->format('M d, Y') }}</div>
                            <div style="font-size:13px;">{{ $review->review_text ?? $review->comments ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
