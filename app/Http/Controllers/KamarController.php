<?php
namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate; 

class KamarController extends Controller
{
    public function index() {
        
      //Gate::authorize('kamar.index'); 
        
        $kamars = Kamar::orderBy('id', 'desc')->get();
        return view('kamar.index', compact('kamars'));
    }

    public function create() {
       
      //Gate::authorize('kamar.create');
        
        return view('kamar.create');
    }

    public function store(Request $request) {
        
      //Gate::authorize('kamar.create');

        Kamar::create($request->all());
        return redirect()->route('kamar.index');
    }

    public function destroy($id) {
        
     // Gate::authorize('kamar.delete');

        Kamar::destroy($id);
        return redirect()->route('kamar.index');
    }
}