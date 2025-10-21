<?php


use Infobip\Configuration;
use Infobip\Api\SmsApi;
use Infobip\Model\SmsDestination;
use Infobip\Model\SmsTextualMessage;
use Infobip\Model\SmsAdvancedTextualRequest;

require "../vendor/autoload.php";

    $number = $_POST["number"];
    $message = $_POST["message"];

    $base_url = "8kdppe.api.infobip.com";
    $api_key = "42a926a793ad6ba2d3e2112cb98746eb-76e19dc5-3d03-491c-8fe7-131fbd0e67d8";

    $configuration = new Configuration(host: $base_url, apiKey: $api_key);

    $api = new SmsApi(config: $configuration);

    $destination = new SmsDestination(to: $number);

    $message = new SmsTextualMessage(
        destinations: [$destination],
        text: $message
    );

    $request = new SmsAdvancedTextualRequest(messages: [$message]);

    $respose = $api->sendSmsMessage($request);

    echo "Message sent";

?>