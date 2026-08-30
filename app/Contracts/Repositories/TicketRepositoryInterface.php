<?php

namespace App\Contracts\Repositories;

use App\Models\Ticket;

interface TicketRepositoryInterface {
    public function reserveTicket(int $user_id, int $event_id);
    public function payTicket(int $user_id, int $event_id);
    public function refundTicket(int $user_id, int $event_id);
    public function getTicket(int $user_id, int $event_id): ?Ticket;
    public function countTicketsForEvent(int $event_id): int;
}
