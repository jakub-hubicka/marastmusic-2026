<?php 

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class BaseController extends AbstractController
{
    private $em;

    public function __construct(EntityManagerInterface $em) {
        $this->em = $em;
    }

    protected function render($view, array $parameters = [], Response $response = null, Request $request = null): Response
    {
        $requestStack = $this->container->get('request_stack');
        $request = $requestStack->getCurrentRequest();

        if ($request && $request->hasSession()) {
            $parameters['darkmode'] = $request->getSession()->get('darkmode', false);
        }

        $parameters['counts'] = $this->getCounts();

        return parent::render($view, $parameters, $response);
    }

    private function getCounts(): array
    {
        $counts = [];
        $tables = ['Articles', 'News', 'Interviews', 'Reports', 'Reviews', 'Gallery'];

        foreach ($tables as $table) {
            $query = $this->em->createQuery('SELECT COUNT(e.id) FROM App\Entity\\' . $table . ' e');
            $counts[strtolower($table)] = $query->getSingleScalarResult();
        }

        return $counts;
    }
}
