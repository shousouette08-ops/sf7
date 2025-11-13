<?php
namespace App\Tests\E2E;

use Symfony\Component\Panther\PantherTestCase;

class HomepageTest extends PantherTestCase
{
    public function testHomepageLoads(): void
    {
        // Explicitly use Chrome and the driver installed by BDI
        $client = static::createPantherClient([
            'browser' => 'chrome',
            'executable_path' => __DIR__ . '/../../vendor/bin/chromedriver.exe'
        ]);

        $client->request('GET', '/');

        $this->assertPageTitleContains('Welcome to Symfony');
        $this->assertSelectorTextContains('h1', 'Welcome');
    }
}
