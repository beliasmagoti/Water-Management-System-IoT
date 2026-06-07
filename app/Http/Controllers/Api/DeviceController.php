<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DeviceService;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function __construct(
        private DeviceService $deviceService
    ) {}

    public function index()
    {
        return response()->json(
            $this->deviceService->getAllDevices()
        );
    }

    public function show($id)
    {
        return response()->json(
            $this->deviceService->getDevice($id)
        );
    }

    public function store(Request $request)
    {
        $device = $this->deviceService->createDevice(
            $request->all()
        );

        return response()->json($device, 201);
    }

    public function update(Request $request, $id)
    {
        return response()->json(
            $this->deviceService->updateDevice(
                $id,
                $request->all()
            )
        );
    }

    public function destroy($id)
    {
        $this->deviceService->deleteDevice($id);

        return response()->json([
            'message' => 'Device deleted successfully'
        ]);
    }
}