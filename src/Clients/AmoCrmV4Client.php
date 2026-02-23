<?php

namespace App\Clients;

use Exception;
use ErrorException;

class AmoCrmV4Client
{
    var $curl = null;
    var $subDomain = "ilnarabkadyrov.amocrm.ru"; #Наш аккаунт - поддомен

    var $client_id = "cd360cdd-4f6a-41e7-8142-9cc1ac94d43c";
    var $client_secret = "wsvzshsGpX7CnnCzyjdsTWLtio047uUw5k3aCLWHWkqKN2LA5BxJ17XCyYnlCHKX";
    var $code = "def50200d3de1ba3608e71d89a9f85328805c71517d2b8ef1432da9618759bbda29fa59120b33fe9c02bd0a1e3a00e302637a8faa714442801a763bee161860da3ea17396ab9fec0feb564c0558278a8b588b94501b7fed46517496b01c2292c2c213c4a84ba17e7d1cd45e93e657bbc942d450933edcf692a686efe73ed774c074e924d0268f04895713799d667a1838771c3a0e28eb47512612e2a6a39d1d8fbd65fc8868ac0d4b75267f56d489bebe6fa98eb8f1eb4dc882bd33f335cfdb9b4d37e1b39763a01e100de65afbeca1c8103a3f0085b4a93167f700877692578ea9f74127da5207e5798e8d8ed16a6233616d53088c6ccfa6456f246779518e1a0b5609d275b8acadfa961af7bcb862e6eeaf9d9df1dd9eb8b1943ee49bf996a8c0ed0dd774f0fe543c00349f28a0a90ab2d9ee939ba63725bae6efc735518fb00c1d058e8c9cfb305ad1b5d1ba3ab941960d47beeb83aa8e15c7055a7557c3f375f69ebefba2def0c7ae5ed598d94a0b622287d26f2d1f9aee1346e54744bfdc36f56b31965d57d2becbbc7adf01c8cfc4dce3fb1bf1243f560e62e57342c6bd13f76fe279af4e27092ec4a558054fda25b68cf0b84d18426e00d99f86698e94560bfac9e954db11b9a867c0529fb278b93b9e2bab7b9a6b6ebccc0fb03c74169a3ea61a2b38f829989d1234e3a6b60972c0d";
    var $redirect_uri = "https://ilnarabkadyrov.amocrm.ru";

    var $access_token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiIsImp0aSI6IjNiMGVhYzFlMmU5ZDkwZDk2NWIzN2ZiMWE3M2I1ZmY3YjE1NTg3MmMzYzM5NWUyZTE4ZTNhY2YwNTRlNjcyMjgyNGQ2Y2MxYzg1NzdlYmRiIn0.eyJhdWQiOiJjZDM2MGNkZC00ZjZhLTQxZTctODE0Mi05Y2MxYWM5NGQ0M2MiLCJqdGkiOiIzYjBlYWMxZTJlOWQ5MGQ5NjViMzdmYjFhNzNiNWZmN2IxNTU4NzJjM2MzOTVlMmUxOGUzYWNmMDU0ZTY3MjI4MjRkNmNjMWM4NTc3ZWJkYiIsImlhdCI6MTc3MTg3NTU3MiwibmJmIjoxNzcxODc1NTcyLCJleHAiOjE3NzIyMzY4MDAsInN1YiI6IjEzNTM4NzU4IiwiZ3JhbnRfdHlwZSI6IiIsImFjY291bnRfaWQiOjMyOTIwNDUwLCJiYXNlX2RvbWFpbiI6ImFtb2NybS5ydSIsInZlcnNpb24iOjIsInNjb3BlcyI6WyJwdXNoX25vdGlmaWNhdGlvbnMiLCJmaWxlcyIsImNybSIsImZpbGVzX2RlbGV0ZSIsIm5vdGlmaWNhdGlvbnMiXSwiaGFzaF91dWlkIjoiNWE0NDBhZmEtZDBkOC00MGJlLThmNWQtNTdlOTExMDNjZGE4IiwiYXBpX2RvbWFpbiI6ImFwaS1iLmFtb2NybS5ydSJ9.BMvbnkSRh58zLB4_ZQ6eOJfISPWxULDNLp63pmCpcmJLyxJxxJ4K13yP4FNBifM0zS51zsDbjBQF3GMM43VePIQ9uz1bi5RXjDNQOe5a7W4OBI9UdkXeiP5agNdvGdWX_n1Rx4Glchlev5zt6qFBMWJeZjCEKHvChfsFSxb0l8aTuGANq3MR1Z9u8U-S8N_ChBiD8PCmYBI1mInMtoXld__8Ka1vqxSld9LAZbctQvVzofwAP41uxm2QTY5rVd7ECzWYHuZ0W5JXa4t17vWMwobA3-nC4y4mOj0rFREcf781spHdS-hDU1EM7gNt_jNjtw4erIVw79oCEhCpU5GjIg";

