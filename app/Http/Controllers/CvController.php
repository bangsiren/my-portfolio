<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CvController extends Controller
{
    private function cvPath(): string
    {
        return public_path('files/Bangsi_Rene_Tang_CV.pdf');
    }

    public function show(): BinaryFileResponse
    {
        $path = $this->cvPath();

        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Bangsi_Rene_Tang_CV.pdf"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function download(): BinaryFileResponse
    {
        $path = $this->cvPath();

        abort_unless(is_file($path), 404);

        return response()->download($path, 'Bangsi_Rene_Tang_CV.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
