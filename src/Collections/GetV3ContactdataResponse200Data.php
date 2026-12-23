<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputContactdata;
use \TypedArray\TypedCollection;

final class GetV3ContactdataResponse200Data extends TypedCollection
{
    protected OutputContactdata $type;
}
