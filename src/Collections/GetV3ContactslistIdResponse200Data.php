<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputContactslist;
use \TypedArray\TypedCollection;

final class GetV3ContactslistIdResponse200Data extends TypedCollection
{
    protected OutputContactslist $type;
}
