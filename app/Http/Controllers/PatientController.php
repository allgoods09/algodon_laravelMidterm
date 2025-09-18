<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $patients = [
            [
                'id' => 1,
                'name' => 'Jemuel Abella',
                'age' => '20',
                'doctor_id' => 1
            ],
            [
                'id' => 2,
                'name' => 'Joe Marie Abapo',
                'age' => '20',
                'doctor_id' => 2
            ],
            [
                'id' => 3,
                'name' => 'Micheal John Alarde',
                'age' => '21',
                'doctor_id' => 3
            ],
            [
                'id' => 4,
                'name' => 'Luis Christian Chontic',
                'age' => '20',
                'doctor_id' => 4
            ]
        ];

        return view('patients', compact('patients'));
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
