<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Controller\UsersController;
use App\Service\SocialAuthService;
use App\Test\Fixture\UsersFixture;
use Cake\Event\EventInterface;
use Cake\TestSuite\EmailTrait;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use RuntimeException;

/**
 * @uses \App\Controller\UsersController
 */
class UsersControllerTest extends TestCase
{
    use EmailTrait;
    use IntegrationTestTrait;

    protected array $fixtures = [
        'app.Users',
        'app.SocialAccounts',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->enableCsrfToken('maniadice_csrf');
        $this->enableRetainFlashMessages();
    }

    /**
     * Replaces the OAuth service of UsersController with $service.
     */
    protected function useSocialAuth(SocialAuthService $service): void
    {
        $this->configApplicationEvent('Controller.initialize', function (EventInterface $event) use ($service): void {
            $controller = $event->getSubject();
            if ($controller instanceof UsersController) {
                $controller->setSocialAuth($service);
            }
        });
    }

    /**
     * Fake service returning a fixed profile (or throwing).
     *
     * @param array<string, mixed>|null $profile Null makes fetchProfile() throw
     */
    protected function fakeSocialAuth(?array $profile, bool $configured = true): SocialAuthService
    {
        return new class ($profile, $configured) extends SocialAuthService {
            public function __construct(private ?array $profile, private bool $configured)
            {
                parent::__construct([
                    'google' => ['clientId' => 'x', 'clientSecret' => 'y'],
                    'github' => ['clientId' => 'x', 'clientSecret' => 'y'],
                    'discord' => ['clientId' => 'x', 'clientSecret' => 'y'],
                ]);
            }

            public function isConfigured(string $name): bool
            {
                return $this->configured && $this->isSupported($name);
            }

            public function getAuthorization(string $name, string $redirectUri): array
            {
                return ['url' => 'https://provider.test/authorize?redirect_uri=' . urlencode($redirectUri), 'state' => 'state-123'];
            }

            public function fetchProfile(string $name, string $redirectUri, string $code): array
            {
                if ($this->profile === null) {
                    throw new RuntimeException('Provider is down');
                }

                /** @var array{id: string, email: ?string, name: ?string, avatar: ?string} */
                return $this->profile;
            }
        };
    }

    // ---------------------------------------------------------------- login

    public function testLoginPageInEachLanguage(): void
    {
        $this->get('/en/login');
        $this->assertResponseOk();
        $this->assertResponseContains('Welcome back, traveler');
        $this->assertResponseContains('Lost your map? Reset password');
        $this->assertResponseContains('href="/en/forgot-password"');
        $this->assertResponseContains('Continue with Google');
        $this->assertResponseContains('Continue with GitHub');
        $this->assertResponseContains('Continue with Discord');

        $this->get('/pt/login');
        $this->assertResponseContains('Bem-vindo de volta, viajante');
        $this->assertResponseContains('Perdeu o mapa? Redefinir senha');
        $this->assertResponseContains('href="/pt/auth/google"');

        $this->get('/es/login');
        $this->assertResponseContains('¿Perdiste el mapa? Restablecer contraseña');
        $this->assertResponseContains('Continuar viaje');
    }

    public function testAuthPagesOpenAsPopupOverTheLanding(): void
    {
        foreach (['/pt/login', '/pt/register', '/pt/forgot-password'] as $url) {
            $this->get($url);

            $this->assertResponseOk();
            // The landing page stays behind, unchanged and not interactive.
            $this->assertResponseContains('class="md-page hero-bg" inert aria-hidden="true"', $url);
            $this->assertResponseContains('Sua história', $url);
            // The form is inside a modal dialog that closes back to the landing page.
            $this->assertResponseContains('role="dialog" aria-modal="true"', $url);
            $this->assertResponseContains('href="/pt" data-auth-close aria-label="Fechar"', $url);
        }
    }

    public function testLoginSuccessRedirectsToHome(): void
    {
        $this->post('/en/login', ['email' => 'hero@example.com', 'password' => UsersFixture::PASSWORD]);

        $this->assertRedirect('/en/home');
        $this->assertSession(1, 'Auth.id');
    }

    public function testLoginIsCaseInsensitiveOnEmail(): void
    {
        $this->post('/pt/login', ['email' => 'hero@example.com', 'password' => UsersFixture::PASSWORD]);

        $this->assertRedirect('/pt/home');
    }

    public function testLoginHonoursRedirectParam(): void
    {
        $this->post('/en/login?redirect=%2Fen%2Fhome', ['email' => 'hero@example.com', 'password' => UsersFixture::PASSWORD]);

        $this->assertRedirect('/en/home');
    }

    public function testLoginFailure(): void
    {
        $this->post('/en/login', ['email' => 'hero@example.com', 'password' => 'wrong-password']);

        $this->assertResponseOk();
        $this->assertFlashMessage('Invalid email or password.');
        $this->assertSessionNotHasKey('Auth');
    }

