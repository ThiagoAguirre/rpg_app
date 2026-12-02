<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use App\I18n\Languages;
use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

/*
 * This file is loaded in the context of the `Application` class.
 * So you can use `$this` to reference the application class instance
 * if required.
 */
return function (RouteBuilder $routes): void {
    /*
     * The default class to use for all routes
     *
     * The following route classes are supplied with CakePHP and are appropriate
     * to set as the default:
     *
     * - Route
     * - InflectedRoute
     * - DashedRoute
     *
     * If no call is made to `Router::defaultRouteClass()`, the class used is
     * `Route` (`Cake\Routing\Route\Route`)
     *
     * Note that `Route` does not do any inflections on URLs which will result in
     * inconsistently cased URLs when used with `{plugin}`, `{controller}` and
     * `{action}` markers.
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        // "/" sends visitors to the landing page in the default language.
        $builder->connect('/', 'LandingPage::redirectToLanguage');

        // OAuth callbacks are language independent so their URLs can be
        // registered once in Google / GitHub / Discord.
        $builder->connect(
            '/auth/{provider}/callback',
            'Users::socialCallback',
            ['pass' => ['provider'], 'provider' => 'google|github|discord', '_name' => 'social:callback'],
        );
    });

    // Every page lives under a language prefix: /en, /pt, /es
    $routes->scope('/{lang}', function (RouteBuilder $builder): void {
        $lang = ['lang' => Languages::routePattern(), 'persist' => ['lang']];

        $builder->connect('/', 'LandingPage::index', $lang + ['_name' => 'landing']);

        $builder->connect('/login', 'Users::login', $lang + ['_name' => 'login']);
        $builder->connect('/logout', 'Users::logout', $lang + ['_name' => 'logout']);
        $builder->connect('/register', 'Users::register', $lang + ['_name' => 'register']);
        $builder->connect('/forgot-password', 'Users::forgotPassword', $lang + ['_name' => 'forgotPassword']);
        $builder->connect(
            '/reset-password/{token}',
            'Users::resetPassword',
            $lang + ['pass' => ['token'], 'token' => '[a-f0-9]{64}', '_name' => 'resetPassword'],
        );
        $builder->connect(
            '/auth/{provider}',
            'Users::socialLogin',
            $lang + ['pass' => ['provider'], 'provider' => 'google|github|discord', '_name' => 'social:login'],
        );

        $builder->connect('/home', 'Home::index', $lang + ['_name' => 'home']);
    });

    /*
     * If you need a different set of middleware or none at all,
     * open new scope and define routes there.
     *
     * ```
     * $routes->scope('/api', function (RouteBuilder $builder): void {
     *     // No $builder->applyMiddleware() here.
     *
     *     // Parse specified extensions from URLs
     *     // $builder->setExtensions(['json', 'xml']);
     *
     *     // Connect API actions here.
     * });
     * ```
     */
};
