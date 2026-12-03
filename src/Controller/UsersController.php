<?php
declare(strict_types=1);

namespace App\Controller;

use App\I18n\Languages;
use App\Mailer\UserMailer;
use App\Middleware\LocaleMiddleware;
use App\Service\SocialAuthService;
use Cake\Core\Configure;
use Cake\Event\EventInterface;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\Log\Log;
use Cake\Routing\Router;
use InvalidArgumentException;
use Throwable;
use function Cake\I18n\__;

/**
 * Users: sign up, login / logout, forgot & reset password and social login
 * (Google, GitHub, Discord).
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    protected const SOCIAL_STATE_KEY = 'SocialAuth.state';

    protected ?SocialAuthService $socialAuth = null;

    /**
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Event
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated([
            'login',
            'logout',
            'register',
            'forgotPassword',
            'resetPassword',
            'socialLogin',
            'socialCallback',
        ]);

        // "Traveler's passport" layout for login, register and password pages.
        $this->viewBuilder()->setLayout('auth');
    }

    /**
     * GET/POST /{lang}/login
     *
     * @return \Cake\Http\Response|null
     */
    public function login(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);

        $result = $this->Authentication->getResult();
        if ($result !== null && $result->isValid()) {
            return $this->redirect($this->Authentication->getLoginRedirect() ?? $this->homeUrl());
        }

        if ($this->request->is('post')) {
            $this->Flash->error(__('Invalid email or password.'));
        }

        $this->set('providers', $this->socialProviders());

        return null;
    }

    /**
     * /{lang}/logout
     *
     * @return \Cake\Http\Response
     */
    public function logout(): Response
    {
        $this->request->allowMethod(['get', 'post']);

        if ($this->Authentication->getResult()?->isValid()) {
            $this->Authentication->logout();
            $this->Flash->success(__('You have been logged out.'));
        }

        return $this->redirect(['_name' => 'landing', 'lang' => $this->currentLang()]);
    }

    /**
     * GET/POST /{lang}/register
     *
     * @return \Cake\Http\Response|null
     */
    public function register(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);

        if ($this->Authentication->getResult()?->isValid()) {
            return $this->redirect($this->homeUrl());
        }

        $user = $this->Users->newEmptyEntity();

        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData(), [
                'fields' => ['name', 'email', 'password', 'password_confirm', 'traveler_class'],
                'validate' => 'register',
            ]);
            $user->locale = $this->currentLang();

            if ($this->Users->save($user)) {
                $this->Authentication->setIdentity($user);
                $this->Flash->success(__('Welcome to ManiaDiceRpg, {0}!', $user->name));

                return $this->redirect($this->homeUrl());
            }

            $this->Flash->error(__('Please fix the errors below.'));
        }

        $this->set('user', $user);
        $this->set('providers', $this->socialProviders());

        return null;
    }

    /**
     * GET/POST /{lang}/forgot-password
     *
     * Always answers with the same message so emails cannot be enumerated.
     *
     * @return \Cake\Http\Response|null
     */
    public function forgotPassword(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);

        if ($this->request->is('post')) {
            $email = mb_strtolower(trim((string)$this->request->getData('email')));

            /** @var \App\Model\Entity\User|null $user */
            $user = $email === '' ? null : $this->Users->find()->where(['email' => $email])->first();

            if ($user !== null) {
                $token = $this->Users->createPasswordResetToken($user);
                $resetUrl = Router::url([
                    '_name' => 'resetPassword',
                    'lang' => $this->currentLang(),
                    'token' => $token,
                ], true);

                try {
                    (new UserMailer())->send('resetPassword', [$user, $resetUrl]);
                } catch (Throwable $e) {
                    Log::error('Password reset email failed: ' . $e->getMessage());
                }

            }

            $this->Flash->success(__('If this email is registered, you will receive a link to reset your password.'));

            if (isset($resetUrl) && Configure::read('debug')) {
                // Development helper: in dev the email is only written to logs/debug.log.
                $this->Flash->info('[DEV] ' . $resetUrl);
            }

            return $this->redirect(['_name' => 'login', 'lang' => $this->currentLang()]);
        }

        return null;
    }

    /**
     * GET/POST /{lang}/reset-password/{token}
     *
     * @param string $token Plain reset token
     * @return \Cake\Http\Response|null
     */
    public function resetPassword(string $token): ?Response
    {
        $this->request->allowMethod(['get', 'post']);

        $user = $this->Users->findByPasswordResetToken($token);
        if ($user === null) {
            $this->Flash->error(__('This password reset link is invalid or has expired.'));

            return $this->redirect(['_name' => 'forgotPassword', 'lang' => $this->currentLang()]);
        }

        if ($this->request->is('post')) {
            if ($this->Users->resetPassword($user, (array)$this->request->getData())) {
                $this->Flash->success(__('Your password has been changed. You can log in now.'));

                return $this->redirect(['_name' => 'login', 'lang' => $this->currentLang()]);
            }

            $this->Flash->error(__('Please fix the errors below.'));
        }

        $this->set(compact('user', 'token'));

        return null;
    }

    /**
     * GET /{lang}/auth/{provider} -> redirects to Google / GitHub / Discord.
     *
     * @param string $provider Provider name
     * @return \Cake\Http\Response
     */
    public function socialLogin(string $provider): Response
    {
        $this->request->allowMethod(['get', 'post']);
        $social = $this->getSocialAuth();

        if (!$social->isSupported($provider)) {
            throw new NotFoundException();
        }
        if (!$social->isConfigured($provider)) {
            $this->Flash->error(__('Login with {0} is not available yet.', $this->providerLabel($provider)));

            return $this->redirect(['_name' => 'login', 'lang' => $this->currentLang()]);
        }

        $authorization = $social->getAuthorization($provider, $this->socialCallbackUrl($provider));
        $this->request->getSession()->write(self::SOCIAL_STATE_KEY, $authorization['state']);

        return $this->redirect($authorization['url']);
    }

    /**
     * GET /auth/{provider}/callback (no language prefix, see config/routes.php).
     *
     * @param string $provider Provider name
     * @return \Cake\Http\Response
     */
    public function socialCallback(string $provider): Response
    {
        $this->request->allowMethod(['get']);
        $session = $this->request->getSession();
        $lang = Languages::normalize($session->read(LocaleMiddleware::SESSION_KEY));
        $loginUrl = ['_name' => 'login', 'lang' => $lang];

        $expectedState = $session->consume(self::SOCIAL_STATE_KEY);
        $state = (string)$this->request->getQuery('state');
        $code = (string)$this->request->getQuery('code');

        if ($this->request->getQuery('error') || $code === '') {
            $this->Flash->error(__('Login with {0} was cancelled.', $this->providerLabel($provider)));

            return $this->redirect($loginUrl);
        }
        if (!$expectedState || !hash_equals((string)$expectedState, $state)) {
            $this->Flash->error(__('Your login session expired. Please try again.'));

            return $this->redirect($loginUrl);
        }

        try {
            $profile = $this->getSocialAuth()->fetchProfile($provider, $this->socialCallbackUrl($provider), $code);
            $user = $this->Users->findOrCreateFromSocial($provider, $profile, $lang);
        } catch (InvalidArgumentException $e) {
            $this->Flash->error(__(
                'We could not get a verified email from {0}. Please use another login method.',
                $this->providerLabel($provider),
            ));

            return $this->redirect($loginUrl);
        } catch (Throwable $e) {
            Log::error(sprintf('Social login with %s failed: %s', $provider, $e->getMessage()));
            $this->Flash->error(__('Login with {0} failed. Please try again.', $this->providerLabel($provider)));

            return $this->redirect($loginUrl);
        }

        $this->Authentication->setIdentity($user);

        return $this->redirect(['_name' => 'home', 'lang' => $lang]);
    }

    /**
     * Allows tests to replace the OAuth service.
     *
     * @param \App\Service\SocialAuthService $service Service
     * @return void
     */
    public function setSocialAuth(SocialAuthService $service): void
    {
        $this->socialAuth = $service;
    }

    /**
     * @return \App\Service\SocialAuthService
     */
    protected function getSocialAuth(): SocialAuthService
    {
        return $this->socialAuth ??= new SocialAuthService((array)Configure::read('SocialAuth.providers'));
    }

    /**
     * Providers shown on the login / register pages.
     *
     * @return array<string, string>
     */
    protected function socialProviders(): array
    {
        $providers = [];
        foreach (['google', 'github', 'discord'] as $name) {
            $providers[$name] = $this->providerLabel($name);
        }

        return $providers;
    }

    /**
     * @param string $provider Provider name
     * @return string
     */
    protected function providerLabel(string $provider): string
    {
        return match ($provider) {
            'google' => 'Google',
            'github' => 'GitHub',
            'discord' => 'Discord',
            default => ucfirst($provider),
        };
    }

    /**
     * @param string $provider Provider name
     * @return string
     */
    protected function socialCallbackUrl(string $provider): string
    {
        return Router::url(['_name' => 'social:callback', 'provider' => $provider], true);
    }

    /**
     * @return array<string, string>
     */
    protected function homeUrl(): array
    {
        return ['_name' => 'home', 'lang' => $this->currentLang()];
    }
}