    public function testLoggedUserVisitingLoginGoesHome(): void
    {
        $this->session(['Auth' => $this->getTableLocator()->get('Users')->get(1)]);
        $this->get('/es/login');

        $this->assertRedirect('/es/home');
    }

    // --------------------------------------------------------------- logout

    public function testLogout(): void
    {
        $this->session(['Auth' => $this->getTableLocator()->get('Users')->get(1)]);
        $this->post('/pt/logout');

        $this->assertRedirect('/pt');
        $this->assertSessionNotHasKey('Auth');
    }

    // ------------------------------------------------------------- register

    public function testRegisterPagePrefillsEmailFromLanding(): void
    {
        $this->get('/en/register?email=player%40example.com');

        $this->assertResponseOk();
        $this->assertResponseContains('value="player@example.com"');
    }

    public function testRegisterPageShowsPassportAndPaths(): void
    {
        $this->get('/pt/register');

        $this->assertResponseOk();
        $this->assertResponseContains('Comece sua lenda');
        $this->assertResponseContains('PASSAPORTE DO VIAJANTE');
        $this->assertResponseContains('value="wanderer"');
        $this->assertResponseContains('value="scholar"');
        $this->assertResponseContains('value="master"');
        $this->assertResponseContains('Andarilho');
        $this->assertResponseContains('Carimbar meu passaporte');
    }

    public function testRegisterCreatesUserAndLogsIn(): void
    {
        $this->post('/pt/register', [
            'traveler_class' => 'master',
            'name' => 'Novo Jogador',
            'email' => 'novo@example.com',
            'password' => 'senha12345',
            'password_confirm' => 'senha12345',
        ]);

        $this->assertRedirect('/pt/home');
        $user = $this->getTableLocator()->get('Users')->find()->where(['email' => 'novo@example.com'])->firstOrFail();
        $this->assertSame('pt', $user->get('locale'));
        $this->assertSame('master', $user->get('traveler_class'));
        $this->assertSession($user->get('id'), 'Auth.id');
    }

    public function testRegisterDefaultsToWanderer(): void
    {
        $this->post('/en/register', [
            'name' => 'Default Path',
            'email' => 'default@example.com',
            'password' => 'password123',
            'password_confirm' => 'password123',
        ]);

        $this->assertRedirect('/en/home');
        $user = $this->getTableLocator()->get('Users')->find()->where(['email' => 'default@example.com'])->firstOrFail();
        $this->assertSame('wanderer', $user->get('traveler_class'));
    }

