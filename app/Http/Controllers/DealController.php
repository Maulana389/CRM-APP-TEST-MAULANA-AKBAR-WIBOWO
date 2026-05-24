<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DealController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Deal::with('lead');
        if ($request->filled('date')) {
            $query->whereDay('transaction_date', $request->date);
        }
        if ($request->filled('month')) {
            $query->whereMonth('transaction_date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('transaction_date', $request->year);
        }

        $sortOmzet = $request->get('sort_omzet', 'desc');
        if (in_array($sortOmzet, ['asc', 'desc'])) {
            $query->orderBy('revenue', $sortOmzet);
        }

        $deals = $query->paginate(10)->appends($request->all());
        return view('deals.index', compact('deals', 'sortOmzet'));
    }

    // Memproses Import CSV Deals
    public function import(Request $request)
    {
        // Validasi file yang diupload harus berformat CSV
        $request->validate([
            'file_import' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file_import');
        $handle = fopen($file->getPathname(), "r");

        $header = true;

        // Looping untuk membaca isi file CSV baris per baris
        while ($csvLine = fgetcsv($handle, 1000, ",")) {
            // Lewati baris pertama (Header / Judul Kolom)
            if ($header) {
                $header = false;
                continue;
            }

            // Map data CSV ke dalam kolom tabel deals (sesuai urutan file dummy)
            // Urutan CSV: lead_id, sales_id, product_name, revenue, payment_method, payment_type, transaction_date
            \App\Models\Deal::create([
                'lead_id' => $csvLine[0],
                'sales_id' => $csvLine[1],
                'product_name' => $csvLine[2],
                'revenue' => $csvLine[3],
                'payment_method' => $csvLine[4], // transfer, cash, giro
                'payment_type' => $csvLine[5],   // full_payment, termin
                'transaction_date' => $csvLine[6],
            ]);
        }
        fclose($handle);

        return redirect()->route('deals.index')->with('success', 'Data Deals berhasil diimport secara massal!');
    }
}
