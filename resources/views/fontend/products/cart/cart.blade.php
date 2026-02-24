    @extends('fontend.layout')
    @section('main_content')
     <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__text">
                        <h4>Shopping Cart</h4>
                        <div class="breadcrumb__links">
                            <a href="{{ route('home') }}">Home</a>
                            <a href="{{ route('products.index') }}">Products</a>
                            <span>Shopping Cart</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Shopping Cart Section Begin -->
    <section class="shopping-cart spad">
        <div class="container">
            <div class="row">
                @if ($collection->isEmpty())
                <div class="col-lg-12 text-center">
                    <img src="{{ asset('upload/images/empty_cart.png') }}" class="img-fluid rounded-top" alt=""><br>
                    <div class="continue__btn">
                        <a href="{{ route('products.index') }}">Continue Shopping</a>
                    </div>
                </div>

                @else
                <div class="col-lg-8">
                    <form action="{{ route('cart.update') }}" id="cart_form" method="post">
                        @method('PUT')
                        @csrf
                        <div class="shopping__cart__table">
                            @if (session('error'))
                            <div class="alert alert-danger" role="alert">
                               <strong>{!! session('error') !!}</strong>
                            </div>
                            @endif
                            <table>
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ( $collection as $item)
                                    <tr>
                                        <td class="product__cart__item">
                                            <div class="product__cart__item__pic">
                                                <img width="100" src="{{ $item->img }}" alt="" loading="lazy" decoding="async">
                                            </div>
                                            <div class="product__cart__item__text">
                                                <h6>{{ $item->name }}</h6>
                                                <h5>{{ number_format($item->price) }} VND</h5>
                                            </div>
                                        </td>
                                        <td class="quantity__item">
                                            <div class="quantity">
                                                <div class="pro-qty-2">
                                                    <input name="qtys[{{ $item->id }}]" type="text" value="{{ $item->buy_qty }}">
                                                </div>
                                            </div>
                                        </td>
                                        <td class="cart__price">{{ number_format($item->price * $item->buy_qty)}} VND</td>
                                        <td class="cart__close"><a onclick="return confirm('Bạn muốn xóa sản phẩm')" href="{{ route('cart.delete',$item->id) }}"><i class="fa fa-close"></i></a></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="continue__btn">
                                    <a href="{{ route('products.index') }}">Continue Shopping</a>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="continue__btn update__btn">
                                    <a onclick="document.getElementById('cart_form').submit();"><i class="fa fa-spinner"></i> Update cart</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                    <div class="cart__total">
                        <h6>Cart total</h6>
                        <ul>
                            @php
                                $subtotal = $collection->sum(function($item){return $item->price*$item->buy_qty;});
                                $VAT = $subtotal * 0.1;
                            @endphp
                            <li>Subtotal <span>{{ number_format($subtotal) }} VND</span></li>
                            <li>VAT(10%)<span>{{ number_format($VAT) }} VND</span></li>
                            <li>Total <span>{{ number_format($subtotal + $VAT) }} VND</span></li>
                        </ul>
                        <a href="{{ route('cart.order') }}" class="primary-btn">Proceed to checkout</a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
    <!-- Shopping Cart Section End -->
    @endsection



