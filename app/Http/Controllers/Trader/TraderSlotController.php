<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ManagesTraderShop;
use App\Models\CollectionSlot;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TraderSlotController extends Controller
{
    use ManagesTraderShop;

    public function index(Request $request)
    {
        $shop = $this->getTraderShop($request);

        $slots = CollectionSlot::orderBy('slot_date')
            ->orderBy('time_range')
            ->paginate(20);

        return view('trader.slots.index', compact('shop', 'slots'));
    }

    public function create(Request $request)
    {
        $shop = $this->getTraderShop($request);

        return view('trader.slots.create', compact('shop'));
    }

    public function store(Request $request)
    {
        $shop = $this->getTraderShop($request);

        $validated = $request->validate([
            'slot_date' => 'required|date|after_or_equal:today',
            'time_range' => 'required|in:10:00-13:00,13:00-16:00,16:00-19:00',
            'max_orders' => 'required|integer|min:1|max:20',
            'is_available' => 'nullable|boolean',
        ]);

        $dayOfWeek = Carbon::parse($validated['slot_date'])->format('l');

        if (! in_array($dayOfWeek, ['Wednesday', 'Thursday', 'Friday'])) {
            return back()->withErrors(['slot_date' => 'Collection slots are only available on Wednesday, Thursday, and Friday.'])->withInput();
        }

        CollectionSlot::create([
            'slot_date' => $validated['slot_date'],
            'time_range' => $validated['time_range'],
            'day_of_week' => $dayOfWeek,
            'max_orders' => $validated['max_orders'],
            'current_order_count' => 0,
            'is_available' => $request->boolean('is_available', true),
        ]);

        return redirect()->route('trader.slots.index')
            ->with('status', 'Collection slot created successfully.');
    }

    public function edit(Request $request, CollectionSlot $slot)
    {
        $shop = $this->getTraderShop($request);

        return view('trader.slots.edit', compact('shop', 'slot'));
    }

    public function update(Request $request, CollectionSlot $slot)
    {
        $shop = $this->getTraderShop($request);

        $validated = $request->validate([
            'slot_date' => 'required|date',
            'time_range' => 'required|in:10:00-13:00,13:00-16:00,16:00-19:00',
            'max_orders' => 'required|integer|min:1|max:20',
            'current_order_count' => 'required|integer|min:0|max:20',
            'is_available' => 'nullable|boolean',
        ]);

        $dayOfWeek = Carbon::parse($validated['slot_date'])->format('l');

        if (! in_array($dayOfWeek, ['Wednesday', 'Thursday', 'Friday'])) {
            return back()->withErrors(['slot_date' => 'Collection slots are only available on Wednesday, Thursday, and Friday.'])->withInput();
        }

        $slot->update([
            'slot_date' => $validated['slot_date'],
            'time_range' => $validated['time_range'],
            'day_of_week' => $dayOfWeek,
            'max_orders' => $validated['max_orders'],
            'current_order_count' => $validated['current_order_count'],
            'is_available' => $request->boolean('is_available', true),
        ]);

        return redirect()->route('trader.slots.index')
            ->with('status', 'Collection slot updated successfully.');
    }

    public function destroy(Request $request, CollectionSlot $slot)
    {
        $shop = $this->getTraderShop($request);

        if ($slot->orders()->exists()) {
            return redirect()->route('trader.slots.index')
                ->withErrors(['error' => 'Cannot delete a slot that has orders.']);
        }

        $slot->delete();

        return redirect()->route('trader.slots.index')
            ->with('status', 'Collection slot deleted successfully.');
    }
}
