<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;

class WhatsAppTimelinesController extends Controller
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://app.timelines.ai/integrations/api/',
            'headers' => [
                'Authorization' => 'Bearer ' . env('TIMELINES_API_TOKEN'),
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    /**
     * Display a listing of the resource.
     * Fetch all user chats
     */
    public function fetchAllWhatsAppChats()
    {
        try {
            $response = $this->client->request('GET', 'chats');
            $messages = json_decode($response->getBody(), true);
            return response()->json($messages);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch chat.'], 500);
        }
    }

    /**
     * Display a listing of the resource.
     * Fetch all user chats
     */
    public function fetchAllWhatsAppChatMessages()
    {
        try {
            $response = $this->client->request('GET', 'chats?label=customer&whatsapp_account_id=923375000084%40s.whatsapp.net%2C&page=1');
            $messages = json_decode($response->getBody(), true);
            return response()->json($messages);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch chat messages.'], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     * Send Message using whatsapp
     */
    public function sendWhatsAppMessage(Request $request)
    {
        $whatsapp_account_phone = env('WHATSAPP_ACCOUNT_PHONE');
        $phoneNumber = $request->input('phone_number');
        $text = $request->input('text');
        $label = $request->input('label');

        try {
            $response = $this->client->post('messages', [
                'json' => [
                    'phone' => $phoneNumber,
                    'whatsapp_account_phone' => $whatsapp_account_phone,
                    'text' => $text,
                    'label' => $label,
                ],
            ]);
            $responseData = json_decode($response->getBody(), true);

            return new JsonResponse($responseData, $response->getStatusCode());
        } catch (\Exception $e) {
            return new JsonResponse(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     * Fetch single user chat
     */
     public function fetchWhatsAppChatMessages($chatId)
     {
         try {
             $response = $this->client->request('GET', 'chats/' . $chatId . '/messages');
             $messages = json_decode($response->getBody(), true);
             return response()->json($messages);
         } catch (\Exception $e) {
             return response()->json(['error' => 'Failed to fetch chat messages.'], 500);
         }
     }

     // Get Chat Details
     public function getChatDetailsWhatsApp($chatId)
     {
         try {
             $response = $this->client->request('GET', 'chats/' . $chatId);
             $messages = json_decode($response->getBody(), true);
             return response()->json($messages);
         } catch (\Exception $e) {
             return response()->json(['error' => 'Failed to fetch chat details.'], 500);
         }
     }


    // Get the details of a message specified by the message's UID.
    public function getMessageWhatsApp($message_uid)
    {
        try {
            $response = $this->client->request('GET', 'messages/' . $message_uid);
            $messages = json_decode($response->getBody(), true);
            return response()->json($messages);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch chat details.'], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
