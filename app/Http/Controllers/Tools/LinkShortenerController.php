<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Models\ShortLink;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LinkShortenerController extends Controller
{
    /** Show the tool page */
    public function index()
    {
        return view('tools.link-shortener');
    }

    /** API: Shorten a URL (called via AJAX) */
    public function shorten(Request $request)
    {

        $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
            'slug'         => ['nullable', 'alpha_dash', 'min:2', 'max:50'],
            'title'        => ['nullable', 'string', 'max:200'],
            'expires_in'   => ['nullable', 'integer', 'min:1', 'max:30'], // Max 30 days to auto-clean DB
            'password'     => ['nullable', 'string', 'max:100'],
        ]);

        // 2. SECURITY: Block dangerous URLs
        $url = strtolower($request->original_url);
        $blocked = ['porn', 'sex', 'xxx', 'gambling', 'casino', 'bitcoin', 'crypto', 'hack', '.exe', '.scr', '.zip', '.rar', 'bit.ly', 'tinyurl', 'localhost', '127.0.0.1'];
        
        foreach ($blocked as $word) {
            if (str_contains($url, $word)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This type of URL is not allowed.',
                ], 422);
            }
        }

        // 3. SECURITY: Block IP addresses + private ranges
        if (preg_match('/https?:\/\/(\d{1,3}\.){3}\d{1,3}/', $url) || 
            preg_match('/https?:\/\/(10\.|192\.168\.|172\.(1[6-9]|2[0-9]|3[0-1])\.)/', $url)) {
            return response()->json([
                'success' => false,
                'message' => 'IP addresses are not allowed.',
            ], 422);
        }

        // 4. SECURITY: Block own domain to prevent loops
        $appDomain = parse_url(config('app.url'), PHP_URL_HOST);
        if (str_contains($url, $appDomain)) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot shorten links from this domain.',
            ], 422);
        }

        // Handle custom slug
        $slug = $request->slug
            ? strtolower(trim($request->slug))
            : $this->generateUniqueSlug();

        // Check slug availability + reserved words
        $reserved = ['api', 'admin', 'login', 'dashboard', 'stats', 'www', 'mail', 'ftp'];
        if (in_array($slug, $reserved)) {
            return response()->json([
                'success' => false,
                'message' => 'This slug is reserved. Try another one.',
            ], 422);
        }

        if (ShortLink::where('slug', $slug)->exists()) {
            if ($request->slug) {
                return response()->json([
                    'success' => false,
                    'message' => 'That custom slug is already taken. Try another one.',
                ], 422);
            }
            $slug = $this->generateUniqueSlug();
        }

        // Build record
        $data = [
            'original_url' => $request->original_url,
            'slug'         => $slug,
            'title'        => $request->title ?: null,
            'expires_at'   => $request->expires_in
                                ? now()->addDays((int) $request->expires_in)
                                : now()->addDays(30), // Force 30 day expiry if not set
            'password'     => $request->password
                                ? bcrypt($request->password)
                                : null,
            'created_ip'   => $request->ip(),
        ];

        $link = ShortLink::create($data);

        return response()->json([
            'success'      => true,
            'short_url'    => config('app.url') . '/s/' . $link->slug,
            'slug'         => $link->slug,
            'original_url' => $link->original_url,
            'clicks'       => 0,
            'expires_at'   => $link->expires_at?->toDateTimeString(),
        ]);
    }

    /** Redirect handler — /s/{slug} */
    public function redirect(string $slug)
    {
        $link = ShortLink::where('slug', $slug)->first();

        if (!$link) {
            abort(404, 'Link not found.');
        }

        // Check if banned
        if ($link->is_banned) {
            abort(410, 'This link has been removed.');
        }

        // Check expiry
        if ($link->isExpired()) {
            abort(410, 'This link has expired.');
        }

        // Password check — if protected, redirect to password page
        if ($link->password) {
            return response(view('tools.link-password', compact('link')))
                ->header('X-Robots-Tag', 'noindex, nofollow'); // Don't index password pages
        }

        // Increment click counter via CACHE to save DB
        Cache::increment('link_clicks:' . $link->id);
        Cache::increment('link_clicks_total:' . $link->id);

        return redirect()->away($link->original_url, 301)
            ->header('X-Robots-Tag', 'noindex, nofollow'); // Don't index redirects
    }

    /** Handle password-protected link POST */
    public function redirectWithPassword(Request $request, string $slug)
    {
        $key = 'pwd_attempt:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['password' => 'Too many attempts. Try again later.']);
        }

        $link = ShortLink::where('slug', $slug)->firstOrFail();

        if (!\Hash::check($request->password, $link->password)) {
            RateLimiter::hit($key, 300); // 5 min lockout
            return back()->withErrors(['password' => 'Incorrect password.']);
        }

        RateLimiter::clear($key);
        Cache::increment('link_clicks:' . $link->id);
        
        return redirect()->away($link->original_url, 301)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    /** API: Check slug availability */
    public function checkSlug(Request $request)
    {
        $slug = strtolower(trim($request->slug ?? ''));
        $reserved = ['api', 'admin', 'login', 'dashboard', 'stats', 'www', 'mail', 'ftp'];
        
        if (in_array($slug, $reserved)) {
            return response()->json(['available' => false]);
        }
        
        $taken = ShortLink::where('slug', $slug)->exists();
        return response()->json(['available' => !$taken]);
    }

    /** API: Get link stats - PUBLIC STATS DISABLED FOR SECURITY */
    public function stats(string $slug)
    {
        return response()->json([
            'success' => false,
            'message' => 'Stats are private.',
        ], 403);
    }

    /** Generate unique slug - retry if collision */
    private function generateUniqueSlug(): string
    {
        do {
            $slug = Str::random(6);
        } while (ShortLink::where('slug', $slug)->exists());
        
        return $slug;
    }
}