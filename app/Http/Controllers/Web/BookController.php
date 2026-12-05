<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::where('is_active', 1);

        $selectedYear = $request->query('year');
        $selectedMonth = $request->query('month');
        $selectedVolume = $request->query('volume');
        $selectedIssue = $request->query('issue');

        if ($selectedYear) {
            $query->whereYear('published_at', (int) $selectedYear);
        } elseif ($selectedVolume) {
            $year = 2011 + (int) $selectedVolume;
            if ((int) $selectedVolume === 1) {
                $query->where(function ($q) use ($year) {
                    $q->whereYear('published_at', $year)
                        ->orWhereYear('published_at', '<', $year);
                });
            } else {
                $query->whereYear('published_at', $year);
            }
        }

        if ($selectedMonth) {
            $query->whereMonth('published_at', (int) $selectedMonth);
        } elseif ($selectedIssue) {
            $query->whereMonth('published_at', (int) $selectedIssue);
        }

        $books = $query->orderBy('published_at', 'desc')
            ->orderBy('title', 'asc')
            ->get();

        return view('web.books', [
            'books' => $books,
            'pageTitle' => 'Research Archive & Download',
            'selectedYear' => $selectedYear,
            'selectedMonth' => $selectedMonth,
            'selectedVolume' => $selectedVolume,
            'selectedIssue' => $selectedIssue,
            'totalAllBooks' => Book::where('is_active', 1)->count(),
        ]);
    }

    public function show($title)
    {
        $title = urldecode($title);

        $book = Book::where('title', $title)->first();

        if (!$book) {
            abort(404);
        }

        return view('web.details', [
            'book' => $book,
            'pageTitle' => 'Book Details'
        ]);
    }

    public function count($id)
    {
        if (!$id) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid book ID'
            ]);
        }

        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found'
            ]);
        }

        $book->increment('sell_count');

        return response()->json([
            'success' => true,
            'message' => 'Sell count updated'
        ]);
    }
}