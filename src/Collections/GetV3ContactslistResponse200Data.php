<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputContactslist;
use \TypedArray\TypedCollection;

final class GetV3ContactslistResponse200Data extends TypedCollection
{
    protected OutputContactslist $type;
}
