<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\EditorialBoard;
use Illuminate\Http\Request;

class EditorialBoardController extends Controller
{
    public const BOARD_TYPES = [
        'editorial' => 'Editorial Board',
        'overseas' => 'Overseas Board',
        'advisory' => 'Advisory Board',
        'review' => 'Review Committee',
        'other' => 'Other Experts',
    ];

    /**
     * Display a listing of editorial board members.
     */
    public function index(Request $request)
    {
        $selectedType = $request->query('board_type');

        $query = EditorialBoard::query()->orderByDesc('id');

        if ($selectedType && array_key_exists($selectedType, self::BOARD_TYPES)) {
            $query->where('board_type', $selectedType);
        } else {
            $selectedType = null;
        }

        $members = $query->paginate(15)->withQueryString();

        return view('panel.board.index', [
            'pageTitle' => 'Editorial Board Members',
            'members' => $members,
            'boardTypes' => self::BOARD_TYPES,
            'selectedType' => $selectedType,
            'totalCount' => EditorialBoard::count(),
            'activeCount' => EditorialBoard::where('is_active', true)->count(),
            'inactiveCount' => EditorialBoard::where('is_active', false)->count(),
        ]);
    }

    /**
     * Toggle active status of a board member.
     */
    public function status($id, $status)
    {
        $member = EditorialBoard::findOrFail($id);
        $member->is_active = $status ? 1 : 0;
        $member->save();

        return response()->json([
            'success' => true,
            'message' => 'Board member status updated.',
            'is_active' => $member->is_active,
        ]);
    }

    /**
     * Show the form for creating a new board member.
     */
    public function create()
    {
        return view('panel.board.create', [
            'pageTitle' => 'Add Board Member',
            'boardTypes' => self::BOARD_TYPES,
        ]);
    }

    /**
     * Store a newly created or updated board member in storage.
     */
    public function store(Request $request)
    {
        $id = (int) $request->input('id', 0);

        $validated = $request->validate([
            'name' => 'required|string|max:40',
            'board_type' => 'required|in:editorial,overseas,advisory,review,other',
            'designation' => 'required|string|max:40',
            'institution' => 'required|string|max:100',
            'university' => 'nullable|string|max:100',
            'expertise' => 'nullable|string|max:80',
            'email' => 'nullable|email|max:40',
            'address' => 'nullable|string|max:200',
            'google_scholar' => 'nullable|string|max:400',
            'researchgate' => 'nullable|string|max:100',
            'scopus_id' => 'nullable|string|max:40',
            'other' => 'nullable|string|max:400',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'name' => trim($validated['name']),
            'board_type' => $validated['board_type'],
            'designation' => trim($validated['designation']),
            'institution' => trim($validated['institution']),
            'university' => $this->nullableTrim($validated['university'] ?? null),
            'expertise' => $this->nullableTrim($validated['expertise'] ?? null),
            'email' => $this->nullableTrim($validated['email'] ?? null),
            'address' => $this->nullableTrim($validated['address'] ?? null),
            'google_scholar' => $this->nullableTrim($validated['google_scholar'] ?? null),
            'researchgate' => $this->nullableTrim($validated['researchgate'] ?? null),
            'scopus_id' => $this->nullableTrim($validated['scopus_id'] ?? null),
            'other' => $this->nullableTrim($validated['other'] ?? null),
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($id === 0) {
            $data['is_del'] = 0;
            $saved = EditorialBoard::create($data);
        } else {
            $member = EditorialBoard::findOrFail($id);
            $saved = $member->update($data);
        }

        if ($saved) {
            return response()->json([
                'success' => true,
                'message' => $id === 0
                    ? 'Editorial board member added successfully.'
                    : 'Editorial board member updated successfully.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to save editorial board member.',
        ], 500);
    }

    /**
     * Display the specified board member.
     */
    public function show($id)
    {
        $member = EditorialBoard::findOrFail($id);

        return view('panel.board.show', [
            'pageTitle' => $member->name,
            'member' => $member,
            'boardTypes' => self::BOARD_TYPES,
        ]);
    }

    /**
     * Show the form for editing the specified board member.
     */
    public function edit($id)
    {
        $member = EditorialBoard::findOrFail($id);

        return view('panel.board.edit', [
            'pageTitle' => 'Edit Board Member',
            'member' => $member,
            'boardTypes' => self::BOARD_TYPES,
        ]);
    }

    /**
     * Soft-delete the specified board member.
     */
    public function destroy(string $id)
    {
        $member = EditorialBoard::findOrFail($id);
        $member->is_del = 1;
        $member->save();

        return redirect()->route('panel.board');
    }

    private function nullableTrim(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
