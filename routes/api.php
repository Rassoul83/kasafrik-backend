<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BoostController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // ── Auth publique ─────────────────────────────────────────────────────────
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    // ── Biens immobiliers (lecture publique) ──────────────────────────────────
    Route::get('properties',      [PropertyController::class, 'index']);
    Route::get('properties/{id}', [PropertyController::class, 'show']);

    // ── Événements (lecture publique) ─────────────────────────────────────────
    Route::get('events',      [EventController::class, 'index']);
    Route::get('events/{id}', [EventController::class, 'show']);

    // ── Routes authentifiées ──────────────────────────────────────────────────
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me',      [AuthController::class, 'me']);

        // Upload Cloudinary
        Route::post('upload', [UploadController::class, 'upload']);

        // Réservations
        Route::get('bookings',           [BookingController::class, 'index']);
        Route::post('bookings',          [BookingController::class, 'store']);
        Route::get('bookings/{id}',      [BookingController::class, 'show']);
        Route::patch('bookings/{id}/cancel', [BookingController::class, 'cancel']);

        // Billets — nouvelles routes Sprint 3
        Route::post('tickets/purchase', [TicketController::class, 'purchase']);
        Route::post('tickets/scan',     [TicketController::class, 'scan']);
        Route::get('tickets/mine',      [TicketController::class, 'myTickets']);
        // Rétrocompatibilité
        Route::get('tickets',           [TicketController::class, 'index']);
        Route::post('tickets',          [TicketController::class, 'store']);
        Route::get('tickets/{id}',      [TicketController::class, 'show']);

        // Paiements
        Route::post('payments/initiate', [PaymentController::class, 'initiate']);
        Route::post('payments/webhook',  [PaymentController::class, 'webhook']);
        Route::get('payments/history',   [PaymentController::class, 'history']);

        // Subscriptions
        Route::get('subscriptions/current',    [SubscriptionController::class, 'current']);
        Route::post('subscriptions/subscribe', [SubscriptionController::class, 'subscribe']);
        Route::post('subscriptions/cancel',    [SubscriptionController::class, 'cancel']);

        // Boosts
        Route::post('boosts', [BoostController::class, 'boost']);

        // Favoris
        Route::post('properties/{id}/favorite', [FavoriteController::class, 'toggle']);
        Route::get('favorites',                 [FavoriteController::class, 'index']);

        // Avis
        Route::post('reviews',        [ReviewController::class, 'store']);
        Route::delete('reviews/{id}', [ReviewController::class, 'destroy']);

        // Messagerie
        Route::get('conversations',                      [MessageController::class, 'index']);
        Route::get('conversations/{userId}',             [MessageController::class, 'conversation']);
        Route::post('messages',                          [MessageController::class, 'store']);
        Route::put('conversations/{userId}/read',        [MessageController::class, 'markRead']);

        // Notifications
        Route::get('notifications',              [NotificationController::class, 'index']);
        Route::put('notifications/read-all',     [NotificationController::class, 'markAllRead']);
        Route::put('notifications/{id}/read',    [NotificationController::class, 'markRead']);

        // ── Propriétaires & Admins ────────────────────────────────────────────
        Route::middleware('role:owner,admin')->group(function () {
            Route::post('properties',        [PropertyController::class, 'store']);
            Route::put('properties/{id}',    [PropertyController::class, 'update']);
            Route::delete('properties/{id}', [PropertyController::class, 'destroy']);
        });

        // ── Organisateurs & Admins ────────────────────────────────────────────
        Route::middleware('role:organizer,admin')->group(function () {
            Route::post('events',        [EventController::class, 'store']);
            Route::put('events/{id}',    [EventController::class, 'update']);
            Route::delete('events/{id}', [EventController::class, 'destroy']);
        });

        // ── Admin uniquement ──────────────────────────────────────────────────
        Route::middleware('role:admin')->prefix('admin')->group(function () {

            // Gestion utilisateurs
            Route::get('users',                 [AdminUserController::class, 'index']);
            Route::get('users/{id}',            [AdminUserController::class, 'show']);
            Route::post('users/{id}/ban',       [AdminUserController::class, 'ban']);
            Route::post('users/{id}/unban',     [AdminUserController::class, 'unban']);
            Route::post('users/{id}/verify',    [AdminUserController::class, 'verify']);
            Route::put('users/{id}/role',       [AdminUserController::class, 'changeRole']);

            // Paiements admin
            Route::get('payments', [PaymentController::class, 'adminIndex']);

            // Boosts admin
            Route::get('boosts',               [BoostController::class, 'adminIndex']);
            Route::post('boosts/{id}/approve', [BoostController::class, 'approve']);

            // Publication événements
            Route::post('events/{id}/publish', [EventController::class, 'publish']);
        });
    });
});
