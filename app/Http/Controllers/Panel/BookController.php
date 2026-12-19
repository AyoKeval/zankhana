<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Services\CommonService;
use App\Services\FileUploadService;
use App\Services\PlagiarismService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(
        protected CommonService $commonService,
        protected FileUploadService $fileUploadService
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::paginate(10); // or with filters

        return view('panel.books.index', [
            'pageTitle' => 'Book List',
            'books' => $books,
            'publishedCount' => Book::where('is_active', true)->count(),
            'draftCount' => Book::where('is_active', false)->count(),
            'plagiarismStatuses' => PlagiarismService::statuses(),
        ]);
    }
    public function status($id, $status)
    {
        $book = Book::findOrFail($id);
        $book->is_active = $status ? 1 : 0;
        $book->save();

        return response()->json([
            'success' => true,
            'message' => 'Book status updated.',
            'is_active' => $book->is_active,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('panel.books.create', [
            'pageTitle' => 'Book Create'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $id = $request->input('id', 0);

        // Validation rules
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|in:article,volume',
            'published_at' => 'nullable|date',
            'pdf_file' => ($id == 0 ? 'required|' : 'nullable|') . 'file|mimes:pdf|max:20480',
        ]);

        // Format text fields
        $data = [
            'title' => ucwords(strtolower($request->input('title'))),
            'author' => ucwords(strtolower($request->input('author'))),
            'category' => strtolower($request->input('category')),
            'published_at' => $request->filled('published_at') ? $request->input('published_at') : now()->toDateString(),
        ];

        // Handle PDF upload via FileUploadService
        if ($request->hasFile('pdf_file') && $request->file('pdf_file')->isValid()) {
            if ($id != 0) {
                $existingBook = Book::find($id);
                $data['pdf_file'] = $this->fileUploadService->replace(
                    $request->file('pdf_file'),
                    $existingBook?->pdf_file,
                    'uploads/pdfs'
                );
            } else {
                $data['pdf_file'] = $this->fileUploadService->upload(
                    $request->file('pdf_file'),
                    'uploads/pdfs'
                );
            }
        }

        // IP Address
        $data['ip_address'] = $request->ip();

        // Insert or Update
        if ($id == 0) {
            $query = Book::create($data);
        } else {
            $query = Book::where('id', $id)->update($data);
        }

        if ($query) {
            $message = ($id == 0) ? 'Book added successfully.' : 'Book updated successfully.';

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to save book.',
        ], 500);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $book = Book::select(
            'id',
            'is_active',
            'title',
            'author',
            'category',
            'pdf_file',
            'sell_count',
            'published_at',
            'similarity_score',
            'plagiarism_status',
            'plagiarism_notes',
            'plagiarism_checked_at',
            'created_at',
            'updated_at',
            'ip_address'
        )->findOrFail($id);

        return view('panel.books.show', [
            'book' => $book,
            'plagiarismTools' => PlagiarismService::tools(),
            'plagiarismStatuses' => PlagiarismService::statuses(),
        ]);
    }

    /**
     * Save manual plagiarism screening score and verification status.
     */
    public function savePlagiarism(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'similarity_score' => 'nullable|numeric|min:0|max:100',
            'plagiarism_status' => 'required|in:pending,cleared,flagged',
            'plagiarism_notes' => 'nullable|string|max:2000',
        ]);

        $book->similarity_score = $validated['similarity_score'] !== null && $validated['similarity_score'] !== ''
            ? round((float) $validated['similarity_score'], 2)
            : null;
        $book->plagiarism_status = $validated['plagiarism_status'];
        $book->plagiarism_notes = isset($validated['plagiarism_notes']) && trim($validated['plagiarism_notes']) !== ''
            ? trim($validated['plagiarism_notes'])
            : null;
        $book->plagiarism_checked_at = now();
        $book->save();

        return response()->json([
            'success' => true,
            'message' => 'Plagiarism screening result saved.',
            'similarity_score' => $book->similarity_score,
            'plagiarism_status' => $book->plagiarism_status,
            'plagiarism_notes' => $book->plagiarism_notes,
            'checked_at' => $book->plagiarism_checked_at?->format('d M, Y - h:i A'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);

        return view('panel.books.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->is_del = 1;
        $book->save();

        return redirect('/panel/books');
    }
}
