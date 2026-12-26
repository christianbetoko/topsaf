<?php

namespace App\Http\Middleware;

use App\Support\English;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Langue d'après l'adresse : /en/… en anglais, le reste en français. Le préfixe est retiré avant le routage,
 * les routes restent donc uniques. Un formulaire suit la langue de la page d'où il est envoyé.
 */
class SiteLanguage
{
    /** Jamais précédés de /en : administration, fichiers, appels techniques et liens signés. */
    private const PLAIN = ['admin', 'filament', 'livewire', 'storage', 'assets', 'css', 'js', 'vendor', 'api', 'newsletter'];

    public function handle(Request $request, Closure $next): Response
    {
        $path = trim($request->getPathInfo(), '/');
        $english = self::isEnglish($path);

        if ($english) {
            $page = '/'.ltrim(substr($path, 2), '/');
            $query = $request->getQueryString();
            $request = $request->duplicate(null, null, null, null, null, array_merge($request->server->all(), [
                'REQUEST_URI' => $request->getBaseUrl().$page.($query ? '?'.$query : ''),
            ]));
            app()->instance('request', $request);
        } elseif (str_starts_with($path, 'livewire')) {
            $from = (string) parse_url((string) $request->headers->get('referer'), PHP_URL_PATH);
            $english = self::isEnglish(trim(substr($from, strlen($request->getBaseUrl())), '/'));
        }

        app()->setLocale($english ? 'en' : 'fr');
        Carbon::setLocale($english ? 'en' : 'fr');
        URL::formatPathUsing(fn (string $url) => $english ? self::prefixed($url) : $url);

        $response = $next($request);

        return $english ? $this->translate($response) : $response;
    }

    /** Adresse de la page affichée, dans la langue demandée. */
    public static function urlFor(string $language): string
    {
        $path = request()->getPathInfo();

        return request()->root().($language === 'en' ? self::prefixed($path) : $path);
    }

    private static function isEnglish(string $path): bool
    {
        return $path === 'en' || str_starts_with($path, 'en/');
    }

    private static function prefixed(string $path): string
    {
        $path = ltrim($path, '/');
        $first = explode('/', $path)[0];

        return $path !== '' && (in_array($first, self::PLAIN, true) || self::isEnglish($path)) ? '/'.$path : rtrim('/en/'.$path, '/');
    }

    private function translate(Response $response): Response
    {
        if ($response instanceof JsonResponse) {
            $data = $response->getData();
            foreach (is_object($data) ? (array) ($data->components ?? []) : [] as $component) {
                if (isset($component->effects->html)) {
                    $component->effects->html = English::html($component->effects->html);
                }
            }

            return $response->setData($data);
        }
        if (is_string($response->getContent()) && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            $response->setContent(English::html($response->getContent()));
        }

        return $response;
    }
}
