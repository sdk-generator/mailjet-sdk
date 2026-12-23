<?php
declare(strict_types=1);

namespace MailjetSDK\Enums\NewContactManagemanycontacts\ContactsLists;

enum ItemAction: string
{
    case Addforce = 'addforce';
    case Addnoforce = 'addnoforce';
    case Remove = 'remove';
    case Unsub = 'unsub';
}
