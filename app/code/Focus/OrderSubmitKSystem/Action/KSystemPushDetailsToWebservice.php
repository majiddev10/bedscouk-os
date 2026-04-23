<?php
declare(strict_types=1);

namespace Focus\OrderSubmitKSystem\Action;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Magento\Framework\Exception\LocalizedException;
use Focus\OrderSubmitKSystem\Logger\Logger;
use Focus\OrderSubmitKSystem\Model\Config;
use function json_encode;


/**
 * @class KSystemPushDetailsToWebservice
 */
class KSystemPushDetailsToWebservice
{
    private Config $config;
    private Logger $logger;
    private KSystemProcessResponse $kSystemProcessResponse;

    /**
     * @param Config $config
     * @param Logger $logger
     * @param KSystemProcessResponse $kSystemProcessResponse
     */
    public function __construct(
        Config                $config,
        Logger                $logger,
        KSystemProcessResponse $kSystemProcessResponse
    )
    {
        $this->config = $config;
        $this->logger = $logger;
        $this->kSystemProcessResponse = $kSystemProcessResponse;
    }

    /**
     * @throws GuzzleException
     * @throws LocalizedException
     */
    /**
     * Executes the API call to KSystem and processes the response.
     *
     * @param array $exportDetails The data to be sent to the API.
     * @return array|null Response data with consignment information.
     * @throws GuzzleException
     * @throws LocalizedException
     */
    final public function execute(array $exportDetails): ?array
    {
        $apiUrl = $this->config->kSystemGetApiUrl();
        $apiToken = $this->config->kSystemGetApiToken();

        $client = new Client();

        $options = [
            'headers' => [
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $apiToken,
            ],
            'body' => json_encode($exportDetails),
        ];

        $kSystemOrderUrl = null;
        $kSystemOrderCode = null;

        try {
            /** Make the POST request */
            $response = $client->post($apiUrl, $options);

            /** Process the response */
            $processResponse = $this->kSystemProcessResponse->processResponse($response);

            /** Validate the processed response */
            if (isset($processResponse['url'], $processResponse['code'])) {
                $kSystemOrderUrl = $processResponse['url'];
                $kSystemOrderCode = $processResponse['code'];
            } else {
                $this->logger->error('Invalid response data structure.', [
                    'response' => $processResponse,
                ]);
                throw new LocalizedException(__('Invalid response structure.'));
            }
        } catch (GuzzleException|LocalizedException $ex) {
            $this->logger->error('API Request failed: ' . $ex->getMessage(), [
                'details' => $exportDetails,
            ]);
            throw $ex;
        }

        return [
            'url' => $kSystemOrderUrl,
            'code' => $kSystemOrderCode,
        ];
    }

}

