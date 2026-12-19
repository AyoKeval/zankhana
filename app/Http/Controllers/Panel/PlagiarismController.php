<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Services\PlagiarismService;
use Illuminate\Http\Request;

class PlagiarismController extends Controller
{
    /**
     * Display the editorial plagiarism screening workbench & checker tools.
     */
    public function index(Request $request)
    {
        $selectedStatus = $request->query('status');
        $statuses = PlagiarismService::statuses();

        $query = Book::query();

        if ($selectedStatus && array_key_exists($selectedStatus, $statuses)) {
            $query->where('plagiarism_status', $selectedStatus);
        } else {
            $selectedStatus = null;
        }

        $books = $query
            ->orderByRaw("CASE plagiarism_status WHEN 'pending' THEN 1 WHEN 'flagged' THEN 2 ELSE 3 END")
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('panel.plagiarism.index', [
            'pageTitle' => 'Plagiarism Checker Tools',
            'tools' => PlagiarismService::tools(),
            'statuses' => $statuses,
            'selectedStatus' => $selectedStatus,
            'books' => $books,
            'pendingCount' => Book::where('plagiarism_status', 'pending')->count(),
            'clearedCount' => Book::where('plagiarism_status', 'cleared')->count(),
            'flaggedCount' => Book::where('plagiarism_status', 'flagged')->count(),
        ]);
    }
}
