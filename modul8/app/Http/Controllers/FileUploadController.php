<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\File;

class FileUploadController extends Controller
{
    // Menampilkan form upload
    public function showUploadForm()
    {
        $files = File::all();
        return view('upload', compact('files'));
    }

    // Menyimpan file yang diupload
    public function storeFile(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png|max:2048',
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $size = $file->getSize();
        
        // Simpan file ke storage public
        $path = $file->store('uploads', 'public');
        
        File::create([
            'name' => $originalName,
            'path' => $path,
            'size' => $size,
            'extension' => $extension
        ]);

        return redirect()->route('upload.form')->with('success', 'File berhasil diupload!');
    }

    // Menampilkan daftar file
    public function listFiles()
    {
        $files = File::all();
        return view('file_list', compact('files'));
    }

    // Menghapus file
    public function deleteFile($id)
    {
        $file = File::findOrFail($id);
        
        // Hapus dari storage
        Storage::disk('public')->delete($file->path);
        
        // Hapus dari database
        $file->delete();
        
        return redirect()->back()->with('success', 'File berhasil dihapus!');
    }
}