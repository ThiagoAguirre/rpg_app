<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * @uses \App\Controller\HomeController
 */
class HomeControllerTest extends TestCase
{
    use IntegrationTestTrait;

    protected array $fixtures = [
        'app.Users',
        'app.SocialAccounts',
    ];

    public function testGuestIsRedirectedToLocalizedLogin(): void
    {
        $this->get('/pt/home');

        $this->assertRedirectContains('/pt/login');
        $this->assertRedirectContains('redirect=%2Fpt%2Fhome');
    }

    public function testLoggedUserSeesHome(): void
    {
        $this->session(['Auth' => $this->getTableLocator()->get('Users')->get(1)]);
        $this->get('/en/home');

        $this->assertResponseOk();
        $this->assertResponseContains('Hero');
        $this->assertResponseContains('hero@example.com');
        $this->assertResponseContains('Log out');
    }

    public function testStudioLayout(): void
    {
        $this->session(['Auth' => $this->getTableLocator()->get('Users')->get(1)]);
        $this->get('/en/home');

        $this->assertResponseOk();
        $this->assertResponseContains('<body class="studio">');
        $this->assertResponseContains('Your Worlds,');
        $this->assertResponseContains('Your Stories');
        // Tabs, orbit categories and the "New story" modal.
        foreach (['estudio', 'biblioteca', 'explorar', 'cronologia'] as $tab) {
            $this->assertResponseContains('data-tab="' . $tab . '"');
        }
        foreach (['historia', 'personagens', 'itens', 'magias', 'criaturas', 'grimorio', 'armaduras', 'universo'] as $cat) {
            $this->assertResponseContains('data-cat="' . $cat . '"');
        }
        $this->assertResponseContains('data-story-form');
        $this->assertResponseContains('id="studio-config"');
        $this->assertResponseContains('maniadice.studio.1');
        $this->assertResponseContains('/js/studio.js');
        // Language switch keeps the user on the home page.
        $this->assertResponseContains('href="/pt/home"');
        $this->assertResponseContains('href="/es/home"');
    }

    public function testHomeIsTranslated(): void
    {
        $this->session(['Auth' => $this->getTableLocator()->get('Users')->get(1)]);
        $this->get('/es/home');

        $this->assertResponseOk();
        $this->assertResponseContains('Tus Mundos,');
        $this->assertResponseContains('Nueva Historia');
        $this->assertResponseContains('Cerrar sesión');
    }
}
