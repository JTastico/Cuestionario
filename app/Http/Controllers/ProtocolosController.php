<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Question;
use App\Models\Section;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProtocolosController extends Controller
{
    /**
     * Lista las evaluaciones con sus promedios calculados por dimensión.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Iniciamos la consulta base
        $query = DB::table('evaluations')
            ->join('programs', 'evaluations.program_id', '=', 'programs.id')
            ->join('questions', 'evaluations.question_id', '=', 'questions.id')
            ->join('users', 'evaluations.user_id', '=', 'users.id') // Unimos con users para obtener el nombre
            ->select(
                'programs.id',
                'programs.name as project_name',
                'users.name as user_name', // Enviamos el nombre del evaluador
                DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 1 THEN evaluations.score END), 2) as d1'),
                DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 2 THEN evaluations.score END), 2) as d2'),
                DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 3 THEN evaluations.score END), 2) as d3'),
                DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 4 THEN evaluations.score END), 2) as d4'),
                DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 5 THEN evaluations.score END), 2) as d5'),
                DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 6 THEN evaluations.score END), 2) as d6'),
                DB::raw('ROUND(AVG(evaluations.score), 2) as general')
            );

        // SEGURIDAD: Filtro por rol
        if ($user->role !== 'admin') {
            $query->where('evaluations.user_id', $user->id);
        }

        $evaluations = $query->groupBy('programs.id', 'programs.name', 'users.name')
            ->get();

        return Inertia::render('Protocolos', [
            'evaluations' => $evaluations
        ]);
    }

    public function create()
    {
        // El admin puede ver todos los programas, el usuario solo los suyos para evaluar
        $programsQuery = Program::query();
        if (Auth::user()->role !== 'admin') {
            $programsQuery->where('user_id', Auth::id());
        }

        return Inertia::render('NuevoProtocolo', [
            'programs' => $programsQuery->get(),
            'questions' => Question::orderBy('id', 'asc')->get(),
            'sections' => Section::orderBy('id', 'asc')->get(),
        ]);
    }

    /**
     * Guarda o actualiza las respuestas del protocolo.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'answers'    => 'required|array|min:1', 
            'answers.*'  => 'required|integer|min:1|max:7',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $userId = Auth::id();
                $programId = $validated['program_id'];

                foreach ($validated['answers'] as $questionId => $score) {
                    DB::table('evaluations')->updateOrInsert(
                        [
                            'program_id'  => $programId,
                            'question_id' => $questionId,
                            'user_id'     => $userId, // Mantenemos el usuario en la llave para permitir múltiples evaluadores por proyecto si se desea
                        ],
                        [
                            'score'      => $score,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );
                }
            });

            return redirect()->route('protocolos.index')->with('message', 'Evaluación guardada exitosamente.');

        } catch (\Exception $e) {
            Log::error("Error al guardar protocolo: " . $e->getMessage());
            return back()->withErrors(['error' => 'Error interno: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        // Seguridad: Solo el dueño o el admin pueden borrar
        $query = DB::table('evaluations')->where('program_id', $id);
        
        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $query->delete();
        return redirect()->route('protocolos.index')->with('message', 'Evaluación eliminada.');
    }
}