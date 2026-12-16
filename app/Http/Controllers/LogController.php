<?php

namespace App\Http\Controllers;

use App\Models\Log;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()?->role === 'owner', 403, 'Hanya owner yang dapat melihat log aktivitas.');

        $logs = Log::latest()->paginate(20);

        return view('logs.index', [
            'logs' => $logs,
        ]);
    }
}
