@extends('layouts.app')

@section('title', '統計 - 行動管理アプリ')

@section('content')
    <h1>統計情報</h1>

    <h2>今日の実施回数</h2>
    <p style="font-size: 24px; font-weight: bold;">{{ $todayCount }}回</p>

    <h2>直近7日の日別実施回数</h2>
    <table>
        <thead>
            <tr>
                <th>日付</th>
                <th>実施回数</th>
            </tr>
        </thead>
        <tbody>
            @foreach($last7Days as $date => $count)
                <tr>
                    <td>{{ $date }}</td>
                    <td>{{ $count }}回</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>平均実施間隔（直近7日）</h2>
    @if($averageInterval)
        <p style="font-size: 20px;">{{ $averageInterval }}</p>
    @else
        <p>データが不足しています（2件以上のログが必要です）</p>
    @endif
@endsection
