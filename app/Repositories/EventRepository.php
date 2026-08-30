<?php

namespace App\Repositories;

use App\Contracts\Repositories\EventRepositoryInterface;
use App\Models\Event;
use App\Support\EventStatus;

class EventRepository implements EventRepositoryInterface {

    public function createEvent(array $data)
    {
        Event::query()->create($data);
    }

    public function updateEvent(int $id, array $data)
    {
        Event::query()->where('id', $id)->update($data);
    }

    public function cancelEvent(int $id)
    {
        Event::query()->where('id', $id)->update(["status" => EventStatus::CANCELLED]);
    }

    public function getEvent(int $id): ?Event
    {
        return Event::query()->find($id);
    }

    public function publishEvent(int $id)
    {
        Event::query()->where('id', $id)->update(["status" => EventStatus::PUBLISHED]);
    }

    public function draftEvent(int $id)
    {
        Event::query()->where('id', $id)->update(["status" => EventStatus::DRAFT]);
    }

    public function getEventForUpdate(int $id): ?Event
    {
        return Event::query()->where("id", $id)->lockForUpdate()->firstOrFail();
    }
}
