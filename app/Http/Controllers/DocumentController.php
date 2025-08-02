<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->input('type');
        $id = $request->input('id');
        $documents = Document::where('documentable_type', $type)
            ->where('documentable_id', $id)
            ->latest()
            ->get();
        return Inertia::render('Documents/Index', [
            'type' => $type,
            'id' => $id,
            'documents' => $documents,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240',
            'type' => 'required|string',
            'id' => 'required|integer',
        ]);
        $file = $request->file('file');
        $type = $request->input('type');
        $id = $request->input('id');
        $folder = 'documents/' . Str::snake(class_basename($type)) . '/' . $id;
        $path = $file->store($folder);
        $document = Document::create([
            'documentable_type' => $type,
            'documentable_id' => $id,
            'filename' => $file->getClientOriginalName(),
            'path' => $path,
            'mimetype' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'uploaded_by' => Auth::id(),
        ]);
        return redirect()->route('documents.index', ['type' => $type, 'id' => $id])
            ->with('success', 'Document uploaded successfully.');
    }

    public function download(Document $document)
    {
        return Storage::download($document->path, $document->filename);
    }

    public function destroy(Document $document)
    {
        $type = $document->documentable_type;
        $id = $document->documentable_id;
        Storage::delete($document->path);
        $document->delete();
        return redirect()->route('documents.index', ['type' => $type, 'id' => $id])
            ->with('success', 'Document deleted successfully.');
    }
}
