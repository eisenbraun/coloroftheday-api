<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Version 2 of the API returns every error as JSON with "status" and "data".
        $this->renderable(function (HttpExceptionInterface $e, Request $request) {
            return $this->renderV2Error($request, $e->getStatusCode(), $e->getHeaders());
        });

        $this->renderable(function (Throwable $e, Request $request) {
            // Leave the detailed error page available while debugging.
            return config('app.debug') ? null : $this->renderV2Error($request, 500);
        });
    }

    private function renderV2Error(Request $request, int $status, array $headers = [])
    {
        if (! $request->is('api/v2', 'api/v2/*')) {
            return null;
        }

        return response()->json([
            'status' => $status >= 500 ? 'error' : 'fail',
            'data' => ['message' => Response::$statusTexts[$status] ?? 'Error'],
        ], $status, $headers);
    }
}
