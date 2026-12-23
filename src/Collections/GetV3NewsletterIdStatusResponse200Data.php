<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\ActionStatusNewsletterStatus;
use \TypedArray\TypedCollection;

final class GetV3NewsletterIdStatusResponse200Data extends TypedCollection
{
    protected ActionStatusNewsletterStatus $type;
}
