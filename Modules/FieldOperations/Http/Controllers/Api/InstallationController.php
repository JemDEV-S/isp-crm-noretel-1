<?php

namespace Modules\FieldOperations\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\FieldOperations\Services\InstallationService;
use Modules\FieldOperations\Http\Requests\StoreInstallationRequest;
use Modules\FieldOperations\Http\Requests\UpdateInstallationRequest;
use Modules\FieldOperations\Http\Requests\CompleteInstallationRequest;
use Modules\FieldOperations\Http\Requests\AddEquipmentRequest;
use Modules\FieldOperations\Http\Requests\AddMaterialsRequest;
use Modules\FieldOperations\Http\Requests\UploadPhotoRequest;
use Modules\FieldOperations\Http\Resources\InstallationResource;

class InstallationController extends Controller
{
    public function __construct(
        protected InstallationService $installationService
    ) {
    }

    /**
     * Display a listing of installations
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            $filters = $request->only(['status', 'technician_id', 'date_from', 'date_to']);

            $installations = $this->installationService->getAllInstallations($perPage, $filters);

            return response()->json([
                'success' => true,
                'data' => InstallationResource::collection($installations->items()),
                'meta' => [
                    'current_page' => $installations->currentPage(),
                    'last_page' => $installations->lastPage(),
                    'per_page' => $installations->perPage(),
                    'total' => $installations->total(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las instalaciones',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created installation
     */
    public function store(StoreInstallationRequest $request): JsonResponse
    {
        try {
            $installation = $this->installationService->createInstallation($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Instalación creada exitosamente',
                'data' => new InstallationResource($installation),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la instalación',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified installation
     */
    public function show(int $id): JsonResponse
    {
        try {
            $installation = $this->installationService->getInstallationById($id);

            if (!$installation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Instalación no encontrada',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => new InstallationResource($installation),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la instalación',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified installation
     */
    public function update(UpdateInstallationRequest $request, int $id): JsonResponse
    {
        try {
            $installation = $this->installationService->updateInstallation($id, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Instalación actualizada exitosamente',
                'data' => new InstallationResource($installation),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la instalación',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified installation
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->installationService->deleteInstallation($id);

            return response()->json([
                'success' => true,
                'message' => 'Instalación eliminada exitosamente',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la instalación',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Complete installation
     */
    public function complete(CompleteInstallationRequest $request, int $id): JsonResponse
    {
        try {
            $installation = $this->installationService->completeInstallation($id, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Instalación completada exitosamente',
                'data' => new InstallationResource($installation),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al completar la instalación',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Start installation
     */
    public function start(int $id): JsonResponse
    {
        try {
            $installation = $this->installationService->startInstallation($id);

            return response()->json([
                'success' => true,
                'message' => 'Instalación iniciada exitosamente',
                'data' => new InstallationResource($installation),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al iniciar la instalación',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cancel installation
     */
    public function cancel(Request $request, int $id): JsonResponse
    {
        try {
            $reason = $request->get('reason', '');
            $installation = $this->installationService->cancelInstallation($id, $reason);

            return response()->json([
                'success' => true,
                'message' => 'Instalación cancelada exitosamente',
                'data' => new InstallationResource($installation),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cancelar la instalación',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reschedule installation
     */
    public function reschedule(Request $request, int $id): JsonResponse
    {
        try {
            $request->validate([
                'new_date' => ['required', 'date', 'after_or_equal:today'],
            ]);

            $installation = $this->installationService->rescheduleInstallation($id, $request->get('new_date'));

            return response()->json([
                'success' => true,
                'message' => 'Instalación reprogramada exitosamente',
                'data' => new InstallationResource($installation),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al reprogramar la instalación',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Add equipment to installation
     */
    public function addEquipment(AddEquipmentRequest $request, int $id): JsonResponse
    {
        try {
            $installation = $this->installationService->addEquipment($id, $request->validated()['equipment']);

            return response()->json([
                'success' => true,
                'message' => 'Equipos agregados exitosamente',
                'data' => new InstallationResource($installation),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al agregar equipos',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Add materials to installation
     */
    public function addMaterials(AddMaterialsRequest $request, int $id): JsonResponse
    {
        try {
            $installation = $this->installationService->addMaterials($id, $request->validated()['materials']);

            return response()->json([
                'success' => true,
                'message' => 'Materiales agregados exitosamente',
                'data' => new InstallationResource($installation),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al agregar materiales',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload photo to installation
     */
    public function uploadPhoto(UploadPhotoRequest $request, int $id): JsonResponse
    {
        try {
            $installation = $this->installationService->addPhoto(
                $id,
                $request->file('photo'),
                $request->get('description')
            );

            return response()->json([
                'success' => true,
                'message' => 'Foto subida exitosamente',
                'data' => new InstallationResource($installation),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al subir la foto',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get installations by technician
     */
    public function byTechnician(int $technicianId): JsonResponse
    {
        try {
            $installations = $this->installationService->getInstallationsByTechnician($technicianId);

            return response()->json([
                'success' => true,
                'data' => InstallationResource::collection($installations),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las instalaciones del técnico',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get today's installations for technician
     */
    public function todayByTechnician(int $technicianId): JsonResponse
    {
        try {
            $installations = $this->installationService->getTodayInstallationsByTechnician($technicianId);

            return response()->json([
                'success' => true,
                'data' => InstallationResource::collection($installations),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las instalaciones de hoy',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get installation statistics
     */
    public function statistics(): JsonResponse
    {
        try {
            $stats = $this->installationService->getStatistics();

            return response()->json([
                'success' => true,
                'data' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las estadísticas',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
