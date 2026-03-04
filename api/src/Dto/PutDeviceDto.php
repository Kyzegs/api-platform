<?php

declare(strict_types=1);

namespace App\Dto;

use Symfony\Component\ObjectMapper\Attribute\Map;
use App\Entity\Device as DeviceEntity;

#[Map(target: DeviceEntity::class)]
final class PutDeviceDto
{
}
