<?php

namespace App\Http\Controllers;

use App\Models\ParentProfile;
use App\Services\CommunicationAssistanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class CommunicationBoardController extends Controller
{
    public function __construct(private readonly CommunicationAssistanceService $comm) {}

    private function currentParent(): ParentProfile
    {
        $parent = $this->comm->parentFor(Auth::user());
        abort_unless($parent, 403, 'No parent profile is linked to this account.');

        return $parent;
    }

    public function index()
    {
        $parent = $this->currentParent();

        $children = $this->comm->childrenWithBoards($parent->parent_id);
        $recentBoards = $this->comm->boardsUpdatedWithin(30, $parent->parent_id);

        return view('communication.index', compact('parent', 'children', 'recentBoards'));
    }

    public function store(Request $request, int $childId)
    {
        $parent = $this->currentParent();
        $child = $this->comm->ownedChild($parent->parent_id, $childId);

        $validated = $request->validate([
            'board_name' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $board = $this->comm->createBoard($child, $validated['board_name'] ?? null);
        } catch (RuntimeException $e) {
            return redirect()->route('communication.index')->withErrors(['board' => $e->getMessage()]);
        }

        return redirect()
            ->route('communication.boards.show', $board->board_id)
            ->with('success', 'Communication board created for '.$child->c_name.' with '.count(CommunicationAssistanceService::DEFAULT_ICONS).' default icons.');
    }

    public function show(Request $request, int $boardId)
    {
        $parent = $this->currentParent();
        $board = $this->comm->ownedBoard($parent->parent_id, $boardId);
        $board->load('child');

        $categories = $this->comm->categoryOptions($board->board_id);
        $validated = $request->validate(['category' => ['nullable', 'string', 'max:50']]);
        $category = $validated['category'] ?? null;

        $icons = $category
            ? $this->comm->iconsInCategory($board->board_id, $category)
            : $this->comm->iconsOnBoard($board->board_id);

        $iconCount = $this->comm->iconCount($board->board_id);
        $customByCategory = $this->comm->customIconCountsByCategory($board->board_id);

        return view('communication.board', compact('parent', 'board', 'icons', 'iconCount', 'customByCategory', 'categories', 'category'));
    }

    public function update(Request $request, int $boardId)
    {
        $parent = $this->currentParent();
        $board = $this->comm->ownedBoard($parent->parent_id, $boardId);

        $validated = $request->validate([
            'board_name' => ['required', 'string', 'max:100'],
        ]);

        $this->comm->renameBoard($board, trim($validated['board_name']));

        return redirect()->route('communication.boards.show', $board->board_id)->with('success', 'Board name updated.');
    }

    public function customIcons()
    {
        $parent = $this->currentParent();
        $icons = $this->comm->customIconsForParent($parent->parent_id);

        return view('communication.custom_icons', compact('parent', 'icons'));
    }
}
