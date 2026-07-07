<?php

namespace App\Http\Controllers;

use App\Models\KomunitasComment;
use App\Models\KomunitasThread;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KomunitasController extends Controller
{
    public function index()
    {
        $threads = KomunitasThread::withCount('comments')
            ->with('author')
            ->latest()
            ->paginate(10);

        return view('siswa.komunitas', compact('threads'));
    }

    public function storeThread(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:120',
            'isi' => 'required|string|max:2000',
            // checkbox sends 'on' by default; accept presence instead of strict boolean
            'anonim' => 'sometimes',
        ]);

        KomunitasThread::create([
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'siswa_id' => Auth::guard('siswa')->id(),
            'anonim' => $request->has('anonim'),
        ]);

        return redirect()->route('komunitas.index')->with('sukses', 'Topik komunitas berhasil dibuat.');
    }

    public function show(KomunitasThread $thread)
    {
        $thread->load(['author', 'comments.author']);

        return view('siswa.komunitas-show', compact('thread'));
    }

    public function storeComment(KomunitasThread $thread, Request $request)
    {
        $validated = $request->validate([
            'isi' => 'required|string|max:1000',
            'anonim' => 'sometimes',
        ]);

        KomunitasComment::create([
            'thread_id' => $thread->id,
            'siswa_id' => Auth::guard('siswa')->id(),
            'isi' => $validated['isi'],
            'anonim' => $request->has('anonim'),
        ]);

        if ($thread->siswa_id !== Auth::guard('siswa')->id()) {
            $notification = \App\Models\Notifikasi::where('siswa_id', $thread->siswa_id)
                ->where('thread_id', $thread->id)
                ->where('tipe', 'komunitas')
                ->whereNull('dibaca_pada')
                ->first();

            if ($notification) {
                $notification->update([
                    'jumlah' => $notification->jumlah + 1,
                    'isi' => 'Ada ' . ($notification->jumlah + 1) . ' komentar baru di topik Anda.',
                ]);
            } else {
                \App\Models\Notifikasi::create([
                    'siswa_id' => $thread->siswa_id,
                    'tipe' => 'komunitas',
                    'judul' => 'Komentar baru di topik Anda',
                    'isi' => 'Ada komentar baru di topik "' . $thread->judul . '".',
                    'thread_id' => $thread->id,
                    'jumlah' => 1,
                ]);
            }
        }

        return redirect()->route('komunitas.show', $thread)->with('sukses', 'Komentar berhasil dikirim.');
    }
}
