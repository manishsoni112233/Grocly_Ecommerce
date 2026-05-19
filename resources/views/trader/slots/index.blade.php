@extends('layouts.app')

@section('title', 'Collection Slots - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div class="trader-layout">
        @include('trader.partials.sidebar', ['shop' => $shop])

        <div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h1 style="font-size:24px;">Collection Slots</h1>
                <a href="{{ route('trader.slots.create') }}" class="btn-primary" style="text-decoration:none;">Add Slot</a>
            </div>

            @if(session('status'))
                <div style="background:#ECFDF5;border:1px solid #BBF7D0;padding:12px;border-radius:10px;margin-bottom:16px;">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('errors'))
                <div style="background:#FEE;border:1px solid #FCA5A5;padding:12px;border-radius:10px;margin-bottom:16px;color:#B91C1C;">
                    {{ session('errors')->first('error') }}
                </div>
            @endif

            @if($slots->isEmpty())
                <div style="color:var(--text-light);">No collection slots yet.</div>
            @else
                <div style="display:grid;gap:10px;">
                    @foreach($slots as $slot)
                        <div style="border:1px solid var(--border);border-radius:12px;padding:14px;display:flex;justify-content:space-between;align-items:center;gap:16px;">
                            <div>
                                <div style="font-weight:700;">
                                    {{ $slot->slot_date?->format('D, M d, Y') }}
                                    <span style="font-size:12px;color:var(--text-light);font-weight:400;">
                                        {{ $slot->time_range === '10-13' ? '10:00–13:00' : ($slot->time_range === '13-16' ? '13:00–16:00' : '16:00–19:00') }}
                                    </span>
                                </div>
                                <div style="font-size:12px;color:var(--text-light);">
                                    {{ $slot->current_order_count }}/{{ $slot->max_orders }} booked
                                    @if(!$slot->is_available)
                                        <span style="color:#DC2626;font-weight:600;"> &middot; Disabled</span>
                                    @endif
                                </div>
                            </div>
                            <div style="display:flex;gap:8px;">
                                <a href="{{ route('trader.slots.edit', $slot) }}" class="btn-primary btn-sm" style="text-decoration:none;">Edit</a>
                                <form method="POST" action="{{ route('trader.slots.destroy', $slot) }}" onsubmit="return confirm('Delete this slot?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-primary btn-sm" style="background:#EF4444;">Delete</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top:20px;">
                    {{ $slots->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
