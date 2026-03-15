<?php

namespace App\Service;

use App\Entity\UserEvents;
use App\Repository\EventsRepository;
use Symfony\Component\HttpFoundation\Request;

class EventsService
{    
    private $eventsRepository;
    private $detailService;

    public function __construct(EventsRepository $eventsRepository, DetailService $detailService)
    {
        $this->eventsRepository = $eventsRepository;
        $this->detailService = $detailService;
    }

    public function saveUserEvent(Request $request): ?UserEvents
    {
        $event = new UserEvents();

        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $file = sys_get_temp_dir() . '/events_' . md5($ip);

        if (file_exists($file) && (time() - filemtime($file)) < 300) {
            return null;
        }
        touch($file);

        $event->setEvent($request->request->get('event'));
        $event->setDate($request->request->get('date'));
        $event->setClub($request->request->get('club'));
        $event->setFacebook($request->request->get('facebook'));
        $event->setImage($request->request->get('image'));
        $event->setCreated(time());     

        $this->eventsRepository->save($event);

        $emailContent = "Návštěvník marastu přidal novou akci: " 
            . " ; Název akce: " . $request->request->get('event')
            . " ; Datum akce: " . $request->request->get('date')
            . " ; Klub: " . $request->request->get('club')
            . " ; Facebook event: " . $request->request->get('facebook')
            . " ; Obrázek: https://www.marastmusic.com/" . $request->request->get('image');

        mail('bizzaro@marastmusic.com', 'NOVÁ AKCE NA MARASTU', $emailContent);
        mail('loomis@marastmusic.com', 'NOVÁ AKCE NA MARASTU', $emailContent);
        mail('hubicka.jakub@seznam.cz', 'NOVÁ AKCE NA MARASTU', $emailContent);      
    
        return $event;
    }

    public function getEventsData(): array
    {
        return $this->eventsRepository->findEvents();
    }

    public function getDetail(string $url, string $type): array
    {
        $detailData = $this->eventsRepository->findEventData($url, $type);
        return $this->detailService->parseDetailData($detailData);
    }

    public function getBoardData(int $boxCount): array
    {
        return $this->eventsRepository->getEventsBoard($boxCount);
    }
}