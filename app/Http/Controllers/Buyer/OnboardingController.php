<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function intro()
    {
        return view('buyer.onboarding');
    }

    public function scan()
    {
        return view('buyer.scan');
    }

    public function camera()
    {
        return view('buyer.scan-camera');
    }

    public function table()
    {
        return view('buyer.table');
    }

    public function setTable(Request $request)
    {
        $data = $request->validate([
            'table_number' => ['required', 'numeric', 'min:1', 'max:99'],
        ], [
            'table_number.required' => 'Masukkan nomor meja terlebih dahulu.',
        ]);

        session(['table_number' => str_pad($data['table_number'], 2, '0', STR_PAD_LEFT)]);

        return redirect()->route('home');
    }

    public function fromQr($table)
    {
        $num = (int) preg_replace('/\D/', '', (string) $table);

        if ($num < 1 || $num > 99) {
            return redirect()->route('scan');
        }

        session(['table_number' => str_pad((string) $num, 2, '0', STR_PAD_LEFT)]);

        return redirect()->route('home')->with('toast', [
            'icon'  => 'success',
            'title' => 'Meja ' . $num . ' siap memesan',
        ]);
    }
}
