<?php

namespace App\Http\Controllers;

use App\Models\ActionLog;
use App\Models\ActionSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActionController extends Controller
{
    public function home()
    {
        $setting = ActionSetting::first();
        return view('home', compact('setting'));
    }

    public function showSettings()
    {
        $setting = ActionSetting::first();
        return view('settings', compact('setting'));
    }

    public function saveSettings(Request $request)
    {
        $validated = $request->validate([
            'action_name' => 'required|string|max:100',
            'button_label' => 'required|string|max:10',
        ]);

        ActionSetting::query()->delete();
        ActionSetting::create($validated);

        return redirect()->route('home')->with('success', '設定を保存しました');
    }

    public function doAction()
    {
        ActionLog::create([
            'performed_at' => now(),
        ]);

        return redirect()->route('home')->with('success', '実施しました！');
    }

    public function stats()
    {
        $todayCount = ActionLog::whereDate('performed_at', today())->count();

        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $count = ActionLog::whereDate('performed_at', $date)->count();
            $last7Days[$date->format('Y-m-d')] = $count;
        }

        $logs = ActionLog::where('performed_at', '>=', today()->subDays(6))
            ->orderBy('performed_at')
            ->pluck('performed_at');

        $averageInterval = null;
        if ($logs->count() > 1) {
            $intervals = [];
            for ($i = 1; $i < $logs->count(); $i++) {
                $intervals[] = $logs[$i]->diffInSeconds($logs[$i - 1]);
            }
            $avgSeconds = array_sum($intervals) / count($intervals);
            $hours = floor($avgSeconds / 3600);
            $minutes = floor(($avgSeconds % 3600) / 60);
            $averageInterval = "{$hours}時間{$minutes}分";
        }

        return view('stats', compact('todayCount', 'last7Days', 'averageInterval'));
    }
}
