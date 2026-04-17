<?php declare(strict_types=1);

/*
 * Copyright (c) Digital Claim Solutions B.V.- All rights reserved
 * Unauthorized copying of this file, via any medium is strictly prohibited
 * Proprietary and confidential
 */

namespace App\Entity;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use App\Repository\ClaimRepository;
use App\State\ClaimProcessor;
use App\State\ClaimProvider;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: ClaimRepository::class)]
#[ApiResource(
    shortName: 'Claim',
    operations: [
        new Post(),
        new Get(),
        new GetCollection(),
    ],
    inputFormats: [
        'json' => [
            'application/json',
            'application/ld+json',
        ],
    ],
    normalizationContext: [
        'skip_null_values' => false,
        'groups' => ['claim:public:read'],
        'enable_max_depth' => true,
    ],
    provider: ClaimProvider::class,
    processor: ClaimProcessor::class,
)]
class Claim
{
    #[ORM\Id]
    #[ORM\Column]
    #[ApiProperty(identifier: true)]
    private string $id;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $summary = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->id = Uuid::v4()->toString();
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getSummary(): ?string
    {
        return $this->summary;
    }

    public function setSummary(?string $summary): static
    {
        $this->summary = $summary;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
