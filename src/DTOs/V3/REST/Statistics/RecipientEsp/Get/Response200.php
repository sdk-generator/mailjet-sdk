<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Statistics\RecipientEsp\Get;

use \MailjetSDK\Collections\OutputRecipientEspArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputRecipientEspArray $Data;

    public int $Total;
}
