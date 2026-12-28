<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Template\ByTemplateID\Detailcontent\Post;

use \MailjetSDK\Collections\OutputTemplateDetailcontentArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public OutputTemplateDetailcontentArray $Data;

    public int $Total;
}
