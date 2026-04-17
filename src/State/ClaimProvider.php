<?php declare(strict_types=1);

/*
 * Copyright (c) Digital Claim Solutions B.V.- All rights reserved
 * Unauthorized copying of this file, via any medium is strictly prohibited
 * Proprietary and confidential
 */

namespace App\State;

use ApiPlatform\Doctrine\Orm\Paginator;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Post;
use ApiPlatform\State\ProviderInterface;
use App\Entity\Claim;
use App\Repository\ClaimRepository;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;

/**
 * @implements ProviderInterface<Claim>
 */
class ClaimProvider implements ProviderInterface
{
    public function __construct(
        private readonly ClaimRepository $claimRepository,
    ) {}

    #[\Override]
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): Claim|Paginator|null
    {
        if ($operation instanceof Get) {
            return $this->getClaim($uriVariables);
        }

        if ($operation instanceof GetCollection) {
            return $this->getClaims($context);
        }

        if ($operation instanceof Post) {
            return null;
        }

        throw new MethodNotAllowedException(['GET', 'POST']);
    }

    /**
     * @param array<string, mixed> $uriVariables
     */
    private function getClaim(array $uriVariables = []): ?Claim
    {
        if (!\array_key_exists('id', $uriVariables)) {
            return null;
        }

        return $this->claimRepository->findOneBy([
            'id' => $uriVariables['id'],
        ]);
    }

    /**
     * @param array<string, mixed> $context
     */
    private function getClaims(array $context = []): Paginator
    {
        $filters = $context['filters'] ?? [];

        return $this->claimRepository->findBySpecific(
            itemsPerPage: \array_key_exists('itemsPerPage', $filters) ? (int) $filters['itemsPerPage'] : 10,
            page: \array_key_exists('page', $filters) ? (int) $filters['page'] : 1,
            orderBy: \array_key_exists('orderBy', $filters) ? (string) $filters['orderBy'] : 'createdAt',
            direction: \array_key_exists('direction', $filters) ? (string) $filters['direction'] : 'DESC',
        );
    }
}
