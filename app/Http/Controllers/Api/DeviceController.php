<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DeviceService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class DeviceController extends Controller
{
    public function __construct(
        private DeviceService $deviceService
    ) {}

    /**
     * Display a listing of devices
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $devices = $this->deviceService->getAllDevices($perPage);
        
        return response()->json([
            'success' => true,
            'data' => $devices,
            'message' => 'Devices retrieved successfully'
        ]);
    }

    /**
     * Display the specified device
     */
    public function show(int $id): JsonResponse
    {
        try {
            $device = $this->deviceService->getDevice($id);
            
            // Optionally load with latest reading
            $deviceWithStats = $this->deviceService->getDeviceStats($id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'device' => $device,
                    'statistics' => $deviceWithStats
                ]
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Store a newly created device
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $device = $this->deviceService->createDevice($request->all());
            
            return response()->json([
                'success' => true,
                'message' => 'Device created successfully',
                'data' => $device
            ], 201);
            
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create device: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified device
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $device = $this->deviceService->updateDevice($id, $request->all());
            
            return response()->json([
                'success' => true,
                'message' => 'Device updated successfully',
                'data' => $device
            ]);
            
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Remove the specified device
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->deviceService->deleteDevice($id);
            
            return response()->json([
                'success' => true,
                'message' => 'Device deleted successfully'
            ]);
            
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete device: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get device with latest reading
     */
    public function withLatestReading(int $id): JsonResponse
    {
        try {
            $data = $this->deviceService->getDeviceWithLatestReading($id);
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
            
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Get device statistics
     */
    public function stats(int $id): JsonResponse
    {
        try {
            $stats = $this->deviceService->getDeviceStats($id);
            
            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
            
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }
}