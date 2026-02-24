<div class=" col-lg-3 col-md-6 col-sm-6 col-md-6 col-sm-6 mix new-arrivals">
    <div class="product__item">
        <div class="product__item__pic set-bg" data-setbg="{{ asset($item->img) }}">
            {{-- <span class="label">Sale</span> --}}
            <ul class="product__hover">
                <li><a href="#"><img src="{{ asset('fontend/img/icon/heart.png')}}" alt="" loading="lazy" decoding="async"></a></li>
                <li><a href="#"><img src="{{ asset('fontend/img/icon/compare.png')}}" alt="" loading="lazy" decoding="async"> <span>Compare</span></a>
                </li>
                <li><a href="{{ route('products.detail', ['alias'=>$item->alias, 'id'=>$item->id]) }}"><img src="{{ asset('fontend/img/icon/search.png')}}" alt="" loading="lazy" decoding="async"></a></li>
            </ul>
        </div>
        <div class="product__item__text">
            <h6>{{$item->name}}</h6>
            <a href="{{ route('cart.add', $item->id) }}" class="add-cart">+ Add To Cart</a>
            <div class="rating">
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star-o"></i>
            </div>
            <h5>{{number_format($item->price)}}VND</h5>
            <div class="product__color__select">
                <label for="pc-7">
                    <input type="radio" id="pc-7">
                </label>
                <label class="active black" for="pc-8">
                    <input type="radio" id="pc-8">
                </label>
                <label class="grey" for="pc-9">
                    <input type="radio" id="pc-9">
                </label>
            </div>
        </div>
    </div>
</div>

