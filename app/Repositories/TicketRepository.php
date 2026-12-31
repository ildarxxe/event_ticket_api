<?php

namespace App\Repositories;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Models\Ticket;
use App\Support\TicketStatus;

class TicketRepository implements TicketRepositoryInterface {

    public function reserveTicket(int $user_id, int $event_id)
    {
        Ticket::query()->create([
            'user_id' => $user_id,
            'event_id' => $event_id,
        ]);
    }

    public function payTicket(int $user_id, int $event_id)
    {
        Ticket::query()->where('user_id', $user_id)->where('event_id', $event_id)->update([
            "status" => TicketStatus::PAID,
        ]);
    }

    public function getTicket(int $user_id, int $event_id): ?Ticket
    {
        return Ticket::query()->where('user_id', $user_id)->where('event_id', $event_id)->first();
    }

    public function refundTicket(int $user_id, int $event_id)
    {
        Ticket::query()->where('user_id', $user_id)->where('event_id', $event_id)->update([
            "status" => TicketStatus::REFUNDED
        ]);
    }

    public function countTicketsForEvent(int $event_id): int
    {
        return Ticket::query()->where('event_id', $event_id)->whereNot('status', TicketStatus::REFUNDED->value)->count();
    }
}
