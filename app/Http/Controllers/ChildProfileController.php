<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChildProfileRequest;
use App\Http\Requests\UpdateChildProfileRequest;
use App\Models\ChildProfile;
use Illuminate\Support\Facades\Auth;

class ChildProfileController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $children = $user->is_admin
            ? ChildProfile::all()
            : $user->parentProfile()->firstOrFail()->children;

        return view('children.index', compact('children'));
    }

    public function create()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user->u_role === 'parent', 403);

        return view('children.create');
    }

    public function store(StoreChildProfileRequest $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $parent = $user->parentProfile()->firstOrFail();

        ChildProfile::create([
            ...$request->validated(),
            'parent_id' => $parent->parent_id,
        ]);

        return redirect()
            ->route('children.index')
            ->with('status', 'Child profile registered successfully.');
    }

    public function show($id)
    {
        $child = ChildProfile::findOrFail($id);
        $this->authorize('access', $child);

        return view('children.show', compact('child'));
    }

    public function edit($id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user->u_role === 'parent', 403);

        $child = ChildProfile::findOrFail($id);
        $this->authorize('access', $child);

        return view('children.edit', compact('child'));
    }

    public function update(UpdateChildProfileRequest $request, $id)
    {
        $child = ChildProfile::findOrFail($id);
        $this->authorize('access', $child);

        $child->update($request->validated());

        return redirect()
            ->route('children.show', $child->child_id)
            ->with('status', 'Child profile updated successfully.');
    }
}