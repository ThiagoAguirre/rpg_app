<?php
declare(strict_types=1);

namespace App\Test\TestCase\Service;

use App\Service\SocialAuthService;
use Cake\TestSuite\TestCase;
use InvalidArgumentException;
use League\OAuth2\Client\Provider\Github;
use League\OAuth2\Client\Provider\Google;
use Wohali\OAuth2\Client\Provider\Discord;

class SocialAuthServiceTest extends TestCase
{
    protected const CALLBACK = 'http://localhost/auth/google/callback';

    protected function service(): SocialAuthService
    {
        return new SocialAuthService([
            'google' => ['className' => Google::class, 'clientId' => 'id', 'clientSecret' => 'secret', 'scopes' => ['openid', 'email', 'profile']],
            'github' => ['className' => Github::class, 'clientId' => '', 'clientSecret' => '', 'scopes' => []],
            'discord' => ['className' => Discord::class, 'clientId' => 'id', 'clientSecret' => 'secret', 'scopes' => ['identify', 'email']],
        ]);
    }

    public function testIsSupportedAndConfigured(): void
    {
        $service = $this->service();

        $this->assertTrue($service->isSupported('google'));
        $this->assertTrue($service->isConfigured('google'));
        $this->assertTrue($service->isSupported('github'));
        $this->assertFalse($service->isConfigured('github'), 'Empty credentials are not configured');
        $this->assertFalse($service->isSupported('facebook'));
        $this->assertFalse($service->isConfigured('facebook'));
    }

    public function testGetProviderThrowsWhenNotConfigured(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service()->getProvider('github', self::CALLBACK);
    }

    public function testGetProviderBuildsTheConfiguredClass(): void
    {
        $this->assertInstanceOf(Google::class, $this->service()->getProvider('google', self::CALLBACK));
        $this->assertInstanceOf(Discord::class, $this->service()->getProvider('discord', self::CALLBACK));
    }

    public function testGetAuthorizationReturnsUrlAndState(): void
    {
        $auth = $this->service()->getAuthorization('google', self::CALLBACK);

        $this->assertNotEmpty($auth['state']);
        $this->assertStringStartsWith('https://accounts.google.com/', $auth['url']);
        $this->assertStringContainsString('state=' . $auth['state'], $auth['url']);
        $this->assertStringContainsString('redirect_uri=' . urlencode(self::CALLBACK), $auth['url']);
        $this->assertStringContainsString('email', $auth['url']);
    }

    public function testNormalizeGoogleProfile(): void
    {
        $profile = SocialAuthService::normalizeProfile('google', [
            'sub' => '123',
            'email' => 'hero@gmail.com',
            'email_verified' => true,
            'name' => 'Hero',
            'picture' => 'https://img/1.png',
        ]);

        $this->assertSame(['id' => '123', 'email' => 'hero@gmail.com', 'name' => 'Hero', 'avatar' => 'https://img/1.png'], $profile);
    }

    public function testNormalizeGoogleDropsUnverifiedEmail(): void
    {
        $profile = SocialAuthService::normalizeProfile('google', ['sub' => '1', 'email' => 'x@y.com', 'email_verified' => false]);

        $this->assertNull($profile['email']);
    }

    public function testNormalizeGithubProfileFallsBackToLogin(): void
    {
        $profile = SocialAuthService::normalizeProfile('github', [
            'id' => 42,
            'login' => 'hero42',
            'name' => null,
            'email' => 'hero@github.com',
            'avatar_url' => 'https://avatars/42',
        ]);

        $this->assertSame('42', $profile['id']);
        $this->assertSame('hero42', $profile['name']);
        $this->assertSame('hero@github.com', $profile['email']);
        $this->assertSame('https://avatars/42', $profile['avatar']);
    }

    public function testNormalizeDiscordProfile(): void
    {
        $profile = SocialAuthService::normalizeProfile('discord', [
            'id' => '80351110224678912',
            'username' => 'nelly',
            'global_name' => 'Nelly',
            'avatar' => '8342729096ea3675442027381ff50dfe',
            'email' => 'nelly@discord.com',
            'verified' => true,
        ]);

        $this->assertSame('80351110224678912', $profile['id']);
        $this->assertSame('Nelly', $profile['name']);
        $this->assertSame('nelly@discord.com', $profile['email']);
        $this->assertSame(
            'https://cdn.discordapp.com/avatars/80351110224678912/8342729096ea3675442027381ff50dfe.png',
            $profile['avatar'],
        );
    }

    public function testNormalizeDiscordDropsUnverifiedEmail(): void
    {
        $profile = SocialAuthService::normalizeProfile('discord', ['id' => '1', 'username' => 'x', 'email' => 'x@y.com', 'verified' => false]);

        $this->assertNull($profile['email']);
        $this->assertNull($profile['avatar']);
    }

    public function testNormalizeUnknownProviderThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        SocialAuthService::normalizeProfile('facebook', []);
    }

    public function testPickGithubEmailPrefersPrimaryVerified(): void
    {
        $email = SocialAuthService::pickGithubEmail([
            ['email' => 'old@example.com', 'verified' => true, 'primary' => false],
            ['email' => 'unverified@example.com', 'verified' => false, 'primary' => true],
            ['email' => 'main@example.com', 'verified' => true, 'primary' => true],
        ]);

        $this->assertSame('main@example.com', $email);
    }

    public function testPickGithubEmailFallsBackToAnyVerified(): void
    {
        $this->assertSame('old@example.com', SocialAuthService::pickGithubEmail([
            ['email' => 'unverified@example.com', 'verified' => false, 'primary' => true],
            ['email' => 'old@example.com', 'verified' => true, 'primary' => false],
        ]));
        $this->assertNull(SocialAuthService::pickGithubEmail([
            ['email' => 'unverified@example.com', 'verified' => false, 'primary' => true],
        ]));
        $this->assertNull(SocialAuthService::pickGithubEmail([]));
    }
}
