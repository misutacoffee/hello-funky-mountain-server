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
}
