<?php

namespace App\Http\Controllers;

use App\Contracts\Services\TicketServiceInterface;
use App\Models\Event;
use Illuminate\Http\JsonResponse;

class TicketController extends Controller
{
    public function __construct(
        protected TicketServiceInterface $ticketService,
    ){}

    public function ReserveTicket(Event $event): JsonResponse
    {
        $this->ticketService->reserveTicket(auth()->id(), $event->id);
        return response()->json(["message" => "Ticket successfully reserved!"]);
    }

    public function PayTicket(Event $event): JsonResponse {
        $this->ticketService->payTicket(auth()->id(), $event->id);
        return response()->json(["message" => "Ticket successfully paid!"]);
    }

    public function RefundTicket(Event $event): JsonResponse {
        $this->ticketService->refundTicket(auth()->id(), $event->id);
        return response()->json(["message" => "Ticket successfully refunded!"]);
    }
}
