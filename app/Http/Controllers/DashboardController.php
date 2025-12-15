<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Image;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            // Dashboard Admin
            $userStats = User::select('role', \DB::raw('count(*) as total'))
                ->groupBy('role')
                ->pluck('total','role');

            return view('admin.dashboard', compact('userStats'));
        }

        // Dashboard User
        $totalImages = Image::where('user_id', $user->id)->count();
        $todayUploads = Image::where('user_id', $user->id)
            ->whereDate('created_at', now())->count();
        $last7Days = Image::where('user_id', $user->id)
            ->whereBetween('created_at', [now()->subDays(7), now()])->count();
        $totalStorageMB = Image::where('user_id', $user->id)
            ->sum('file_size') / 1024 / 1024; // asumsi file_size dalam KB

        $uploadsPerDay = Image::selectRaw('DATE(created_at) as date, count(*) as total')
            ->where('user_id', $user->id)
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('user.dashboard', compact('totalImages','todayUploads','last7Days','totalStorageMB','uploadsPerDay'));
    }
}

