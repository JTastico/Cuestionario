<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteProtocolosController extends Controller
{
    public function general()
    {
        // El admin ve los promedios de todos
        $evaluations = $this->getEvaluationsQuery()->get();
        $pdf = Pdf::loadView('pdf.evaluaciones_general', compact('evaluations'));
        return $pdf->setPaper('a4', 'landscape')->download('reporte_general_evaluaciones.pdf');
    }

    public function individual($id)
    {
        // Obtenemos los promedios del proyecto específico
        $evaluation = $this->getEvaluationsQuery()->where('programs.id', $id)->first();

        if (!$evaluation) abort(404);

        // Seguridad: Solo el dueño o el admin
        // Nota: Deberías verificar la propiedad aquí si es necesario

        $pdf = Pdf::loadView('pdf.evaluaciones_individual', compact('evaluation'));
        return $pdf->download("reporte_evaluacion_{$id}.pdf");
    }

    private function getEvaluationsQuery()
    {
        return DB::table('evaluations')
            ->join('programs', 'evaluations.program_id', '=', 'programs.id')
            ->join('questions', 'evaluations.question_id', '=', 'questions.id')
            // Usamos leftJoin para evitar que la consulta falle si falta el usuario
            ->leftJoin('users', 'evaluations.user_id', '=', 'users.id') 
            ->select(
                'programs.id',
                'programs.name as project_name',
                'users.name as evaluador_nombre', // Este es el nombre que busca la vista
                'users.id as evaluador_id',
                DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 1 THEN evaluations.score END), 2) as d1'),
                DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 2 THEN evaluations.score END), 2) as d2'),
                DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 3 THEN evaluations.score END), 2) as d3'),
                DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 4 THEN evaluations.score END), 2) as d4'),
                DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 5 THEN evaluations.score END), 2) as d5'),
                DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 6 THEN evaluations.score END), 2) as d6'),
                DB::raw('ROUND(AVG(evaluations.score), 2) as general')
            )
            ->groupBy('programs.id', 'programs.name', 'users.name', 'users.id');
    }
}