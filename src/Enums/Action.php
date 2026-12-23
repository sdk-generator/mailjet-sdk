<?php
declare(strict_types=1);

namespace MailjetSDK\Enums;

enum Action: string
{
    case Addforce = 'addforce';
    case Addnoforce = 'addnoforce';
    case Remove = 'remove';
    case Unsub = 'unsub';
}
