<?php

namespace Kavoshgaran\Hesabfa;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Hesabfa Api
 */
class HesabfaApi
{
    const LOG_TITLE = 'HESABFA Api';
    const BASE_URL = 'https://api.hesabfa.com/v1/';

    const USER_TYPE_UNKNOWN = 0;
    const USER_TYPE_REAL = 1;
    const USER_TYPE_LEGAL = 2;

    public function isDebug(): bool
    {
        return config('app.debug');
    }

    public function getAuthData(): array
    {
        return [
            'apiKey' => config('services.hesabfa.api_key'),
            'userId' => config('services.hesabfa.username'),
            'password' => config('services.hesabfa.password'),
            'loginToken' => config('services.hesabfa.login_token'),
        ];
    }

    public function getErrorDescription($result): string
    {
        switch ($result['ErrorCode']) {
            case '100':
                return 'InternalServerError';
            case '101':
                return 'TooManyRequests';
            case '103':
                return 'MissingData';
            case '104':
                return 'MissingParameter' . '. ErrorMessage: ' . $result['ErrorMessage'];
            case '105':
                return 'ApiDisabled';
            case '106':
                return 'UserIsNotOwner';
            case '107':
                return 'BusinessNotFound';
            case '108':
                return 'BusinessExpired';
            case '110':
                return 'IdMustBeZero';
            case '111':
                return 'IdMustNotBeZero';
            case '112':
                return 'ObjectNotFound' . '. ErrorMessage: ' . $result['ErrorMessage'];
            case '113':
                return 'MissingApiKey';
            case '114':
                return 'ParameterIsOutOfRange' . '. ErrorMessage: ' . $result['ErrorMessage'];
            case '190':
                return 'ApplicationError' . '. ErrorMessage: ' . $result['ErrorMessage'];

            default:
                return 'unknown';
        }
    }

    /**
     * @param $url
     * @param array $data
     * @param array $headers
     * @throws Exception
     */
    public function post($url, array $data = [], array $headers = []): array
    {
        $body = array_merge($this->getAuthData(), $data);

        return $this->postWithoutAuth($url, $body, $headers);
    }

    /**
     * @param $url
     * @param array $data
     * @param array $headers
     * @return array|mixed|null
     * @throws Exception
     */
    public function postWithoutAuth($url, array $data = [], array $headers = []): array
    {
//        if ($this->isDebug()) Log::info(self::LOG_TITLE . " request - Url: $url", $data);

        $promise = Http::withoutVerifying()
            ->acceptJson()
            ->post($url, $data);

        $result = $promise->json();

        if ($promise->failed()) {

            $message = $promise->status() . ' failed';

            Log::error(self::LOG_TITLE . " error : $message - Url: $url: ", $result ?? []);

            throw new Exception($message, $promise->status());
        }

        if ($result == null) {
            $message = 'empty result';

            Log::error(self::LOG_TITLE . " error : $message - Url: $url: ", []);

            throw new Exception($message);
        }

        if ($result['Success'] == false) {
            $message = $this->getErrorDescription($result);

            Log::error(self::LOG_TITLE . " error : $message - Url: $url: ", $result ?? []);

            throw new Exception($message);
        }

        if ($this->isDebug()) Log::info(self::LOG_TITLE . " result - Url: $url: ", $result ?? []);

        usleep(1.1 * 1000000);

        return $result['Result'];
    }

    /**
     * @throws Exception
     */
    public function contactGet($code): array
    {
        $url = self::BASE_URL . 'contact/get';
        $data = [
            'code' => $code,
        ];

        return $this->post($url, $data);
    }

    /**
     * @param $idList
     * @return array|mixed
     * @throws Exception
     */
    public function contactGetById($idList): array
    {
        $url = self::BASE_URL . 'contact/getById';
        $data = [
            'idList' => $idList,
        ];

        return $this->post($url, $data);
    }

    /**
     * @param $queryInfo
     * @return array|mixed
     * @throws Exception
     */
    public function contactGetContacts($queryInfo): array
    {
        $url = self::BASE_URL . 'contact/getcontacts';
        $data = [
            'queryInfo' => $queryInfo,
        ];

        return $this->post($url, $data);
    }

    /**
     * @param array $contact
     * @return array
     */
    public function contactSave(array $contact): array
    {
        $url = self::BASE_URL . 'contact/save';
        $data = [
            'contact' => $contact,
        ];

        return $this->post($url, $data);
    }

