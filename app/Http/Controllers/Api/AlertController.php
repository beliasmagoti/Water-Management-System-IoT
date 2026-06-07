<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AlertService;

class AlertController extends Controller
{
    public function __construct(
        private AlertService $alertService
    ) {}

    public function index()
    {
        return response()->json(
            $this->alertService->getAllAlerts()
        );
    }

    public function markAsResolved($id)
    {
        return response()->json(
            call_user_func([$this->alertService, 'markAsResolved'], $id)
        );
    }
}