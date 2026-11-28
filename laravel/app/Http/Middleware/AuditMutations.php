<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditMutations
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->user() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true) && $response->isSuccessful()) {
            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => strtolower($request->method()).'_'.($request->route()?->getName() ?: 'cms_action'),
                'entity_type' => $request->route()?->getName() ?: 'cms',
                'metadata' => ['path' => $request->path(), 'status' => $response->getStatusCode()],
                'ip_address' => $request->ip(),
            ]);
        }

        return $response;
    }
}
