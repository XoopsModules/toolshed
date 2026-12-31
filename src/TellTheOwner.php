<?php

declare(strict_types=1);

namespace XoopsModules\Toolshed;

/** Sends a private message to the owner of a borrowed tool. */
final readonly class TellTheOwner
{
    public function __invoke(ToolBorrowed $event): void
    {
        $borrower = \XoopsUser::getUnameFromId($event->borrowerId);
        $messages = xoops_getHandler('privmessage');
        $message  = $messages->create();
        $message->setVar('from_userid', $event->borrowerId);
        $message->setVar('to_userid', $event->ownerId);
        $message->setVar('msg_time', time());
        $message->setVar('subject', sprintf(_MD_TOOLSHED_MESSAGE_SUBJECT, $event->toolName));
        $message->setVar('msg_text', sprintf(_MD_TOOLSHED_MESSAGE_TEXT, $borrower, $event->toolName, formatTimestamp($event->dueAt, 's')));
        $messages->insert($message);
    }
}
