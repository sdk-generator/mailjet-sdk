# Mailjet SDK for PHP: operations

[All 151 operations](#operation-index) are available under `MailjetSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Item`](../src/DTOs/NewSendAPIv31Send/Messages/Item.php) in this SDK.

```php
use \MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item;
```

## Enum example

For [`Item`](../src/DTOs/NewSendAPIv31Send/Messages/Item.php), check that `TrackOpens` is set before comparing it with [`ItemTrackOpens`](../src/Enums/NewSendAPIv31Send/Messages/ItemTrackOpens.php). This example uses the wire value `account_default`.

```php
use \MailjetSDK\Enums\NewSendAPIv31Send\Messages\ItemTrackOpens;

$matches = isset($record->TrackOpens) && $record->TrackOpens === ItemTrackOpens::AccountDefault;
```

## Operation index

| Operation | HTTP | Path | Method under `MailjetSDK\Api` |
| --- | --- | --- | --- |
| Send an email message via Send API v3.1 | POST | `/v3.1/send` | [`V31\SendApi::post()`](../src/Api/V31/SendApi.php#L15) |
| API Key List | GET | `/v3/REST/apikey` | [`V3\REST\ApikeyApi::get()`](../src/Api/V3/REST/ApikeyApi.php#L20) |
| Create API Key | POST | `/v3/REST/apikey` | [`V3\REST\ApikeyApi::post()`](../src/Api/V3/REST/ApikeyApi.php#L40) |
| API Key by ID | GET | `/v3/REST/apikey/{apikey_ID}` | [`V3\REST\ApikeyApi::getByApikeyID()`](../src/Api/V3/REST/ApikeyApi.php#L61) |
| Update API Key | PUT | `/v3/REST/apikey/{apikey_ID}` | [`V3\REST\ApikeyApi::putByApikeyID()`](../src/Api/V3/REST/ApikeyApi.php#L81) |
| API Key Totals | GET | `/v3/REST/apikeytotals` | [`V3\REST\ApikeytotalsApi::get()`](../src/Api/V3/REST/ApikeytotalsApi.php#L14) |
| Bounce Statistics | GET | `/v3/REST/bouncestatistics` | [`V3\REST\BouncestatisticsApi::get()`](../src/Api/V3/REST/BouncestatisticsApi.php#L17) |
| Bounce Statistics by ID | GET | `/v3/REST/bouncestatistics/{message_ID}` | [`V3\REST\BouncestatisticsApi::getByMessageID()`](../src/Api/V3/REST/BouncestatisticsApi.php#L37) |
| Campaign List | GET | `/v3/REST/campaign` | [`V3\REST\CampaignApi::get()`](../src/Api/V3/REST/CampaignApi.php#L19) |
| Campaign by ID | GET | `/v3/REST/campaign/{campaign_ID}` | [`V3\REST\CampaignApi::getByCampaignID()`](../src/Api/V3/REST/CampaignApi.php#L39) |
| Update Campaign | PUT | `/v3/REST/campaign/{campaign_ID}` | [`V3\REST\CampaignApi::putByCampaignID()`](../src/Api/V3/REST/CampaignApi.php#L59) |
| Campaign Draft List | GET | `/v3/REST/campaigndraft` | [`V3\REST\CampaigndraftApi::get()`](../src/Api/V3/REST/CampaigndraftApi.php#L20) |
| Create Campaign Draft | POST | `/v3/REST/campaigndraft` | [`V3\REST\CampaigndraftApi::post()`](../src/Api/V3/REST/CampaigndraftApi.php#L40) |
| Campaign Draft by ID | GET | `/v3/REST/campaigndraft/{draft_ID}` | [`V3\REST\CampaigndraftApi::getByDraftID()`](../src/Api/V3/REST/CampaigndraftApi.php#L61) |
| Update Campaign Draft | PUT | `/v3/REST/campaigndraft/{draft_ID}` | [`V3\REST\CampaigndraftApi::putByDraftID()`](../src/Api/V3/REST/CampaigndraftApi.php#L81) |
| Get Campaign Draft: Detail Content | GET | `/v3/REST/campaigndraft/{draft_ID}/detailcontent` | [`V3\REST\Campaigndraft\ByDraftID\DetailcontentApi::getByDraftID()`](../src/Api/V3/REST/Campaigndraft/ByDraftID/DetailcontentApi.php#L17) |
| Campaign Draft: Detail Content | POST | `/v3/REST/campaigndraft/{draft_ID}/detailcontent` | [`V3\REST\Campaigndraft\ByDraftID\DetailcontentApi::postByDraftID()`](../src/Api/V3/REST/Campaigndraft/ByDraftID/DetailcontentApi.php#L37) |
| Delete Campaign Draft: Schedule | DELETE | `/v3/REST/campaigndraft/{draft_ID}/schedule` | [`V3\REST\Campaigndraft\ByDraftID\ScheduleApi::deleteByDraftID()`](../src/Api/V3/REST/Campaigndraft/ByDraftID/ScheduleApi.php#L18) |
| Get Campaign Draft: Schedule | GET | `/v3/REST/campaigndraft/{draft_ID}/schedule` | [`V3\REST\Campaigndraft\ByDraftID\ScheduleApi::getByDraftID()`](../src/Api/V3/REST/Campaigndraft/ByDraftID/ScheduleApi.php#L36) |
| Campaign Draft: Schedule | POST | `/v3/REST/campaigndraft/{draft_ID}/schedule` | [`V3\REST\Campaigndraft\ByDraftID\ScheduleApi::postByDraftID()`](../src/Api/V3/REST/Campaigndraft/ByDraftID/ScheduleApi.php#L56) |
| Update Campaign Draft: Schedule | PUT | `/v3/REST/campaigndraft/{draft_ID}/schedule` | [`V3\REST\Campaigndraft\ByDraftID\ScheduleApi::putByDraftID()`](../src/Api/V3/REST/Campaigndraft/ByDraftID/ScheduleApi.php#L79) |
| Campaign Draft: Send | POST | `/v3/REST/campaigndraft/{draft_ID}/send` | [`V3\REST\Campaigndraft\ByDraftID\SendApi::postByDraftID()`](../src/Api/V3/REST/Campaigndraft/ByDraftID/SendApi.php#L15) |
| Get Campaign Draft: Status | GET | `/v3/REST/campaigndraft/{draft_ID}/status` | [`V3\REST\Campaigndraft\ByDraftID\StatusApi::getByDraftID()`](../src/Api/V3/REST/Campaigndraft/ByDraftID/StatusApi.php#L15) |
| Campaign Draft: Test | POST | `/v3/REST/campaigndraft/{draft_ID}/test` | [`V3\REST\Campaigndraft\ByDraftID\TestApi::postByDraftID()`](../src/Api/V3/REST/Campaigndraft/ByDraftID/TestApi.php#L16) |
| Campaign Graph Statistics | GET | `/v3/REST/campaigngraphstatistics` | [`V3\REST\CampaigngraphstatisticsApi::get()`](../src/Api/V3/REST/CampaigngraphstatisticsApi.php#L18) |
| Campaign Graph Statistics by ID | GET | `/v3/REST/campaigngraphstatistics/{campaign_ID}` | [`V3\REST\CampaigngraphstatisticsApi::getByCampaignID()`](../src/Api/V3/REST/CampaigngraphstatisticsApi.php#L38) |
| Campaign Overview List | GET | `/v3/REST/campaignoverview` | [`V3\REST\CampaignoverviewApi::get()`](../src/Api/V3/REST/CampaignoverviewApi.php#L17) |
| Campaign Overview by ID | GET | `/v3/REST/campaignoverview/{ID}` | [`V3\REST\CampaignoverviewApi::getByID()`](../src/Api/V3/REST/CampaignoverviewApi.php#L37) |
| Campaign Statistics | GET | `/v3/REST/campaignstatistics` | [`V3\REST\CampaignstatisticsApi::get()`](../src/Api/V3/REST/CampaignstatisticsApi.php#L17) |
| Campaign Statistics by ID | GET | `/v3/REST/campaignstatistics/{campaign_ID}` | [`V3\REST\CampaignstatisticsApi::getByCampaignID()`](../src/Api/V3/REST/CampaignstatisticsApi.php#L37) |
| Click Statistics | GET | `/v3/REST/clickstatistics` | [`V3\REST\ClickstatisticsApi::get()`](../src/Api/V3/REST/ClickstatisticsApi.php#L15) |
| List Contacts | GET | `/v3/REST/contact` | [`V3\REST\ContactApi::get()`](../src/Api/V3/REST/ContactApi.php#L20) |
| Create Contact | POST | `/v3/REST/contact` | [`V3\REST\ContactApi::post()`](../src/Api/V3/REST/ContactApi.php#L40) |
| Contact: Manage Many Contacts | POST | `/v3/REST/contact/managemanycontacts` | [`V3\REST\Contact\ManagemanycontactsApi::post()`](../src/Api/V3/REST/Contact/ManagemanycontactsApi.php#L17) |
| Get Contact: Manage Many Contacts | GET | `/v3/REST/contact/managemanycontacts/{job_ID}` | [`V3\REST\Contact\ManagemanycontactsApi::getByJobID()`](../src/Api/V3/REST/Contact/ManagemanycontactsApi.php#L38) |
| Contact by ID | GET | `/v3/REST/contact/{contact_ID}` | [`V3\REST\ContactApi::getByContactID()`](../src/Api/V3/REST/ContactApi.php#L61) |
| Update Contact | PUT | `/v3/REST/contact/{contact_ID}` | [`V3\REST\ContactApi::putByContactID()`](../src/Api/V3/REST/ContactApi.php#L81) |
| Get Contact: Get Contact Lists | GET | `/v3/REST/contact/{contact_ID}/getcontactslists` | [`V3\REST\Contact\ByContactID\GetcontactslistsApi::getByContactID()`](../src/Api/V3/REST/Contact/ByContactID/GetcontactslistsApi.php#L15) |
| Contact: Manage Contact Lists | POST | `/v3/REST/contact/{contact_ID}/managecontactslists` | [`V3\REST\Contact\ByContactID\ManagecontactslistsApi::postByContactID()`](../src/Api/V3/REST/Contact/ByContactID/ManagecontactslistsApi.php#L16) |
| Contact Data | GET | `/v3/REST/contactdata` | [`V3\REST\ContactdataApi::get()`](../src/Api/V3/REST/ContactdataApi.php#L19) |
| Delete Contact Data | DELETE | `/v3/REST/contactdata/{contact_ID}` | [`V3\REST\ContactdataApi::deleteByContactID()`](../src/Api/V3/REST/ContactdataApi.php#L39) |
| Contact Data by ID | GET | `/v3/REST/contactdata/{contact_ID}` | [`V3\REST\ContactdataApi::getByContactID()`](../src/Api/V3/REST/ContactdataApi.php#L57) |
| Update Contact Data | PUT | `/v3/REST/contactdata/{contact_ID}` | [`V3\REST\ContactdataApi::putByContactID()`](../src/Api/V3/REST/ContactdataApi.php#L77) |
| Contact Filter List | GET | `/v3/REST/contactfilter` | [`V3\REST\ContactfilterApi::get()`](../src/Api/V3/REST/ContactfilterApi.php#L20) |
| Create Contact Filter | POST | `/v3/REST/contactfilter` | [`V3\REST\ContactfilterApi::post()`](../src/Api/V3/REST/ContactfilterApi.php#L40) |
| Delete Contact Filter | DELETE | `/v3/REST/contactfilter/{contactfilter_ID}` | [`V3\REST\ContactfilterApi::deleteByContactfilterID()`](../src/Api/V3/REST/ContactfilterApi.php#L61) |
| Contact Filter by ID | GET | `/v3/REST/contactfilter/{contactfilter_ID}` | [`V3\REST\ContactfilterApi::getByContactfilterID()`](../src/Api/V3/REST/ContactfilterApi.php#L79) |
| Update Contact Filter | PUT | `/v3/REST/contactfilter/{contactfilter_ID}` | [`V3\REST\ContactfilterApi::putByContactfilterID()`](../src/Api/V3/REST/ContactfilterApi.php#L99) |
| Contact Metadata List | GET | `/v3/REST/contactmetadata` | [`V3\REST\ContactmetadataApi::get()`](../src/Api/V3/REST/ContactmetadataApi.php#L20) |
| Create Contact Metadata | POST | `/v3/REST/contactmetadata` | [`V3\REST\ContactmetadataApi::post()`](../src/Api/V3/REST/ContactmetadataApi.php#L40) |
| Delete Contact Metadata | DELETE | `/v3/REST/contactmetadata/{contactmetadata_ID}` | [`V3\REST\ContactmetadataApi::deleteByContactmetadataID()`](../src/Api/V3/REST/ContactmetadataApi.php#L61) |
| Contact Metadata by ID | GET | `/v3/REST/contactmetadata/{contactmetadata_ID}` | [`V3\REST\ContactmetadataApi::getByContactmetadataID()`](../src/Api/V3/REST/ContactmetadataApi.php#L79) |
| Update Contact Metadata | PUT | `/v3/REST/contactmetadata/{contactmetadata_ID}` | [`V3\REST\ContactmetadataApi::putByContactmetadataID()`](../src/Api/V3/REST/ContactmetadataApi.php#L99) |
| List Contact Lists | GET | `/v3/REST/contactslist` | [`V3\REST\ContactslistApi::get()`](../src/Api/V3/REST/ContactslistApi.php#L20) |
| Create Contact List | POST | `/v3/REST/contactslist` | [`V3\REST\ContactslistApi::post()`](../src/Api/V3/REST/ContactslistApi.php#L40) |
| Delete Contact List | DELETE | `/v3/REST/contactslist/{list_ID}` | [`V3\REST\ContactslistApi::deleteByListID()`](../src/Api/V3/REST/ContactslistApi.php#L61) |
| Contact List by ID | GET | `/v3/REST/contactslist/{list_ID}` | [`V3\REST\ContactslistApi::getByListID()`](../src/Api/V3/REST/ContactslistApi.php#L79) |
| Update Contact List | PUT | `/v3/REST/contactslist/{list_ID}` | [`V3\REST\ContactslistApi::putByListID()`](../src/Api/V3/REST/ContactslistApi.php#L99) |
| Contact List: Import List | POST | `/v3/REST/contactslist/{list_ID}/importlist` | [`V3\REST\Contactslist\ByListID\ImportlistApi::postByListID()`](../src/Api/V3/REST/Contactslist/ByListID/ImportlistApi.php#L18) |
| Get Contact List: Import List | GET | `/v3/REST/contactslist/{list_ID}/importlist/{job_ID}` | [`V3\REST\Contactslist\ByListID\ImportlistApi::getByListIDAndJobID()`](../src/Api/V3/REST/Contactslist/ByListID/ImportlistApi.php#L41) |
| Contact List: Manage Contact | POST | `/v3/REST/contactslist/{list_ID}/managecontact` | [`V3\REST\Contactslist\ByListID\ManagecontactApi::postByListID()`](../src/Api/V3/REST/Contactslist/ByListID/ManagecontactApi.php#L16) |
| Contact List: Manage Many Contacts | POST | `/v3/REST/contactslist/{list_ID}/managemanycontacts` | [`V3\REST\Contactslist\ByListID\ManagemanycontactsApi::postByListID()`](../src/Api/V3/REST/Contactslist/ByListID/ManagemanycontactsApi.php#L18) |
| Get Contact List: Manage Many Contacts | GET | `/v3/REST/contactslist/{list_ID}/managemanycontacts/{job_ID}` | [`V3\REST\Contactslist\ByListID\ManagemanycontactsApi::getByListIDAndJobID()`](../src/Api/V3/REST/Contactslist/ByListID/ManagemanycontactsApi.php#L41) |
| Contact List: Verify | POST | `/v3/REST/contactslist/{list_ID}/verify` | [`V3\REST\Contactslist\ByListID\VerifyApi::postByListID()`](../src/Api/V3/REST/Contactslist/ByListID/VerifyApi.php#L18) |
| Get Contact List: Verify | GET | `/v3/REST/contactslist/{list_ID}/verify/{job_ID}` | [`V3\REST\Contactslist\ByListID\VerifyApi::getByListIDAndJobID()`](../src/Api/V3/REST/Contactslist/ByListID/VerifyApi.php#L41) |
| Contact List Signup List | GET | `/v3/REST/contactslistsignup` | [`V3\REST\ContactslistsignupApi::get()`](../src/Api/V3/REST/ContactslistsignupApi.php#L17) |
| Contact List Signup by ID | GET | `/v3/REST/contactslistsignup/{signuprequest_ID}` | [`V3\REST\ContactslistsignupApi::getBySignuprequestID()`](../src/Api/V3/REST/ContactslistsignupApi.php#L37) |
| Contact Statistics List | GET | `/v3/REST/contactstatistics` | [`V3\REST\ContactstatisticsApi::get()`](../src/Api/V3/REST/ContactstatisticsApi.php#L17) |
| Contact Statistics by ID | GET | `/v3/REST/contactstatistics/{contact_ID}` | [`V3\REST\ContactstatisticsApi::getByContactID()`](../src/Api/V3/REST/ContactstatisticsApi.php#L37) |
| Create CSV Import | POST | `/v3/REST/csvimport` | [`V3\REST\CsvimportApi::post()`](../src/Api/V3/REST/CsvimportApi.php#L18) |
| CSV Import by ID | GET | `/v3/REST/csvimport/{importjob_ID}` | [`V3\REST\CsvimportApi::getByImportjobID()`](../src/Api/V3/REST/CsvimportApi.php#L39) |
| Update CSV Import | PUT | `/v3/REST/csvimport/{importjob_ID}` | [`V3\REST\CsvimportApi::putByImportjobID()`](../src/Api/V3/REST/CsvimportApi.php#L59) |
| DNS List | GET | `/v3/REST/dns` | [`V3\REST\DnsApi::get()`](../src/Api/V3/REST/DnsApi.php#L17) |
| DNS by ID | GET | `/v3/REST/dns/{dns_ID}` | [`V3\REST\DnsApi::getByDnsID()`](../src/Api/V3/REST/DnsApi.php#L37) |
| DNS: Check | POST | `/v3/REST/dns/{dns_ID}/check` | [`V3\REST\Dns\ByDnsID\CheckApi::postByDnsID()`](../src/Api/V3/REST/Dns/ByDnsID/CheckApi.php#L15) |
| Domain Statistics | GET | `/v3/REST/domainstatistics` | [`V3\REST\DomainstatisticsApi::get()`](../src/Api/V3/REST/DomainstatisticsApi.php#L15) |
| Event Callback URL List | GET | `/v3/REST/eventcallbackurl` | [`V3\REST\EventcallbackurlApi::get()`](../src/Api/V3/REST/EventcallbackurlApi.php#L20) |
| Create Event Callback URL | POST | `/v3/REST/eventcallbackurl` | [`V3\REST\EventcallbackurlApi::post()`](../src/Api/V3/REST/EventcallbackurlApi.php#L40) |
| Delete Event Callback URL | DELETE | `/v3/REST/eventcallbackurl/{url_ID}` | [`V3\REST\EventcallbackurlApi::deleteByUrlID()`](../src/Api/V3/REST/EventcallbackurlApi.php#L61) |
| Event Callback URL by ID | GET | `/v3/REST/eventcallbackurl/{url_ID}` | [`V3\REST\EventcallbackurlApi::getByUrlID()`](../src/Api/V3/REST/EventcallbackurlApi.php#L79) |
| Update Event Callback URL | PUT | `/v3/REST/eventcallbackurl/{url_ID}` | [`V3\REST\EventcallbackurlApi::putByUrlID()`](../src/Api/V3/REST/EventcallbackurlApi.php#L99) |
| Graph Statistics | GET | `/v3/REST/graphstatistics` | [`V3\REST\GraphstatisticsApi::get()`](../src/Api/V3/REST/GraphstatisticsApi.php#L15) |
| List Recipient List | GET | `/v3/REST/listrecipient` | [`V3\REST\ListrecipientApi::get()`](../src/Api/V3/REST/ListrecipientApi.php#L20) |
| Create List Recipient | POST | `/v3/REST/listrecipient` | [`V3\REST\ListrecipientApi::post()`](../src/Api/V3/REST/ListrecipientApi.php#L40) |
| Delete List Recipient | DELETE | `/v3/REST/listrecipient/{listrecipient_ID}` | [`V3\REST\ListrecipientApi::deleteByListrecipientID()`](../src/Api/V3/REST/ListrecipientApi.php#L61) |
| List Recipient by ID | GET | `/v3/REST/listrecipient/{listrecipient_ID}` | [`V3\REST\ListrecipientApi::getByListrecipientID()`](../src/Api/V3/REST/ListrecipientApi.php#L79) |
| Update List Recipient | PUT | `/v3/REST/listrecipient/{listrecipient_ID}` | [`V3\REST\ListrecipientApi::putByListrecipientID()`](../src/Api/V3/REST/ListrecipientApi.php#L99) |
| List Recipient Statistics | GET | `/v3/REST/listrecipientstatistics` | [`V3\REST\ListrecipientstatisticsApi::get()`](../src/Api/V3/REST/ListrecipientstatisticsApi.php#L17) |
| List Recipient Statistics by ID | GET | `/v3/REST/listrecipientstatistics/{listrecipient_ID}` | [`V3\REST\ListrecipientstatisticsApi::getByListrecipientID()`](../src/Api/V3/REST/ListrecipientstatisticsApi.php#L37) |
| List Statistics | GET | `/v3/REST/liststatistics` | [`V3\REST\ListstatisticsApi::get()`](../src/Api/V3/REST/ListstatisticsApi.php#L17) |
| List Statistics by ID | GET | `/v3/REST/liststatistics/{list_ID}` | [`V3\REST\ListstatisticsApi::getByListID()`](../src/Api/V3/REST/ListstatisticsApi.php#L37) |
| Message List | GET | `/v3/REST/message` | [`V3\REST\MessageApi::get()`](../src/Api/V3/REST/MessageApi.php#L17) |
| Message by ID | GET | `/v3/REST/message/{message_ID}` | [`V3\REST\MessageApi::getByMessageID()`](../src/Api/V3/REST/MessageApi.php#L37) |
| Message History by ID | GET | `/v3/REST/messagehistory/{message_ID}` | [`V3\REST\MessagehistoryApi::getByMessageID()`](../src/Api/V3/REST/MessagehistoryApi.php#L15) |
| Message Information | GET | `/v3/REST/messageinformation` | [`V3\REST\MessageinformationApi::get()`](../src/Api/V3/REST/MessageinformationApi.php#L17) |
| Message Information by ID | GET | `/v3/REST/messageinformation/{message_ID}` | [`V3\REST\MessageinformationApi::getByMessageID()`](../src/Api/V3/REST/MessageinformationApi.php#L37) |
| Message Statistics | GET | `/v3/REST/messagestatistics` | [`V3\REST\MessagestatisticsApi::get()`](../src/Api/V3/REST/MessagestatisticsApi.php#L17) |
| Message Statistics by ID | GET | `/v3/REST/messagestatistics/{message_ID}` | [`V3\REST\MessagestatisticsApi::getByMessageID()`](../src/Api/V3/REST/MessagestatisticsApi.php#L37) |
| Meta Sender List | GET | `/v3/REST/metasender` | [`V3\REST\MetasenderApi::get()`](../src/Api/V3/REST/MetasenderApi.php#L20) |
| Create Meta Sender | POST | `/v3/REST/metasender` | [`V3\REST\MetasenderApi::post()`](../src/Api/V3/REST/MetasenderApi.php#L40) |
| Meta Sender by ID | GET | `/v3/REST/metasender/{metasender_ID}` | [`V3\REST\MetasenderApi::getByMetasenderID()`](../src/Api/V3/REST/MetasenderApi.php#L61) |
| Update Metasender | PUT | `/v3/REST/metasender/{metasender_ID}` | [`V3\REST\MetasenderApi::putByMetasenderID()`](../src/Api/V3/REST/MetasenderApi.php#L81) |
| My Profile | GET | `/v3/REST/myprofile` | [`V3\REST\MyprofileApi::get()`](../src/Api/V3/REST/MyprofileApi.php#L17) |
| Update My Profile | PUT | `/v3/REST/myprofile` | [`V3\REST\MyprofileApi::put()`](../src/Api/V3/REST/MyprofileApi.php#L37) |
| Newsletter List | GET | `/v3/REST/newsletter` | [`V3\REST\NewsletterApi::get()`](../src/Api/V3/REST/NewsletterApi.php#L20) |
| Create Newsletter | POST | `/v3/REST/newsletter` | [`V3\REST\NewsletterApi::post()`](../src/Api/V3/REST/NewsletterApi.php#L40) |
| Newsletter by ID | GET | `/v3/REST/newsletter/{newsletter_ID}` | [`V3\REST\NewsletterApi::getByNewsletterID()`](../src/Api/V3/REST/NewsletterApi.php#L61) |
| Update Newsletter | PUT | `/v3/REST/newsletter/{newsletter_ID}` | [`V3\REST\NewsletterApi::putByNewsletterID()`](../src/Api/V3/REST/NewsletterApi.php#L81) |
| Delete Newsletter: Detail Content | DELETE | `/v3/REST/newsletter/{newsletter_ID}/detailcontent` | [`V3\REST\Newsletter\ByNewsletterID\DetailcontentApi::deleteByNewsletterID()`](../src/Api/V3/REST/Newsletter/ByNewsletterID/DetailcontentApi.php#L18) |
| Get Newsletter: Detail Content | GET | `/v3/REST/newsletter/{newsletter_ID}/detailcontent` | [`V3\REST\Newsletter\ByNewsletterID\DetailcontentApi::getByNewsletterID()`](../src/Api/V3/REST/Newsletter/ByNewsletterID/DetailcontentApi.php#L36) |
| Newsletter: Detail Content | POST | `/v3/REST/newsletter/{newsletter_ID}/detailcontent` | [`V3\REST\Newsletter\ByNewsletterID\DetailcontentApi::postByNewsletterID()`](../src/Api/V3/REST/Newsletter/ByNewsletterID/DetailcontentApi.php#L56) |
| Update Newsletter: Detail Content | PUT | `/v3/REST/newsletter/{newsletter_ID}/detailcontent` | [`V3\REST\Newsletter\ByNewsletterID\DetailcontentApi::putByNewsletterID()`](../src/Api/V3/REST/Newsletter/ByNewsletterID/DetailcontentApi.php#L79) |
| Delete Newsletter: Schedule | DELETE | `/v3/REST/newsletter/{newsletter_ID}/schedule` | [`V3\REST\Newsletter\ByNewsletterID\ScheduleApi::deleteByNewsletterID()`](../src/Api/V3/REST/Newsletter/ByNewsletterID/ScheduleApi.php#L18) |
| Get Newsletter: Schedule | GET | `/v3/REST/newsletter/{newsletter_ID}/schedule` | [`V3\REST\Newsletter\ByNewsletterID\ScheduleApi::getByNewsletterID()`](../src/Api/V3/REST/Newsletter/ByNewsletterID/ScheduleApi.php#L36) |
| Newsletter: Schedule | POST | `/v3/REST/newsletter/{newsletter_ID}/schedule` | [`V3\REST\Newsletter\ByNewsletterID\ScheduleApi::postByNewsletterID()`](../src/Api/V3/REST/Newsletter/ByNewsletterID/ScheduleApi.php#L56) |
| Update Newsletter: Schedule | PUT | `/v3/REST/newsletter/{newsletter_ID}/schedule` | [`V3\REST\Newsletter\ByNewsletterID\ScheduleApi::putByNewsletterID()`](../src/Api/V3/REST/Newsletter/ByNewsletterID/ScheduleApi.php#L79) |
| Newsletter: Send | POST | `/v3/REST/newsletter/{newsletter_ID}/send` | [`V3\REST\Newsletter\ByNewsletterID\SendApi::postByNewsletterID()`](../src/Api/V3/REST/Newsletter/ByNewsletterID/SendApi.php#L15) |
| Get Newsletter: Status | GET | `/v3/REST/newsletter/{newsletter_ID}/status` | [`V3\REST\Newsletter\ByNewsletterID\StatusApi::getByNewsletterID()`](../src/Api/V3/REST/Newsletter/ByNewsletterID/StatusApi.php#L15) |
| Newsletter: Test | POST | `/v3/REST/newsletter/{newsletter_ID}/test` | [`V3\REST\Newsletter\ByNewsletterID\TestApi::postByNewsletterID()`](../src/Api/V3/REST/Newsletter/ByNewsletterID/TestApi.php#L16) |
| Open Information | GET | `/v3/REST/openinformation` | [`V3\REST\OpeninformationApi::get()`](../src/Api/V3/REST/OpeninformationApi.php#L17) |
| Open Information by ID | GET | `/v3/REST/openinformation/{message_ID}` | [`V3\REST\OpeninformationApi::getByMessageID()`](../src/Api/V3/REST/OpeninformationApi.php#L37) |
| Open Statistics | GET | `/v3/REST/openstatistics` | [`V3\REST\OpenstatisticsApi::get()`](../src/Api/V3/REST/OpenstatisticsApi.php#L15) |
| Parse Route List | GET | `/v3/REST/parseroute` | [`V3\REST\ParserouteApi::get()`](../src/Api/V3/REST/ParserouteApi.php#L19) |
| Create Parse Route | POST | `/v3/REST/parseroute` | [`V3\REST\ParserouteApi::post()`](../src/Api/V3/REST/ParserouteApi.php#L37) |
| Delete Parse Route | DELETE | `/v3/REST/parseroute/{parseroute_ID}` | [`V3\REST\ParserouteApi::deleteByParserouteID()`](../src/Api/V3/REST/ParserouteApi.php#L58) |
| Parse Route by ID | GET | `/v3/REST/parseroute/{parseroute_ID}` | [`V3\REST\ParserouteApi::getByParserouteID()`](../src/Api/V3/REST/ParserouteApi.php#L76) |
| Update Parse Route | PUT | `/v3/REST/parseroute/{parseroute_ID}` | [`V3\REST\ParserouteApi::putByParserouteID()`](../src/Api/V3/REST/ParserouteApi.php#L96) |
| Sender List | GET | `/v3/REST/sender` | [`V3\REST\SenderApi::get()`](../src/Api/V3/REST/SenderApi.php#L20) |
| Create Sender | POST | `/v3/REST/sender` | [`V3\REST\SenderApi::post()`](../src/Api/V3/REST/SenderApi.php#L40) |
| Delete Sender | DELETE | `/v3/REST/sender/{sender_ID}` | [`V3\REST\SenderApi::deleteBySenderID()`](../src/Api/V3/REST/SenderApi.php#L61) |
| Sender by ID | GET | `/v3/REST/sender/{sender_ID}` | [`V3\REST\SenderApi::getBySenderID()`](../src/Api/V3/REST/SenderApi.php#L79) |
| Update Sender | PUT | `/v3/REST/sender/{sender_ID}` | [`V3\REST\SenderApi::putBySenderID()`](../src/Api/V3/REST/SenderApi.php#L99) |
| Sender: Validate | POST | `/v3/REST/sender/{sender_ID}/validate` | [`V3\REST\Sender\BySenderID\ValidateApi::postBySenderID()`](../src/Api/V3/REST/Sender/BySenderID/ValidateApi.php#L15) |
| Sender Statistics | GET | `/v3/REST/senderstatistics` | [`V3\REST\SenderstatisticsApi::get()`](../src/Api/V3/REST/SenderstatisticsApi.php#L17) |
| Sender Statistics by ID | GET | `/v3/REST/senderstatistics/{sender_ID}` | [`V3\REST\SenderstatisticsApi::getBySenderID()`](../src/Api/V3/REST/SenderstatisticsApi.php#L37) |
| Stat Counters List | GET | `/v3/REST/statcounters` | [`V3\REST\StatcountersApi::get()`](../src/Api/V3/REST/StatcountersApi.php#L15) |
| Link Click Statistics | GET | `/v3/REST/statistics/link-click` | [`V3\REST\Statistics\LinkClickApi::get()`](../src/Api/V3/REST/Statistics/LinkClickApi.php#L15) |
| Recipient ESP Statistics | GET | `/v3/REST/statistics/recipient-esp` | [`V3\REST\Statistics\RecipientEspApi::get()`](../src/Api/V3/REST/Statistics/RecipientEspApi.php#L15) |
| Template List | GET | `/v3/REST/template` | [`V3\REST\TemplateApi::get()`](../src/Api/V3/REST/TemplateApi.php#L20) |
| Create Template | POST | `/v3/REST/template` | [`V3\REST\TemplateApi::post()`](../src/Api/V3/REST/TemplateApi.php#L40) |
| Delete Template | DELETE | `/v3/REST/template/{template_ID}` | [`V3\REST\TemplateApi::deleteByTemplateID()`](../src/Api/V3/REST/TemplateApi.php#L61) |
| Template by ID | GET | `/v3/REST/template/{template_ID}` | [`V3\REST\TemplateApi::getByTemplateID()`](../src/Api/V3/REST/TemplateApi.php#L79) |
| Update Template | PUT | `/v3/REST/template/{template_ID}` | [`V3\REST\TemplateApi::putByTemplateID()`](../src/Api/V3/REST/TemplateApi.php#L99) |
| Get Template: Detail Content | GET | `/v3/REST/template/{template_ID}/detailcontent` | [`V3\REST\Template\ByTemplateID\DetailcontentApi::getByTemplateID()`](../src/Api/V3/REST/Template/ByTemplateID/DetailcontentApi.php#L18) |
| Template: Detail Content | POST | `/v3/REST/template/{template_ID}/detailcontent` | [`V3\REST\Template\ByTemplateID\DetailcontentApi::postByTemplateID()`](../src/Api/V3/REST/Template/ByTemplateID/DetailcontentApi.php#L38) |
| Update Template: Detail Content | PUT | `/v3/REST/template/{template_ID}/detailcontent` | [`V3\REST\Template\ByTemplateID\DetailcontentApi::putByTemplateID()`](../src/Api/V3/REST/Template/ByTemplateID/DetailcontentApi.php#L61) |
| Top Link Clicked List | GET | `/v3/REST/toplinkclicked` | [`V3\REST\ToplinkclickedApi::get()`](../src/Api/V3/REST/ToplinkclickedApi.php#L15) |
| User List | GET | `/v3/REST/user` | [`V3\REST\UserApi::get()`](../src/Api/V3/REST/UserApi.php#L17) |
| Update User | PUT | `/v3/REST/user` | [`V3\REST\UserApi::put()`](../src/Api/V3/REST/UserApi.php#L37) |
| User Agent Statistics | GET | `/v3/REST/useragentstatistics` | [`V3\REST\UseragentstatisticsApi::get()`](../src/Api/V3/REST/UseragentstatisticsApi.php#L15) |
| Send an email message via Send API v3 | POST | `/v3/send` | [`V3\SendApi::post()`](../src/Api/V3/SendApi.php#L15) |
