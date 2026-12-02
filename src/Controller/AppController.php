<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use App\I18n\Languages;
use Cake\Controller\Controller;
use Cake\Event\EventInterface;

/**
 * Application Controller
 *
 * Every action requires a logged in user unless the controller calls
 * `$this->Authentication->allowUnauthenticated([...])`.
 *
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 * @property \Cake\Controller\Component\FlashComponent $Flash
 */
class AppController extends Controller
{
    /**
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');
    }

    /**
     * Shares language and current user with every view.
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Event
     * @return void
     */
    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        $identity = $this->components()->has('Authentication')
            ? $this->Authentication->getIdentity()
            : null;

        $path = $this->request->getPath();
        $switchUrls = [];
        foreach (array_keys(Languages::LOCALES) as $code) {
            $switchUrls[$code] = Languages::switchPath($path, $code);
        }

        $this->set([
            'lang' => $this->currentLang(),
            'languages' => Languages::LABELS,
            'switchUrls' => $switchUrls,
            'currentUser' => $identity?->getOriginalData(),
        ]);
    }

    /**
     * Current language code (en, pt, es).
     *
     * @return string
     */
    protected function currentLang(): string
    {
        return Languages::normalize(
            $this->request->getParam('lang') ?? $this->request->getAttribute('lang'),
        );
    }
}
