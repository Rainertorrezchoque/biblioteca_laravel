<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use App\Models\Copy;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Traits\Loggable; // Se agregó la importación de la trait

class LoanController extends Controller
{
    use Loggable; // Se agregó el uso de la trait en el controlador

    /**
     * Mostrar lista de préstamos
     */
    public function index()
    {
        // Se corrigió para usar paginate() y permitir la paginación en la vista
        $loans = Loan::with(['user', 'copy.book'])->latest()->paginate(10);
        return view('loans.index', compact('loans'));
    }

    /**
     * Formulario para registrar un nuevo préstamo
     */
    public function create()
    {
        $users = User::all();
        // Solo obtener copias de libros con estado '0' (disponibles)
        $copies = Copy::where('status', 0)->with('book')->get();
        // Pasar las variables 'users' y 'copies' a la vista
        return view('loans.create', compact('users', 'copies'));
    }

    /**
     * Guardar un nuevo préstamo
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'copy_id' => 'required|exists:copies,id',
            'expected_return_date' => 'required|date|after:today',
        ]);

        $copy = Copy::findOrFail($request->copy_id);

        if ($copy->status != 0) {
            return back()->withErrors(['copy_id' => 'La copia no está disponible.']);
        }

        $loan = Loan::create([
            'user_id' => $request->user_id,
            'copy_id' => $request->copy_id,
            'loan_date' => Carbon::now(),
            'expected_return_date' => $request->expected_return_date,
            'status' => 0, // activo
            'fine_amount' => 0,
        ]);

        // Cambiar estado de la copia a prestada
        $copy->update(['status' => 1]);

        // Se agregó el registro de la actividad
        $user = User::findOrFail($request->user_id);
        $book = $copy->book;
        $this->logActivity(
            'préstamo',
            'Se registró un préstamo para el usuario "' . $user->name . '" del libro "' . $book->title . '" (Copia: ' . $copy->internal_code . ').'
        );

        return redirect()->route('loans.index')->with('success', 'Préstamo registrado correctamente.');
    }

    /**
     * Registrar devolución de un préstamo
     */
    public function returnLoan($id)
    {
        $loan = Loan::with(['copy.book', 'user'])->findOrFail($id); // Se agregó eager loading para obtener los datos necesarios

        if ($loan->status != 0) {
            return back()->withErrors(['loan' => 'Este préstamo ya fue devuelto o no está activo.']);
        }

        $loan->actual_return_date = Carbon::now();
        $loan->status = 1; // completado

        // Calcular multa si se pasó la fecha
        if ($loan->actual_return_date->gt($loan->expected_return_date)) {
            $diasRetraso = Carbon::parse($loan->actual_return_date)->diffInDays($loan->expected_return_date);
            $loan->fine_amount = $diasRetraso * 0.50; // ejemplo $0.50 por día
        }

        $loan->save();

        // Copia vuelve a estar disponible
        $loan->copy->update(['status' => 0]);

        // Se agregó el registro de la actividad
        $this->logActivity(
            'devolución',
            'Se registró la devolución del libro "' . $loan->copy->book->title . '" (Copia: ' . $loan->copy->internal_code . ') por el usuario "' . $loan->user->name . '".'
        );

        return redirect()->route('loans.index')->with('success', 'Devolución registrada correctamente.');
    }
}
