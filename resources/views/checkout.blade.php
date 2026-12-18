@extends('frontend.master')
@section('page-title')
    Checkout
@endsection
@section('main-content')
<main class="main-content">

	<!-- Checkout -->
	<div class="tc-padding">
		<div class="container">

			<div class="sec-heading">
				<h3>Check<span class="theme-color">out</span></h3>
			</div>

			<form method="POST"  action="{{ route('checkout.store') }}" id="checkout-form">
				@csrf
				@if ($errors->any())
					<div class="alert alert-danger">
						<ul>
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif
				<div class="row">

					<!-- Billing Details -->
					<div class="col-lg-7 col-sm-12">
						<div class="checkout-box">
							<h4>Billing Details</h4>

							<div class="row">
								<div class="col-sm-6">
									<div class="form-group">
										<label>Full Name</label>
										<input type="text" class="form-control" placeholder="Enter your name" name="name" value="{{ old('name') }}" required>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label>Email</label>
										<input type="email" class="form-control" placeholder="you@example.com" name="email" value="{{ old('email') }}" required>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-sm-6">
									<div class="form-group">
										<label>Phone</label>
										<input type="text" class="form-control" placeholder="03xx xxxxxxx" name="phone" value="{{ old('phone') }}">
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label>Country</label>
										<input type="text" class="form-control" placeholder="Pakistan" name="country" value="{{ old('country') }}" required>
									</div>
								</div>
							</div>

							<div class="form-group">
								<label>Address</label>
								<textarea class="form-control" rows="3" placeholder="Street address" name="address" required>{{ old('address') }}</textarea>
							</div>
						</div>
						<input type="hidden" name="cart" id="cart-input">

						<!-- Payment -->
						<div class="checkout-box">
							<h4>Payment Method</h4>

							<label class="pay-option">
								<input type="radio" name="payment_method" value="cod" checked>
								<span class="pay-icon"><i class="fa fa-truck"></i></span>
								<span class="pay-title">Cash on Delivery</span>
								<span class="pay-desc">Pay with cash when your books arrive.</span>
							</label>

						</div>
						<!-- Payment -->
					</div>
					<!-- Billing Details -->

					<!-- Order Summary -->
					<div class="col-lg-5 col-sm-12">
						<div class="checkout-box order-summary">
							<h4>Your Order</h4>

							<ul id="checkout-items"></ul>

							<div class="co-total">
								Total <strong>Rs/ <span id="checkout-total">0</span></strong>
							</div>

							<button type="submit" class="btn btn-primary btn-block btn-pay">
								<i class="fa fa-truck"></i> Place Order
							</button>

							<a href="{{ route('home') }}" class="btn-continue">
								<i class="fa fa-angle-left"></i> Continue Shopping
							</a>
						</div>
					</div>
					<!-- Order Summary -->

				</div>
			</form>

		</div>
	</div>
	<!-- Checkout -->

</main>
@endsection
