<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\ActionStatusNewsletterStatus;
use \TypedArray\TypedCollection;

final class GetV3NewsletterIdStatusResponse200Data extends TypedCollection
{
    protected ActionStatusNewsletterStatus $type;
}
