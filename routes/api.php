<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WhatsAppChatController;
use App\Http\Controllers\WhatsAppTimelinesController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('whatsapp')->group(function () {
    Route::post('messages', [WhatsAppTimelinesController::class, 'sendWhatsAppMessage']);
    Route::get('messages', [WhatsAppTimelinesController::class, 'fetchAllWhatsAppChatMessages']);
    Route::get('chats/{chatId}/messages', [WhatsAppTimelinesController::class, 'fetchWhatsAppChatMessages']);
    Route::get('chats/{chatId}', [WhatsAppTimelinesController::class, 'getChatDetailsWhatsApp']);

    Route::get('files', [WhatsappTimelinesFilesController::class, 'getAllFilesWhatsApp']);
    Route::post('files', [WhatsappTimelinesFilesController::class, 'uploadFileWhatsApp']);
});
