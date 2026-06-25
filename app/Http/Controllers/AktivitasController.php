<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $logs   = ActivityLog::with('user')
            ->when($search, fn($q) => $q->where('description', 'like', "%$search%")
                ->orWhere('log_name', 'like', "%$search%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('aktivitas.index', compact('logs', 'search'));
    }
}
