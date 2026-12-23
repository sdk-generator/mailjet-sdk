<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\NewContactslistManageManyContacts\Contacts\Item;
use \TypedArray\TypedCollection;

final class NewContactslistManageManyContactsContacts extends TypedCollection
{
    protected Item $type;
}
