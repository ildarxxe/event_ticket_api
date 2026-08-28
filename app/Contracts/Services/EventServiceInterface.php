<?php

namespace App\Contracts\Services;

use App\Models\Event;
interface EventServiceInterface {
    public function createEvent(array $data);
    public function updateEvent(int $id, array $data);
    public function cancelEvent(int $id);
    public function getEvent(int $id): ?Event;
    public function publishEvent(int $id);
    public function draftEvent(int $id);
}
