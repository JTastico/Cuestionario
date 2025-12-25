<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReporteController extends Controller
{
    // 1. Reporte de todos los proyectos juntos
    public function reporteGeneral()
    {
        // El admin ve TODO
        $proyectos = Program::with(['trl', 'crl', 'ocde', 'user'])->get();
        
        $pdf = Pdf::loadView('pdf.general', compact('proyectos'));
        return $pdf->download('reporte_general_proyectos.pdf');
    }

    // 2. Reporte de cada proyecto individual
    public function reporteIndividual($id)
    {
        try {
            $proyecto = Program::with(['trl', 'crl', 'ocde', 'ods', 'user'])->findOrFail($id);
            
            // Verificación extra de seguridad antes de generar el PDF
            if (Auth::user()->role !== 'admin' && $proyecto->user_id !== Auth::id()) {
                abort(403, 'No tienes permiso para ver este reporte.');
            }

            $pdf = Pdf::loadView('pdf.individual', compact('proyecto'));
            return $pdf->download("reporte_{$proyecto->resolution}.pdf");
            
        } catch (\Exception $e) {
            return back()->with('error', 'Error al generar el PDF: ' . $e->getMessage());
        }
    }
}