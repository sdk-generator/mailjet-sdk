<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\NewContactManagemanycontacts;

use \MailjetSDK\DTOs\NewContactManagemanycontacts\ContactsLists\Item;
use \TypedArray\TypedCollection;

final class ContactsLists extends TypedCollection
{
    protected Item $type;
}
