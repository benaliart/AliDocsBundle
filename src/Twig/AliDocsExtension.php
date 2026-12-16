<?php

namespace Aliarteo\AliDocsBundle\Twig;

use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;
use Twig\TwigFunction;

/**
 * Exposes the bundle configuration to the templates.
 *
 * Usage in Twig :
 * - {{ ali_docs_layout(doc_key).home_url }} : layout of a documentation (global layout + options of the documentation)
 * - {{ ali_docs.layout.home_url }} : global layout
 *
 * @phpstan-type Layout array{home_url: ?string, home_label: ?string, home_icon: ?string, favicon: ?string, logo: ?string, extra_css: string[], extra_js: string[]}
 */
class AliDocsExtension extends AbstractExtension implements GlobalsInterface
{
    /**
     * @param Layout $layout global layout
     * @param array<string, array{layout: Layout}> $documentations
     */
    public function __construct(
        private array $layout,
        private array $documentations,
    ) {
    }

    public function getGlobals(): array
    {
        return [
            'ali_docs' => [
                'layout' => $this->layout,
                'assets_version' => $this->getAssetsVersion(),
            ],
        ];
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('ali_docs_layout', $this->getLayout(...)),
        ];
    }

    /**
     * Layout of a documentation, or the global layout (unknown or empty key)
     *
     * @return Layout
     */
    public function getLayout(?string $docKey = null): array
    {
        return $this->documentations[(string) $docKey]['layout'] ?? $this->layout;
    }

    /**
     * Version of the bundle styles and scripts (?v=...) : changes with the files,
     * so the browsers load the new files after an update of the bundle
     */
    private function getAssetsVersion(): string
    {
        $times = '';
        foreach (['css/ali_docs.css', 'js/ali_docs.js', 'js/ali_docs_editor.js'] as $file) {
            $times .= @filemtime(__DIR__ . '/../../public/' . $file) . '-';
        }

        return substr(md5($times), 0, 8);
    }
}
