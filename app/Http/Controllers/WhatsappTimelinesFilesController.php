<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WhatsappTimelinesFilesController extends Controller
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
     * Get All WhatsApp Files
     */
    public function getAllFilesWhatsApp()
    {
        try {
            $response = $this->client->request('GET', 'files');
            $messages = json_decode($response->getBody(), true);
            return response()->json($messages);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch files.'], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function uploadFileWhatsApp(Request $request)
    {
        $download_url = $request->input('download_url');
        $filename = $request->input('filename');
        $content_type = $request->input('content_type');

        try {
            $response = $this->client->post('files', [
                'json' => [
                    'phone' => '+923469009808',
                    'whatsapp_account_phone' => '+923375000084',
                    'download_url' => $download_url,
                    'filename' => $filename,
                    'content_type' => $content_type,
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
     */
    public function show(string $id)
    {
        //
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
