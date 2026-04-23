<?php
declare(strict_types=1);

namespace Focus\OrderSubmitKSystem\Action;

use Exception;
use Magento\Framework\Exception\LocalizedException;
use Psr\Http\Message\ResponseInterface;
use function json_decode;

/**
 * @class KSystemProcessResponse
 */
class KSystemProcessResponse
{
    /**
     * @throws LocalizedException
     */
    final public function processResponse(ResponseInterface $response): ?array
    {
        $responseBody = (string)$response->getBody();
        try {
            $responseData = json_decode($responseBody, true);
        } catch (Exception $e) {
            $responseData = [];
        }

        /** Ensure response has the necessary keys */
        if (isset($responseData['status']) && $responseData['status'] === true) {
            $data = $responseData;

            if (!isset($data['url'])) {
                throw new LocalizedException(__('URL not found in the response.'));
            }

            if (!isset($data['code'])) {
                throw new LocalizedException(__('Code not found in the response.'));
            }

            return [
                'url' => $data['url'],
                'code' => $data['code'],
                'message' => $data['message'] ?? __('No message provided.'),
            ];
        }

        /** Handle error responses */
        $errorMsg = $responseData['error'] ?? __('There was a problem: %1', $responseBody);
        if (!in_array($response->getStatusCode(), [200, 201], true)) {
            throw new LocalizedException($errorMsg);
        }

        return null;
    }

}
