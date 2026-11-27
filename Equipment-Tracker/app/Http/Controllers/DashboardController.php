<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipment;
use App\Models\EquipmentTransaction;

class DashboardController extends Controller
{
    // Employee Dashboard
    public function user(Request $request)
    {
        $selectedCategory = $request->input('category');

        $equipmentQuery = Equipment::query();

        if ($selectedCategory) {
            $equipmentQuery->where('category', $selectedCategory);
        }

        $totalEquipment = (clone $equipmentQuery)->sum('total_quantity');

        $availableUnits = (clone $equipmentQuery)->sum('available_quantity');

        $borrowedUnits = $totalEquipment - $availableUnits;

        $equipmentCategories = Equipment::distinct('category')
            ->count('category');

        $categories = Equipment::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $equipments = (clone $equipmentQuery)
            ->orderBy('name', 'asc')
            ->get();

        // Get all currently borrowed equipment transactions
        $borrowedTransactions = EquipmentTransaction::where('status', 'borrowed')
            ->orderBy('checked_out_at', 'desc')
            ->get();

        return view('dashboards.user', compact(
            'totalEquipment',
            'availableUnits',
            'borrowedUnits',
            'equipmentCategories',
            'equipments',
            'categories',
            'selectedCategory',
            'borrowedTransactions'
        ));
    }

    // Admin Dashboard
    public function admin(Request $request)
    {
        $selectedCategory = $request->input('category');

        $equipmentQuery = Equipment::query();

        if ($selectedCategory) {
            $equipmentQuery->where('category', $selectedCategory);
        }

        $totalEquipment = (clone $equipmentQuery)->sum('total_quantity');

        $availableUnits = (clone $equipmentQuery)->sum('available_quantity');

        $borrowedUnits = $totalEquipment - $availableUnits;

        $equipmentCategories = Equipment::distinct('category')
            ->count('category');

        $categories = Equipment::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $equipments = (clone $equipmentQuery)
            ->orderBy('name', 'asc')
            ->get();

        return view('dashboards.admin', compact(
            'totalEquipment',
            'availableUnits',
            'borrowedUnits',
            'equipmentCategories',
            'equipments',
            'categories',
            'selectedCategory'
        ));
    }
}
