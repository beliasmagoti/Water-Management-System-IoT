<?php

namespace App\Repositories;

use App\Models\Alert;
use App\Interface\AlertRepositoryInterface;

class AlertRepository implements AlertRepositoryInterface
{
    public function getAll()
    {
        return Alert::latest()->get();
    }

    public function create(array $data)
    {
        return Alert::create($data);
    }

    public function markAsResolved(int $id)
    {
        $alert = Alert::findOrFail($id);

        $alert->update([
            'is_resolved' => true
        ]);

        return $alert;
    }
}