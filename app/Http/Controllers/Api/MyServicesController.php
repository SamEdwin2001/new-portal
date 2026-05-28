<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\VatRegistration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class MyServicesController extends Controller
{
    public function vatStatus(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user instanceof Client) {
            return response()->json(['message' => 'Forbidden: client token required.'], 403);
        }

        $vatRegistration = VatRegistration::where('client_id', $user->id)->first();

        if (!$vatRegistration) {
            return response()->json([
                'has_registration' => false,
                'status'           => null,
                'certificates'     => [],
            ]);
        }

        $certFiles = json_decode((string) $vatRegistration->certificate_upload, true) ?? [];

        $certificates = array_map(fn ($path) => [
            'path' => $path,
            'url'  => $this->fileUrl($path),
            'name' => basename($path),
        ], array_values(array_filter($certFiles)));

        return response()->json([
            'has_registration' => true,
            'status'           => $vatRegistration->status,
            'certificates'     => $certificates,
        ]);
    }

    private function fileUrl(string $path): string
    {
        $segments = array_map('rawurlencode', explode('/', ltrim($path, '/')));
        return URL::to('storage/' . implode('/', $segments));
    }
}
