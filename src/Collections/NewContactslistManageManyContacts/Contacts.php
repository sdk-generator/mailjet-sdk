<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\NewContactslistManageManyContacts;

use \MailjetSDK\DTOs\NewContactslistManageManyContacts\Contacts\Item;
use \TypedArray\TypedCollection;

final class Contacts extends TypedCollection
{
    protected Item $type;
}
