<?php

namespace App\Services;

class HashService
{
    public function hash(array $data): string
    {
        $serializedData = json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
        return hash('sha256', $serializedData);
    }
}
