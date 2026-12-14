<?php

namespace App\Http\Controllers;

use App\Models\ParentProfile;
use App\Services\CommunicationAssistanceService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VisualIconController extends Controller
{
    public function __construct(private readonly CommunicationAssistanceService $comm) {}

    private function currentParent(): ParentProfile
    {
        $parent = $this->comm->parentFor(Auth::user());
        abort_unless($parent, 403, 'No parent profile is linked to this account.');

        return $parent;
    }

    private function rules(bool $imageRequired): array
    {
        return [
            'icon_label' => ['required', 'string', 'max:50'],
            'audio_text' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:50', 'regex:/^[\pL\pN][\pL\pN &\/\-]*$/u'],
            'image' => [
                $imageRequired ? 'required' : 'nullable',
                'file',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if ($value instanceof UploadedFile && $value->getSize() === 0) {
                        $fail('The picture cannot be empty.');
                    }
                },
                'mimes:jpg,jpeg,png',
                'mimetypes:image/jpeg,image/png',
                'max:2048',
            ],
        ];
    }

    private function messages(): array
    {
        return [
            'image.required' => 'Please choose a picture for the icon.',
            'image.uploaded' => 'The picture could not be uploaded. It may be empty or larger than 2 MB.',
            'image.mimes' => 'The picture must be a JPG or PNG image.',
            'image.mimetypes' => 'The picture must be a real JPG or PNG image and cannot be empty.',
            'image.max' => 'The picture may not be larger than 2 MB.',
            'category.regex' => 'The category may only contain letters, numbers, spaces, "&", "/" and "-".',
        ];
    }

    public function create(int $boardId)
    {
        $parent = $this->currentParent();
        $board = $this->comm->ownedBoard($parent->parent_id, $boardId);
        $categories = $this->comm->categoryOptions($board->board_id);

        return view('communication.icon_form', ['board' => $board, 'icon' => null, 'categories' => $categories]);
    }

    public function store(Request $request, int $boardId)
    {
        $parent = $this->currentParent();
        $board = $this->comm->ownedBoard($parent->parent_id, $boardId);

        $data = $request->validate($this->rules(true), $this->messages());
        $data['category'] = trim($data['category']);

        $icon = $this->comm->addCustomIcon($board, $data, $request->file('image'));

        return redirect()
            ->route('communication.boards.show', $board->board_id)
            ->with('success', 'Icon "'.$icon->icon_label.'" added to the board.');
    }

    public function edit(int $iconId)
    {
        $parent = $this->currentParent();
        $icon = $this->comm->ownedIcon($parent->parent_id, $iconId);
        abort_unless($icon->is_custom, 403, 'Default icons cannot be changed.');

        $board = $icon->board;
        $categories = $this->comm->categoryOptions($board->board_id);

        return view('communication.icon_form', compact('board', 'icon', 'categories'));
    }

    public function update(Request $request, int $iconId)
    {
        $parent = $this->currentParent();
        $icon = $this->comm->ownedIcon($parent->parent_id, $iconId);
        abort_unless($icon->is_custom, 403, 'Default icons cannot be changed.');

        $data = $request->validate($this->rules(false), $this->messages());
        $data['category'] = trim($data['category']);

        $this->comm->updateCustomIcon($icon, $data, $request->file('image'));

        return redirect()
            ->route('communication.boards.show', $icon->board_id)
            ->with('success', 'Icon "'.$icon->icon_label.'" updated.');
    }

    public function destroy(int $iconId)
    {
        $parent = $this->currentParent();
        $icon = $this->comm->ownedIcon($parent->parent_id, $iconId);
        abort_unless($icon->is_custom, 403, 'Default icons cannot be deleted.');

        $boardId = $icon->board_id;
        $label = $icon->icon_label;
        $this->comm->deleteCustomIcon($icon);

        return redirect()
            ->route('communication.boards.show', $boardId)
            ->with('success', 'Icon "'.$label.'" deleted.');
    }

    public function image(int $iconId)
    {
        $parent = $this->currentParent();
        $icon = $this->comm->ownedIcon($parent->parent_id, $iconId);

        $disk = Storage::disk(CommunicationAssistanceService::DISK);
        abort_unless($icon->is_custom && $this->comm->isManagedUpload($icon->image_path) && $disk->exists($icon->image_path), 404);

        return $disk->response($icon->image_path, null, [
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
