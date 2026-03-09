<?php
/**
 * YooKassa driver for Omnipay payment processing library
 *
 * @link      https://github.com/igor-tv/omnipay-yookassa
 * @package   omnipay-yookassa
 * @license   MIT
 * @copyright Copyright (c) 2021, Igor Tverdokhleb, igor-tv@mail.ru
 */

namespace Omnipay\YooKassa\Message;

use Omnipay\Common\Exception\InvalidResponseException;
use Omnipay\Common\Message\ResponseInterface;

/**
 * Class IncomingNotificationRequest.
 *
 * @author Dmytro Naumenko <d.naumenko.a@gmail.com>
 * @method IncomingNotificationResponse send()
 */
class IncomingNotificationRequest extends AbstractRequest
{
    public function getData()
    {
        $ip = $this->httpRequest->getClientIp();
        $allowedSubnets = [
            '185.71.76.0/27',
            '185.71.77.0/27',
            '77.75.153.0/25',
            '77.75.154.128/25',
            '77.75.156.11/32',
            '77.75.156.35/32',
            '2a02:5180::/32'
        ];
        $ipAllowed = false;
        foreach ($allowedSubnets as $subnet) {
            if ($this->ipInRange($ip, $subnet)) {
                $ipAllowed = true;
                break;
            }
        }
        if (!$ipAllowed) {
            throw new InvalidResponseException('Invalid IP address');
        }

        $body = $this->httpRequest->getContent();
        $data = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidResponseException('Invalid JSON');
        }

        $paymentId = $data['object']['id'] ?? null;
        $notifiedStatus = $data['object']['status'] ?? null;
        if (!$paymentId || !$notifiedStatus) {
            throw new InvalidResponseException('Missing payment data');
        }

        try {
            $paymentInfo = $this->getYooKassaClient()->getPaymentInfo($paymentId);
            $actualStatus = $paymentInfo->getStatus();
            if ($actualStatus !== $notifiedStatus) {
                throw new InvalidResponseException('Status mismatch');
            }
        } catch (\Throwable $e) {
            throw new InvalidResponseException('Status verification failed: ' . $e->getMessage());
        }

        return $data;
    }

    private function ipInRange($ip, $range) {
        if (strpos($range, '/') === false) {
            $range .= '/32';
        }
        if (strpos($ip, ':') !== false) { // IPv6
            list($subnet, $bits) = explode('/', $range);
            $ip = inet_pton($ip);
            $subnet = inet_pton($subnet);
            $mask = -1 << (128 - $bits);
            $subnet &= $mask;
            return ($ip & $mask) == $subnet;
        } else { // IPv4
            list($subnet, $bits) = explode('/', $range);
            $ip = ip2long($ip);
            $subnet = ip2long($subnet);
            $mask = -1 << (32 - $bits);
            $subnet &= $mask;
            return ($ip & $mask) == $subnet;
        }
    }

    /**
     * Send the request with specified data.
     *
     * @param  mixed $data The data to send
     * @throws InvalidResponseException
     * @return ResponseInterface
     */
    public function sendData($data): ResponseInterface
    {
        try {
            return new IncomingNotificationResponse($this, $data);
        } catch (\Throwable $e) {
            throw new InvalidResponseException(
                'Error communicating with payment gateway: ' . $e->getMessage(),
                $e->getCode()
            );
        }
    }
}
