<?php

namespace App\Http\Controllers;

use App\Contracts\Services\EventServiceInterface;
use App\Http\Requests\ChangeEventStatusRequest;
use App\Http\Requests\CreateEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use App\Support\EventStatus;
use Illuminate\Http\JsonResponse;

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
        switch ($data['status']) {
            case EventStatus::DRAFT->value:
                $this->eventService->draftEvent($event->id);
                break;
            case EventStatus::PUBLISHED->value:
                $this->eventService->publishEvent($event->id);
                break;
            case EventStatus::CANCELLED->value:
                $this->eventService->cancelEvent($event->id);
                break;
            default:
                break;
        }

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
}
