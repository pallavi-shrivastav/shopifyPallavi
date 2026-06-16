<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Upload;
use App\Models\ErrorLog;
use App\Models\Notification;

class DashboardController extends Controller
{
    public function index()
    {
        $query = Product::query();

        if(request('search'))
        {
            $query->where('title','like','%'.request('search').'%')
                ->orWhere('sku','like','%'.request('search').'%');
        }

        $products = $query->latest()->paginate(10);



        $logFile = storage_path('logs/laravel.log');
        $logs = [];

        if (file_exists($logFile)) {

            $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($lines as $line) {

                if (preg_match('/\[(.*?)\]\s(\w+)\.(\w+):\s(.*)/', $line, $match)) {

                        $logs[] = [
                            'date' => $match[1] ?? null,
                            'level' => $match[3] ?? 'INFO',
                            'message' => is_string($match[4])
                                ? $match[4]
                                : json_encode($match[4]),
                        ];

                } else {

                    // continuation lines (very important for exceptions)
                    if (!empty($logs)) {
                        $logs[count($logs) - 1]['message'] .= "\n" . $line;
                    }
                }
            }

            $logs = array_reverse($logs);
        }

        return view('dashboard', [
            'products' => $products,
            'uploads' => Upload::count(),
            'success' => Product::where('status','success')->count(),
            'pending' => Product::where('status', 'pending')->count(),
            'failed' => Product::where('status','failed')->count(),
            'errorLogs' => ErrorLog::latest()->take(20)->get(),
            'logs' => $logs,
            'uploadHistory' => Upload::latest()->take(20)->get(),
            'notifications' => Notification::latest()->take(10)->get()
        ]);
    }
}