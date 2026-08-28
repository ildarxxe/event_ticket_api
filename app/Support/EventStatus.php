<?php

namespace App\Support;

enum EventStatus: string {
    case DRAFT = 'draft';
    case PUBLISHED = 'published';
    case CANCELLED = 'cancelled';
}
