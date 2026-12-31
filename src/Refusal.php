<?php

declare(strict_types=1);

namespace XoopsModules\Toolshed;

/** Why the shed says no. */
enum Refusal: string
{
    case Lent     = 'LENT';
    case Own      = 'OWN';
    case NotYours = 'NOTYOURS';
    case BadName  = 'BADNAME';
}
