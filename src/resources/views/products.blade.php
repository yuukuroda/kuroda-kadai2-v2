@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endsection

@section('content')
<div class="product_content">
    <div class="product__heading">
        <!-- 商品一覧 -->
        <div class="Product__title">
            <h1>商品一覧</h1>
        </div>
        <!-- ＋商品を追加 -->
        <div class="addition__button">
            <a href="/products/register" class="addition__button-link">
                <button class="addition__button-submit" type="button">＋商品を追加</button>
            </a>
        </div>
    </div>

    <div class="product__inner">
        <div class="product__inner-left">
            <!-- 商品検索欄 -->
            <form action="/products/search" method="get">
                @csrf
                <!-- 商品検索バー -->
                <div class="left__content">
                    <input class="search-form__item-input" type="text" name="keyword" placeholder="商品名で検索" value="{{ old('keyword', request('keyword')) }}">
                </div>
                <!-- 商品検索ボタン -->
                <div class="left__content">
                    <button class="search__button-submit" type="submit">検索</button>
                </div>

                <!-- 価格順で表示 -->
                <div class="left__content">
                    <span class="order__display">価格順で表示</span>
                </div>
                <!-- 並び替え選択 -->
                <div class="left__content">
                    <select class="select__order" name="sort" onchange="this.form.submit()">
                        <option value="" disabled selected>価格で並び替え</option>
                        <option value="high" {{ request('sort') == 'high' ? 'selected' : '' }}>高い順に表示</option>
                        <option value="low" {{ request('sort') == 'low' ? 'selected' : '' }}>低い順に表示</option>
                    </select>
                </div>
            </form>
            <!-- モーダル表示 -->
            <div class="modal">
                <a href="{{ url()->current() . '?' . http_build_query(request()->except('sort')) }}" class="modal-overlay"></a>
                <div class="modal__detail-form">

                    @if(request('sort') === 'high') <p class="modal-form__text">
                        高い順に表示
                        <a href="{{ url()->current() . '?' . http_build_query(request()->except('sort')) }}" class="modal__close-btn">×</a>
                    </p>
                    @elseif(request('sort') === 'low')
                    <p class="modal-form__text">
                        安い順に表示
                        <a href="{{ url()->current() . '?' . http_build_query(request()->except('sort')) }}" class="modal__close-btn">×</a>
                    </p>
                    @endif

                </div>
            </div>

        </div>

        <div class="product__inner-right">

            <!-- 商品表示 -->
            @foreach ($products as $product)
            <a href="{{url('/products/detail/' . $product->id)}}" class="detail__link">
                <div class="product__display">
                    <div class="product__img"><img class="img_preview" src="{{'/storage/'.$product['image']}}">
                        <input type="hidden" name="image" value="{{ $product['image'] }}">
                    </div>
                    <div class="name__price">
                        <div class="product__name">{{ $product->name }}</div>

                        <div class="product__price"><a>￥</a>{{ $product->price }}</div>
                    </div>
                </div>
            </a>
            @endforeach
            {{ $products->links() }}

        </div>
    </div>
</div>
@endsection