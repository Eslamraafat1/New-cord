<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MarkdownForAgents
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $accept = $request->header('Accept', '');
        if (str_contains($accept, 'text/markdown') && $response->headers->get('Content-Type') && str_contains($response->headers->get('Content-Type'), 'text/html')) {
            $html = $response->getContent();
            $markdown = $this->htmlToMarkdown($html);
            $tokenCount = str_word_count($markdown);

            $response->setContent($markdown);
            $response->headers->set('Content-Type', 'text/markdown; charset=UTF-8');
            $response->headers->set('X-Markdown-Tokens', (string) $tokenCount);
            $response->headers->set('Vary', 'Accept');
        }

        return $response;
    }

    private function htmlToMarkdown(string $html): string
    {
        $html = preg_replace('/<script\b[^>]*>.*?<\/script>/si', '', $html);
        $html = preg_replace('/<style\b[^>]*>.*?<\/style>/si', '', $html);
        $html = preg_replace('/<nav\b[^>]*>.*?<\/nav>/si', '', $html);
        $html = preg_replace('/<footer\b[^>]*>.*?<\/footer>/si', '', $html);
        $html = preg_replace('/<header\b[^>]*>.*?<\/header>/si', '', $html);

        $html = preg_replace('/<h1[^>]*>(.*?)<\/h1>/si', "\n# $1\n", $html);
        $html = preg_replace('/<h2[^>]*>(.*?)<\/h2>/si', "\n## $1\n", $html);
        $html = preg_replace('/<h3[^>]*>(.*?)<\/h3>/si', "\n### $1\n", $html);
        $html = preg_replace('/<h4[^>]*>(.*?)<\/h4>/si', "\n#### $1\n", $html);
        $html = preg_replace('/<h5[^>]*>(.*?)<\/h5>/si', "\n##### $1\n", $html);
        $html = preg_replace('/<h6[^>]*>(.*?)<\/h6>/si', "\n###### $1\n", $html);

        $html = preg_replace('/<a[^>]+href=["\'](.*?)["\'][^>]*>(.*?)<\/a>/si', '[$2]($1)', $html);
        $html = preg_replace('/<img[^>]+alt=["\'](.*?)["\'][^>]+src=["\'](.*?)["\'][^>]*\/?>/si', '![$1]($2)', $html);

        $html = preg_replace('/<strong[^>]*>(.*?)<\/strong>/si', '**$1**', $html);
        $html = preg_replace('/<b[^>]*>(.*?)<\/b>/si', '**$1**', $html);
        $html = preg_replace('/<em[^>]*>(.*?)<\/em>/si', '*$1*', $html);
        $html = preg_replace('/<i[^>]*>(.*?)<\/i>/si', '*$1*', $html);

        $html = preg_replace('/<li[^>]*>(.*?)<\/li>/si', "- $1\n", $html);
        $html = preg_replace('/<br\s*\/?>/si', "\n", $html);
        $html = preg_replace('/<p[^>]*>(.*?)<\/p>/si', "\n$1\n", $html);

        $text = strip_tags($html);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\n{3,}/', "\n\n", $text);
        $text = preg_replace('/[ \t]+/', ' ', $text);

        return trim($text);
    }
}
