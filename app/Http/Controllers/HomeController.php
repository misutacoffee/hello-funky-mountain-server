<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contract;
use App\Models\Equipment;
use App\Models\Invoice;
use App\Models\Manufacturer;
use App\Models\ManufacturerModel;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Rental;
use App\Models\User;

class HomeController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $contracts = $user ? Contract::where('user_uuid', $user->uuid)->get() : [];
        $equipment = $user ?  Equipment::where('user_uuid', $user->uuid)->get() : [];
        $manufacturers = Manufacturer::get();
        $manufacturerModels = ManufacturerModel::get();
        $invoices = $user ?  Invoice::where('user_uuid', $user->uuid)->get() : [];
        $rentals = $user ?  Rental::where('user_uuid', $user->uuid)->with(['contract', 'rentalEquipment' => ['equipment'], 'invoices'])->get() : [];
        $users = User::get();
        // TO DO 
        // probably only need a count, but only bring unread or relevant messages and notifications 
        $messages = Message::where('sent_to_uuid', $user->uuid)->whereNull('deleted_date')->get();
        $notifications = Notification::where('user_uuid', $user->uuid)->whereNull('dismissed_date')->get();
        $homeData = [
            'contracts' => $contracts,
            'equipment' => $equipment,
            'manufacturers' => $manufacturers,
            'manufacturerModels' => $manufacturerModels,
            'messages' => $messages,
            'notifications' => $notifications,
            'invoices' => $invoices,
            'rentals' => $rentals,
            'users' => $users,
        ];
        return response()->json($homeData);
    }
}
