<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResourceController extends Controller
{
    public function index()
    {
        $resources = Resource::active()->latest()->paginate(12);
        return view('resources.index', compact('resources'));
    }

    public function show(Resource $resource)
    {
        return view('resources.show', compact('resource'));
    }

    public function byType($type)
    {
        $resources = Resource::byType($type)->active()->paginate(12);
        return view('resources.index', compact('resources', 'type'));
    }

    public function byCategory($category)
    {
        $resources = Resource::byCategory($category)->active()->paginate(12);
        return view('resources.index', compact('resources', 'category'));
    }

    public function download(Resource $resource)
    {
        if (!$resource->file_path) {
            return back()->with('error', 'Fichier non disponible au téléchargement.');
        }

        if (!Storage::exists($resource->file_path)) {
            return back()->with('error', 'Fichier introuvable.');
        }

        $resource->incrementDownloads();

        return Storage::download($resource->file_path);
    }

    public function redirect(Resource $resource)
    {
        if (!$resource->external_link) {
            return back()->with('error', 'Lien non disponible.');
        }

        $resource->incrementDownloads();
        return redirect()->away($resource->external_link);
    }
}
