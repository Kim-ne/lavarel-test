    @extends('fontend.layout')
    @section('main_content')
        <!-- Breadcrumb Section Begin -->
        <section class="breadcrumb-option">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb__text">
                            <h4>Check Out</h4>
                            <div class="breadcrumb__links">
                                <a href="{{ route('home') }}">Home</a>
                                <a href="{{ route('products.index') }}">Products</a>
                                <span>Check Out</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Breadcrumb Section End -->

        <!-- Checkout Section Begin -->
        <section class="checkout spad">
            <div class="container">
                <div class="checkout__form">
                    <form action="{{ route('cart.orderpost') }}" method="post">
                        <div class="row">
                            <div class="col-lg-8 col-md-6">
                                <h6 class="checkout__title">Billing Details</h6>
                                {{-- <div class="row">
                                <div class="col-lg-12">
                                    @foreach ($errors->all() as $er)
                                        <div class="alert alert-danger">{{ $er }}</div>

                                    @endforeach
                                </div>
                            </div> --}}
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="checkout__input">
                                            <p>Fist Name<span>*</span></p>
                                            <input type="text" name="firstname" value=" {{ old('firstname') }}">
                                            @error('firstname')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="checkout__input">
                                            <p>Last Name<span>*</span></p>
                                            <input type="text" name="lastname" value="{{ old('lastname') }}">
                                            @error('lastname')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="checkout__input">
                                            <p>Phone<span>*</span></p>
                                            <input type="text" name="phone" value="{{ old('phone') }}">
                                            @error('phone')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="checkout__input">
                                            <p>Email<span>*</span></p>
                                            <input type="text" name="email" value="{{ old('email') }}">
                                            @error('email')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="checkout__input">
                                    <p>Address<span>*</span></p>
                                    <input type="text" name="address" placeholder="Street Address"
                                        value="{{ old('address') }}">
                                    @error('address')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="checkout__input__checkbox">
                                    <label for="acc">
                                        Create an account?
                                        <input type="checkbox"
                                            onchange="if(this.checked){$('#create_panel').removeClass('d-none')}else{$('#create_panel').addClass('d-none')}"
                                            id="acc" name="is_create">
                                        <span class="checkmark"></span>
                                    </label>
                                    <p>Create an account by entering the information below. If you are a returning customer
                                        please login at the top of the page</p>
                                </div>
                                <div class="checkout__input d-none" id="create_panel">
                                    <p>Account Password<span>*</span></p>
                                    <input type="text" name="password">
                                </div>
                                <div class="checkout__input__checkbox">
                                    <label for="is_shipping">
                                        Note about your order, e.g, special noe for delivery
                                        <input type="checkbox" id="is_shipping" value="1" name="is_shipping"
                                            onchange="if(this.checked){$('#shipping_panel').removeClass('d-none')}else{$('#shipping_panel').addClass('d-none')}">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div id="shipping_panel" class="d-none">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="checkout__input">
                                                <p>Fist Name<span>*</span></p>
                                                <input type="text" name="ship_firstname"
                                                    value="{{ old('ship_firstname') }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="checkout__input">
                                                <p>Last Name<span>*</span></p>
                                                <input type="text" name="ship_lastname"
                                                    value="{{ old('ship_lastname') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="checkout__input">
                                                <p>Phone<span>*</span></p>
                                                <input type="text" name="ship_phone" value="{{ old('ship_phone') }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="checkout__input">
                                                <p>Email<span>*</span></p>
                                                <input type="text" name="ship_email" value="{{ old('ship_email') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="checkout__input">
                                        <p>Address<span>*</span></p>
                                        <input type="text" name="ship_address" placeholder="Street Address"
                                            value="{{ old('ship_address') }}">
                                    </div>
                                </div>
                                <div class="checkout__input">
                                    <p>Order notes<span>*</span></p>
                                    <input type="text" name="notes"
                                        placeholder="Notes about your order, e.g. special notes for delivery."
                                        value="{{ old('order_notes') }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="checkout__order">
                                    <h4 class="order__title">Your order</h4>
                                    <div class="checkout__order__products">Product <span
                                            style="text-align: right;">Total</span></div>

                                    <ul class="checkout__total__products">
                                        @foreach ($collection as $item)
                                            <li>{{ $i++ }}.
                                                {{ $item->name }}<span>{{ number_format($item->price * $item->buy_qty) }}
                                                    VND</span></li>
                                        @endforeach
                                    </ul>
                                    <ul class="checkout__total__all">
                                        @php
                                            $subtotal = collect($collection)->sum(function ($item) {
                                                return $item->price * $item->buy_qty;
                                            });
                                            $VAT = $subtotal * 0.1;
                                        @endphp
                                        <li>Subtotal <span>{{ number_format($subtotal) }} VND</span></li>
                                        <li>VAT (10%) <span>{{ number_format($VAT) }} VND</span></li>
                                        <li>Total <span>{{ number_format($subtotal + $VAT) }} VND</span></li>
                                    </ul>
                                    <div class="checkout__input__checkbox">
                                        <p>Pay with: <span>*</span></p>
                                        <label for="payment">
                                            Cash on delivery
                                            <input type="checkbox" id="payment" name="payment_method" value="COD">
                                            <span class="checkmark"></span>
                                            @error('payment_method')
                                                <div class=" text-danger">{{ $message }}</div>
                                            @enderror
                                        </label>
                                    </div>
                                    {{-- <div class="checkout__input__checkbox">
                                    <label for="paypal">
                                        Transfer via Bank
                                        <input type="checkbox" id="paypal">
                                        <span class="checkmark"></span>
                                    </label>
                                </div> --}}
                                    @csrf
                                    <button type="submit" class="site-btn">PLACE ORDER</button>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </section>
        <!-- Checkout Section End -->
    @endsection
