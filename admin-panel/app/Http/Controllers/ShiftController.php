<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    protected $api;
    public function __construct(ApiService $api) { $this->api = $api; }

    public function index()
    {
        $shifts = $this->api->get('/admin/shift');
        return view('shift.index', compact('shifts'));
    }

    public function create() { return view('shift.create'); }

    public function store(Request $request)
    {
        // Normalize time inputs to H:i:s format before validation
        if ($request->has('jam_masuk') && strlen($request->input('jam_masuk')) === 5) {
            $request->merge(['jam_masuk' => $request->input('jam_masuk') . ':00']);
        }
        if ($request->has('jam_pulang') && strlen($request->input('jam_pulang')) === 5) {
            $request->merge(['jam_pulang' => $request->input('jam_pulang') . ':00']);
        }

        $validated = $request->validate([
            'kode_shift' => 'required|string|max:10',
            'nama_shift' => 'required|string|max:100',
            'jam_masuk'  => 'required|date_format:H:i:s',
            'jam_pulang' => 'required|date_format:H:i:s',
            'beban_jam'  => 'required|integer',
            'is_libur'   => 'nullable|string',
        ]);

        $payload = $validated;
        $payload['is_libur'] = filter_var($request->input('is_libur'), FILTER_VALIDATE_BOOLEAN);
        $payload['beban_jam'] = (int) $payload['beban_jam'];

        $this->api->post('/admin/shift', $payload);
        return redirect()->route('shift.index')->with('success', 'Shift berhasil ditambahkan');
    }

    public function edit($id)
    {
        $shift = $this->api->get('/admin/shift/' . $id);
        return view('shift.edit', compact('shift'));
    }

    public function update(Request $request, $id)
    {
        // Normalize time inputs to H:i:s format before validation
        if ($request->has('jam_masuk') && strlen($request->input('jam_masuk')) === 5) {
            $request->merge(['jam_masuk' => $request->input('jam_masuk') . ':00']);
        }
        if ($request->has('jam_pulang') && strlen($request->input('jam_pulang')) === 5) {
            $request->merge(['jam_pulang' => $request->input('jam_pulang') . ':00']);
        }

        $validated = $request->validate([
            'kode_shift' => 'required|string|max:10',
            'nama_shift' => 'required|string|max:100',
            'jam_masuk'  => 'required|date_format:H:i:s',
            'jam_pulang' => 'required|date_format:H:i:s',
            'beban_jam'  => 'required|integer',
            'is_libur'   => 'nullable|string',
        ]);
        
        $payload = $validated;
        $payload['is_libur'] = filter_var($request->input('is_libur'), FILTER_VALIDATE_BOOLEAN);
        $payload['beban_jam'] = (int) $payload['beban_jam'];

        $this->api->put('/admin/shift/' . $id, $payload);
        return redirect()->route('shift.index')->with('success', 'Shift berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->api->delete('/admin/shift/' . $id);
        return redirect()->route('shift.index')->with('success', 'Shift berhasil dihapus');
    }
}