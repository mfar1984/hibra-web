<?php

namespace Tests\Feature;

use Tests\TestCase;

class DocsLinksTest extends TestCase
{
    public function test_every_document_in_the_menu_opens_the_documentation_site_in_a_new_tab(): void
    {
        $page = $this->get('/')->assertOk()->getContent();
        $docs = config('services.docs.url');

        // Nothing under Documentation or Developers may still lead nowhere.
        foreach (config('menu') as $item) {
            if (! in_array($item['title'], ['Documentation', 'Developers'])) {
                continue;
            }
            foreach ($item['groups'] as $group) {
                foreach ($group['links'] as $link) {
                    $this->assertStringStartsWith($docs.'/', $link['href'] ?? '', $link['title']);
                }
            }
        }

        preg_match_all('~<a [^>]*href="'.preg_quote($docs, '~').'[^"]*"[^>]*>~', $page, $links);
        $this->assertGreaterThanOrEqual(23, count($links[0]));
        foreach ($links[0] as $link) {
            $this->assertStringContainsString('target="_blank"', $link);
            $this->assertStringContainsString('rel="noopener"', $link);
        }
    }
}
