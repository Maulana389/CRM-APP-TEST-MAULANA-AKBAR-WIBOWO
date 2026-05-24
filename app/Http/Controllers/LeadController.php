<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Lead::query();

        // Fitur: Pembatasan Data Berdasarkan Divisi


        // Fitur: Sort Name by Alphabet
        $sort = $request->get('sort', 'asc'); // Default A-Z
        if (in_array($sort, ['asc', 'desc'])) {
            $query->orderBy('name', $sort);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Menggunakan pagination agar rapi (misal 10 data per halaman)
        $leads = $query->paginate(10)->appends($request->all());

        return view('leads.index', compact('leads', 'sort'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!in_array(auth()->user()->role, ['superadmin', 'admin'])) {
            abort(403, 'Hanya Admin dan Superadmin yang dapat menambah data.');
        }

        $divisions = Division::all();
        return view('leads.create', compact('divisions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'institution' => 'nullable|string|max:255',
            'domicile' => 'nullable|string|max:255',
            'needs' => 'nullable|string|max:255',
            'division_id' => 'nullable|exists:divisions,id',
        ]);

        $user = Auth::user();


        $divisionId = in_array($user->role, ['agent', 'manager'])
            ? $user->division_id
            : $request->division_id;

        Lead::create([
            'name' => $request->name,
            'whatsapp' => $request->whatsapp,
            'email' => $request->email,
            'institution' => $request->institution,
            'domicile' => $request->domicile,
            'needs' => $request->needs,
            'status' => 'New',
            'division_id' => $divisionId,
            'agent_id' => $user->role == 'agent' ? $user->id : null,
            'source' => 'Manual Input',
        ]);

        return redirect()->route('leads.index')->with('success', 'Lead berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lead $lead)
    {
        // Pastikan hanya bisa edit lead dari divisinya (jika agent/manager)
        $user = Auth::user();
        if (in_array($user->role, ['manager', 'agent']) && $lead->division_id != $user->division_id) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }

        $divisions = \App\Models\Division::all();
        return view('leads.edit', compact('lead', 'divisions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lead $lead)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'status' => 'required|in:New,Contacted,Cold,Potential,Hot',
            'source' => 'required|string',
        ]);

        $lead->update([
            'name' => $request->name,
            'whatsapp' => $request->whatsapp,
            'email' => $request->email,
            'institution' => $request->institution,
            'domicile' => $request->domicile,
            'needs' => $request->needs,
            'status' => $request->status,
            'source' => $request->source,
        ]);

        return redirect()->route('leads.index')->with('success', 'Data Lead berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lead $lead)
    {
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Data Lead berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_import' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file_import');
        $handle = fopen($file->getPathname(), "r");

        $header = true;
        $user = Auth::user();

        while ($csvLine = fgetcsv($handle, 1000, ",")) {
            if ($header) {
                $header = false;
                continue;
            }

            \App\Models\Lead::create([
                'name' => $csvLine[0] ?? 'Unknown',
                'whatsapp' => $csvLine[1] ?? '-',
                'email' => $csvLine[2] ?? null,
                'institution' => $csvLine[3] ?? null,
                'domicile' => $csvLine[4] ?? null,
                'needs' => $csvLine[5] ?? null,
                'status' => 'New',
                'source' => 'Import CSV',
                'division_id' => $user->division_id ?? 1,
                'user_id' => $user->id
            ]);
        }
        fclose($handle);

        return redirect()->route('leads.index')->with('success', 'Data Leads berhasil diimport!');
    }

    public function updateStatus(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        // Validasi status yang diperbolehkan
        $request->validate([
            'status' => 'required|in:new,contacted,qualified,lost,won',
        ]);

        $lead->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status berhasil diperbarui!');
    }
}
