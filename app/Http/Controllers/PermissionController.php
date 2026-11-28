<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permissions = Permission::get();
        return response()->json(compact('permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(!auth()->user()->hasPermission('permissions.create')){
            abort(403, 'You do not have permission to access this page.');
        }else{
            return response()->json(['success' => true]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(!auth()->user()->hasPermission('permissions.create')){
            abort(403, 'You do not have permission to access this action.');
        }else{
            $request->validate([
                'name' => 'required|string', 
                'description' => 'nullable|string', 
                'is_active' => 'required|boolean', 
                'is_approved' => 'required|boolean', 
                'uuid' => 'required|string|uuid', 
            ]);
            $permission = Permission::create($request->all());
            return response()->json(['permission' => $permission, 'success' => true, 'message' => "Permission successfully stored to the database."]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $uuid)
    {
        $permission = Permission::where('uuid', $uuid)->first();
        return response()->json(compact('permission'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $uuid)
    {
        if(!auth()->user()->hasPermission('permissions.create')){
            abort(403, 'You do not have permission to access this page.');
        }else{
            $permission = Permission::where('uuid', $uuid)->firstOrFail();
            return response()->json(compact('permission'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        if(!auth()->user()->hasPermission('permissions.create')){
            abort(403, 'You do not have permission to access this action.');
        }else{
            $request->validate([
                'name' => 'required|string', 
                'description' => 'nullable|string', 
                'is_active' => 'required|boolean', 
                'is_approved' => 'required|boolean', 
                'uuid' => 'required|string|uuid', 
            ]);
            $permission = Permission::where('uuid', $uuid)->update($request->all());
            return response()->json(['permission' => $permission, 'success' => true, 'message' => "Permission successfully updated to the database."]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        if(!auth()->user()->hasPermission('permissions.create')){
            abort(403, 'You do not have permission to access this action.');
        }else{
            Permission::where('uuid', $uuid)->delete();
            return response()->json(['success' => true, 'message' => "Permission successfully deleted from the database."]);
        }
    }
}
