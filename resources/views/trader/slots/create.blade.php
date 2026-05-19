@extends('layouts.app')

@section('title', 'Add Collection Slot - Grocly')

@section('content')
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div class="trader-layout">
        @include('trader.partials.sidebar', ['shop' => $shop])

        <div>
            <h1 style="font-size:24px;margin-bottom:16px;">Add Collection Slot</h1>

            <form method="POST" action="{{ route('trader.slots.store') }}" style="display:grid;gap:16px;max-width:600px;">
                @csrf

                <div>
                    <label style="font-size:12px;color:var(--text-light);">Date</label>
                    <input type="date" name="slot_date" required value="{{ old('slot_date') }}" min="{{ date('Y-m-d') }}" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                </div>

                <div>
                    <label style="font-size:12px;color:var(--text-light);">Time Range</label>
                    <select name="time_range" required style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                        <option value="">Select time</option>
                        <option value="10:00-13:00" {{ old('time_range') === '10:00-13:00' ? 'selected' : '' }}>10:00 – 13:00</option>
                        <option value="13:00-16:00" {{ old('time_range') === '13:00-16:00' ? 'selected' : '' }}>13:00 – 16:00</option>
                        <option value="16:00-19:00" {{ old('time_range') === '16:00-19:00' ? 'selected' : '' }}>16:00 – 19:00</option>
                    </select>
                </div>

                <div>
                    <label style="font-size:12px;color:var(--text-light);">Max Orders</label>
                    <input type="number" name="max_orders" required value="{{ old('max_orders', 20) }}" min="1" max="20" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
                </div>

                <div style="display:flex;align-items:center;gap:8px;">
                    <input type="checkbox" name="is_available" value="1" checked>
                    <label style="font-size:12px;color:var(--text-light);">Available for booking</label>
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn-primary">Create Slot</button>
                    <a href="{{ route('trader.slots.index') }}" class="btn-primary" style="background:#6B7280;text-decoration:none;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
