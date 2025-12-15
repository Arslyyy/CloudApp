<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\Image;

class ImageController extends Controller
{
    /* =========================
     |  HALAMAN UPLOAD
     ========================= */
    public function index()
    {
        return view('user.upload');
    }

    /* =========================
     |  UPLOAD IMAGE (PUBLIC & PRIVATE)
     ========================= */
    public function store(Request $request)
    {
        $request->validate([
            'image'      => 'required|image|max:6144', // 6MB
            'visibility' => 'required|in:public,private',
        ]);

        $file     = $request->file('image');
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $bucket = $request->visibility === 'private'
            ? 'images-private'
            : 'images-public';

        // Upload ke Supabase (multipart/form-data)
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('SUPABASE_SERVICE_ROLE_KEY'),
            'apikey'        => env('SUPABASE_SERVICE_ROLE_KEY'),
        ])->attach(
            'file',
            file_get_contents($file->getRealPath()),
            $filename
        )->post(
            env('SUPABASE_URL') . "/storage/v1/object/{$bucket}/{$filename}"
        );

        if ($response->failed()) {
            abort(500, $response->body());
        }

        // 🔥 SIMPAN FULL PATH (PENTING)
    Image::create([
        'user_id'    => auth()->id(),
        'image_path' => "{$bucket}/{$filename}",  // 🔥 PENTING
        'file_size'  => $file->getSize(),
        'visibility' => $request->visibility,
    ]);


        return back()->with('success', 'Upload image berhasil (' . $request->visibility . ')');
    }

    /* =========================
     |  LIST IMAGE
     ========================= */
public function list()
{
    $user = auth()->user(); // user yang login
    $images = Image::where('user_id', $user->id)->latest()->get();
    return view('user.images', compact('images'));
}


    /* =========================
     |  SIGNED URL (PRIVATE IMAGE)
     ========================= */
public function signedUrl($id)
{
    $image = Image::findOrFail($id);

    if ($image->visibility !== 'private') {
        abort(403);
    }

    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('SUPABASE_SERVICE_ROLE_KEY'),
        'apikey'        => env('SUPABASE_SERVICE_ROLE_KEY'),
        'Content-Type'  => 'application/json',
    ])->post(
        env('SUPABASE_URL') . "/storage/v1/object/sign/{$image->image_path}",
        ['expiresIn' => 300]
    );

    if ($response->failed()) {
        abort(500, $response->body());
    }

    $signedPath = $response->json('signedURL');

    // 🔥 FIX UTAMA
    $fullUrl = rtrim(env('SUPABASE_URL'), '/') . '/storage/v1' . $signedPath;

    return redirect()->away($fullUrl);
}


}
