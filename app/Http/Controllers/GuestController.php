<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contract;
use App\Models\Equipment;
use App\Models\Invoice;
use App\Models\Manufacturer;
use App\Models\ManufacturerModel;
use App\Models\Rental;
use App\Models\User;

class GuestController extends Controller
{
    public function home()
    {
        $manufacturers = Manufacturer::get();
        $manufacturerModels = ManufacturerModel::get();
        $homeData = [
            'contracts' => [],
            'equipment' => [],
            'manufacturers' => $manufacturers,
            'manufacturerModels' => $manufacturerModels,
            'invoices' => [],
            'rentals' => [],
            'users' => [],
        ];
        return response()->json($homeData);
    }

    public function enterDemoMode()
    {
        $credentials = [
            'email' => config('app.demo_user_email', 'demo@hellofunkymountain.com'),
            'password' => config('app.demo_user_password', 'password'),
        ];
        if (auth()->attempt($credentials)) {
            $user = auth()->user();
            $token = $user->createToken('token')->plainTextToken;
            return response()->json([
                'success' => true,
                'message' => "Demo mode login successful.",
                'user' => $user,
                'token' => $token,
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => "Demo mode login failed.",
            ]); 
        }
    }


}
