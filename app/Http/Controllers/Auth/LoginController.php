<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\AuthCredentialService;
use App\Services\Auth\CurrentUserContext;
use App\Services\Auth\LoginAttemptLimiter;
use App\Services\Auth\SessionAuthenticator;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(Request $request, CurrentUserContext $context, SessionAuthenticator $sessions): RedirectResponse|View
    {
        if (Auth::check() && ! $context->isLoggedIn()) {
            $sessions->logout($request);

            return redirect()->route('auth.login', ['account_removed' => 1]);
        }

        if ($context->isLoggedIn()) {
            return redirect()->route('worship.penatalayan');
        }

        return view('auth.login', $this->viewData($request));
    }

    public function store(
        LoginRequest $request,
        AuthCredentialService $credentials,
        LoginAttemptLimiter $limiter,
        SessionAuthenticator $sessions,
    ): RedirectResponse {
        $ip = function_exists('client_ip_address') ? client_ip_address() : (string) ($request->ip() ?? 'unknown');
        $now = CarbonImmutable::now(config('app.timezone', 'Asia/Jakarta'));
        $waitSeconds = $limiter->waitSeconds($ip, $now);
        if ($waitSeconds > 0) {
            return redirect()->route('auth.login', ['error' => 'locked', 'wait' => $waitSeconds]);
        }

        $user = $credentials->attempt(
            (string) $request->input('username', ''),
            (string) $request->input('password', ''),
        );

        if ($user !== null) {
            $scope = strtolower(trim((string) $user->access_scope));
            if (app_maintenance_mode_enabled() && $scope !== 'developer') {
                $limiter->clear($ip);

                return redirect()->route('auth.login', ['maintenance' => 1]);
            }

            if (! in_array($scope, ['pelayan', 'developer', 'worship_only'], true)) {
                $limiter->clear($ip);

                return redirect()->route('auth.login', ['error' => 1]);
            }

            $limiter->clear($ip);
            $credentials->updateLastLogin($user, $now);
            $sessions->login($request, $user);

            return redirect()->route('worship.penatalayan');
        }

        $waitSeconds = $limiter->registerFailure($ip, $now);
        if ($waitSeconds > 0) {
            return redirect()->route('auth.login', ['error' => 'locked', 'wait' => $waitSeconds]);
        }

        return redirect()->route('auth.login', ['error' => 1]);
    }

    /**
     * @return array<string, mixed>
     */
    private function viewData(Request $request): array
    {
        return [
            'settings' => ['church_name' => app_church_name()],
            'errorCode' => trim((string) $request->query('error', '')),
            'waitSeconds' => max(0, (int) $request->query('wait', 0)),
            'expired' => $request->query->has('expired'),
            'accountRemoved' => $request->query->has('account_removed'),
        ];
    }
}
