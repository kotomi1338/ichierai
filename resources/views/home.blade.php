@extends('layouts.app')

@section('title', 'ホーム - 行動管理アプリ')

@section('content')
    <h1>行動管理アプリ</h1>

    @if($setting)
        <h2>{{ $setting->action_name }}</h2>
        <form action="{{ route('do') }}" method="POST">
            @csrf
            <button type="submit">{{ $setting->button_label }}</button>
        </form>
    @else
        <p>行動が設定されていません。</p>
        <p><a href="{{ route('settings') }}">こちらから設定してください</a></p>
    @endif
@endsection
