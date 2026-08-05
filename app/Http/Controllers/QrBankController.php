<?php

namespace App\Http\Controllers;

use App\Models\QrBank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class QrBankController extends Controller
{
    public function index()
    {
        $items = QrBank::latest()->get();

        return view('qr-bank.index', compact('items'));
    }

    public function create()
    {
        return view('qr-bank.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'BankName' => 'required|string|max:100',
            'AccountName' => 'nullable|string|max:150',
            'AccountNumber' => 'nullable|string|max:100',
            'Note' => 'nullable|string|max:500',
            'IsActive' => 'nullable|boolean',
            'Image' => 'required|image|max:4096',
        ]);

        $disk = Storage::disk('qr_bank');
        if (! $disk->exists('')) {
            // Ensure directory exists
            @mkdir($disk->path(''), 0755, true);
        }

        $file = $request->file('Image');
        $name = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
        $disk->putFileAs('', $file, $name);

        QrBank::create([
            'BankName' => $validated['BankName'],
            'AccountName' => $validated['AccountName'] ?? null,
            'AccountNumber' => $validated['AccountNumber'] ?? null,
            'Note' => $validated['Note'] ?? null,
            'Image' => $name,
            'IsActive' => $request->boolean('IsActive', true),
        ]);

        return redirect()->route('qr-bank.index')
            ->with('success', 'QR bank added. File saved to QR bank folder.');
    }

    public function edit(QrBank $qrBank)
    {
        return view('qr-bank.edit', compact('qrBank'));
    }

    public function update(Request $request, QrBank $qrBank)
    {
        $validated = $request->validate([
            'BankName' => 'required|string|max:100',
            'AccountName' => 'nullable|string|max:150',
            'AccountNumber' => 'nullable|string|max:100',
            'Note' => 'nullable|string|max:500',
            'IsActive' => 'nullable|boolean',
            'Image' => 'nullable|image|max:4096',
        ]);

        $imageName = $qrBank->Image;

        if ($request->hasFile('Image')) {
            $disk = Storage::disk('qr_bank');
            if ($qrBank->Image && $disk->exists($qrBank->Image)) {
                $disk->delete($qrBank->Image);
            }
            $file = $request->file('Image');
            $imageName = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $disk->putFileAs('', $file, $imageName);
        }

        $qrBank->update([
            'BankName' => $validated['BankName'],
            'AccountName' => $validated['AccountName'] ?? null,
            'AccountNumber' => $validated['AccountNumber'] ?? null,
            'Note' => $validated['Note'] ?? null,
            'Image' => $imageName,
            'IsActive' => $request->boolean('IsActive', true),
        ]);

        return redirect()->route('qr-bank.index')
            ->with('success', 'QR bank updated.');
    }

    public function destroy(QrBank $qrBank)
    {
        $disk = Storage::disk('qr_bank');
        if ($qrBank->Image && $disk->exists($qrBank->Image)) {
            $disk->delete($qrBank->Image);
        }
        $qrBank->delete();

        return redirect()->route('qr-bank.index')
            ->with('success', 'QR bank deleted.');
    }

    /**
     * Serve QR image from Pictures/Dream_Shop/QR bank (any authenticated user).
     */
    public function image(QrBank $qrBank): BinaryFileResponse
    {
        if (! $qrBank->Image) {
            abort(404, 'QR image not found.');
        }

        $path = Storage::disk('qr_bank')->path($qrBank->Image);

        if (! is_file($path)) {
            abort(404, 'QR image not found.');
        }

        return response()->file($path);
    }
}
