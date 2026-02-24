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
                    <form action="{{ route('testmail.post') }}" method="post">
                        <div class="row">
                            <div class="col-lg-8 col-md-6">
                                <h6 class="checkout__title">Test mail</h6>
                                <div class="alert alert-warning" role="alert">
                                    <strong>{{ session('er') }}</strong>
                                </div>
                                    <div class="col-lg-12">
                                        <div class="checkout__input">
                                            <p>To:<span>*</span></p>
                                            <input type="text" name="email" value=" {{ old('email') }}">
                                            @error('email')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="checkout__input">
                                            <p>Subject:<span>*</span></p>
                                            <input type="text" name="title" value="{{ old('title') }}">
                                            @error('title')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="checkout__input">
                                            <p>Content:<span>*</span></p>
                                            <input type="text" name="content" value="{{ old('content') }}">
                                            @error('content')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    @csrf
                                    <button type="submit" class="site-btn">Send</button>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </section>
        <!-- Checkout Section End -->
    @endsection
