<?php declare(strict_types=1);

/*
 * Copyright (c) Digital Claim Solutions B.V.- All rights reserved
 * Unauthorized copying of this file, via any medium is strictly prohibited
 * Proprietary and confidential
 */

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Post;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Claim;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;

/**
 * @implements ProcessorInterface<Claim, Claim>
 */
class ClaimProcessor implements ProcessorInterface
{
    #[\Override]
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): Claim
    {
        if ($operation instanceof Post) {
            return $this->postClaim($data);
        }

        throw new MethodNotAllowedException(['POST']);
    }

    private function postClaim(mixed $data): Claim
    {
        dd($data);
    }
}
