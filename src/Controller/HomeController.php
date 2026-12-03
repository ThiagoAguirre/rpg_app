<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Logged in area: the "Estúdio".
 */
class HomeController extends AppController
{
    /**
     * @return void
     */
    public function index(): void
    {
        $this->viewBuilder()->setLayout('studio');
    }
}
