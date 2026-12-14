<?php

namespace App\Http\Controllers;

use App\Models\ChildProfile;
use App\Models\ParentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChildProfileController extends Controller
{
    private function getParentProfile()
    {
        return ParentProfile::where(
            'username',
            Auth::user()->username
        )->firstOrFail();
    }

    // Display child profiles based on user role
    public function index()
    {
        if (Auth::user()->u_role === 'ngo_admin') {
            $children = ChildProfile::all();
        } else {
            $parent = $this->getParentProfile();

            $children = ChildProfile::where(
                'parent_id',
                $parent->parent_id
            )->get();
        }

        return view('children.index', compact('children'));
    }

    // Display the child registration form (Parent only)
    public function create()
    {
        abort_unless(Auth::user()->u_role === 'parent', 403);

        return view('children.create');
    }

    // Store a new child profile (Parent only)
    public function store(Request $request)
    {
        abort_unless(Auth::user()->u_role === 'parent', 403);

        $validated = $request->validate([
            'c_name' => 'required|string|max:100',
            'date_of_birth' => 'required|date|before_or_equal:today',
            'ic_num' => 'required|string|max:20|unique:child_profiles,ic_num',
            'gender' => 'required|in:Male,Female',
            'medical_history' => 'nullable|string',
        ]);

        $parent = $this->getParentProfile();

        $validated['parent_id'] = $parent->parent_id;

        ChildProfile::create($validated);

        return redirect()
            ->route('children.index')
            ->with('status', 'Child profile registered successfully.');
    }

    // Display a specific child profile
    public function show($id)
    {
        if (Auth::user()->u_role === 'ngo_admin') {
            // NGO Admin can view any child profile
            $child = ChildProfile::findOrFail($id);
        } else {
            // Parent can only view their own child profile
            $child = $this->getParentProfile()
                ->children()
                ->findOrFail($id);
        }

        return view('children.show', compact('child'));
    }

    // Display the child update form (Parent only)
    public function edit($id)
    {
        abort_unless(Auth::user()->u_role === 'parent', 403);

        $child = $this->getParentProfile()
            ->children()
            ->findOrFail($id);

        return view('children.edit', compact('child'));
    }

    // Update an existing child profile (Parent only)
    public function update(Request $request, $id)
    {
        abort_unless(Auth::user()->u_role === 'parent', 403);

        $child = $this->getParentProfile()
            ->children()
            ->findOrFail($id);

        $validated = $request->validate([
            'c_name' => 'required|string|max:100',
            'date_of_birth' => 'required|date|before_or_equal:today',
            'ic_num' => 'required|string|max:20|unique:child_profiles,ic_num,' . $child->child_id . ',child_id',
            'gender' => 'required|in:Male,Female',
            'medical_history' => 'nullable|string',
        ]);

        $child->update($validated);

        return redirect()
            ->route('children.show', $child->child_id)
            ->with('status', 'Child profile updated successfully.');
    }
}
