<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\NewContactManagemanycontacts;

use \MailjetSDK\DTOs\NewContactManagemanycontacts\Contacts\Item;
use \TypedArray\TypedCollection;

final class Contacts extends TypedCollection
{
    protected Item $type;
}
