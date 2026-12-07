<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $redirectTo = $this->safeRedirect(
                $request->input('return_to'),
                $request
            );

            if (!$redirectTo) {
                $redirectTo = $this->safeRedirect(
                    $request->session()->pull('url.intended'),
                    $request
                );
            }

            if (!$redirectTo) {
                $redirectTo = route('home');
            }

            $message = Auth::user()->role === 'admin'
                ? 'Berhasil login sebagai Admin!'
                : 'Berhasil login!';

            return redirect()->to($redirectTo)
                ->with('success', $message);
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password yang Anda masukkan salah.',
            ])
            ->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Anda telah berhasil logout.');
    }

    public function redirectToGoogle(Request $request)
    {
        $redirectTo = $this->safeRedirect(
            $request->query('return_to'),
            $request
        );

        if ($redirectTo) {
            $request->session()->put('url.intended', $redirectTo);
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if (!$user) {
                $user = User::create([
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => bcrypt(Str::random(16)),
                    'role' => 'donatur',
                ]);
            } else {
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->getId(),
                    ]);
                }
            }

            Auth::login($user);
            $request->session()->regenerate();

            $redirectTo = $this->safeRedirect(
                $request->session()->pull('url.intended'),
                $request
            );

            if (!$redirectTo) {
                $redirectTo = route('home');
            }

            $message = $user->role === 'admin'
                ? 'Berhasil login sebagai Admin!'
                : 'Berhasil login menggunakan Google!';

            return redirect()->to($redirectTo)
                ->with('success', $message);

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal login via Google: ' . $e->getMessage());
        }
    }

    private function safeRedirect($url, Request $request): ?string
    {
        if (!is_string($url) || $url === '' || str_contains($url, '\\')) {
            return null;
        }

        $parts = parse_url($url);

        if ($parts === false) {
            return null;
        }

        if (isset($parts['host'])) {
            if (
                strtolower($parts['host']) !== strtolower($request->getHost())
                || (isset($parts['port']) && $parts['port'] !== $request->getPort())
            ) {
                return null;
            }
        }

        $path = $parts['path'] ?? '/';

        if (!str_starts_with($path, '/') || str_starts_with($path, '//')) {
            return null;
        }

        return $path
            . (isset($parts['query']) ? '?' . $parts['query'] : '')
            . (isset($parts['fragment']) ? '#' . $parts['fragment'] : '');
    }
}