<?php

namespace App\Calendar;

use GuzzleHttp\Psr7\UriResolver;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/**
 * Downloads a URL typed in by a user, so it must never reach our own network:
 * only https, only public IP addresses, with the connection pinned to the
 * checked address and every redirect checked again.
 */
class CalendarFeedFetcher
{
    public const int MAXIMUM_BYTES = 5 * 1024 * 1024;

    protected const int MAXIMUM_REDIRECTS = 3;

    public function __construct(protected HostResolver $hosts) {}

    public function fetch(string $url): string
    {
        $url = $this->normalize($url);

        for ($redirects = 0; $redirects <= self::MAXIMUM_REDIRECTS; $redirects++) {
            $response = $this->request($url);

            if ($response->redirect()) {
                $target = UriResolver::resolve(Utils::uriFor($url), Utils::uriFor($response->header('Location')));
                $url = $this->normalize((string) $target);

                continue;
            }

            if (! $response->successful()) {
                throw CalendarFeedException::unreachable();
            }

            if (strlen($response->body()) > self::MAXIMUM_BYTES) {
                throw CalendarFeedException::tooLarge();
            }

            return $response->body();
        }

        throw CalendarFeedException::unreachable();
    }

    public function normalize(string $url): string
    {
        $url = Str::of($url)->trim()->replaceMatches('/^webcals?:\/\//i', 'https://')->toString();
        $parts = parse_url($url);

        $isAllowed = $parts !== false
            && strtolower($parts['scheme'] ?? '') === 'https'
            && ($parts['host'] ?? '') !== ''
            && ($parts['port'] ?? 443) === 443
            && ! isset($parts['user'])
            && ! isset($parts['pass']);

        if (! $isAllowed) {
            throw CalendarFeedException::invalidUrl();
        }

        return $url;
    }

    protected function request(string $url): Response
    {
        $host = (string) parse_url($url, PHP_URL_HOST);
        $address = $this->publicAddress(trim($host, '[]'));

        try {
            return Http::connectTimeout(5)
                ->timeout(10)
                ->withOptions([
                    'allow_redirects' => false,
                    'proxy' => '',
                    'curl' => [CURLOPT_RESOLVE => ["{$host}:443:{$address}"]],
                    'progress' => function ($total, $downloaded) {
                        if ($downloaded > self::MAXIMUM_BYTES) {
                            throw CalendarFeedException::tooLarge();
                        }
                    },
                ])
                ->get($url);
        } catch (Throwable $exception) {
            throw CalendarFeedException::unreachable();
        }
    }

    protected function publicAddress(string $host): string
    {
        $addresses = $this->hosts->resolve($host);

        if ($addresses === []) {
            throw CalendarFeedException::unreachable();
        }

        foreach ($addresses as $address) {
            if (! filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE)) {
                throw CalendarFeedException::invalidUrl();
            }
        }

        return $addresses[0];
    }
}
