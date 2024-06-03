<?php

namespace App\Http\Controllers;

use App\WhatsAppFile;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class WhatsAppChatController extends Controller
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

    // Fetch and Save single user chat
    public function fetchAndSaveWhatsAppChatMessages($chatId)
    {
        try {
            $response = $this->client->request('GET', 'chats/' . $chatId . '/messages');
            $messagesData = json_decode($response->getBody(), true);

            foreach ($messagesData['data']['messages'] as $message) {
                $existingFile = \App\WhatsAppFile::where('uid', $message['uid'])->first();
                if ($existingFile) {
                    continue;
                }

                if (isset($message['attachment_url'])) {
                    $fileContents = file_get_contents($message['attachment_url']);
                    $filename = $message['attachment_filename'];
                    $path = 'public/whatsapp/' . time() . '_' . $filename;
                    // Storage::cloud()->put($path, $fileContents);
                    Storage::disk('local')->put($path, $fileContents);
                } else {
                    $path = null;
                }

                // Save message details to the database
                $file = new \App\WhatsAppFile();
                $file->uid = $message['uid'];
                $file->file = $path;
                $file->details = json_encode($message);
                $file->save();
            }

            return response()->json($messagesData);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch chat messages.'], 500);
        }
    }

    // Index Chats which is saved in database
    public function indexChatsFromDatabase()
    {
        $messages = WhatsAppFile::all();

        return response()->json($messages);
    }

    // Get WhatsApp File
    public function getFileWhatsAppLocal($file_uid)
    {
        try {
            $response = $this->client->request('GET', 'files/' . $file_uid);
            $messages = json_decode($response->getBody(), true);

            $existingFile = \App\WhatsAppFile::where('uid', $messages['data']['uid'])->first();
            if ($existingFile) {
                return response()->json(['message' => 'File already exists.'], 200);
            }

            $fileContents = file_get_contents($messages['data']['temporary_download_url']);

            $filename = $messages['data']['filename'];
            $path = 'file/' . $filename;
            Storage::put($path, $fileContents);

            // Save file details to the database
            $file = new \App\WhatsAppFile();
            $file->uid = $messages['data']['uid'];
            $file->file = $path;
            $file->details = $filename;
            $file->save();

            return response()->json($messages);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch file.'], 500);
        }
    }

    // Get File Details from ERP
    public function getFileDetails($fileUid)
    {
        try {
            $file = WhatsAppFile::where('uid', $fileUid)->first();

            if (!$file) {
                return response()->json(['error' => 'File not found.'], 404);
            }

            $temporaryUrl = Storage::cloud()->temporaryUrl('public/applicants/' . $file->file, now()->addHour());

            return response()->json([
                'file_details' => $file,
                'file_url' => $temporaryUrl
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to retrieve file URL.'], 500);
        }
    }

}
