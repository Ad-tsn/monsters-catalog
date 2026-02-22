@extends('template.index')

@section('title', 'Éditer le Monstre ' . $monster->name)

@section('content')
<div class="container mx-auto pb-12">
    <div class="flex flex-wrap justify-center">
        <div class="w-full">
            <div class="bg-gray-700 p-6 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold mb-4 text-center creepster">
                    Éditer le monstre
                </h2>


                <form
                  action="{{ route('monsters.update', $monster->id)}}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6"
                >
                    @csrf
                    @method('PUT')

                    <!-- Nom -->
                    <div>
                        <label for="name" class="block mb-1">Nom</label>
                        <input
                          type="text"
                          id="name"
                          name="name"
                          class="w-full border rounded px-3 py-2 text-gray-700"
                          value="{{ old('name', $monster->name) }}"
                          required
                        />
                    </div>

                    <!-- Type de Monstre -->
                    <div>
                        <label for="type_id" class="block mb-1">Type</label>
                        <select
                          id="type_id"
                          name="type_id"
                          class="w-full border rounded px-3 py-2 text-gray-700"
                          required
                        >
                            @foreach($monsterTypes as $type)
                                <option
                                  value="{{ $type->id }}"
                                  {{ $monster->type_id == $type->id ? 'selected' : '' }}
                                >
                                  {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Boutons -->
                    <div class="flex justify-between items-center">
                        <button
                          type="submit"
                          class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                        >
                            Enregistrer
                        </button>
                        <a
                          href="{{ route('monsters.index') }}"
                          class="text-red-400 hover:text-red-500"
                        >
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
