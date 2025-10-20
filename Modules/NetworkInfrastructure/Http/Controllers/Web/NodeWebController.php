<?php

namespace Modules\NetworkInfrastructure\Http\Controllers\Web;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\NetworkInfrastructure\Services\NodeService;

class NodeWebController extends Controller
{
    protected NodeService $nodeService;

    public function __construct(NodeService $nodeService)
    {
        $this->nodeService = $nodeService;
    }

    public function index()
    {
        $nodes = $this->nodeService->getAllNodes();
        return view('networkinfrastructure::nodes.index', compact('nodes'));
    }

    public function create()
    {
        return view('networkinfrastructure::nodes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'coordinates' => 'nullable|string',
            'total_capacity' => 'required|integer|min:0',
            'used_capacity' => 'nullable|integer|min:0',
            'status' => 'nullable|in:active,inactive,maintenance,failed',
            'connection_type' => 'nullable|string',
            'node_type' => 'required|string',
            'technical_configuration' => 'nullable|string'
        ]);

        $this->nodeService->createNode($validated);

        return redirect()->route('network-infrastructure.nodes.index')
            ->with('success', 'Nodo creado exitosamente');
    }

    public function show($id)
    {
        $node = $this->nodeService->getNodeById($id);
        if (!$node) {
            return redirect()->route('network-infrastructure.nodes.index')
                ->with('error', 'Nodo no encontrado');
        }
        return view('networkinfrastructure::nodes.show', compact('node'));
    }

    public function edit($id)
    {
        $node = $this->nodeService->getNodeById($id);
        if (!$node) {
            return redirect()->route('network-infrastructure.nodes.index')
                ->with('error', 'Nodo no encontrado');
        }
        return view('networkinfrastructure::nodes.edit', compact('node'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'location' => 'sometimes|string|max:255',
            'coordinates' => 'nullable|string',
            'total_capacity' => 'sometimes|integer|min:0',
            'used_capacity' => 'sometimes|integer|min:0',
            'status' => 'sometimes|in:active,inactive,maintenance,failed',
            'connection_type' => 'nullable|string',
            'node_type' => 'sometimes|string',
            'technical_configuration' => 'nullable|string'
        ]);

        $updated = $this->nodeService->updateNode($id, $validated);

        if (!$updated) {
            return redirect()->route('network-infrastructure.nodes.index')
                ->with('error', 'Nodo no encontrado');
        }

        return redirect()->route('network-infrastructure.nodes.index')
            ->with('success', 'Nodo actualizado exitosamente');
    }

    public function destroy($id)
    {
        $deleted = $this->nodeService->deleteNode($id);

        if (!$deleted) {
            return redirect()->route('network-infrastructure.nodes.index')
                ->with('error', 'Nodo no encontrado');
        }

        return redirect()->route('network-infrastructure.nodes.index')
            ->with('success', 'Nodo eliminado exitosamente');
    }
}
