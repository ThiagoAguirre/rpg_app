<?php
declare(strict_types=1);

namespace App\Middleware;

use App\I18n\Languages;
use Cake\I18n\I18n;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Sets the application locale from the {lang} route element.
 *
 * Routes without a {lang} element (e.g. OAuth callbacks) fall back to the
 * last language stored in the session, then to the default language.
 */
class LocaleMiddleware implements MiddlewareInterface
{
    public const SESSION_KEY = 'Config.lang';

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        /** @var \Cake\Http\ServerRequest $request */
        $lang = $request->getParam('lang');
        $session = $request->getSession();

        if (Languages::isSupported($lang)) {
            $session->write(self::SESSION_KEY, $lang);
        } else {
            $lang = Languages::normalize($session->read(self::SESSION_KEY));
        }

        I18n::setLocale(Languages::toLocale($lang));

        return $handler->handle($request->withAttribute('lang', $lang));
    }
}
