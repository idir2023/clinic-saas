<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentClinic
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $clinic = auth()->user()->clinics()->wherePivot('is_current', true)->first();
            if (!$clinic) {
                $clinic = auth()->user()->clinics()->first();
            }
            session(['current_clinic' => $clinic]);
            view()->share('currentClinic', $clinic);
        }
        return $next($request);
    }
}
