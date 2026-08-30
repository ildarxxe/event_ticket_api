<?php

namespace App\Services;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\TicketServiceInterface;
use App\Exceptions\AppException;
use TicketStatus;

class TicketService implements TicketServiceInterface {
    public function __construct(
        protected TicketRepositoryInterface $ticketRepository,
    ){}

    public function reserveTicket(int $user_id, int $event_id)
    {
        $existsTicket = $this->ticketRepository->getTicket($user_id, $event_id);
        if ($existsTicket) {
            throw new AppException(
                message: "You already reserved this ticket",
                errorCode: "TICKET_RESERVED",
                status: 409
            );
        }
        $this->ticketRepository->reserveTicket($user_id, $event_id);
    }

    public function payTicket(int $user_id, int $event_id)
    {
        $ticket = $this->ticketRepository->getTicket($user_id, $event_id);
        if ($ticket && $ticket->status === TicketStatus::RESERVED) {
            $this->ticketRepository->payTicket($user_id, $event_id);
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
