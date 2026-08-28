<?php

namespace App\Services;

use App\Contracts\Repositories\EventRepositoryInterface;
use App\Contracts\Services\EventServiceInterface;
use App\Models\Event;

class EventService implements EventServiceInterface {
    public function __construct(
        protected EventRepositoryInterface $eventRepository,
    ){}

    public function createEvent(array $data)
    {
        $this->eventRepository->createEvent($data);
    }

    public function updateEvent(int $id, array $data)
    {
        $this->eventRepository->updateEvent($id, $data);
    }

    public function cancelEvent(int $id)
    {
        $this->eventRepository->cancelEvent($id);
    }

    public function getEvent(int $id): ?Event
    {
        return $this->eventRepository->getEvent($id);
    }

    public function publishEvent(int $id)
    {
        $this->eventRepository->publishEvent($id);
    }

    public function draftEvent(int $id)
    {
        $this->eventRepository->draftEvent($id);
    }
}
