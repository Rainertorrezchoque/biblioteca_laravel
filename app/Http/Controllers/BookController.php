<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Copy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\Loggable; // Se agregó la importación de la trait

class BookController extends Controller
{
    use Loggable; // Se agregó el uso de la trait en el controlador

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Book::query()->with('publisher');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('edition', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhereHas('publisher', function ($subquery) use ($search) {
                      $subquery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $books = $query->paginate(10);

        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:100|unique:books,code',
            'isbn' => 'nullable|string|max:20',
            'title' => 'required|string|max:100',
            'publisher_name' => 'required|string|max:100',
            'edition' => 'nullable|string|max:50',
            'publication_year' => 'nullable|integer|min:1500|max:' . date('Y'),
            'category_id' => 'required|exists:categories,id',
            'total_copies' => 'required|integer|min:1', // Aseguramos que se cree al menos 1 copia
            'location' => 'nullable|string|max:50',
            'status' => 'nullable|in:0,1,2,3',
        ]);

        // Usamos una transacción para asegurar la integridad de los datos
        DB::transaction(function () use ($validated) {
            // Busca la editorial por su nombre o crea una nueva si no existe
            $publisher = Publisher::firstOrCreate([
                'name' => $validated['publisher_name']
            ]);

            // Crea el libro principal en la tabla 'books'
            $book = Book::create([
                'code' => $validated['code'],
                'isbn' => $validated['isbn'],
                'title' => $validated['title'],
                'publisher_id' => $publisher->id,
                'edition' => $validated['edition'],
                'publication_year' => $validated['publication_year'],
                'category_id' => $validated['category_id'],
                'total_copies' => $validated['total_copies'],
                'location' => $validated['location'],
                'status' => $validated['status'],
            ]);

            // Itera la cantidad de veces especificada en 'total_copies' para crear las copias
            for ($i = 1; $i <= $book->total_copies; $i++) {
                Copy::create([
                    'book_id' => $book->id,
                    // Genera un código interno único para cada copia (ej: 001-001, 001-002)
                    'internal_code' => $book->code . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'status' => 0, // 0 = disponible
                ]);
            }

            // Se agregó el registro de la actividad
            $this->logActivity(
                'creación',
                'Se ha creado el libro "' . $book->title . '" (código: ' . $book->code . ').'
            );
        });

        return redirect()->route('books.index')->with('success', 'Libro creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $book->publisher_name = $book->publisher->name;
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:100|unique:books,code,' . $id,
            'isbn' => 'nullable|string|max:20',
            'title' => 'required|string|max:100',
            'publisher_name' => 'required|string|max:100',
            'edition' => 'nullable|string|max:50',
            'publication_year' => 'nullable|integer|min:1500|max:' . date('Y'),
            'category_id' => 'required|exists:categories,id',
            'total_copies' => 'required|integer|min:0',
            'location' => 'nullable|string|max:50',
            'status' => 'nullable|in:0,1,2,3',
        ]);

        DB::transaction(function () use ($request, $id) {
            $publisher = Publisher::firstOrCreate([
                'name' => $request->input('publisher_name')
            ]);
            
            $book = Book::findOrFail($id);
            $book->update([
                'code' => $request->input('code'),
                'isbn' => $request->input('isbn'),
                'title' => $request->input('title'),
                'publisher_id' => $publisher->id,
                'edition' => $request->input('edition'),
                'publication_year' => $request->input('publication_year'),
                'category_id' => $request->input('category_id'),
                'total_copies' => $request->input('total_copies'),
                'location' => $request->input('location'),
                'status' => $request->input('status'),
            ]);

            // Se agregó el registro de la actividad
            $this->logActivity(
                'actualización',
                'Se ha actualizado el libro "' . $book->title . '" (código: ' . $book->code . ').'
            );
        });
        
        return redirect()->route('books.index')->with('success', 'Libro actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        
        // Se agregó el registro de la actividad
        $this->logActivity(
            'eliminación',
            'Se ha eliminado el libro "' . $book->title . '" (código: ' . $book->code . ').'
        );

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Libro eliminado exitosamente.');
    }
}
