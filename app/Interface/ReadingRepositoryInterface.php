<?php

namespace App\Interface;

interface ReadingRepositoryInterface
{
    public function create(array $data);

    public function latestByDevice(int $deviceId);

    public function getByDevice(int $deviceId);
}