<?php

declare(strict_types=1);

namespace XoopsModules\Toolshed;

/** Something that has happened: a member took a tool home. */
final readonly class ToolBorrowed
{
    public function __construct(
        public string $toolName,
        public int $ownerId,
        public int $borrowerId,
        public int $dueAt,
    ) {
    }
}
