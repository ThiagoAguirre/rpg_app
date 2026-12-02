<?php
declare(strict_types=1);

namespace App\Test\TestCase\Middleware;

use App\Middleware\LocaleMiddleware;
use Cake\Http\Response;
use Cake\Http\ServerRequest;
use Cake\Http\Session;
use Cake\I18n\I18n;
use Cake\TestSuite\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class LocaleMiddlewareTest extends TestCase
{
    protected ?ServerRequestInterface $handled = null;

    protected function tearDown(): void
    {
        I18n::setLocale('en_US');
        parent::tearDown();
    }

    protected function handler(): RequestHandlerInterface
    {
        return new class ($this) implements RequestHandlerInterface {
            public function __construct(private LocaleMiddlewareTest $test)
            {
            }

            public function handle(ServerRequestInterface $request): ResponseInterface
            {
                $this->test->setHandled($request);

                return new Response();
            }
        };
    }

    public function setHandled(ServerRequestInterface $request): void
    {
        $this->handled = $request;
    }

    protected function request(?string $lang, ?Session $session = null): ServerRequest
    {
        $request = new ServerRequest(['session' => $session ?? new Session()]);

        return $lang === null ? $request : $request->withParam('lang', $lang);
    }

    public function testSetsLocaleFromRouteAndStoresItInSession(): void
    {
        $session = new Session();
        (new LocaleMiddleware())->process($this->request('pt', $session), $this->handler());

        $this->assertSame('pt_BR', I18n::getLocale());
        $this->assertSame('pt', $session->read(LocaleMiddleware::SESSION_KEY));
        $this->assertSame('pt', $this->handled?->getAttribute('lang'));
    }

    public function testSpanish(): void
    {
        (new LocaleMiddleware())->process($this->request('es'), $this->handler());

        $this->assertSame('es_ES', I18n::getLocale());
    }

    public function testFallsBackToSessionLanguageWithoutRouteParam(): void
    {
        $session = new Session();
        $session->write(LocaleMiddleware::SESSION_KEY, 'es');

        (new LocaleMiddleware())->process($this->request(null, $session), $this->handler());

        $this->assertSame('es_ES', I18n::getLocale());
        $this->assertSame('es', $this->handled?->getAttribute('lang'));
    }

    public function testDefaultsToEnglish(): void
    {
        I18n::setLocale('pt_BR');

        (new LocaleMiddleware())->process($this->request(null), $this->handler());

        $this->assertSame('en_US', I18n::getLocale());
        $this->assertSame('en', $this->handled?->getAttribute('lang'));
    }

    public function testIgnoresUnsupportedLanguage(): void
    {
        $session = new Session();
        (new LocaleMiddleware())->process($this->request('fr', $session), $this->handler());

        $this->assertSame('en_US', I18n::getLocale());
        $this->assertNull($session->read(LocaleMiddleware::SESSION_KEY));
    }
}
