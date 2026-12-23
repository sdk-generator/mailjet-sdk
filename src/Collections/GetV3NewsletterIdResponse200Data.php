<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputNewsletter;
use \TypedArray\TypedCollection;

final class GetV3NewsletterIdResponse200Data extends TypedCollection
{
    protected OutputNewsletter $type;
}
