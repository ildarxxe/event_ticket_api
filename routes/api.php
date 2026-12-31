<?php

use App\Http\Controllers\api\v1\ProfileController;
use App\Http\Controllers\api\v1\SessionController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::prefix("v1")->group(function () {
    Route::prefix("auth")->group(function () {
        Route::post("/sign-in", [SessionController::class, "SignIn"]);
        Route::post("/sign-up", [SessionController::class, "SignUp"]);

        Route::post("/sign-out", [SessionController::class, "SignOut"])->middleware('auth:sanctum');
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get("/profile", [ProfileController::class, "GetProfile"]);

        Route::prefix("events")->group(function () {
            Route::post("/", [EventController::class, "CreateEvent"]);
            Route::patch("/{event}/status", [EventController::class, "ChangeStatus"]);
            Route::get("/", [EventController::class, "GetActiveEvents"]);
            Route::get("/{event}", [EventController::class, "GetEvent"]);
            Route::put("/{event}", [EventController::class, "UpdateEvent"]);

            Route::prefix("{event}/ticket")->group(function () {
                Route::post("/reserve", [TicketController::class, "ReserveTicket"]);
                Route::post("/pay", [TicketController::class, "PayTicket"]);
                Route::post("/refund", [TicketController::class, "RefundTicket"]);
            });
        });
    });
});
