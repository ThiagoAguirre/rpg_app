<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * @uses \App\Controller\LandingPageController
 */
class LandingPageControllerTest extends TestCase
{
    use IntegrationTestTrait;

    public function testRootRedirectsToEnglish(): void
    {
        $this->get('/');

        $this->assertRedirect('/en');
    }

    public function testRootRedirectsToLastLanguageUsed(): void
    {
        $this->session(['Config' => ['lang' => 'es']]);
        $this->get('/');

        $this->assertRedirect('/es');
    }

    public function testEnglishLanding(): void
    {
        $this->get('/en');

        $this->assertResponseOk();
        $this->assertResponseContains('<html lang="en">');
        $this->assertResponseContains('ManiaDice');
        $this->assertResponseContains('Your story');
        $this->assertResponseContains('Get started');
        $this->assertResponseContains('href="/en/login"');
    }

    public function testPortugueseLanding(): void
    {
        $this->get('/pt');

        $this->assertResponseOk();
        $this->assertResponseContains('<html lang="pt">');
        $this->assertResponseContains('Sua história');
        $this->assertResponseContains('Começar');
        $this->assertResponseContains('href="/pt/login"');
    }

    public function testSpanishLanding(): void
    {
        $this->get('/es');

        $this->assertResponseOk();
        $this->assertResponseContains('Tu historia');
        $this->assertResponseContains('Empezar');
        $this->assertResponseContains('href="/es/login"');
    }

    public function testLanguageSwitcherLinks(): void
    {
        $this->get('/pt');

        $this->assertResponseContains('href="/en"');
        $this->assertResponseContains('href="/es"');
        $this->assertResponseContains('Português');
        $this->assertResponseContains('Español');
    }

    public function testHeroFormGoesToRegister(): void
    {
        $this->get('/en');

        $this->assertResponseContains('action="/en/register"');
        $this->assertResponseContains('name="email"');
    }

    public function testUnsupportedLanguageIsNotFound(): void
    {
        $this->get('/fr');

        $this->assertResponseCode(404);
    }

    public function testOldPagesRoutesAreGone(): void
    {
        $this->get('/pages/home');

        $this->assertResponseCode(404);
    }
}
