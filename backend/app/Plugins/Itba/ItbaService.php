<?php

namespace App\Plugins\Itba;

use App\Models\Plugins\ItbaVehicle;
use App\Models\Plugins\ItbaVisitor;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;
use App\Models\Common\Item;
use Modules\CustomFields\Models\Field;
use Modules\CustomFields\Models\FieldValue;


class ItbaService
{
    private Client $httpClient;
    private ?string $token = null;

    const LOGIN_ENDPOINT = '/user/login';
    const RESERVATION_SEARCH_ENDPOINT = '/reservations/search';
    const INVOICE_CREATION_ENDPOINT = '/invoice';

    const ENTRANCE_TICKET_CUSTOM_FIELD    = 'entrance_ticket';
    const REQUIRE_RESERVATION_CUSTOM_FIELD    = 'require_reservation';
    const SHOOTING_RANGE_CUSTOM_FIELD    = 'shooting_range';
    const PACKAGE_TYPE_ID_CUSTOM_FIELD    = 'package_type_id';

    public function __construct()
    {
        $this->validateConfiguration();

        $this->httpClient = new Client([
            'base_uri' => env('ITBA_BASE_URL'),
            'timeout' => 10.0,
        ]);
    }

    private function validateConfiguration(): void
    {
        if (!setting('itba_service_enabled')) {
            throw new \Exception('ITBA Service is disabled.');
        }

        if (!setting('pos.general.itba_service_username') || !setting('pos.general.itba_service_password')) {
            throw new \Exception('ITBA Service username or password is not set.');
        }
    }

    /**
     * Authenticates the service with the ITBA API using the provided credentials.
     *
     * @param string $username The username for the ITBA service.
     * @param string $password The password for the ITBA service.
     * 
     * @throws \Exception If authentication fails or the token is not received.
     */
    private function authenticate(string $username, string $password): void
    {
        $response = $this->sendRequest('POST', self::LOGIN_ENDPOINT, [
            'json' => compact('username', 'password')
        ]);

        $this->token = $response['token'] ?? null;

        if (!$this->token) {
            throw new \Exception('Authentication failed: No token received.');
        }
    }

    /**
     * Searches for a reservation by its number.
     *
     * @param string $reservationNumber The reservation number to search for.
     * 
     * @return array|null The reservation details as an associative array, or null if not found.
     *
     * @throws \Exception If the request fails or the API returns an error.
     */
    public function searchReservation(string $reservationNumber): ?array
    {
        $this->authenticate(
            setting('pos.general.itba_service_username'),
            setting('pos.general.itba_service_password')
        );

        $response = $this->sendRequest('GET', self::RESERVATION_SEARCH_ENDPOINT, [
            'query' => compact('reservationNumber'),
        ]);
        return $response['data'][0] ?? null;
    }

    /**
     * Creates an invoice in the ITBA system with the given details.
     *
     * @param array $invoiceDetails An associative array containing invoice data (e.g., customer, items, total).
     * 
     * @return array|null The response from the API as an associative array, or null if the operation fails.
     *
     * @throws \Exception If the request fails or the API returns an error.
     */
    public function createInvoice(array $invoiceDetails): ?array
    {
        $this->authenticate(
            setting('pos.general.itba_service_username'),
            setting('pos.general.itba_service_password')
        );

        $payload = $this->prepareInvoicePayload($invoiceDetails);

        return $this->sendRequest('POST', self::INVOICE_CREATION_ENDPOINT, [
            'json' => $payload,
        ]);
    }

    private function prepareInvoicePayload(array $details): array
    {
        $itbaPayload = [
            'customerName' => $details['customerName'] ?? null,
            'email' => $details['contact_email'] ?? null,
            'phoneNumber' => $details['contact_phone'] ?? null,
            'idNumber' => $details['idNumber'] ?? null,
            'idType' => $details['idType'] ?? null,
            'reservationNumber' => $details['reservationNumber'] ?? null,
            'packageTypeId' => $details['packageTypeId'] ?? null,
            'receiptNumber' => $details['document_number'] ?? null,
            'visitors' => $this->prepareVisitorsPayload($details['visitors'] ?? []),
            'vehicles' => $this->prepareVehiclesPayload($details['vehicles'] ?? []),
            'totalPrice' => $details['amount_without_tax'] ?? 0.0,
            'totalTaxAmount' => $details['total_tax_amount'] ?? 0.0,
            'totalPriceIncludeTax' => $details['amount'] ?? 0.0,
            'lineItems' => $this->prepareLineItemsPayload($details['items'] ?? []),
        ];
        Log::error('itbaPayload :');
        Log::error($itbaPayload);
        return $itbaPayload;
    }

