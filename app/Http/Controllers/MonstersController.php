<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Monster;
use App\Models\Rarety;
use App\Models\MonsterType;


class MonstersController extends Controller
{
    public function index() {
        $monsters = Monster::latest()->take(9)->get();
        return view('monsters.index', [
            'monsters' => $monsters,
        ]);
    }


    public function show(int $id) {
        return view('monsters.show', [
            'monster' => Monster::find($id)
        ]);
    }


    public function create()
    {
        $rareties = Rarety::all();
        $monsterTypes = MonsterType::all();

        return view('monsters.create', compact('rareties', 'monsterTypes'));
    }

    public function store(Request $request)
    {
        
        $validatedData = $request->validate([
            'name' => 'required|string', 
            'type_id' => 'required|exists:monster_types,id',
        ]);
        Monster::create($validatedData);

        return redirect()->route('monsters.index');
        
    }

    public function edit(int $id)
    {
        $monster = Monster::findOrFail($id);
        $rareties = Rarety::all();
        $monsterTypes = MonsterType::all();

        return view('monsters.edit', compact('monster', 'rareties', 'monsterTypes'));
    }

    
    public function update(Request $request, Monster $monster)
    {
        $monster->update($request->validate([
            'name' => 'required|string',
            'type_id' => 'required|exists:monster_types,id',
        ]));
        return redirect()->route('monsters.index');
    }

    public function destroy(Monster $monster)
    {
        $monster->delete();
        return redirect()->route('monsters.index');
    }

}



