<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        if (! auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $query = AuditLog::with('user')->latest('created_at');

        if ($request->filled('model_type')) {
            $query->where('model_type', 'ilike', "%{$request->model_type}%");
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        $audits = $query->paginate(20)->withQueryString();

        return view('admin.audit.index', compact('audits'));
    }
}