    private function prepareVisitorsPayload(array $visitors): array
    {
        return array_map(fn($v) => [
            'firstName' => $v['firstName'] ?? null,
            'lastName' => $v['lastName'] ?? null,
            'idType' => $v['idType'] ?? 'GCC_ID',
            'idNumber' => $v['idNumber'] ?? null,
            'nationality' => $v['nationality'] ?? null,
        ], $visitors);
    }

    private function prepareVehiclesPayload(array $vehicles): array
    {
        return array_map(fn($v) => [
            'model' => $v['model'] ?? null,
            'make' => $v['make'] ?? null,
            'registration' => $v['registration'] ?? null,
            'plateNumber' => $v['plateNumber'] ?? null,
        ], $vehicles);
    }

    private function prepareLineItemsPayload(array $items): array
    {
        return array_map(fn($item) => [
            'serviceName' => $item['name'] ?? null,
            'quantity' => $item['quantity'] ?? 1,
            'unitPrice' => $item['price'] ?? 0.0,
            'totalPrice' => ($item['price'] ?? 0.0) * ($item['quantity'] ?? 1),
        ], $items);
    }

    private function sendRequest(string $method, string $endpoint, array $options = []): ?array
    {
        if (!$this->token && $endpoint !== self::LOGIN_ENDPOINT) {
            throw new \Exception('Authentication token is required.');
        }

        // Add Authorization header
        $options['headers']['Authorization'] = "Bearer {$this->token}";

        // Append the `site=all` query parameter
        $queryParams = $options['query'] ?? [];
        $queryParams['site'] = 'all';
        $options['query'] = $queryParams;

        try {
            $response = $this->httpClient->request($method, $endpoint, $options);
            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            Log::error("ITBA Service error [{$endpoint}]: " . $e->getMessage());
            throw new \Exception('An error occurred while communicating with the ITBA service.');
        }
    }

    public function createVisitorsAndVehicles(array $data): void
    {
        $documentId = $data['id'];

        // Create visitors
        foreach ($data['visitors'] ?? [] as $visitor) {
            ItbaVisitor::create([
                'document_id' => $documentId,
                'first_name' => $visitor['firstName'] ?? null,
                'last_name' => $visitor['lastName'] ?? null,
                'id_type' => $visitor['idType'] ?? null,
                'id_number' => $visitor['idNumber'] ?? null,
                'nationality' => $visitor['nationality'] ?? null,
            ]);
        }

        // Create vehicles
        foreach ($data['vehicles'] ?? [] as $vehicle) {
            ItbaVehicle::create([
                'document_id' => $documentId,
                'model' => $vehicle['model'] ?? null,
                'make' => $vehicle['make'] ?? null,
                'registration' => $vehicle['registration'] ?? null,
                'plate_number' => $vehicle['plateNumber'] ?? null,
            ]);
        }
    }


    public function getProductCustomFields($id)
    {
        $entranceTicketCustomFieldId = Field::where('name', self::ENTRANCE_TICKET_CUSTOM_FIELD)->first()?->id;
        $entranceTicketCustometFieldValue = FieldValue::where('field_id', $entranceTicketCustomFieldId)
            ->where('model_type', 'App\Models\Common\Item')
            ->where('model_id', $id)
            ->first()?->value;

        $requireReservationCustomFieldId = Field::where('name', self::REQUIRE_RESERVATION_CUSTOM_FIELD)->first()?->id;
        $requireReservationCustometFieldValue = FieldValue::where('field_id', $requireReservationCustomFieldId)
            ->where('model_type', 'App\Models\Common\Item')
            ->where('model_id', $id)
            ->first()?->value;

        $shootingRangeCustomFieldId = Field::where('name', self::SHOOTING_RANGE_CUSTOM_FIELD)->first()?->id;
        $shootingRangeCustometFieldValue = FieldValue::where('field_id', $shootingRangeCustomFieldId)
            ->where('model_type', 'App\Models\Common\Item')
            ->where('model_id', $id)
            ->first()?->value;

        $packageTypeIdCustomFieldId = Field::where('name', self::PACKAGE_TYPE_ID_CUSTOM_FIELD)->first()?->id;
        $packageTypeIdCustomFieldValue = FieldValue::where('field_id', $packageTypeIdCustomFieldId)
            ->where('model_type', 'App\Models\Common\Item')
            ->where('model_id', $id)
            ->first()?->value;

        $data['entrance_ticket'] = isset($entranceTicketCustometFieldValue) && $entranceTicketCustometFieldValue == "1" ? true : false;
        $data['require_reservation'] = isset($requireReservationCustometFieldValue) && $requireReservationCustometFieldValue == "1" ? true : false;
        $data['shooting_range'] = isset($shootingRangeCustometFieldValue) && $shootingRangeCustometFieldValue == "1" ? true : false;
        $data['package_typ_id'] = isset($packageTypeIdCustomFieldValue) ? $packageTypeIdCustomFieldValue : null;

        return $data;
    }
}
