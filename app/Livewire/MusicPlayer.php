<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\MusicTrack;

class MusicPlayer extends Component
{
    public function render()
    {
        // Ambil semua lagu dan format datanya untuk JavaScript
        $tracks = MusicTrack::orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($track) {
                return [
                    'id'     => $track->id,
                    'title'  => $track->title,
                    'artist' => $track->artist ?? 'YunaPay Music',
                    // Pastikan path URL benar
                    'url'    => asset('storage/' . $track->file_path),
                    'cover'  => !empty($track->cover_art)
                                ? asset('storage/' . $track->cover_art)
                                : asset('iconsweb/Logo.png'),
                ];
            });

        return view('livewire.music-player', [
            'initialTracks' => $tracks
        ]);
    }
}
