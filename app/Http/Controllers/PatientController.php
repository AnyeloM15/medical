<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::latest()->paginate(20);
        return view('patients.index', compact('patients'));
    }

    public function create(){ return view('patients.create'); }

    public function store(Request $r)
    {
        $val = $r->validate([
            'first_name' => ['required','string','max:120'],
            'last_name'  => ['required','string','max:120'],
            'dob'        => ['nullable','date'],
            'sex'        => ['nullable', Rule::in(['M','F','O'])],
            'email'      => ['nullable','email','max:200'],
            'phone'      => ['nullable','string','max:50'],
            'curp'       => ['nullable','string','max:30','unique:patients,curp'],
            'address'    => ['nullable','string'],
        ]);
        Patient::create($val);
        return redirect()->route('patients.index')->with('ok','Paciente creado');
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $r, $id)
    {
        $patient = Patient::findOrFail($id);
        $val = $r->validate([
            'first_name' => ['required','string','max:120'],
            'last_name'  => ['required','string','max:120'],
            'dob'        => ['nullable','date'],
            'sex'        => ['nullable', Rule::in(['M','F','O'])],
            'email'      => ['nullable','email','max:200'],
            'phone'      => ['nullable','string','max:50'],
            'curp'       => ['nullable','string','max:30', Rule::unique('patients','curp')->ignore($patient->id)],
            'address'    => ['nullable','string'],
        ]);
        $patient->update($val);
        return redirect()->route('patients.index')->with('ok','Paciente actualizado');
    }

    public function destroy($id)
    {
        $p = Patient::findOrFail($id);
        $p->delete();
        return redirect()->route('patients.index')->with('ok','Paciente eliminado');
    }

    // Papelera / Restaurar
    public function trashed()
    {
        $patients = Patient::onlyTrashed()->latest()->paginate(20);
        return view('patients.trashed', compact('patients'));
    }
    public function restore($id)
    {
        $p = Patient::onlyTrashed()->findOrFail($id);
        $p->restore();
        return redirect()->route('patients.trashed')->with('ok','Paciente restaurado');
    }
}
