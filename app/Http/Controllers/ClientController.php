<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClientController extends Controller
{
    public function index(){
        $clients = Client::all();
        return Inertia::render('Clients/Index',compact('clients'));
    }
    public function create(){
        return Inertia::render('Clients/Create');
    }

    public function store(Request $request){
          $validated = $request->validate([
            'DNI' => 'required|string|max:255|unique:clients,DNI',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        Client::create($validated);
        return redirect()->route('clients.index');
    }
}
