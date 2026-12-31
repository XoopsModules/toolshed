<?php

declare(strict_types=1);

namespace XoopsModules\Toolshed;

use Xmf\Attribute\Column;
use Xmf\Attribute\Table;
use Xmf\Object\DomainEventAwareInterface;
use Xmf\Object\DomainEventTrait;

/** A tool that a member lends to others. */
#[Table('toolshed_tools')]
final class Tool implements DomainEventAwareInterface
{
    use DomainEventTrait;

    private const int TWO_WEEKS    = 14 * 86400;
    private const int LONGEST_NAME = 100;

    #[Column(primaryKey: true, autoIncrement: true)]
    public private(set) int $id = 0;

    #[Column]
    public private(set) string $name;

    #[Column]
    public private(set) int $ownerId;

    #[Column]
    public private(set) int $borrowerId = 0;

    #[Column]
    public private(set) int $dueAt = 0;

    public function __construct(string $name, int $ownerId)
    {
        $name = trim($name);
        if ($name === '' || mb_strlen($name) > self::LONGEST_NAME) {
            throw new LoanRefused(Refusal::BadName);
        }

        $this->name    = $name;
        $this->ownerId = $ownerId;
    }

    public function isFree(): bool
    {
        return $this->borrowerId === 0;
    }

    /** For the button: guests have the number 0. */
    public function canGoTo(int $memberId): bool
    {
        return $memberId > 0 && $this->isFree() && $memberId !== $this->ownerId;
    }

    public function isWith(int $memberId): bool
    {
        return $memberId > 0 && $memberId === $this->borrowerId;
    }

    public function lendTo(int $memberId, int $now): void
    {
        if (!$this->isFree()) {
            throw new LoanRefused(Refusal::Lent);
        }
        if ($memberId === $this->ownerId) {
            throw new LoanRefused(Refusal::Own);
        }

        $this->borrowerId = $memberId;
        $this->dueAt      = $now + self::TWO_WEEKS;
        $this->recordEvent(new ToolBorrowed($this->name, $this->ownerId, $memberId, $this->dueAt));
    }

    public function giveBack(int $memberId): void
    {
        if ($memberId !== $this->borrowerId) {
            throw new LoanRefused(Refusal::NotYours);
        }

        $this->borrowerId = 0;
        $this->dueAt      = 0;
    }
}
