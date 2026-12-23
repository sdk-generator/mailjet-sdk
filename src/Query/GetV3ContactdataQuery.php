<?php
declare(strict_types=1);

namespace MailjetSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetV3ContactdataQuery extends QueryParams
{
    public int $Campaign;

    public string $ContactEmail;

    public int $ContactsList;

    public string $Fields;

    public string $LastActivityAt;
}
