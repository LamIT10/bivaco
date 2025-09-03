<?php

namespace App\Services;

use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;
use andreskrey\Readability\Readability;
use andreskrey\Readability\Configuration;

class ArticleExtractor
{
    protected Client $http;

    public function __construct()
    {
        $this->http = new Client();
    }

    public function extract(string $url): array
    {
        $res = $this->http->get($url);
        $html = (string) $res->getBody();

        $config = new Configuration();
        $config->setFixRelativeURLs(true);
        $config->setOriginalURL($url);
        $readability = new Readability($config);
        $ok = $readability->parse($html);

        $title   = $ok ? $readability->getTitle() : null;
        $content = $ok ? $readability->getContent() : null;

        $image = $this->getOgImage($html);

        return [
            'url'     => $url,
            'title'   => $title,
            'image'   => $image,
            'content' => $content,
        ];
    }

    protected function getOgImage(string $html): ?string
    {
        $crawler = new Crawler($html);
        if ($crawler->filterXPath("//meta[@property='og:image']")->count()) {
            return $crawler->filterXPath("//meta[@property='og:image']")->attr('content');
        }
        return null;
    }
}
