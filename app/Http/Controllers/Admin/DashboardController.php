<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\User;
use App\Models\Store;
use App\Models\StoreConcept;
use App\Models\CrewDivision;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();

        $totalCrew = User::where(
            'role',
            'crew'
        )->count();

        $totalStores = Store::count();

        $totalStoreConcepts = StoreConcept::count();

        $totalDivisions = CrewDivision::count();


        return view(
            'admin.dashboard',
            compact(
                'totalUsers',
                'totalCrew',
                'totalStores',
                'totalStoreConcepts',
                'totalDivisions'
            )
        );
    }
}
