<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputContact;
use \TypedArray\TypedCollection;

final class PutV3ContactIdResponse200Data extends TypedCollection
{
    protected OutputContact $type;
}
