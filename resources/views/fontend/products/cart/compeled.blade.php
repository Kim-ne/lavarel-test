    @extends('fontend.layout')
    @section('main_content')
        <!-- Checkout Section Begin -->
        <section class="checkout spad">
            <div class="container">
                <div class="checkout__form">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="checkout__order">
                                <h4 class="order__title">Your order</h4>
                                <p>Code: {{ $ordered->code }}</p>
                                <p>Status: {{ $ordered->statusLabel }}</p>
                                <p>Order Date: {{ $ordered->created_at }}</p>

                                <div class="checkout__order__products">Product <span style="text-align: right;">Total</span>
                                </div>
                                <ul class="checkout__total__products">
                                    @php
                                        $subtotal = 0;
                                    @endphp
                                    @foreach ($ordered->items as $i => $item)
                                    @php
                                        $subtotal += $item->price * $item->qty;
                                    @endphp
                                    {{-- Đánh số thứ tự $loop->iteration --}}
                                        <li>{{$loop->iteration }}.
                                            {{ $item->product->name }}<span>{{ number_format($item->price * $item->qty) }}
                                                VND</span></li>
                                    @endforeach
                                </ul>
                                <ul class="checkout__total__all">
                                    @php
                                        $VAT = $subtotal * 0.1;
                                        $total = $subtotal + $VAT;
                                    @endphp
                                    <li>Subtotal <span>{{ number_format($subtotal) }} VND</span></li>
                                    <li>VAT (10%) <span>{{ number_format($VAT) }} VND</span></li>
                                    <li>Total <span>{{ number_format($total) }} VND</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Checkout Section End -->
    @endsection
