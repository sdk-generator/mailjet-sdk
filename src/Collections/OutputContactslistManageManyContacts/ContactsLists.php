<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\OutputContactslistManageManyContacts;

use \MailjetSDK\DTOs\OutputContactslistManageManyContacts\ContactsLists\Item;
use \TypedArray\TypedCollection;

final class ContactsLists extends TypedCollection
{
    protected Item $type;
}
