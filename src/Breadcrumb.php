<?php

namespace Navigation;

class Breadcrumb
{
    private array $breadcrumbs = [];
    private string $siteUrl = '';

    private array $schemaItems = [];
    private array $schema = [];

    public function __construct(private string $baseUrl = '/') {}

    /**
     * Add a breadcrumb item.
     */
    public function add(string $label, string $url): void
    {

        $this->breadcrumbs[] = [
            'label' => $label,
            'url' => rtrim(string: $this->baseUrl, characters: '/') . '/' . ltrim(string: $url, characters: '/')
        ];
    }

    /**
     * Remove the last breadcrumb item (if needed).
     */
    public function pop(): void
    {
        array_pop(array: $this->breadcrumbs);
    }

    /**
     * Get the current breadcrumb trail.
     */
    public function getTrail(): array
    {
        return $this->breadcrumbs;
    }

    private function getTld(): string
    {
        if (empty($this->siteUrl)) {
            $this->siteUrl = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'];
        }
        return $this->siteUrl;
    }

    /**
     * Generate HTML for the breadcrumb trail.
     */
    public function render(string $separator = ' / '): string
    {
        $output = [];
        $tld = $this->getTld();
        $lastIndex = count(value: $this->breadcrumbs) - 1;

        foreach ($this->breadcrumbs as $index => $breadcrumb) {
            $url = $tld . $breadcrumb['url'];

            if ($index === $lastIndex) {
                $output[] = "<span>{$breadcrumb['label']}</span>";
            } else {
                $output[] = "<a href=\"{$url}\">{$breadcrumb['label']}</a>";
            }

            $this->schemaItems[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $breadcrumb['label'],
                'item' => $url
            ];
        }

        $this->schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $this->schemaItems
        ];

        $schemaJson = json_encode(value: $this->schema, flags: JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return implode(separator: $separator, array: $output) . "<script type=\"application/ld+json\">{$schemaJson}</script>";
    }
}
