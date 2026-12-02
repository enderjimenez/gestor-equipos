<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUpdateEquipoRequest;
use App\Models\Equipo;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Equipo::class);

        $q = trim((string) $request->query('q', ''));

        $equipos = Equipo::query()
            ->when($q, function ($query) use ($q) {
                $query->where('nombre', 'like', "%{$q}%")
                    ->orWhere('codigo', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('equipos.index', compact('equipos', 'q'));
    }

    public function create()
    {
        $this->authorize('create', Equipo::class);

        $equipo = new Equipo();

        return view('equipos.create', compact('equipo'));
    }

    public function store(StoreUpdateEquipoRequest $request)
    {
        $this->authorize('create', Equipo::class);

        Equipo::create($request->validated());

        return redirect()
            ->route('equipos.index')
            ->with('ok', 'Equipo creado correctamente.');
    }

    public function show(Equipo $equipo)
    {
        abort(404);
    }

    public function edit(Equipo $equipo)
    {
        $this->authorize('update', $equipo);

        return view('equipos.edit', compact('equipo'));
    }

    public function update(StoreUpdateEquipoRequest $request, Equipo $equipo)
    {
        $this->authorize('update', $equipo);

        $equipo->update($request->validated());

        return redirect()
            ->route('equipos.index')
            ->with('ok', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        $this->authorize('delete', $equipo);

        $equipo->delete();

        return redirect()
            ->route('equipos.index')
            ->with('ok', 'Equipo eliminado correctamente.');
    }
}