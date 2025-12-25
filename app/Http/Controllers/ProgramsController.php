<?php
namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Trl;
use App\Models\Crl;
use App\Models\Ocde;
use App\Models\Ods;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class ProgramsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Program::with(['trl', 'crl', 'ocde', 'ods']);

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        return Inertia::render('Programs', [
            'programs' => $query->latest()->get(),
            'trls' => Trl::all(),
            'crls' => Crl::all(),
            'ocdes' => Ocde::all(),
            'ods' => Ods::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'resolution' => 'required',
            'init_date' => 'required|date',
            'finish_date' => 'required|date',
            'designated_amount' => 'required|numeric',
            'realized_amount' => 'required|numeric',
            'status' => 'required',
            'trl_id' => 'required|exists:trls,id',
            'crl_id' => 'required|exists:crls,id',
            'ocde_id' => 'required|exists:ocdes,id',
            'ods_ids' => 'required|array',
            'principal_researcher' => 'required|string',
        ]);

        // Asignamos automáticamente el ID del usuario autenticado al crear
        $program = Auth::user()->programs()->create($validated);
        
        // Sincronizamos ODS (relación muchos a muchos)
        $program->ods()->sync($request->ods_ids);

        return redirect()->back();
    }
}
