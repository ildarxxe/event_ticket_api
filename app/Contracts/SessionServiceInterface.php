<?php

namespace App\Contracts\SessionService;

interface SessionServiceInterface {
    public function login($userdata);
    public function logout();
}
