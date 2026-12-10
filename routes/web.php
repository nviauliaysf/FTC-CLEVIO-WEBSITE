<?php

use App\Support\ProjectCatalog;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/gallery', function () {
    $galleryFiles = collect(glob(public_path('documentation/*.webp')) ?: [])
        ->sortBy(fn (string $path): int => crc32(strtolower(basename($path))))
        ->map(fn (string $path): string => 'documentation/'.basename($path))
        ->values();

    $redPhoto = 'documentation/IMG_3966_converted.webp';
    $yellowPhoto = 'documentation/IMG_3945_converted.webp';
    $redIndex = $galleryFiles->search($redPhoto);
    $yellowIndex = $galleryFiles->search($yellowPhoto);

    if ($redIndex !== false && $yellowIndex !== false) {
        $redValue = $galleryFiles[$redIndex];
        $galleryFiles[$redIndex] = $galleryFiles[$yellowIndex];
        $galleryFiles[$yellowIndex] = $redValue;
    }

    return view('gallery', compact('galleryFiles'));
});

Route::get('/projects', function () {
    return view('projects');
});

Route::get('/media/gameplay/{filename}', function (string $filename) {
    $safeFilename = basename($filename);
    $extension = strtolower(pathinfo($safeFilename, PATHINFO_EXTENSION));
    abort_unless($safeFilename === $filename && in_array($extension, ['mp4', 'webm'], true), 404);

    $path = public_path('videos/gameplay/'.$safeFilename);
    abort_unless(is_file($path), 404);

    $size = filesize($path);
    $start = 0;
    $end = $size - 1;
    $status = 200;
    $range = request()->header('Range');

    if ($range !== null) {
        if (!preg_match('/^bytes=(\d*)-(\d*)$/', trim($range), $matches)) {
            return response('', 416, ['Content-Range' => 'bytes */'.$size]);
        }

        if ($matches[1] === '' && $matches[2] === '') {
            return response('', 416, ['Content-Range' => 'bytes */'.$size]);
        }

        if ($matches[1] === '') {
            $suffixLength = min((int) $matches[2], $size);
            $start = $size - $suffixLength;
        } else {
            $start = (int) $matches[1];
            $end = $matches[2] === '' ? $size - 1 : (int) $matches[2];
        }

        if ($start >= $size || $start > $end) {
            return response('', 416, ['Content-Range' => 'bytes */'.$size]);
        }

        $end = min($end, $size - 1);
        $status = 206;
    }

    $length = $end - $start + 1;
    $headers = [
        'Accept-Ranges' => 'bytes',
        'Cache-Control' => 'public, max-age=86400',
        'Content-Length' => (string) $length,
        'Content-Type' => $extension === 'webm' ? 'video/webm' : 'video/mp4',
    ];
    if ($status === 206) {
        $headers['Content-Range'] = 'bytes '.$start.'-'.$end.'/'.$size;
    }

    return response()->stream(function () use ($path, $start, $length): void {
        $handle = fopen($path, 'rb');
        fseek($handle, $start);
        $remaining = $length;

        while ($remaining > 0 && !feof($handle)) {
            $chunk = fread($handle, min(1024 * 1024, $remaining));
            if ($chunk === false || $chunk === '') {
                break;
            }
            echo $chunk;
            $remaining -= strlen($chunk);
        }

        fclose($handle);
    }, $status, $headers);
})->where('filename', '[^/]+')->name('media.gameplay');

Route::get('/projects/{projectId}', function (string $projectId) {
    return view('project-detail', [
        'projectId' => $projectId,
        'project' => ProjectCatalog::find($projectId),
    ]);
});
