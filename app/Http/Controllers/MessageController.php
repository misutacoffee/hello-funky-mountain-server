<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $messages = Message::where('sent_to_uuid', $user->uuid)->with('sentBy', 'sentTo')->get();
        return response()->json(compact('messages'));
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
        $message = Message::where('user_uuid', $user->uuid)->orWhere('sent_to_uuid', $user->uuid)->with('sentBy', 'sentTo')->first();
        return response()->json(compact('message'));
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        Message::where('uuid', $uuid)->delete();
        return response()->json(['success' => true, 'message' => "Message successfully deleted from the database."]);
    }
}
