<?php
declare(strict_types=1);

namespace MailjetSDK\Enums\OutputContactManagecontactslists\ContactsLists;

enum ItemAction: string
{
    case Addforce = 'addforce';
    case Addnoforce = 'addnoforce';
    case Remove = 'remove';
    case Unsub = 'unsub';
}
