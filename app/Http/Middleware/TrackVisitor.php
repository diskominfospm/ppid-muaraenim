<?php

namespace App\Http\Middleware;

use App\Models\VisitorLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Hanya lacak request GET publik (abaikan POST, AJAX, admin, storage, livewire, dll)
        if ($request->isMethod('GET')
            && !$request->ajax()
            && !$request->is('admin*')
            && !$request->is('storage*')
            && !$request->is('build*')
            && !$request->is('up')
        ) {
            try {
                $ip = $request->ip();
                $today = now()->toDateString();

                VisitorLog::firstOrCreate(
                    [
                        'ip_address' => $ip,
                        'visit_date' => $today,
                    ],
                    [
                        'user_agent' => substr((string) $request->userAgent(), 0, 255),
                    ]
                );
            } catch (\Throwable $e) {
                // Jangan menggagalkan request jika terjadi galat pencatatan log
                logger()->error('Visitor tracking failed: ' . $e->getMessage());
            }
        }

        return $response;
    }
}
