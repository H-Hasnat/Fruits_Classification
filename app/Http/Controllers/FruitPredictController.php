<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FruitPredictController extends Controller
{

    public function index()
    {
        return view('home');
    }


    public function predict(Request $request)
    {

        $request->validate([
            'images' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $files = $request->file('images');
        $apiCall = Http::withoutVerifying()->timeout(120)->asMultipart();

        foreach ($files as $file) {
            $apiCall->attach(
                'images',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            );
        }

        try {

            $response = $apiCall->post('http://127.0.0.1:8001/predict/');

            if ($response->successful()) {
                $responseData = $response->json();

             
                $results = $responseData['predictions'];
                $overall_accuracy = $responseData['overall_accuracy'];

                foreach ($results as &$result) {
                    foreach ($files as $file) {
                        if ($file->getClientOriginalName() == $result['filename']) {
                            $result['image_data'] = base64_encode(file_get_contents($file->getRealPath()));
                            $result['mime_type'] = $file->getClientMimeType();
                            break;
                        }
                    }
                }


                return view('result', compact('results', 'overall_accuracy'));
            } else {

                dd("API Error: ", $response->status(), $response->body());
            }
        } catch (\Exception $e) {

            dd("Connection Error: ", $e->getMessage());
        }
    }
}
