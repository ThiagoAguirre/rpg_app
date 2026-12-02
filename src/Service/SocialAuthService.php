<?php
declare(strict_types=1);

namespace App\Service;

use InvalidArgumentException;
use League\OAuth2\Client\Provider\AbstractProvider;
use League\OAuth2\Client\Token\AccessToken;

/**
 * Thin wrapper around league/oauth2-client for Google, GitHub and Discord.
 *
 * Builds the authorization URL and turns the callback "code" into a
 * normalized profile: ['id', 'email', 'name', 'avatar'].
 */
class SocialAuthService
{
    /**
     * @var array<string, \League\OAuth2\Client\Provider\AbstractProvider>
     */
    protected array $instances = [];

    /**
     * @param array<string, array<string, mixed>> $providers Config from `SocialAuth.providers`
     */
    public function __construct(protected array $providers)
    {
    }

    /**
     * @param string $name Provider name
     * @return bool
     */
    public function isSupported(string $name): bool
    {
        return isset($this->providers[$name]);
    }

    /**
     * True when client id and secret are filled in config/.env.
     *
     * @param string $name Provider name
     * @return bool
     */
    public function isConfigured(string $name): bool
    {
        return $this->isSupported($name)
            && !empty($this->providers[$name]['clientId'])
            && !empty($this->providers[$name]['clientSecret']);
    }

    /**
     * @param string $name Provider name
     * @param string $redirectUri Absolute callback URL
     * @return \League\OAuth2\Client\Provider\AbstractProvider
     */
    public function getProvider(string $name, string $redirectUri): AbstractProvider
    {
        if (!$this->isConfigured($name)) {
            throw new InvalidArgumentException(sprintf('Social provider "%s" is not configured.', $name));
        }

        $key = $name . '|' . $redirectUri;
        if (!isset($this->instances[$key])) {
            $config = $this->providers[$name];
            /** @var class-string<\League\OAuth2\Client\Provider\AbstractProvider> $class */
            $class = $config['className'];
            $this->instances[$key] = new $class([
                'clientId' => $config['clientId'],
                'clientSecret' => $config['clientSecret'],
                'redirectUri' => $redirectUri,
            ]);
        }

        return $this->instances[$key];
    }

    /**
     * Allows tests to inject a fake provider.
     *
     * @param string $name Provider name
     * @param string $redirectUri Callback URL
     * @param \League\OAuth2\Client\Provider\AbstractProvider $provider Provider instance
     * @return void
     */
    public function setProvider(string $name, string $redirectUri, AbstractProvider $provider): void
    {
        $this->instances[$name . '|' . $redirectUri] = $provider;
    }

    /**
     * @param string $name Provider name
     * @param string $redirectUri Callback URL
     * @return array{url: string, state: string}
     */
    public function getAuthorization(string $name, string $redirectUri): array
    {
        $provider = $this->getProvider($name, $redirectUri);
        $url = $provider->getAuthorizationUrl(['scope' => $this->providers[$name]['scopes'] ?? []]);

        return ['url' => $url, 'state' => $provider->getState()];
    }

    /**
     * Exchanges the OAuth code for a token and loads the user profile.
     *
     * @param string $name Provider name
     * @param string $redirectUri Callback URL (must match the one used to authorize)
     * @param string $code Code received on the callback
     * @return array{id: string, email: ?string, name: ?string, avatar: ?string}
     */
    public function fetchProfile(string $name, string $redirectUri, string $code): array
    {
        $provider = $this->getProvider($name, $redirectUri);
        /** @var \League\OAuth2\Client\Token\AccessToken $token */
        $token = $provider->getAccessToken('authorization_code', ['code' => $code]);
        $data = $provider->getResourceOwner($token)->toArray();

        if ($name === 'github' && empty($data['email'])) {
            $data['email'] = static::pickGithubEmail($this->fetchGithubEmails($provider, $token));
        }

        return static::normalizeProfile($name, $data);
    }

    /**
     * @param \League\OAuth2\Client\Provider\AbstractProvider $provider GitHub provider
     * @param \League\OAuth2\Client\Token\AccessToken $token Token
     * @return array<int, array<string, mixed>>
     */
    protected function fetchGithubEmails(AbstractProvider $provider, AccessToken $token): array
    {
        $request = $provider->getAuthenticatedRequest('GET', 'https://api.github.com/user/emails', $token);
        $emails = $provider->getParsedResponse($request);

        return is_array($emails) ? $emails : [];
    }

    /**
     * Picks the primary verified email, or any verified one.
     *
     * @param array<int, array<string, mixed>> $emails Response of GET /user/emails
     * @return string|null
     */
    public static function pickGithubEmail(array $emails): ?string
    {
        $verified = array_values(array_filter($emails, fn($e): bool => !empty($e['verified']) && !empty($e['email'])));
        foreach ($verified as $email) {
            if (!empty($email['primary'])) {
                return (string)$email['email'];
            }
        }

        return isset($verified[0]) ? (string)$verified[0]['email'] : null;
    }

    /**
     * Maps each provider's raw profile to ['id', 'email', 'name', 'avatar'].
     * Unverified emails are discarded so accounts cannot be hijacked.
     *
     * @param string $name Provider name
     * @param array<string, mixed> $data Raw resource owner data
     * @return array{id: string, email: ?string, name: ?string, avatar: ?string}
     */
    public static function normalizeProfile(string $name, array $data): array
    {
        switch ($name) {
            case 'google':
                $verified = ($data['email_verified'] ?? false) === true || ($data['email_verified'] ?? '') === 'true';

                return [
                    'id' => (string)($data['sub'] ?? ''),
                    'email' => $verified ? ($data['email'] ?? null) : null,
                    'name' => $data['name'] ?? null,
                    'avatar' => $data['picture'] ?? null,
                ];

            case 'github':
                return [
                    'id' => (string)($data['id'] ?? ''),
                    'email' => $data['email'] ?? null,
                    'name' => ($data['name'] ?? null) ?: ($data['login'] ?? null),
                    'avatar' => $data['avatar_url'] ?? null,
                ];

            case 'discord':
                $id = (string)($data['id'] ?? '');
                $avatar = null;
                if (!empty($data['avatar']) && $id !== '') {
                    $avatar = sprintf('https://cdn.discordapp.com/avatars/%s/%s.png', $id, $data['avatar']);
                }

                return [
                    'id' => $id,
                    'email' => !empty($data['verified']) ? ($data['email'] ?? null) : null,
                    'name' => ($data['global_name'] ?? null) ?: ($data['username'] ?? null),
                    'avatar' => $avatar,
                ];
        }

        throw new InvalidArgumentException(sprintf('Unknown social provider "%s".', $name));
    }
}
