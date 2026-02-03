<?php

declare(strict_types=1);

namespace Application\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class IndexController extends AbstractActionController
{
    public function indexAction()
    {
        $view = new ViewModel();
        $view->setTemplate('application/login/viewLogin');
        return $view;
    }

    public function registroAction()
    {
        $view = new ViewModel();
        $view->setTemplate('application/login/viewRegistro');
        return $view;
    }
}
