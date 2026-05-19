@extends('layouts.app')

@section('title', 'Request for Quote - Grocly')

@section('content')
<div class="container" style="padding:80px 20px;text-align:center;">
    <h1 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:36px;margin-bottom:16px;">Request for Quote</h1>
    <p style="font-size:16px;color:var(--text-light);max-width:600px;margin:0 auto 32px;">Submit bulk quote requests to multiple suppliers and get competitive pricing. This feature is coming soon.</p>
    <a href="{{ route('products.index') }}" class="btn-primary" style="text-decoration:none;">Browse Products</a>
</div>
@endsection
