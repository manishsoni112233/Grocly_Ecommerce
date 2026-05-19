@extends('layouts.app')

@section('title', 'Order Details - Grocly')

@section('content')
<div class="top-bar" style="background:white;border-bottom:1px solid var(--border);padding:14px 0;">
  <div class="container" style="display:flex;justify-content:space-between;align-items:center;padding:0;">
    <a href="{{ route('orders.history') }}" style="font-size:22px;text-decoration:none;color:var(--text-dark);">←</a>
    <h1 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:18px;font-weight:700;margin:0;">Order Details</h1>
    <div style="width:24px;"></div>
  </div>
</div>

<div style="padding:20px;">
  @php
    $statusColors = [
      'confirmed' => ['#1B5E20', '#E8F5E9'],
      'pending' => ['#E65100', '#FFF3E0'],
      'processing' => ['#1565C0', '#E3F2FD'],
      'delivered' => ['#2E7D32', '#E8F5E9'],
      'cancelled' => ['#B71C1C', '#FFEBEE'],
    ];
    $sc = $statusColors[$order->status] ?? ['#666', '#eee'];
    $timeLabels = ['10-13' => '10:00am – 1:00pm', '13-16' => '1:00pm – 4:00pm', '16-19' => '4:00pm – 7:00pm'];
  @endphp

  <!-- ORDER HEADER -->
  <div style="background:white;border:1px solid var(--border);border-radius:12px;padding:18px;margin-bottom:16px;">
    <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:12px;">
      <div>
        <h2 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:18px;margin:0 0 4px;font-weight:700;">Order #{{ $order->order_id }}</h2>
        <p style="font-size:12px;color:var(--text-mid);margin:0;">{{ $order->createdat->format('F d, Y \a\t H:i') }}</p>
      </div>
      <div style="background:{{ $sc[1] }};color:{{ $sc[0] }};padding:8px 14px;border-radius:8px;font-size:12px;font-weight:700;">
        {{ ucfirst($order->status) }}
      </div>
    </div>

    <div style="padding-top:12px;border-top:1px solid var(--border);">
      <p style="margin:8px 0;font-size:13px;">
        <strong>Collection Date:</strong> {{ $order->collectionSlot?->slot_date?->format('M d, Y') ?? 'N/A' }}
      </p>
      <p style="margin:8px 0;font-size:13px;">
        <strong>Collection Time:</strong> {{ isset($order->collectionSlot) ? ($timeLabels[$order->collectionSlot->time_range] ?? 'N/A') : 'N/A' }}
      </p>
    </div>
  </div>

  <!-- ITEMS BY SHOP -->
  @php
    $itemsByShop = [];
    foreach ($order->items as $item) {
      $shopName = $item->shop->shop_name ?? 'Shop';
      if (!isset($itemsByShop[$shopName])) {
        $itemsByShop[$shopName] = [];
      }
      $itemsByShop[$shopName][] = $item;
    }
  @endphp

  @foreach($itemsByShop as $shopName => $items)
    <div style="background:white;border:1px solid var(--border);border-radius:12px;margin-bottom:16px;overflow:hidden;">
      <div style="background:#f9f9f9;padding:14px;border-bottom:1px solid var(--border);font-weight:600;">{{ htmlspecialchars($shopName) }}</div>

      @foreach($items as $item)
        <div style="padding:14px;border-bottom:1px solid var(--border);">
          <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:8px;">
            <h3 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:14px;margin:0;font-weight:700;">{{ htmlspecialchars($item->product->product_name) }}</h3>
            <span style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:14px;font-weight:700;">£{{ number_format($item->unitprice * $item->quantity, 2) }}</span>
          </div>

          <p style="font-size:12px;color:var(--text-mid);margin:0;">
            £{{ number_format($item->unitprice, 2) }} × {{ $item->quantity }}
          </p>

          @if($item->product->allergens && $item->product->allergens !== 'None')
            <p style="font-size:11px;color:#C33;margin:6px 0 0;">
              Allergens: {{ htmlspecialchars($item->product->allergens) }}
            </p>
          @endif

          @if(isset($canReview) && $canReview)
            <button onclick="showReviewForm({{ $item->product->product_id }}, this)" 
                    data-pname="{{ $item->product->product_name }}"
                    style="font-size:12px;background:transparent;color:var(--primary);border:none;cursor:pointer;margin-top:8px;font-weight:600;">
              Write Review
            </button>
          @endif
        </div>
      @endforeach
    </div>
  @endforeach

  <!-- ORDER SUMMARY -->
  <div style="background:white;border:1px solid var(--border);border-radius:12px;padding:18px;margin-bottom:16px;">
    <h2 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:16px;margin:0 0 12px;font-weight:700;">Order Summary</h2>

    <div style="display:flex;justify-content:space-between;margin-bottom:8px;padding-bottom:8px;border-bottom:1px solid var(--border);">
      <span>Items Subtotal:</span>
      <strong>£{{ number_format($order->totalamount, 2) }}</strong>
    </div>

    <div style="display:flex;justify-content:space-between;margin-bottom:12px;">
      <span>Delivery Fee:</span>
      <strong style="color:var(--primary);">FREE</strong>
    </div>

    <div style="display:flex;justify-content:space-between;font-size:16px;padding-top:12px;border-top:1px solid var(--border);">
      <strong>Total:</strong>
      <strong style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:20px;color:var(--primary);">£{{ number_format($order->totalamount, 2) }}</strong>
    </div>
  </div>

  <!-- PAYMENT INFO -->
  @if($order->payment)
  <div style="background:white;border:1px solid var(--border);border-radius:12px;padding:18px;margin-bottom:16px;">
    <h2 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:16px;margin:0 0 12px;font-weight:700;">Payment Details</h2>
    <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
      <span style="font-size:13px;color:var(--text-mid);">Transaction ID:</span>
      <span style="font-size:13px;font-weight:600;">{{ $order->payment->paypaltransactionid ?? 'N/A' }}</span>
    </div>
    <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
      <span style="font-size:13px;color:var(--text-mid);">Status:</span>
      <span style="font-size:13px;font-weight:600;color:#16A34A;">{{ ucfirst($order->payment->status) }}</span>
    </div>
    <div style="display:flex;justify-content:space-between;">
      <span style="font-size:13px;color:var(--text-mid);">Paid At:</span>
      <span style="font-size:13px;font-weight:600;">{{ $order->payment->paid_at?->format('M d, Y H:i') ?? 'N/A' }}</span>
    </div>
  </div>
  @endif

  <!-- ACTION BUTTONS -->
  <div style="display:grid;gap:10px;margin-bottom:20px;">
    <a href="{{ route('home') }}" class="btn-primary" style="display:block;text-align:center;padding:12px;border-radius:8px;background:transparent;border:2px solid var(--primary);color:var(--primary);text-decoration:none;font-weight:600;">Continue Shopping</a>
    <a href="{{ route('orders.history') }}" class="btn-primary" style="display:block;text-align:center;padding:12px;border-radius:8px;text-decoration:none;font-weight:600;">Back to Orders</a>
  </div>
