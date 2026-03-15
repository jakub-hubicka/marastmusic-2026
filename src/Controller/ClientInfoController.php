<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\Annotation\Route;

class ClientInfoController extends AbstractController
{
    private $kernel;

    public function __construct(KernelInterface $kernel)
    {
        $this->kernel = $kernel;
    }

    /**
     * @Route("/client/info", name="client_info")
     */
    public function index(Request $request): Response
    {
        if ($this->kernel->getEnvironment() !== 'dev') {
            throw $this->createNotFoundException('Page not found');
        }

        $clientData = [
            'IP Address' => $request->getClientIp(),
            'Browser Info' => $request->headers->get('User-Agent'),
        ];

        // Additional data received from the front-end
        $gpsData = $request->get('gpsData');
        if ($gpsData) {
            $clientData['GPS Data'] = $gpsData;
        }

        $timestamp = date('Ymd_His');
        $logDir = $this->kernel->getProjectDir() . '/var/log';
        $filename = $logDir . "/client_info_{$timestamp}.txt";
        file_put_contents($filename, print_r($clientData, true));

        return new Response('Client information has been saved.');
    }
}