    /**
     * @param $contacts
     * @return array|mixed
     * @throws Exception
     */
    public function contactBatchSave($contacts)
    {
        $url = self::BASE_URL . 'contact/batchsave';
        $data = [
            'contacts' => $contacts,
        ];

        return $this->post($url, $data);
    }

    /**
     * @param $code
     * @return array|mixed
     * @throws Exception
     */
    public function contactDelete($code)
    {
        $url = self::BASE_URL . 'contact/delete';
        $data = [
            'code' => $code,
        ];

        return $this->post($url, $data);
    }

    /**
     * @param $phone
     * @param $email
     * @return array|mixed
     * @throws Exception
     */
    public function contactGetByPhoneOrEmail($phone, $email)
    {
        $url = self::BASE_URL . 'contact/findByPhoneOrEmail';
        $data = [
            'mobile' => $phone,
            'email' => $email,
            'phone' => $phone,
        ];

        return $this->post($url, $data);
    }

    //Items functions

    /**
     * @param $code
     * @return array|mixed
     * @throws Exception
     */
    public function itemGet($code)
    {
        $url = self::BASE_URL . 'item/get';
        $data = [
            'code' => $code,
        ];

        return $this->post($url, $data);
    }

    /**
     * @param $barcode
     * @return array|mixed
     * @throws Exception
     */
    public function itemGetByBarcode($barcode)
    {
        $url = self::BASE_URL . 'item/getByBarcode';
        $data = [
            'barcode' => $barcode,
        ];

        return $this->post($url, $data);
    }

    /**
     * @param $idList
     * @return array|mixed
     * @throws Exception
     */
    public function itemGetById($idList)
    {
        $url = self::BASE_URL . 'item/getById';
        $data = array(
            'idList' => $idList,
        );

        return $this->post($url, $data);
    }

