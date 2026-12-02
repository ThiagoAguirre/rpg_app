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
        $this->assertResponseContains('Log out');
    }

    public function testHomeIsTranslated(): void
    {
        $this->session(['Auth' => $this->getTableLocator()->get('Users')->get(1)]);
        $this->get('/es/home');

        $this->assertResponseOk();
        $this->assertResponseContains('Hola,');
        $this->assertResponseContains('Cerrar sesión');
    }
}
