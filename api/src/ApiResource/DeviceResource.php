<?php

declare(strict_types=1);

namespace App\ApiResource;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Link;
use ApiPlatform\Metadata\Put;
use App\Dto\PutDeviceDto;
use App\Entity\Device as DeviceEntity;
use App\Entity\User as UserEntity;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[ApiResource(
    shortName: 'Device',
    operations: [
        new Put(
            uriTemplate: '/users/{userId}/devices/{id}',
            uriVariables: [
                'userId' => new Link(
                    toProperty: 'user',
                    fromClass: UserEntity::class,
                ),
                'id' => new Link(
                    fromClass: DeviceEntity::class,
                ),
            ],
            input: PutDeviceDto::class,
            allowCreate: true,
        ),
    ],
    stateOptions: new Options(entityClass: DeviceEntity::class)
)]
#[Map(source: DeviceEntity::class)]
final class DeviceResource
{
    public int $id;
}
