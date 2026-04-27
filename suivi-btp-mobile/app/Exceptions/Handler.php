<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = ['current_password', 'password'];

    public function register(): void
    {
        $this->reportable(function (Throwable $e): void {
            //
        });
    }
}
