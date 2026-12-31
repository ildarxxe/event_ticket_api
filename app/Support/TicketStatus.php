<?php

namespace App\Support;

enum TicketStatus: string {
    case RESERVED = 'reserved';
    case PAID = 'paid';
    case REFUNDED = 'refunded';
}
