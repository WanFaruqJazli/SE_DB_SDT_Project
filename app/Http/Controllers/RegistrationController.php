<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ParentProfile;
use App\Models\NGOAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegistrationController extends Controller
{
    // Display Parent registration form
    public function showParentForm()
    {
        return view('auth.register-parent');
    }

    // Display NGO Admin registration form
    public function showAdminForm()
    {
        return view('auth.register-admin');
    }

    private function generateParentId(): string
    {
        $lastParent = ParentProfile::where('parent_id', 'like', 'P%')
            ->orderByRaw('CAST(SUBSTRING(parent_id, 2) AS UNSIGNED) DESC')
            ->lockForUpdate()
            ->value('parent_id');

        $nextNumber = $lastParent
            ? ((int) substr($lastParent, 1)) + 1
            : 1;

        return 'P' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    private function generateAdminId(): string
    {
        $lastAdmin = NGOAdmin::where('admin_id', 'like', 'ADM%')
            ->orderByRaw('CAST(SUBSTRING(admin_id, 4) AS UNSIGNED) DESC')
            ->lockForUpdate()
            ->value('admin_id');

        $nextNumber = $lastAdmin
            ? ((int) substr($lastAdmin, 3)) + 1
            : 1;

        return 'ADM' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
    }

    // Register a new Parent account
    public function storeParent(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:user_accounts,username',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:user_accounts,u_email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'contact_no' => 'required|string|max:20',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'postcode' => 'required|string|max:10',
            'state' => 'required|string|max:100',
            'relationship_to_child' => 'required|string|max:50',
        ]);

        DB::transaction(function () use ($validated) {

            // Create Parent user account
            User::create([
                'username' => $validated['username'],
                'u_name' => $validated['name'],
                'u_email' => $validated['email'],
                'u_password' => Hash::make($validated['password']),
                'u_role' => 'parent',
                'u_acc_status' => 'active',
            ]);

            $address = implode(', ', array_filter([
                $validated['address_line1'],
                $validated['address_line2'] ?? null,
                $validated['postcode'],
                $validated['city'],
                $validated['state'],
            ]));

            // Create Parent profile
            ParentProfile::create([
                'parent_id' => $this->generateParentId(),
                'username' => $validated['username'],
                'contact_no' => $validated['contact_no'],
                'address' => $address,
                'relationship_to_child' => $validated['relationship_to_child'],
            ]);
        });

        return redirect('/')->with('success', 'Parent account registered successfully.');
    }

    // Register a new NGO Admin account
    public function storeAdmin(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:user_accounts,username',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:user_accounts,u_email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'admin_position' => 'required|string|max:100',
            'department' => 'required|string|max:100',
            'office_phone' => 'required|string|max:20',
        ]);

        DB::transaction(function () use ($validated) {

            // Create NGO Admin user account
            User::create([
                'username' => $validated['username'],
                'u_name' => $validated['name'],
                'u_email' => $validated['email'],
                'u_password' => Hash::make($validated['password']),
                'u_role' => 'ngo_admin',
                'u_acc_status' => 'active',
            ]);

            // Create NGO Admin profile
            NGOAdmin::create([
                'admin_id' => $this->generateAdminId(),
                'username' => $validated['username'],
                'admin_position' => $validated['admin_position'],
                'department' => $validated['department'],
                'office_phone' => $validated['office_phone'],
            ]);
        });

        return redirect('/')->with('success', 'NGO Admin account registered successfully.');
    }
}
