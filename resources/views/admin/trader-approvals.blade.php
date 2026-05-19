@extends('layouts.app')

@section('title', 'Trader Approvals - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <h1 style="font-size:24px;margin-bottom:16px;">Trader Approvals</h1>

    @if(session('status'))
        <div style="background:#ECFDF5;border:1px solid #BBF7D0;padding:12px;border-radius:10px;margin-bottom:16px;">
            {{ session('status') }}
        </div>
    @endif

    @if($pendingTraders->isEmpty())
        <div style="color:var(--text-light);">No pending trader applications.</div>
    @else
        <div style="display:grid;gap:12px;">
            @foreach($pendingTraders as $trader)
                @php $shop = $shops->get($trader->user_id); @endphp
                <div style="border:1px solid var(--border);border-radius:12px;padding:16px;display:flex;justify-content:space-between;gap:16px;">
                    <div>
                        <div style="font-weight:700;">{{ $trader->firstname }} {{ $trader->lastname }}</div>
                        <div style="font-size:12px;color:var(--text-light);">{{ $trader->email }}</div>
                        <div style="font-size:12px;color:var(--text-light);margin-top:4px;">Shop: {{ $shop->shop_name ?? 'N/A' }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.trader-approvals.approve', $trader->user_id) }}">
                        @csrf
                        <button type="submit" class="btn-primary">Approve</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
