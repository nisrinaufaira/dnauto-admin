<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class SupabaseStorageService
{
    protected $url;
    protected $key;
    protected $bucket;

    public function __construct()
    {
        $this->url = env('SUPABASE_URL');
        $this->key = env('SUPABASE_KEY');
        $this->bucket = env('SUPABASE_BUCKET', 'payment-proofs');
    }

    /**
     * Upload file to Supabase Storage
     */
    public function upload($file, $path = null)
    {
        if (!$this->url || !$this->key) {
            // Fallback to local storage if Supabase not configured
            return $this->uploadLocal($file, $path);
        }

        try {
            $filename = $path ?? 'payments/' . time() . '_' . $file->getClientOriginalName();
            $fileContent = file_get_contents($file->getRealPath());

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->key,
                'Content-Type' => $file->getMimeType(),
            ])->withBody($fileContent, $file->getMimeType())
              ->post("{$this->url}/storage/v1/object/{$this->bucket}/{$filename}");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'path' => $filename,
                    'url' => $this->getPublicUrl($filename),
                ];
            }

            // Fallback to local if upload fails
            return $this->uploadLocal($file, $path);

        } catch (\Exception $e) {
            // Fallback to local storage on error
            return $this->uploadLocal($file, $path);
        }
    }

    /**
     * Get public URL for a file
     */
    public function getPublicUrl($path)
    {
        if (!$this->url || !$this->key) {
            return Storage::url($path);
        }

        return "{$this->url}/storage/v1/object/public/{$this->bucket}/{$path}";
    }

    /**
     * Delete file from Supabase Storage
     */
    public function delete($path)
    {
        if (!$this->url || !$this->key) {
            return Storage::delete($path);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->key,
            ])->delete("{$this->url}/storage/v1/object/{$this->bucket}/{$path}");

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Fallback to local storage
     */
    protected function uploadLocal($file, $path = null)
    {
        $filename = $path ?? 'payments/' . time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public', $filename);

        return [
            'success' => true,
            'path' => $filename,
            'url' => Storage::url($filename),
        ];
    }
}
