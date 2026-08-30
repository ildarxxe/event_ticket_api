<?php

namespace App\Contracts\Services;

interface TicketServiceInterface {
    public function reserveTicket(int $user_id, int $event_id);
    public function payTicket(int $user_id, int $event_id);
    public function refundTicket(int $user_id, int $event_id);
}