    var $token_file = "TOKEN.txt";

    function __construct($subDomain, $client_id, $client_secret, $code, $redirect_uri)
    {
        $this->subDomain = $subDomain;
        $this->client_id = $client_id;
        $this->client_secret = $client_secret;
        $this->code = $code;
        $this->redirect_uri = $redirect_uri;
        
        if(file_exists($this->token_file)) {
            $expires_in = json_decode(file_get_contents("TOKEN.txt"))->{'expires_in'};
            if($expires_in < time()) {
                $this->access_token = json_decode(file_get_contents("TOKEN.txt"))->{'access_token'};
                $this->GetToken(true);
            }
            else
                $this->access_token = json_decode(file_get_contents("TOKEN.txt"))->{'access_token'};
        }
        else
            $this->GetToken();
    }

    function GetToken($refresh = false){
        $link = 'https://' . $this->subDomain . '.amocrm.ru/oauth2/access_token'; //Формируем URL для запроса

        /** Соберем данные для запроса */
        if($refresh)
        {
            $data = [
                'client_id' => $this->client_id,
                'client_secret' => $this->client_secret,
                'grant_type' => 'refresh_token',
                'refresh_token' => json_decode(file_get_contents("TOKEN.txt"))->{'refresh_token'},
                'redirect_uri' => $this->redirect_uri
            ];
        } else {
            $data = [
                'client_id' => $this->client_id,
                'client_secret' => $this->client_secret,
                'grant_type' => 'authorization_code',
                'code' => $this->code,
                'redirect_uri' => $this->redirect_uri
            ];
        }

        $curl = curl_init(); //Сохраняем дескриптор сеанса cURL
        /** Устанавливаем необходимые опции для сеанса cURL  */
        curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl,CURLOPT_USERAGENT,'amoCRM-oAuth-client/1.0');
        curl_setopt($curl,CURLOPT_URL, $link);
        curl_setopt($curl,CURLOPT_HTTPHEADER,['Content-Type:application/json']);
        curl_setopt($curl,CURLOPT_HEADER, false);
        curl_setopt($curl,CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($curl,CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($curl,CURLOPT_SSL_VERIFYPEER, 1);
        curl_setopt($curl,CURLOPT_SSL_VERIFYHOST, 2);
        $out = curl_exec($curl); //Инициируем запрос к API и сохраняем ответ в переменную
        $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        /** Теперь мы можем обработать ответ, полученный от сервера. Это пример. Вы можете обработать данные своим способом. */
        $code = (int)$code;
        $errors = [
            400 => 'Bad request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Not found',
            500 => 'Internal server error',
            502 => 'Bad gateway',
            503 => 'Service unavailable',
        ];

        try
        {
            /** Если код ответа не успешный - возвращаем сообщение об ошибке  */
            if ($code < 200 || $code > 204) {
                throw new Exception(isset($errors[$code]) ? $errors[$code] : 'Undefined error', $code);
            }
        }
        catch(Exception $e)
        {
            echo $out;
            die('Ошибка: ' . $e->getMessage() . PHP_EOL . 'Код ошибки: ' . $e->getCode());
        }

        /**
         * Данные получаем в формате JSON, поэтому, для получения читаемых данных,
         * нам придётся перевести ответ в формат, понятный PHP
         */
        $response = json_decode($out, true);

        $this->access_token = $response['access_token'];

        $token = [
            'access_token' => $response['access_token'], //Access токен
            'refresh_token' => $response['refresh_token'], //Refresh токен
            'token_type' => $response['token_type'], //Тип токена
            'expires_in' => time() + $response['expires_in'] //Через сколько действие токена истекает
        ];

        file_put_contents("TOKEN.txt", json_encode($token));
    }

    function CurlRequest($link, $method, $PostFields = [])
    {
        /** Формируем заголовки */
        $headers = [
            'Authorization: Bearer ' . $this->access_token,
            'Content-Type: application/json'
        ];

        $curl = curl_init();
        curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl,CURLOPT_USERAGENT,'amoCRM-oAuth-client/1.0');
        curl_setopt($curl,CURLOPT_URL, $link);
        if ($method == "POST" || $method == 'PATCH') {
            curl_setopt($curl,CURLOPT_POSTFIELDS, json_encode($PostFields));
        }
        curl_setopt($curl,CURLOPT_CUSTOMREQUEST,$method);
        curl_setopt($curl,CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl,CURLOPT_HEADER, false);
        curl_setopt($curl,CURLOPT_SSL_VERIFYPEER, 1);
        curl_setopt($curl,CURLOPT_SSL_VERIFYHOST, 2);
        $out = curl_exec($curl); //Инициируем запрос к API и сохраняем ответ в переменную
        //var_dump($out);
        $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        
        /* Теперь мы можем обработать ответ, полученный от сервера. Это пример. Вы можете обработать данные своим способом. */
        $code = (int) $code;
        $errors = array(
            301 => 'Moved permanently',
            400 => 'Bad request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Not found',
            500 => 'Internal server error',
            502 => 'Bad gateway',
            503 => 'Service unavailable',
        );

        try
        {
            #Если код ответа не равен 200 или 204 - возвращаем сообщение об ошибке
            if ($code != 200 && $code != 204) {
                throw new Exception(isset($errors[$code]) ? $errors[$code] : 'Undescribed error', $code);
            }

        } catch (Exception $E) {
            $this->Error('Ошибка: ' . $E->getMessage() . PHP_EOL . 'Код ошибки: ' . $E->getCode() . $link);
        }


        return $out;
    }