    /**
     * @param null $queryInfo
     * @return array|mixed
     * @throws Exception
     */
    public function itemGetItems($queryInfo = null)
    {
        $url = self::BASE_URL . 'item/getitems';
        $data = array(
            'queryInfo' => $queryInfo,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $item
     * @return array|mixed
     * @throws Exception
     */
    public function itemSave($item)
    {
        $url = self::BASE_URL . 'item/save';
        $data = array(
            'item' => $item,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $items
     * @return array|mixed
     * @throws Exception
     */
    public function itemBatchSave($items)
    {
        $url = self::BASE_URL . 'item/batchsave';
        $data = array(
            'items' => $items,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $code
     * @return array|mixed
     * @throws Exception
     */
    public function itemDelete($code)
    {
        $url = self::BASE_URL . 'item/delete';
        $data = array(
            'code' => $code,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $warehouseCode
     * @param $codes
     * @return array|mixed
     * @throws Exception
     */
    public function itemGetQuantity($warehouseCode, $codes)
    {
        $url = self::BASE_URL . 'item/GetQuantity';
        $data = array(
            'warehouseCode' => $warehouseCode,
            'codes' => $codes,
        );

        return $this->post($url, $data);
    }

    //Invoice functions

    /**
     * @param $number
     * @param int $type
     * @return array|mixed
     * @throws Exception
     */
    public function invoiceGet($number, $type = 0)
    {
        $url = self::BASE_URL . 'invoice/get';
        $data = array(
            'number' => $number,
            'type' => $type,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $id
     * @return array|mixed
     * @throws Exception
     */
    public function invoiceGetById($id)
    {
        $url = self::BASE_URL . 'invoice/getById';
        $data = array(
            'id' => $id,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $idList
     * @return array|mixed
     * @throws Exception
     */
    public function invoiceGetByIdList($idList)
    {
        $url = self::BASE_URL . 'invoice/getById';
        $data = array(
            'idList' => $idList,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $queryinfo
     * @param int $type
     * @return array|mixed
     * @throws Exception
     */
    public function invoiceGetInvoices($queryinfo, $type = 0)
    {
        $url = self::BASE_URL . 'invoice/getinvoices';
        $data = array(
            'type' => $type,
            'queryInfo' => $queryinfo,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $invoice
     * @return array|mixed
     * @throws Exception
     */
    public function invoiceSave($invoice)
    {
        $url = self::BASE_URL . 'invoice/save';
        $data = array(
            'invoice' => $invoice,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $number
     * @param int $type
     * @return array|mixed
     * @throws Exception
     */
    public function invoiceDelete($number, $type = 0)
    {
        $url = self::BASE_URL . 'invoice/delete';
        $data = array(
            'code' => $number,
            'type' => $type,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $number
     * @param $bankCode
     * @param $date
     * @param $amount
     * @param null $transactionNumber
     * @param null $description
     * @param int $transactionFee
     * @return array|mixed
     * @throws Exception
     */
    public function invoiceSavePayment($number, $bankCode, $date, $amount, $transactionNumber = null, $description = null, $transactionFee = 0)
    {
        $url = self::BASE_URL . 'invoice/savepayment';
        $data = array(
            'number' => (int)$number,
            'bankCode' => (int)$bankCode,
            'date' => $date,
            'amount' => $amount,
            'transactionNumber' => $transactionNumber,
            'description' => $description,
            'transactionFee' => $transactionFee,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $number
     * @param int $type
     * @return array|mixed
     * @throws Exception
     */
    public function invoiceGetOnlineInvoiceURL($number, $type = 0)
    {
        $url = self::BASE_URL . 'invoice/getonlineinvoiceurl';
        $data = array(
            'number' => $number,
            'type' => $type,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $items
     * @return array|mixed
     * @throws Exception
     */
    public function itemUpdateOpeningQuantity($items)
    {
        $url = self::BASE_URL . 'item/UpdateOpeningQuantity';
        $data = array(
            'items' => $items,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $receipt
     * @return array|mixed
     * @throws Exception
     */
    public function saveWarehouseReceipt($receipt)
    {
        $url = self::BASE_URL . 'invoice/SaveWarehouseReceipt';
        $data = array(
            'deleteOldReceipts' => true,
            'receipt' => $receipt,
        );

        return $this->post($url, $data);
    }

    /**
     * @param $idList
     * @return array|mixed
     * @throws Exception
     */
    public function warehouseReceiptGetByIdList($idList)
    {
        $url = self::BASE_URL . 'invoice/getWarehouseReceipt';
        $data = array(
            'idList' => $idList,
        );

        return $this->post($url, $data);
    }

    //Settings functions

    /**
     * @param $url
     * @param $hookPassword
     * @return array|mixed
     * @throws Exception
     */
    public function settingSetChangeHook($url, $hookPassword)
    {
        $url = self::BASE_URL . 'setting/SetChangeHook';
        $data = array(
            'url' => $url,
            'hookPassword' => $hookPassword,
        );

        return $this->post($url, $data);
    }

    /**
     * @param int $start
     * @return array|mixed
     * @throws Exception
     */
    public function settingGetChanges($start = 0)
    {
        $url = self::BASE_URL . 'setting/GetChanges';
        $data = array(
            'start' => $start,
        );
        return $this->post($url, $data);
    }

    /**
     * @return array|mixed
     * @throws Exception
     */
    public function settingGetBanks()
    {
        $url = self::BASE_URL . 'setting/getBanks';
        return $this->request($method);
    }

    /**
     * @return array|mixed
     * @throws Exception
     */
    public function settingGetProjects()
    {
        $url = self::BASE_URL . 'setting/getProjects';
        return $this->request($method);
    }

    /**
     * @return array|mixed
     * @throws Exception
     */
    public function settingGetSalesmen()
    {
        $url = self::BASE_URL . 'setting/getSalesmen';
        return $this->request($method);
    }

    /**
     * @return array|mixed
     * @throws Exception
     */
    public function settingGetCurrency()
    {
        $url = self::BASE_URL . 'setting/getCurrency';

        return $this->request($method);
    }

    /**
     * @return array|mixed
     * @throws Exception
     */
    public function settingGetFiscalYear()
    {
        $url = self::BASE_URL . 'setting/GetFiscalYear';

        return $this->request($method);
    }

    /**
     * @return array|mixed
     * @throws Exception
     */
    public function settingGetWarehouses()
    {
        $url = self::BASE_URL . 'setting/GetWarehouses';
        return $this->request($method);
    }

    /**
     * @return array|mixed
     * @throws Exception
     */
    public function fixClearTags()
    {
        $url = self::BASE_URL . 'fix/clearTag';
        return $this->request($method);
    }

    /**
     * @return array|mixed
     * @throws Exception
     */
    public function settingGetSubscriptionInfo()
    {
        $url = self::BASE_URL . 'setting/getBusinessInfo';
        return $this->request($method);
    }
}
