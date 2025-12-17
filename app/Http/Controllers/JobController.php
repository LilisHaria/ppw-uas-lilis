<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy as Job;
use App\Imports\JobsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $jobs = Job::paginate(10);

        return view('jobs.index', compact('jobs', 'search'));
    }

    public function create()
    {
        return view('jobs.create');
    }

    public function edit()
    {
        return view('jobs.edit');
    }

    public function show()
    {
        return view('jobs.show');
    }

    public function adminIndex()
    {
        return "Halaman Admin - Kelola Lowongan Kerja";
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'company'     => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'description' => 'required|string',
            'salary'      => 'nullable|numeric',
            'logo'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        Job::create([
            'title'       => $request->input('title'),
            'company'     => $request->input('company'),
            'location'    => $request->input('location'),
            'description' => $request->input('description'),
            'salary'      => $request->input('salary'),
            'logo'        => $logoPath
        ]);

        return redirect()->route('jobs.index')->with('success', 'Lowongan berhasil ditambahkan');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,csv']);
        Excel::import(new JobsImport, $request->file('file'));
        return back()->with('success', 'Data lowongan berhasil diimport');
    }
}
