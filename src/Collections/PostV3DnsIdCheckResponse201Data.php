<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputDnsCheck;
use \TypedArray\TypedCollection;

final class PostV3DnsIdCheckResponse201Data extends TypedCollection
{
    protected OutputDnsCheck $type;
}
