<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ShowcaseControllerTest extends WebTestCase
{
    public function testExamplesRenderAlongsideLiteralTwigSource(): void
    {
        $client = self::createClient();
        $client->request('GET', '/?page=3');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('#pagination nav', 'Page 3 of 5');
        self::assertSelectorTextContains('#pagination pre code', '<twig:e9li:Pagination :page="page"');
        self::assertSelectorExists('#design-tokens [title="--ui-primary-600"]');
        self::assertSelectorTextContains('#design-tokens pre code', 'var(--ui-{{ name }}-{{ step }})');
        self::assertSelectorNotExists('main pre code *', 'Source examples must be text, not live HTML.');
    }
}
