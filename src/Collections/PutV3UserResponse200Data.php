<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputUser;
use \TypedArray\TypedCollection;

final class PutV3UserResponse200Data extends TypedCollection
{
    protected OutputUser $type;
}
