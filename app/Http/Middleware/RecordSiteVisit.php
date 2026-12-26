<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordSiteVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET')
            && $request->accepts('text/html')
            && $response->isSuccessful()
            && ! $request->user()
            && ! preg_match('/bot|crawler|spider|slurp|preview/i', $request->userAgent() ?? '')
        ) {
            try {
                SiteVisit::record('/'.trim($request->path(), '/'), $request->ip().'|'.$request->userAgent());
            } catch (QueryException) {
                // Un compteur en panne ou une migration en attente ne doit jamais bloquer une page
            }
        }

        return $response;
    }
}