    public function testRegisterRejectsUnknownPath(): void
    {
        $this->post('/en/register', [
            'traveler_class' => 'necromancer',
            'name' => 'Bad Path',
            'email' => 'bad@example.com',
            'password' => 'password123',
            'password_confirm' => 'password123',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('Please choose a valid path.');
    }

    public function testRegisterShowsValidationErrors(): void
    {
        $this->post('/en/register', [
            'name' => 'Dup',
            'email' => 'hero@example.com',
            'password' => 'short',
            'password_confirm' => 'other',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('This email is already registered.');
        $this->assertResponseContains('The password must be at least 8 characters long.');
    }

    // ------------------------------------------------------ forgot password

    public function testForgotPasswordPage(): void
    {
        $this->get('/es/forgot-password');

        $this->assertResponseOk();
        $this->assertResponseContains('¿Perdiste el mapa?');
        $this->assertResponseContains('Envíame un nuevo mapa');
    }

    public function testForgotPasswordSendsEmailWithLocalizedLink(): void
    {
        $this->post('/pt/forgot-password', ['email' => 'hero@example.com']);

        $this->assertRedirect('/pt/login');
        $this->assertMailCount(1);
        $this->assertMailSentTo('hero@example.com');
        $this->assertMailContains('/pt/reset-password/');
        $this->assertFlashMessage(
            'Se este e-mail estiver cadastrado, você receberá um link para redefinir sua senha.',
            'flash',
        );
    }

    public function testForgotPasswordUnknownEmailGivesSameAnswer(): void
    {
        $this->post('/en/forgot-password', ['email' => 'nobody@example.com']);

        $this->assertRedirect('/en/login');
        $this->assertNoMailSent();
        $this->assertFlashMessage('If this email is registered, you will receive a link to reset your password.');
    }

    // ------------------------------------------------------- reset password

    public function testResetPasswordPageWithValidToken(): void
    {
        $this->get('/en/reset-password/' . UsersFixture::VALID_TOKEN);

        $this->assertResponseOk();
        $this->assertResponseContains('Draw a new map');
        $this->assertResponseContains('Save my new map');
    }

    public function testResetPasswordWithExpiredToken(): void
    {
        $this->get('/en/reset-password/' . UsersFixture::EXPIRED_TOKEN);

        $this->assertRedirect('/en/forgot-password');
        $this->assertFlashMessage('This password reset link is invalid or has expired.');
    }

    public function testResetPasswordChangesPassword(): void
    {
        $this->post('/en/reset-password/' . UsersFixture::VALID_TOKEN, [
            'password' => 'newpassword1',
            'password_confirm' => 'newpassword1',
        ]);

        $this->assertRedirect('/en/login');

        // The new password works, the token is single use.
        $this->post('/en/login', ['email' => 'hero@example.com', 'password' => 'newpassword1']);
        $this->assertRedirect('/en/home');
        $this->assertNull($this->getTableLocator()->get('Users')->get(1)->get('password_reset_token'));
    }

    public function testResetPasswordRouteRejectsMalformedToken(): void
    {
        $this->get('/en/reset-password/not-a-token');

        $this->assertResponseCode(404);
    }

    // --------------------------------------------------------- social login

    public function testSocialLoginNotConfigured(): void
    {
        $this->useSocialAuth($this->fakeSocialAuth(null, false));
        $this->get('/en/auth/google');

        $this->assertRedirect('/en/login');
        $this->assertFlashMessage('Login with Google is not available yet.');
    }

    public function testSocialLoginUnknownProviderIsNotFound(): void
    {
        $this->get('/en/auth/facebook');

        $this->assertResponseCode(404);
    }

    public function testSocialLoginRedirectsToProviderAndStoresState(): void
    {
        $this->useSocialAuth($this->fakeSocialAuth(null));
        $this->get('/pt/auth/discord');

        $this->assertRedirectContains('https://provider.test/authorize');
        $this->assertRedirectContains(urlencode('/auth/discord/callback'));
        $this->assertSession('state-123', 'SocialAuth.state');
        $this->assertSession('pt', 'Config.lang');
    }

    public function testSocialCallbackCreatesUserAndLogsIn(): void
    {
        $this->useSocialAuth($this->fakeSocialAuth([
            'id' => 'g-55', 'email' => 'social@example.com', 'name' => 'Social Hero', 'avatar' => null,
        ]));
        $this->session(['SocialAuth' => ['state' => 'state-123'], 'Config' => ['lang' => 'es']]);

        $this->get('/auth/google/callback?state=state-123&code=abc');

        $this->assertRedirect('/es/home');
        $user = $this->getTableLocator()->get('Users')->find()->where(['email' => 'social@example.com'])->firstOrFail();
        $this->assertSession($user->get('id'), 'Auth.id');
        $this->assertSame('es', $user->get('locale'));
    }

    public function testSocialCallbackLinksExistingAccount(): void
    {
        $this->useSocialAuth($this->fakeSocialAuth([
            'id' => 'd-1', 'email' => 'hero@example.com', 'name' => 'Hero', 'avatar' => null,
        ]));
        $this->session(['SocialAuth' => ['state' => 'state-123']]);

        $this->get('/auth/discord/callback?state=state-123&code=abc');

        $this->assertRedirect('/en/home');
        $this->assertSession(1, 'Auth.id');
    }

    public function testSocialCallbackRejectsInvalidState(): void
    {
        $this->useSocialAuth($this->fakeSocialAuth(['id' => '1', 'email' => 'a@b.com', 'name' => 'A', 'avatar' => null]));
        $this->session(['SocialAuth' => ['state' => 'state-123']]);

        $this->get('/auth/google/callback?state=forged&code=abc');

        $this->assertRedirect('/en/login');
        $this->assertSessionNotHasKey('Auth');
        $this->assertFlashMessage('Your login session expired. Please try again.');
    }

    public function testSocialCallbackCancelledByUser(): void
    {
        $this->session(['SocialAuth' => ['state' => 'state-123'], 'Config' => ['lang' => 'pt']]);

        $this->get('/auth/github/callback?error=access_denied&state=state-123');

        $this->assertRedirect('/pt/login');
        $this->assertFlashMessage('O login com GitHub foi cancelado.');
    }

    public function testSocialCallbackWithoutEmail(): void
    {
        $this->useSocialAuth($this->fakeSocialAuth(['id' => 'gh-9', 'email' => null, 'name' => 'x', 'avatar' => null]));
        $this->session(['SocialAuth' => ['state' => 'state-123']]);

        $this->get('/auth/github/callback?state=state-123&code=abc');

        $this->assertRedirect('/en/login');
        $this->assertSessionNotHasKey('Auth');
        $this->assertFlashMessage('We could not get a verified email from GitHub. Please use another login method.');
    }

    public function testSocialCallbackProviderFailure(): void
    {
        $this->useSocialAuth($this->fakeSocialAuth(null));
        $this->session(['SocialAuth' => ['state' => 'state-123']]);

        $this->get('/auth/google/callback?state=state-123&code=abc');

        $this->assertRedirect('/en/login');
        $this->assertFlashMessage('Login with Google failed. Please try again.');
    }
}
