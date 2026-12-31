<?php

declare(strict_types=1);

namespace XoopsModules\Toolshed;

final class LoanRefused extends \DomainException
{
    public function __construct(public readonly Refusal $reason)
    {
        parent::__construct($reason->name);
    }
}
