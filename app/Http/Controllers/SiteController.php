<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Http\Requests\StoreSiteRequest;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    /**
     * Display a listing of the sites.
     */
    public function index()
    {
        // Haal de belangrijkste kolommen op inclusief id voor edit links
        $sites = Site::select('id', 'site_code', 'name')->get();
        
        return view('sites.index', compact('sites'));
    }

    /**
     * Show the form for creating a new site.
     */
    public function create()
    {
        return view('sites.create');
    }

    /**
     * Store a newly created site in storage.
     */
    public function store(StoreSiteRequest $request)
    {
        Site::create([
            'site_code' => $request->site_code,
            'name' => $request->name,
            'city' => $request->city,
            'country' => strtoupper($request->country),
        ]);

        return redirect()->route('sites.index')->with('success', 'Site succesvol toegevoegd!');
    }

    /**
     * Show the form for editing the specified site.
     */
    public function edit(Site $site)
    {
        return view('sites.edit', compact('site'));
    }

    /**
     * Update the specified site in storage.
     */
    public function update(StoreSiteRequest $request, Site $site)
    {
        $site->update([
            'site_code' => $request->site_code,
            'name' => $request->name,
            'city' => $request->city,
            'country' => strtoupper($request->country),
        ]);

        return redirect()->route('sites.index')->with('success', 'Site succesvol bijgewerkt!');
    }

    /**
     * Remove the specified site from storage.
     */
    public function destroy(Site $site)
    {
        $site->delete();
        
        return redirect()->route('sites.index')->with('success', 'Site succesvol verwijderd!');
    }
}