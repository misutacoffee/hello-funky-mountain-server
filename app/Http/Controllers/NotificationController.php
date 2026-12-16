<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $notifications = Notification::where('user_uuid', $user->uuid)->whereNull('dismissed_date')->get();
        return response()->json(compact('notifications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $uuid)
    {
        $user = $request->user();
        $notification = Notification::where([['uuid', $uuid], ['user_uuid', $user->uuid]])->first();
        return response()->json(compact('notification'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $uuid)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $uuid)
    {
        $request->validate([
            'url' => 'nullable|string', 
            'title' => 'nullable|string', 
            'description' => 'nullable|string', 
            'read_date' => 'nullable|string', 
            'dismissed_date' => 'nullable|string', 
            'is_read' => 'nullable|boolean', 
            'user_uuid' => 'required|uuid', 
            'uuid' => 'required|uuid', 
        ]);
        $notification = Notification::where('uuid', $uuid)->update($request->all());
        return response()->json(['notification' => $notification, 'success' => true, 'message' => "Notification successfully updated to the database."]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        //
    }

    public function dismissAll(Request $request)
    {
        $user = $request->user();
        Notification::where('user_uuid', $user->uuid)->whereNull('dismissed_date')->update(['dismissed_date' => now()]);
        return response()->json(['success' => true, 'message' => "All notifications have been successfully dismissed."]);
    }

}
