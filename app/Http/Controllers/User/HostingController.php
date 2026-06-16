<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Hosting;
use Illuminate\Http\Request;

class HostingController extends Controller
{
    public function index()
    {
        $hostings = Hosting::with('package')->where('user_id', auth()->id())->latest()->paginate(10);
        return view('user.hostings.index', compact('hostings'));
    }

    public function show(Hosting $hosting)
    {
        if ($hosting->user_id !== auth()->id()) {
            abort(403);
        }
        return view('user.hostings.show', compact('hosting'));
    }
}
