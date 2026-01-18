@extends('layouts.app')

@section('title', '設定 - 行動管理アプリ')

@section('content')
    <h1>行動設定</h1>

    <form action="{{ route('settings') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="action_name">行動名（最大100文字）</label>
            <input type="text"
                   id="action_name"
                   name="action_name"
                   value="{{ old('action_name', $setting->action_name ?? '') }}"
                   required
                   maxlength="100">
            @error('action_name')
                <div style="color: red; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="button_label">ボタン名（最大10文字）</label>
            <input type="text"
                   id="button_label"
                   name="button_label"
                   value="{{ old('button_label', $setting->button_label ?? '') }}"
                   required
                   maxlength="10">
            @error('button_label')
                <div style="color: red; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <input type="submit" value="保存">
    </form>
@endsection
