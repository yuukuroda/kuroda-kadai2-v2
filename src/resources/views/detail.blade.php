@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@endsection

@section('content')
<div class="detail__content">
    <div class="detail__inner">
        <div class="detail__heading">
            <a href="/products" class="detail__heading__link">
                商品一覧</a>
            <span class="detail__heading--arrow">></span>
            <span class="detail__heading--name">{{ $product->name }}</span>
        </div>
        <form class="update-form" action="{{ route('products.update', ['productId' => $product->id]) }}" method="post" enctype="multipart/form-data" novalidate>
            @method('PATCH')
            @csrf
            <div class="detail__top">
                <div class="detail__top--left">
                    <!-- 画像 -->
                    <img class="img_preview" src="{{'/storage/'.$product['image']}}">
                    <input type="hidden" name="image" value="{{ $product['image'] }}">
                    <div class="image__input">
                        <input type="file" name="image" onchange="previewImage(this)">
                    </div>
                    <div class="form__error">
                        @error('image')
                        {{ $message }}
                        @enderror
                    </div>
                </div>

                <div class="detail__top--right">
                    <!-- 商品名 -->
                    <label class="form__label">商品名</label>
                    <div class="form__input--text">
                        <input type="text" name="name" value="{{ old('name', $product->name) }}">
                    </div>
                    <div class="form__error">
                        @error('name')
                        {{ $message }}
                        @enderror
                    </div>
                    <!-- 値段 -->
                    <label class="form__label">値段</label>
                    <div class="form__input--text">
                        <input type="number" name="price" value="{{ old('price', $product->price) }}">
                    </div>
                    <div class="form__error">
                        @error('price')
                        {{ $message }}
                        @enderror
                    </div>
                    <!-- 季節 -->
                    <label class="form__label">季節</label>
                    <div class="checkbox__label">
                        @foreach($seasons as $season)
                        <label>
                            <input type="checkbox" name="season_ids[]" value="{{ $season->id }}"
                                {{ $product->seasons->contains($season->id) ? 'checked' : '' }}>
                            {{ $season->name }}
                        </label>
                        @endforeach
                        <div class="form__error">
                            @error('season_ids')
                            {{ $message }}
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="detail__middle">
                <!-- 商品説明 -->
                <label class="form__label">商品説明</label>
                <div class="form__input--textarea">
                    <textarea name="description">{{ old('description', $product->description) }}</textarea>
                    <div class="form__error">
                        @error('description')
                        {{ $message }}
                        @enderror
                    </div>
                </div>
            </div>

            <div class="detail__bottom">
                <div class="form__button">
                    <!-- 戻る -->
                    <a href="/products" class="addition__button-link">
                        <button class="form__button-submit back__button" type="button">戻る</button>
                    </a>
                    <!-- 変更を保存 -->
                    <button class="form__button-submit submit__button" type="submit">変更を保存</button>
                </div>
        </form>

        <div class="detail__delete">
            <form class="delete-form" action="{{ route('products.delete', ['productId' => $product->id]) }}" method="post">
                @method('DELETE')
                @csrf
                <div class="delete-form__button">
                    <input type="hidden" name="id" value="{{ $product['id'] }}">
                    <button class="delete-form__button-submit" type="submit" aria-label="削除">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            <line x1="10" y1="11" x2="10" y2="17"></line>
                            <line x1="14" y1="11" x2="14" y2="17"></line>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection