@extends('auth.head')

@section('css')
<link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endsection

@section('content')
<!-- Profile -->
<h1>Profile</h1>

<form class="form" action="/profile" method="post" novalidate>
    <!-- 性別 -->
    <span class="profile__label">性別
    </span>
    <div class="profile__input--check">
        <input type="radio" name="gender" value="1"
            {{ old('gender', '1') == '1' ? 'checked' : '' }} />
        <span class="form__check--label">男性</span>
    </div>
    <div class="profile__input--check">
        <input type="radio" name="gender" value="2"
            {{ old('gender') == '2' ? 'checked' : '' }} />
        <span class="form__check--label">女性</span>
    </div>
    <div class="profile__input--check">
        <input type="radio" name="gender" value="3"
            {{ old('gender') == '3' ? 'checked' : '' }} />
        <span class="form__check--label">その他</span>
    </div>

    <!-- 誕生日 -->
    <span class="profile__label">誕生日
    </span>
    <input class="profile__input--date" type="date" name="birthday" value="{{ old('birthday')) }}">

    <!-- <input class="profile__input--date" type="date" name="birthday" value="{{ old('birthday', request('birthday')) }}"> -->

    <!-- 画像 -->
    <span class="profile__label">画像
    </span>
    <input type="file" name="profile_image" placeholder="ファイルを選択" />

</form>
@endsection