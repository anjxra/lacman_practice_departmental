<?php

namespace App\Http\Controllers;

use App\Models\BloodDonation;
use Illuminate\Http\Request;

class BloodDonationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $donations = BloodDonation::latest()->paginate(10);
        return view('blood-donations.index', compact('donations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('blood-donations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'donor_name'    => 'required|string|max:255',
            'blood_type'    => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'bags_count'    => 'required|integer|min:1',
            'status'        => 'required|in:available,used,expired',
            'donation_date' => 'required|date',
            'notes'         => 'nullable|string',
        ]);

        BloodDonation::create($request->all());

        return redirect()->route('blood-donations.index')
            ->with('success', 'Blood donation record added successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BloodDonation $bloodDonation)
    {
        return view('blood-donations.edit', compact('bloodDonation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BloodDonation $bloodDonation)
    {
        $request->validate([
            'donor_name'    => 'required|string|max:255',
            'blood_type'    => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'bags_count'    => 'required|integer|min:1',
            'status'        => 'required|in:available,used,expired',
            'donation_date' => 'required|date',
            'notes'         => 'nullable|string',
        ]);

        $bloodDonation->update($request->all());

        return redirect()->route('blood-donations.index')
            ->with('success', 'Blood donation record updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BloodDonation $bloodDonation)
    {
        $bloodDonation->delete();

        return redirect()->route('blood-donations.index')
            ->with('success', 'Blood donation record deleted successfully!');
    }
}
