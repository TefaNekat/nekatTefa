<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Services\WhatsappMessageBuilder;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(WhatsappMessageBuilder $whatsappMessageBuilder): View
    {
        $jurusanContacts = Jurusan::query()
            ->orderBy('nama')
            ->get()
            ->map(fn (Jurusan $jurusan): array => [
                'nama' => $jurusan->nama,
                'deskripsi' => $jurusan->deskripsi,
                'nomor_wa' => $jurusan->nomor_wa,
                'whatsapp_url' => $whatsappMessageBuilder->generateJurusanContactLink($jurusan),
            ]);

        return view('public.contact', compact('jurusanContacts'));
    }
}
