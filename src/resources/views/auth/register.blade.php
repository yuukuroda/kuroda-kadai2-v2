@extends('auth.head')

@section('css')
<link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endsection

@section('content')
<!-- Register -->
<h1>Register</h1>

<form class="form" action="/register" method="post">
    @csrf
    <!-- 名前 -->
    <span class="user-form__title">お名前</span>
    <div class="user-form__input--text">
        <input type="text" name="name" placeholder="例:山田  太郎" value="{{ old('name') }}" />
    </div>
    <!-- メール -->
    <span class="user-form__title">メールアドレス</span>
    <div class="user-form__input--text">
        <input type="email" name="email" placeholder="例:test@example.com" value="{{ old('email') }}" />
    </div>
    <!-- パスワード -->
    <span class="user-form__title">パスワード</span>
    <div class="user-form__input--text">
        <input type="password" name="password" placeholder="例:coachtech1106" value="{{ old('password') }}" />
    </div>

    <!-- パスワード確認 -->
    <span class="user-form__title">パスワード確認</span>
    <div class="user-form__input--text">
        <input type="password" name="password_confirmation" placeholder="パスワードを再度入力" />
    </div>

    <!-- 登録ボタン -->
    <div class="form__button">
        <button class="form__button-submit" type="submit">登録</button>
    </div>
</form>
@endsection