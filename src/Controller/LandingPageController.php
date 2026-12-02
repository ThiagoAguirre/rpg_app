<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Public landing page: the first page of the site (/{lang}).
 */
class LandingPageController extends AppController
{
    /**
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Event
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated(['index', 'redirectToLanguage']);
    }

    /**
     * "/" -> "/{lang}" (last language used, English by default).
     *
     * @return \Cake\Http\Response
     */
    public function redirectToLanguage(): Response
    {
        return $this->redirect('/' . $this->currentLang());
    }

    /**
     * Landing page.
     *
     * @return void
     */
    public function index(): void
    {
        $this->viewBuilder()->setLayout('landing');
    }
}
