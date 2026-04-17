<?php declare(strict_types=1);

/*
 * Copyright (c) Digital Claim Solutions B.V.- All rights reserved
 * Unauthorized copying of this file, via any medium is strictly prohibited
 * Proprietary and confidential
 */

namespace App\MessageHandler;

use App\Message\ClaimSubmittedMessage;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ClaimSubmittedHandler
{
    public function __invoke(ClaimSubmittedMessage $claimSubmittedMessage): void
    {
        // TODO: Load claim, update status, dispatch ValidateClaimMessage
    }
}
