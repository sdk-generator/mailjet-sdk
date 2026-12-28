<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputContactslist;
use \TypedArray\TypedCollection;

final class OutputContactslistArray extends TypedCollection
{
    protected OutputContactslist $type;
}
