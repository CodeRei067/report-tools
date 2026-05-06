<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use Illuminate\Http\Request;

class KeluhanController extends Controller
{
    
    public function index()
    {
        $data = Keluhan::latest()->get();
        return view('index', compact('data'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        
        $request->validate([
        'keluhan',
        'pelapor',
        'why'
    ]);
     
     Keluhan::fcreate($request->all());
     return redirect()->route('lapor');
    }

    public function show(Keluhan $keluhan)
    {
        $keluhan = Keluhan::latest()->paginate(3);
        return view('lapor', compact('keluhan'));
    }

    public function edit(Keluhan $keluhan)
    {
        return view('edit', compact('keluhan'));
    }

    public function update(Request $request, Keluhan $keluhan)
    {
        $keluhan->update($request->all());
        return redirect()->route('keluhan.index');
    }

    public function detail($id)
    {
        $keluhan = Keluhan::findOrFail($id);
        return view('detail', compact('keluhan'));
    }

    public function destroy(Keluhan $keluhan)
    {
        $keluhan->delete();
        return redirect()->route('lapor')->with('success', 'Keluhan Telah Diakhiri');

    }
    
}
