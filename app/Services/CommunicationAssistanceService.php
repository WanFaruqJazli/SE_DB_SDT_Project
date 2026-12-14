<?php

namespace App\Services;

use App\Models\ChildProfile;
use App\Models\CommunicationBoard;
use App\Models\ParentProfile;
use App\Models\User;
use App\Models\VisualIcon;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CommunicationAssistanceService
{
    public const CATEGORIES = ['Food', 'Drinks', 'Toilet', 'Feelings', 'Activities', 'Daily Needs'];

    public const DISK = 'local';

    public const UPLOAD_DIR = 'communication/icons';

    public const DEFAULT_ICONS = [
        ['icon_label' => 'Eat', 'file' => 'eat.svg', 'audio_text' => 'I am hungry. I want to eat.', 'category' => 'Food'],
        ['icon_label' => 'Water', 'file' => 'water.svg', 'audio_text' => 'I want to drink water.', 'category' => 'Drinks'],
        ['icon_label' => 'Milk', 'file' => 'milk.svg', 'audio_text' => 'I want to drink milk.', 'category' => 'Drinks'],
        ['icon_label' => 'Toilet', 'file' => 'toilet.svg', 'audio_text' => 'I need to go to the toilet.', 'category' => 'Toilet'],
        ['icon_label' => 'Happy', 'file' => 'happy.svg', 'audio_text' => 'I feel happy.', 'category' => 'Feelings'],
        ['icon_label' => 'Sad', 'file' => 'sad.svg', 'audio_text' => 'I feel sad.', 'category' => 'Feelings'],
        ['icon_label' => 'Play', 'file' => 'play.svg', 'audio_text' => 'I want to play.', 'category' => 'Activities'],
        ['icon_label' => 'Sleep', 'file' => 'sleep.svg', 'audio_text' => 'I am tired. I want to sleep.', 'category' => 'Daily Needs'],
        ['icon_label' => 'Help', 'file' => 'help.svg', 'audio_text' => 'Please help me.', 'category' => 'Daily Needs'],
    ];

    public function parentFor(User $user): ?ParentProfile
    {
        return ParentProfile::where('username', $user->username)->first();
    }

    public function childrenWithBoards(string $parentId): Collection
    {
        $children = ChildProfile::where('parent_id', $parentId)->orderBy('c_name')->get();
        $boards = CommunicationBoard::whereIn('child_id', $children->pluck('child_id'))
            ->withCount('icons')
            ->get()
            ->keyBy('child_id');

        return $children->map(function ($child) use ($boards) {
            $child->setRelation('board', $boards->get($child->child_id));

            return $child;
        });
    }

    public function ownedChild(string $parentId, int $childId): ChildProfile
    {
        return ChildProfile::where('parent_id', $parentId)->where('child_id', $childId)->firstOrFail();
    }

    public function ownedBoard(string $parentId, int $boardId): CommunicationBoard
    {
        return CommunicationBoard::whereKey($boardId)
            ->whereHas('child', fn (EloquentBuilder $q) => $q->where('parent_id', $parentId))
            ->firstOrFail();
    }

    public function ownedIcon(string $parentId, int $iconId): VisualIcon
    {
        return VisualIcon::whereKey($iconId)
            ->whereHas('board.child', fn (EloquentBuilder $q) => $q->where('parent_id', $parentId))
            ->firstOrFail();
    }

    public function createBoard(ChildProfile $child, ?string $boardName = null): CommunicationBoard
    {
        if (CommunicationBoard::where('child_id', $child->child_id)->exists()) {
            throw new RuntimeException('This child already has a communication board.');
        }

        try {
            return DB::transaction(function () use ($child, $boardName) {
                $board = CommunicationBoard::create([
                    'child_id' => $child->child_id,
                    'board_name' => $boardName ?: $child->c_name."'s Daily Board",
                    'last_updated' => now(),
                ]);

                foreach (self::DEFAULT_ICONS as $icon) {
                    $board->icons()->create([
                        'admin_id' => null,
                        'icon_label' => $icon['icon_label'],
                        'image_path' => 'images/communication/defaults/'.$icon['file'],
                        'audio_text' => $icon['audio_text'],
                        'category' => $icon['category'],
                        'is_custom' => false,
                    ]);
                }

                return $board;
            });
        } catch (QueryException $e) {
            throw new RuntimeException('This child already has a communication board.', 0, $e);
        }
    }

    public function renameBoard(CommunicationBoard $board, string $name): void
    {
        $board->forceFill(['board_name' => $name, 'last_updated' => now()])->save();
    }

    protected function storeImage(UploadedFile $file, int $boardId): string
    {
        $path = $file->store(self::UPLOAD_DIR.'/board-'.$boardId, self::DISK);

        if (! $path) {
            throw new RuntimeException('The image could not be saved. Please try again.');
        }

        return $path;
    }

    public function addCustomIcon(CommunicationBoard $board, array $data, UploadedFile $image): VisualIcon
    {
        $path = $this->storeImage($image, $board->board_id);

        try {
            return DB::transaction(function () use ($board, $data, $path) {
                $icon = $board->icons()->create([
                    'admin_id' => null,
                    'icon_label' => $data['icon_label'],
                    'image_path' => $path,
                    'audio_text' => $data['audio_text'],
                    'category' => $data['category'],
                    'is_custom' => true,
                ]);
                $board->touchLastUpdated();

                return $icon;
            });
        } catch (\Throwable $e) {
            Storage::disk(self::DISK)->delete($path);

            throw $e;
        }
    }

    public function updateCustomIcon(VisualIcon $icon, array $data, ?UploadedFile $image = null): VisualIcon
    {
        $this->assertCustom($icon);

        $oldPath = $icon->image_path;
        $newPath = $image ? $this->storeImage($image, $icon->board_id) : null;

        try {
            DB::transaction(function () use ($icon, $data, $newPath) {
                $icon->fill([
                    'icon_label' => $data['icon_label'],
                    'audio_text' => $data['audio_text'],
                    'category' => $data['category'],
                ]);
                if ($newPath) {
                    $icon->image_path = $newPath;
                }
                $icon->save();
                $icon->board->touchLastUpdated();
            });
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk(self::DISK)->delete($newPath);
            }

            throw $e;
        }

        if ($newPath && $oldPath && $this->isManagedUpload($oldPath)) {
            Storage::disk(self::DISK)->delete($oldPath);
        }

        return $icon;
    }

    public function deleteCustomIcon(VisualIcon $icon): void
    {
        $this->assertCustom($icon);

        $path = $icon->image_path;
        $board = $icon->board;

        DB::transaction(function () use ($icon, $board) {
            $icon->delete();
            $board->touchLastUpdated();
        });

        if ($path && $this->isManagedUpload($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    protected function assertCustom(VisualIcon $icon): void
    {
        if (! $icon->is_custom) {
            abort(403, 'Default icons cannot be changed.');
        }
    }

    public function isManagedUpload(string $path): bool
    {
        return str_starts_with($path, self::UPLOAD_DIR.'/') && ! str_contains($path, '..');
    }

    public function categoryOptions(?int $boardId = null): array
    {
        $used = $boardId
            ? VisualIcon::where('board_id', $boardId)->distinct()->pluck('category')->filter()->all()
            : [];

        return array_values(array_unique(array_merge(self::CATEGORIES, $used)));
    }

    public function boardForChild(int $childId): ?CommunicationBoard
    {
        return CommunicationBoard::select('board_id', 'child_id', 'board_name', 'last_updated')
            ->where('child_id', $childId)
            ->first();
    }

    public function iconsOnBoard(int $boardId): Collection
    {
        return VisualIcon::select('icon_id', 'board_id', 'icon_label', 'image_path', 'category', 'is_custom')
            ->where('board_id', $boardId)
            ->orderBy('category')
            ->orderBy('icon_label')
            ->get();
    }

    public function audioText(int $iconId): ?string
    {
        return VisualIcon::whereKey($iconId)->value('audio_text');
    }

    public function iconsInCategory(int $boardId, string $category): Collection
    {
        return VisualIcon::select('icon_id', 'board_id', 'icon_label', 'image_path', 'category', 'is_custom')
            ->where('board_id', $boardId)
            ->where('category', $category)
            ->orderBy('icon_label')
            ->get();
    }

    public function customIconsForParent(string $parentId): Collection
    {
        return VisualIcon::query()
            ->join('communication_boards as b', 'b.board_id', '=', 'visual_icons.board_id')
            ->join('child_profiles as c', 'c.child_id', '=', 'b.child_id')
            ->where('c.parent_id', $parentId)
            ->where('visual_icons.is_custom', true)
            ->select('visual_icons.*', 'b.board_name', 'c.child_id', 'c.c_name')
            ->orderBy('c.c_name')
            ->orderBy('visual_icons.category')
            ->orderBy('visual_icons.icon_label')
            ->get();
    }

    public function iconCount(int $boardId): int
    {
        return VisualIcon::where('board_id', $boardId)->count();
    }

    public function customIconCountsByCategory(int $boardId): Collection
    {
        return VisualIcon::where('board_id', $boardId)
            ->where('is_custom', true)
            ->groupBy('category')
            ->orderBy('category')
            ->select('category', DB::raw('COUNT(*) as total'))
            ->pluck('total', 'category')
            ->map(fn ($n) => (int) $n);
    }

    public function boardsUpdatedWithin(int $days = 30, ?string $parentId = null): Collection
    {
        return CommunicationBoard::query()
            ->join('child_profiles as c', 'c.child_id', '=', 'communication_boards.child_id')
            ->where('communication_boards.last_updated', '>=', now()->subDays($days))
            ->when($parentId, fn ($q) => $q->where('c.parent_id', $parentId))
            ->select('communication_boards.*', 'c.c_name')
            ->orderByDesc('communication_boards.last_updated')
            ->get();
    }
}
