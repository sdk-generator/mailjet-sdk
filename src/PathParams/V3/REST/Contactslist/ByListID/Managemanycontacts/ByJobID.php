<?php

declare(strict_types=1);

namespace MailjetSDK\PathParams\V3\REST\Contactslist\ByListID\Managemanycontacts;

final class ByJobID extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'job_ID',
        'list_ID',
    ];

    public int $job_ID;
    public int $list_ID;

    public function __construct(int $job_ID, int $list_ID)
    {
        $this->job_ID = $job_ID;
        $this->list_ID = $list_ID;
        $this->validateLevel('request');
    }
}
