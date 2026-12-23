<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputContact;
use \TypedArray\TypedCollection;

final class PostV3ContactResponse201Data extends TypedCollection
{
    protected OutputContact $type;
}
