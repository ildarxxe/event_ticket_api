<?php

namespace App\Contracts\Services;

use App\Models\Event;
use App\Support\EventStatus;

interface EventServiceInterface {
    public function createEvent(array $data);
    public function updateEvent(int $id, array $data);
    public function changeStatus(Event $event, EventStatus $status);
    public function getEvent(int $id): ?Event;
    public function getEventForUpdate(int $id): ?Event;
}
