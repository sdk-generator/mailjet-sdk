<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputContactslist;
use \TypedArray\TypedCollection;

final class PostV3ContactslistResponse201Data extends TypedCollection
{
    protected OutputContactslist $type;
}
