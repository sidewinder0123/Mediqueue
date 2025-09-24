<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function loadRoles()
    {
        $roles = Role::all();
        return response()->json([
            'roles' => $roles
        ], 200);
    }

    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'role' => ['required'],
        ]);

        Role::create([
            'role' => $validated['role'],
        ]);

        return response()->json([
            'message' => 'Role Successfully Added.'
        ], 200);
    }

    public function updateRole(Request $request, Role $role)
{
    $validated = $request->validate([
        'role' => ['required', 'string', 'max:255'],
    ]);

    $role->update([
        'role' => $validated['role'],
    ]);

    return response()->json([
        'message' => 'Role successfully updated.'
    ], 200);
}


    public function destroyRole(Role $role)
    {
        $role->update([
            'is_deleted' => true
        ]);

        return response()->json([
            'message' => 'Role Successfully Deleted.'
        ], 200);
    }
}
