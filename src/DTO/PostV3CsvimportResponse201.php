<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3CsvimportResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3CsvimportResponse201 extends DTO
{
    public int $Count;

    public PostV3CsvimportResponse201Data $Data;

    public int $Total;
}
