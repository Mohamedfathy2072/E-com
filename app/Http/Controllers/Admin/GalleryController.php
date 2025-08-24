<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\GalleryRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $directory = 'gallery';

        $currentFolder = request('folder');

        $galleries = [];
        $folderFiles = [];

        if ($currentFolder && Storage::disk('public')->exists($directory . '/' . $currentFolder)) {

            $folderFiles = File::files(Storage::disk('public')->path($directory . '/' . $currentFolder));
        } else {
            $galleries = GalleryRepository::query()->latest('id')->paginate(40);
        }

        return view('admin.gallery.index', compact('galleries', 'folderFiles'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'zip_file' => 'required|mimes:zip',
        ]);

        $zipFile = $request->file('zip_file');

        $extractPath = 'newGallery/' . uniqid();

        $zip = new \ZipArchive;
        $res = $zip->open($zipFile->getRealPath());
        if ($res === true) {
            $zip->extractTo(storage_path($extractPath));
            $zip->close();
        }

        $folderName = pathinfo($zipFile->getClientOriginalName(), PATHINFO_FILENAME);

        if (! File::exists(storage_path($extractPath))) {

            File::deleteDirectory(storage_path($extractPath));

            return back()->with('error', __('Invalid zip file'));
        }

        $path = 'gallery/' . $folderName;

        if (Storage::disk('public')->exists($path)) {

            File::deleteDirectory(storage_path($extractPath));

            return back()->with('error', __('Folder already exists'));
        }

        $upload = GalleryRepository::uploadByRequest($extractPath, $folderName);

        return back()->with([
            'success' => __('Gallery uploaded successfully'),
            'total' => $upload['total'],
            'folder_name' => $folderName,
        ]);
    }
}
