@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
<div class="register__content">
    <div class="register__inner">
        <form action="/products" method="post" enctype="multipart/form-data" novalidate>
            @csrf
            <!-- 商品登録 -->
            <h2>商品登録</h2>

            <!-- 商品名 -->
            <div class="content__title">
                <span class="label">商品名</span>
                <span class="required">必須</span>
            </div>
            <div class="form__input--text">
                <input type="text" name="name" placeholder="例:商品名を入力" value="{{ old('name') }}" />
            </div>
            <div class="form__error">
                @error('name')
                {{ $message }}
                @enderror
            </div>

            <!-- 値段 -->
            <div class="content__title">
                <span class="label">値段</span>
                <span class="required">必須</span>
            </div>
            <div class="form__input--text">
                <input type="text" name="price" placeholder="例:値段を入力" value="{{ old('price') }}" />
            </div>
            <div class="form__error">
                @error('price')
                {{ $message }}
                @enderror
            </div>

            <!-- 商品画像 -->
            <div class="content__title">
                <span class="label">商品画像</span>
                <span class="required">必須</span>
            </div>
            <div class="form__input--image">
                <input type="file" name="image" placeholder="ファイルを選択" />
            </div>
            <div class="form__error">
                @error('image')
                {{ $message }}
                @enderror
            </div>

            <!-- 季節 -->
            <div class="content__title">
                <span class="label">季節</span>
                <span class="required">必須</span>
                <span class="multiple">複数選択可</span>
            </div>
            <div class="form__input--box">
                @foreach ($seasons as $season)
                <label class="season__box">
                    <input type="checkbox" name="season_ids[]" value="{{ $season->id }}" {{ in_array($season->id, old('season_ids', [])) ? 'checked' : '' }}>
                    {{ $season->name }}
                </label>
                @endforeach
            </div>
            <div class="form__error">
                @error('season_ids')
                {{ $message }}
                @enderror
            </div>

            <!-- 商品説明 -->
            <div class="content__title">
                <span class="label">商品説明</span>
                <span class="required">必須</span>
            </div>
            <div class="form__input--textarea">
                <textarea type="text" name="description" placeholder="商品の説明を入力">{{ old('description', $product->description ?? '') }}</textarea>
            </div>
            <div class="form__error">
                @error('description')
                {{ $message }}
                @enderror
            </div>

            <div class="form__button">
                <!-- 戻る -->
                <button class="form__button-submit back__button" type="submit" name="action" value="back">戻る</button>
                <!-- 登録 -->
                <button class="form__button-submit submit__button" type="submit">登録</button>
            </div>
        </form>
    </div>
</div>
@endsection