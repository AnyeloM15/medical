<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('user')->latest()->paginate(20);
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $val = $request->validate([
            'user_id'        => ['required','exists:users,id'],
            'license_number' => ['required','string','max:255','unique:doctors,license_number'],
            'specialty'      => ['nullable','string','max:255'],
            'phone'          => ['nullable','string','max:50'],
            'notes'          => ['nullable','string'],
        ]);
        Doctor::create($val);
        return redirect()->route('doctors.index')->with('ok','Doctor creado');
    }

    /*** === EDITAR === ***/
    public function edit($id) {
        $doctor = Doctor::findOrFail($id);
        return view('doctors.edit', compact('doctor'));
    }
    public function update(Request $request, $id) {
    $doctor = Doctor::findOrFail($id);
    $val = $request->validate([
        'license_number' => ['required','string','max:255','unique:doctors,license_number,'.$doctor->id],
        'specialty'      => ['nullable','string','max:255'],
        'phone'          => ['nullable','string','max:50'],
        'notes'          => ['nullable','string'],
    ]);
    $doctor->update($val);
    return redirect()->route('doctors.index')->with('ok','Doctor actualizado');
}

public function destroy($id) {
    $doctor = Doctor::findOrFail($id);
    $doctor->delete();
    return redirect()->route('doctors.index')->with('ok','Doctor eliminado');
}

    /*** === PAPELERA / RESTAURAR === ***/
    public function trashed()
    {
        $doctors = Doctor::onlyTrashed()->with('user')->paginate(20);
        return view('doctors.trashed', compact('doctors'));
    }

    public function restore($id)
    {
        $doctor = Doctor::onlyTrashed()->findOrFail($id);
        $doctor->restore();
        return redirect()->route('doctors.trashed')->with('ok','Doctor restaurado');
    }
}
