<?php

namespace App\Services;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\EventServiceInterface;
use App\Contracts\Services\TicketServiceInterface;
use App\Exceptions\AppException;
use App\Support\TicketStatus;
use Illuminate\Support\Facades\DB;

class TicketService implements TicketServiceInterface {
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository,
        protected EventServiceInterface $eventService,
    ){}

    public function reserveTicket(int $user_id, int $event_id)
    {
        DB::transaction(function () use ($user_id, $event_id) {
            $existsTicket = $this->ticketRepository->getTicket($user_id, $event_id);
            if ($existsTicket) {
                throw new AppException(
                    message: "You already reserved this ticket",
                    errorCode: "TICKET_RESERVED",
                    status: 409
                );
            }

            $eventForUpdate = $this->eventService->getEventForUpdate($event_id);
            $countTickets = $this->ticketRepository->countTicketsForEvent($event_id);

            if ($eventForUpdate->capacity - $countTickets > 0) {
                $this->ticketRepository->reserveTicket($user_id, $eventForUpdate->id);
            } else {
                throw new AppException(
                    message: "All tickets have been sales",
                    errorCode: "NO_TICKETS",
                    status: 403
                );
            }
        });
    }

    public function payTicket(int $user_id, int $event_id)
    {
        $ticket = $this->ticketRepository->getTicket($user_id, $event_id);
        if ($ticket && $ticket->status === TicketStatus::RESERVED) {
            $this->ticketRepository->payTicket($user_id, $event_id);
            return;
        }
        throw new AppException(
            message: "You already paid or refunded this ticket",
            errorCode: "TICKET_PAID",
            status: 409,
        );
    }

    public function refundTicket(int $user_id, int $event_id)
    {
        $this->ticketRepository->refundTicket($user_id, $event_id);
    }
}