    function GETRequestApi($service, $params = [])
    {
        $result = '';
        try {
            $url = "";
            if ($params !== []) {
                $params = ToGetArray($params);
                $url = 'https://' . $this->subDomain . '.amocrm.ru/api/v4/' . $service . '?' . $params;
            } else
                $url = 'https://' . $this->subDomain . '.amocrm.ru/api/v4/' . $service;

            $result = json_decode($this->CurlRequest($url, 'GET'), true);

            usleep(250000);

        } catch (ErrorException $e) {
            $this->Error($e);
        }

        return $result;
    }

    function POSTRequestApi($service, $params = [], $method = "POST")
    {   
        $result = '';
        try {
            $url = 'https://' . $this->subDomain . '.amocrm.ru/api/v4/' . $service;

            $result = json_decode($this->CurlRequest($url, $method, $params), true);

            usleep(250000);

        } catch (ErrorException $e) {
            $this->Error($e);
        }

        return $result;
    }

    function GETAll($entity, $custom_params = null){
        $array = [];
        $i = 1;

        if ($entity == 'leads') {
            $with = 'contacts';
        } else if ($entity == 'contacts') {
            $with = 'leads';
        } else {
            $with = 'leads,contacts';
        }

        $params = [
            'limit' => 250,
            'with' => $with
        ];

        do {
            if ($custom_params != null){
                foreach ($custom_params as $key => $param){
                    $params[$key] = $param;
                }
            }
            $params['page'] = $i;
            $array_temp = $this->GETRequestApi($entity, $params)['_embedded'][$entity];
            if ($array_temp == null)
                break;
            foreach ($array_temp as $elem) {
                array_push($array, $elem);
            }
            $i++;
        } while ($array_temp != null);

        return $array;
    }

    function Error($e){
        file_put_contents("ERROR_LOG.txt", $e);
    }
}

function ToGetArray($array){
    $result = "";

    foreach ($array as $key => $value)
    {
        $result .= $key . "=" . $value . '&';
    }

    return substr($result,0,-1);
}