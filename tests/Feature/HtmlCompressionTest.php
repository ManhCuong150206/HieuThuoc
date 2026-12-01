<?php

namespace Tests\Feature;

use Tests\TestCase;

class HtmlCompressionTest extends TestCase
{
    public function test_home_page_is_gzipped_when_the_client_accepts_it(): void
    {
        $plain = $this->get('/');
        $compressed = $this->get('/', ['Accept-Encoding' => 'gzip, deflate, br']);

        $plain->assertOk()->assertHeaderMissing('Content-Encoding');
        $compressed->assertOk()->assertHeader('Content-Encoding', 'gzip');
        $this->assertStringContainsString('Accept-Encoding', (string) $compressed->headers->get('Vary'));
        $this->assertStringContainsString('</html>', gzdecode($compressed->getContent()));
        $this->assertLessThan(strlen($plain->getContent()), strlen($compressed->getContent()));
    }

    public function test_json_responses_are_not_compressed(): void
    {
        $this->postJson('/chat/send', [], ['Accept-Encoding' => 'gzip'])
            ->assertHeaderMissing('Content-Encoding');
    }
}
