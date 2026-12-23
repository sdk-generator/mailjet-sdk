<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contact\Managemanycontacts\ByJobID\Get;

use \MailjetSDK\Collections\GetV3ContactManagemanycontactsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3ContactManagemanycontactsIdResponse200Data $Data;

    public int $Total;
}
