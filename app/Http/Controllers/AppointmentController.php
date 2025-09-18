<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $appointments = [
            [
                'id' => 1,
                'patient_id' => 1,
                'doctor_id' => 1,
                'appointment_date' => '2025-01-25'
            ],
            [
                'id' => 2,
                'patient_id' => 2,
                'doctor_id' => 2,
                'appointment_date' => '2025-01-25'
            ],
            [
                'id' => 3,
                'patient_id' => 3,
                'doctor_id' => 3,
                'appointment_date' => '2025-01-25'
            ],
            [
                'id' => 4,
                'patient_id' => 4,
                'doctor_id' => 4,
                'appointment_date' => '2025-01-25'
            ]
        ];

        return view('appointments', compact('appointments'));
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
