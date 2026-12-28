<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\OutputContactManagemanycontacts;

use \MailjetSDK\DTOs\OutputContactManagemanycontacts\ContactsLists\Item;
use \TypedArray\TypedCollection;

final class ContactsLists extends TypedCollection
{
    protected Item $type;
}
