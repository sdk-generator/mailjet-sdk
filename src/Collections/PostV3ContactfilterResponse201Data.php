<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputContactfilter;
use \TypedArray\TypedCollection;

final class PostV3ContactfilterResponse201Data extends TypedCollection
{
    protected OutputContactfilter $type;
}
