@extends('auth.head')

@section('css')
<link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endsection

@section('content')
<!-- Login -->
<h1>Login</h1>

<form class="form" action="/login" method="post">
    @csrf
    <!-- メールアドレス -->
    <span class="login-form__title">メールアドレス</span>
    <div class="login-form__input--text">
        <input type="email" name="email" placeholder="例:test@example.com" value="{{ old('email') }}" />
    </div>

    <!-- パスワード -->
    <span class="login-form__title">パスワード</span>
    <div class="login-form__input--text">
        <input type="password" name="password" placeholder="例:coachtech1106" value="{{ old('password') }}" />
    </div>
    <!-- ログインボタン -->
    <div class="form__button">
        <button class="form__button-submit" type="submit">ログイン</button>
    </div>
</form>
@endsection