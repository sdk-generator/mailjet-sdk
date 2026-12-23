<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputUser;
use \TypedArray\TypedCollection;

final class GetV3UserResponse200Data extends TypedCollection
{
    protected OutputUser $type;
}