</div>

<!-- REVIEW MODAL (hidden) -->
<div id="reviewModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:999;padding:20px;">
  <div style="background:white;border-radius:12px;padding:20px;max-width:500px;margin:auto;margin-top:60px;">
    <h2 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:18px;margin:0 0 12px;">Write a Review</h2>
    <p id="reviewProductName" style="color:var(--text-mid);font-size:13px;margin:0 0 16px;"></p>

    <form method="post" action="{{ route('reviews.store') }}">
      @csrf
      <input type="hidden" id="reviewProductId" name="product_id">

      <div style="margin-bottom:14px;">
        <label style="font-size:13px;display:block;margin-bottom:6px;">Rating</label>
        <div style="display:flex;gap:4px;direction:ltr;" id="modal-star-rating">
          <input type="hidden" name="rating" id="modal-rating-value" value="5">
          <span class="mstar" data-value="1" style="font-size:28px;cursor:pointer;color:#ddd;transition:color 0.2s;">★</span>
          <span class="mstar" data-value="2" style="font-size:28px;cursor:pointer;color:#ddd;transition:color 0.2s;">★</span>
          <span class="mstar" data-value="3" style="font-size:28px;cursor:pointer;color:#ddd;transition:color 0.2s;">★</span>
          <span class="mstar" data-value="4" style="font-size:28px;cursor:pointer;color:#ddd;transition:color 0.2s;">★</span>
          <span class="mstar" data-value="5" style="font-size:28px;cursor:pointer;color:#f59e0b;transition:color 0.2s;">★</span>
        </div>
      </div>

      <div style="margin-bottom:14px;">
        <label style="font-size:13px;display:block;margin-bottom:6px;">Your Review:</label>
        <textarea name="comments" placeholder="Share your experience..." style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-family:inherit;resize:vertical;min-height:100px;"></textarea>
      </div>

      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn-primary" style="flex:1;padding:12px;font-weight:600;border:none;border-radius:8px;cursor:pointer;">Submit Review</button>
        <button type="button" onclick="closeReviewForm()" style="flex:1;padding:12px;border:1px solid var(--border);border-radius:8px;background:transparent;cursor:pointer;font-weight:600;">Cancel</button>
      </div>
    </form>
    <script>
    document.querySelectorAll('#modal-star-rating .mstar').forEach(function(s) {
      s.addEventListener('click', function() {
        var val = parseInt(this.dataset.value);
        document.getElementById('modal-rating-value').value = val;
        document.querySelectorAll('#modal-star-rating .mstar').forEach(function(e) {
          e.style.color = parseInt(e.dataset.value) <= val ? '#f59e0b' : '#ddd';
        });
      });
    });
    </script>
  </div>
</div>
<script>
function showReviewForm(pid, el) {
  document.getElementById('reviewProductId').value = pid;
  document.getElementById('reviewProductName').textContent = 'Review: ' + (el.dataset.pname || el);
  document.getElementById('reviewModal').style.display = 'block';
}

function closeReviewForm() {
  document.getElementById('reviewModal').style.display = 'none';
}

</script>
@endsection
