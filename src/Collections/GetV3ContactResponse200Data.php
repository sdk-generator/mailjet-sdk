<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputContact;
use \TypedArray\TypedCollection;

final class GetV3ContactResponse200Data extends TypedCollection
{
    protected OutputContact $type;
}
