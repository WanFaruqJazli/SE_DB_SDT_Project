<?php

namespace App\Http\Controllers;

use App\Models\ParentProfile;
use App\Services\CommunicationAssistanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChildCommunicationController extends Controller
{
    public function __construct(private readonly CommunicationAssistanceService $comm) {}

    private function currentParent(): ParentProfile
    {
        $parent = $this->comm->parentFor(Auth::user());
        abort_unless($parent, 403, 'No parent profile is linked to this account.');

        return $parent;
    }

    public function select()
    {
        $parent = $this->currentParent();
        $children = $this->comm->childrenWithBoards($parent->parent_id)->filter(fn ($c) => $c->board);

        if ($children->count() === 1) {
            return redirect()->route('communication.child.board', $children->first()->child_id);
        }

        return view('communication.child.select', compact('children'));
    }

    public function board(Request $request, int $childId)
    {
        $parent = $this->currentParent();
        $child = $this->comm->ownedChild($parent->parent_id, $childId);

        $board = $this->comm->boardForChild($child->child_id);
        abort_unless($board, 404, 'This child does not have a communication board yet.');

        $allIcons = $this->comm->iconsOnBoard($board->board_id);
        $categories = $allIcons->pluck('category')->filter()->unique()->values();

        $category = $request->query('category');
        $category = is_string($category) && $categories->contains($category) ? $category : null;

        $icons = $category ? $this->comm->iconsInCategory($board->board_id, $category) : $allIcons;

        return view('communication.child.board', compact('child', 'board', 'icons', 'categories', 'category'));
    }

    public function speak(int $iconId)
    {
        $parent = $this->currentParent();
        $icon = $this->comm->ownedIcon($parent->parent_id, $iconId);

        return response()->json([
            'icon_id' => $icon->icon_id,
            'icon_label' => $icon->icon_label,
            'audio_text' => $this->comm->audioText($icon->icon_id),
        ]);
    }
}
