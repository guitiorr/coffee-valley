<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DistributorController extends Controller
{
    public function index()
    {
        $distributors = DB::select('EXEC distributor_list');

        return view('distributors', compact('distributors'));
    }

    public function create()
    {
        return view('distributors-form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);

        $user = 'SYSTEM';

        DB::statement(
            'EXEC distributor_add ?, ?, ?, ?, ?, ?, ?',
            [
                $validated['name'],
                $validated['city'],
                $validated['state'],
                $validated['country'],
                $validated['phone'],
                $validated['email'],
                $user
            ]
        );

        return redirect()->route('distributors')->with('success', 'Distributor added successfully.');
    }

    public function edit($id)
    {
        $result = DB::select('EXEC distributor_get ?', [$id]);

        if (empty($result)) {
            abort(404, 'Distributor not found.');
        }

        $distributor = $result[0];

        return view('distributors-form', compact('distributor'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);

        $user = 'SYSTEM';

        DB::statement(
            'EXEC distributor_edit ?, ?, ?, ?, ?, ?, ?, ?',
            [
                $id,
                $validated['name'],
                $validated['city'],
                $validated['state'],
                $validated['country'],
                $validated['phone'],
                $validated['email'],
                $user
            ]
        );

        return redirect()->route('distributors')->with('success', 'Distributor updated successfully.');
    }
}
