<?php

namespace App\Services;

use App\Contracts\Repositories\EventRepositoryInterface;
use App\Contracts\Services\EventServiceInterface;
use App\Models\Event;
use App\Support\EventStatus;
use Illuminate\Support\Facades\Redis;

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
        Redis::hDel("active_events", $id);
    }

    public function changeStatus(Event $event, EventStatus $status)
    {
        switch ($status) {
            case EventStatus::DRAFT->value:
                $this->eventRepository->draftEvent($event->id);
                Redis::hDel("active_events", $event->id);
                break;
            case EventStatus::PUBLISHED->value:
                $this->eventRepository->publishEvent($event->id);
                $updatedEvent = $this->eventRepository->getEvent($event->id);
                Redis::hSet("active_events", $event->id, $updatedEvent->toJson());
                break;
            case EventStatus::CANCELLED->value:
                $this->eventRepository->cancelEvent($event->id);
                Redis::hDel("active_events", $event->id);
                break;
            default:
                break;
        }
    }

    public function getEvent(int $id): ?Event
    {
        $cachedEvent = Redis::hGet("active_events", $id);
        if ($cachedEvent !== false) {
            return json_decode($cachedEvent);
        }
        return $this->eventRepository->getEvent($id);
    }

    public function getEventForUpdate(int $id): ?Event
    {
        return $this->eventRepository->getEventForUpdate($id);
    }
}
