@extends('frontend.master')

@section('page-title')
    Order Confirmed
@endsection

@section('main-content')
<main class="main-content">
    <div class="tc-padding">
        <div class="container">
            <div class="thankyou-box">
                <span class="thankyou-icon"><i class="fa fa-check"></i></span>
                <h3>Thank you, {{ $order->name }}!</h3>
                <p>Your order has been placed. Payment is due in cash when your books are delivered.</p>

                <div class="thankyou-meta">
                    <span class="ty-label">Order number</span>
                    <strong>#{{ $order->id }}</strong>
                    <br>
                    <span class="ty-label">Payment method</span>
                    <strong>Cash on Delivery</strong>
                    <br>
                    <span class="ty-label">Total</span>
                    <strong>Rs/ {{ number_format((float) $order->total, 2) }}</strong>
                </div>

                <ul class="thankyou-items">
                    @foreach($order->items as $item)
                        <li>
                            <span class="ty-name">{{ $item->name }}</span>
                            <span class="ty-qty">{{ $item->qty }} x Rs/ {{ number_format((float) $item->price, 2) }}</span>
                            <span class="ty-sub">Rs/ {{ number_format((float) $item->price * $item->qty, 2) }}</span>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ route('home') }}" class="btn btn-primary">Continue Shopping</a>
            </div>
        </div>
    </div>
</main>
<script>
    localStorage.removeItem('cart');
</script>
@endsection
