<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::with('users', 'permissions')->get();
        return response()->json(compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(!auth()->user()->hasPermission('roles.create')){
            abort(403, 'You do not have permission to access this page.');
        }else{
            $permissions = Permission::get();
            return response()->json(compact('permissions'));
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(!auth()->user()->hasPermission('roles.create')){
            abort(403, 'You do not have permission to access this action.');
        }else{
            $request->validate([
                'name' => 'required|string', 
                'description' => 'nullable|string', 
                'is_active' => 'required|boolean', 
                'is_approved' => 'required|boolean', 
                'uuid' => 'required|string|uuid', 
                'permission_uuids' => 'nullable|array', 
            ]);
            $role = Role::create($request->except('permission_uuids'));
            $role->permissions()->sync($request['permission_uuids']);
            return response()->json(['role' => $role, 'success' => true, 'message' => "Role successfully stored to the database."]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $uuid)
    {
        $role = Role::where('uuid', $uuid)->with('users', 'permissions')->first();
        return response()->json(compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $uuid)
    {
        if(!auth()->user()->hasPermission('roles.create')){
            abort(403, 'You do not have permission to access this page.');
        }else{
            $role = Role::where('uuid', $uuid)->with('permissions')->firstOrFail();
            $permissions = Permission::get();
            return response()->json(compact('permissions', 'role'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        if(!auth()->user()->hasPermission('roles.create')){
            abort(403, 'You do not have permission to access this action.');
        }else{
            $validated = $request->validate([
                'name' => 'required|string', 
                'description' => 'nullable|string', 
                'is_active' => 'required|boolean', 
                'is_approved' => 'required|boolean', 
                'uuid' => 'required|string|uuid', 
                'permission_uuids' => 'nullable|array', 
            ]);
            $role = Role::where('uuid', $uuid)->firstOrFail();
            $role->update($request->except('permission_uuids'));
            $role->permissions()->sync($request['permission_uuids']);
            return response()->json(['role' => $role, 'success' => true, 'message' => "Role successfully updated to the database."]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        if(!auth()->user()->hasPermission('roles.create')){
            abort(403, 'You do not have permission to access this action.');
        }else{
            Role::where('uuid', $uuid)->delete();
            return response()->json(['success' => true, 'message' => "Role successfully deleted from the database."]);
        }
    }
}
