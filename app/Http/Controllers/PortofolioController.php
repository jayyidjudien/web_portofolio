<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    public function index()
    {
        $projects = Project::all(); // Ambil semua proyek dari database
        return view('portofolio', compact('projects'));
    }
}

