<?php

namespace App\Http\Controllers;

use App\Contracts\Services\EventServiceInterface;
use App\Http\Requests\ChangeEventStatusRequest;
use App\Http\Requests\CreateEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use App\Support\EventStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Redis;

class EventController extends Controller
{
    public function __construct(
        protected EventServiceInterface $eventService,
    ){}

    public function CreateEvent(CreateEventRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['author_id'] = auth()->id();
        $this->eventService->createEvent($data);
        return response()->json(["message" => "Event created"]);
    }

    public function ChangeStatus(ChangeEventStatusRequest $request, Event $event): JsonResponse
    {
        $data = $request->validated();
        $this->eventService->changeStatus($event, EventStatus::from($data['status']));

        return response()->json(["message" => "Event status changed"]);
    }

    public function UpdateEvent(UpdateEventRequest $request, Event $event): JsonResponse
    {
        $data = $request->validated();
        $this->eventService->updateEvent($event->id, $data);
        return response()->json(["message" => "Event updated"]);
    }

    public function GetEvent(Event $event): JsonResponse {
        return response()->json($event);
    }

    public function GetActiveEvents(): JsonResponse {
        return response()->json(Redis::hGetAll("active_events"));
    }
}
