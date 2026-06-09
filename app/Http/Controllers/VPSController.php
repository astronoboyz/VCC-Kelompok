<?php

namespace App\Http\Controllers;

use App\Models\Package;

class VPSController extends Controller
{
    public function index()
    {
        $packages = Package::query()
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('vps.index', compact('packages'));
    }

    public function show(Package $package)
    {
        return view('vps.show', compact('package'));
    }
}
