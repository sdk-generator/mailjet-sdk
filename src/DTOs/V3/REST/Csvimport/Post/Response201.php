<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Csvimport\Post;

use \MailjetSDK\Collections\OutputCsvimportArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public OutputCsvimportArray $Data;

    public int $Total;
}
