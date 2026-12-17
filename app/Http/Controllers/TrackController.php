<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrackController extends Controller
{
    public function index()
    {
        return view('admin.index', ['tracks' => Track::latest()->get()]);
    }

    public function create()
    {
        return view('admin.form', ['track' => new Track]);
    }

    public function store(Request $request)
    {
        Track::create($this->validatedData($request));

        return redirect()->route('tracks.index')->with('status', 'Ieraksts pievienots.');
    }

    public function edit(Track $track)
    {
        return view('admin.form', ['track' => $track]);
    }

    public function update(Request $request, Track $track)
    {
        $track->update($this->validatedData($request, $track));

        return redirect()->route('tracks.index')->with('status', 'Izmaiņas saglabātas.');
    }

    public function destroy(Track $track)
    {
        Storage::disk('public')->delete(array_filter([$track->cover_path, $track->audio_path]));
        $track->delete();

        return redirect()->route('tracks.index')->with('status', 'Ieraksts dzēsts.');
    }

    
    private function validatedData(Request $request, ?Track $track = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:100',
            'artist' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'audio' => 'nullable|file|mimes:mp3,wav,ogg|max:10240',
        ]);

        foreach (['cover', 'audio'] as $field) {
            unset($data[$field]);

            if ($request->hasFile($field)) {
                $column = $field.'_path';

                if ($track?->$column) {
                    Storage::disk('public')->delete($track->$column);
                }

                $data[$column] = $request->file($field)->store($field, 'public');
            }
        }

        return $data;
    }
}
