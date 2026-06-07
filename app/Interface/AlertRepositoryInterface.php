<?php

namespace App\Interface;

interface AlertRepositoryInterface
{
    public function getAll();

    public function create(array $data);

    public function markAsResolved(int $id);
}