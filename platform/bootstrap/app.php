<?php

use App\Support\SchemaInstaller;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Schema;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
            'grokbot' => \App\Http\Middleware\AuthenticateGrokbot::class,
        ]);
        $middleware->trustProxies(at: '*');
        $middleware->encryptCookies(except: [
            '__oppref',
            '__obref',
        ]);
        $middleware->validateCsrfTokens(except: [
            'prospects',
            'prospects/',
            'resend/inbound',
            'email/unsubscribe/*',
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\EnsureTrailingSlash::class,
        ]);
    })
    ->withSchedule(function (\Illuminate\Console\Scheduling\Schedule $schedule) {
        $schedule->command('email:send-due')->everyFiveMinutes();
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Throwable $e, $request) {
            $expired = $e instanceof \Illuminate\Session\TokenMismatchException
                || ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface && $e->getStatusCode() === 419);

            if ($expired) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Page expired. Sign in again.'], 419);
                }

                $account = str_starts_with($request->path(), 'account');

                return redirect()
                    ->route($account ? 'account.login' : 'login')
                    ->with('status', 'That page sat too long. Sign in again.');
            }

            if (config('app.debug')
                || $e instanceof \Illuminate\Auth\AuthenticationException
                || $e instanceof \Illuminate\Auth\Access\AuthorizationException
                || $e instanceof \Illuminate\Validation\ValidationException
                || $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException
                || $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
                return null;
            }

            $message = $e->getMessage();
            if ($e instanceof \Illuminate\Encryption\MissingAppKeyException || str_contains($message, 'encryption key')) {
                $text = "PHP is running, but APP_KEY is missing. Node.js environment settings are not passed to PHP. Add them in platform/.env.";
            } elseif ($e instanceof \Illuminate\Database\QueryException || $e instanceof \PDOException) {
                preg_match('/SQLSTATE\[[^\]]+\](?:\s*\[[^\]]+\])?/', $message, $state);
                preg_match('/using password: (YES|NO)/i', $message, $password);
                $mysql = config('database.connections.mysql');
                $detail = trim(implode(' ', array_filter([
                    $state[0] ?? null,
                    isset($password[1]) ? 'Password '.$password[1].'.' : null,
                    'Host '.($mysql['host'] ?? '').', database '.($mysql['database'] ?? '').'.',
                ])));
                $missingTable = str_contains($message, '42S02') || str_contains($message, 'Base table');
                if ($missingTable) {
                    try {
                        $output = SchemaInstaller::ensure();
                    } catch (\Throwable $installError) {
                        return response('Could not create the tables.'."\n".$installError->getMessage(), 500, [
                            'Content-Type' => 'text/plain; charset=UTF-8',
                        ]);
                    }

                    if (Schema::hasTable('cities')) {
                        return redirect($request->getRequestUri());
                    }

                    return response("Migrate ran, but the tables are still missing.\n".$output, 500, [
                        'Content-Type' => 'text/plain; charset=UTF-8',
                    ]);
                }

                $login = str_contains($message, '1045')
                    || str_contains($message, 'Access denied')
                    || isset($password[1]);
                $text = $login
                    ? 'MySQL refused the login. '.$detail
                    : 'The database rejected the save. '.($state[0] ?? 'SQL error');
            } else {
                $text = "PHP is running, but the page failed: ".$e::class;
                if (! preg_match('/password|SQLSTATE|\/Users\/|\/home\//i', $message)) {
                    $text .= "\n".$message;
                }
            }

            return response($text, 500, ['Content-Type' => 'text/plain; charset=UTF-8']);
        });
    })->create();
