<?php
namespace App\Controllers;

use App\Clients\AmoCrmV4Client;
use App\Config\Config;

class Questions{
    public $result;
    private $notes;
    private $tasks;
    private $tagList = [];
    private $amo;

    public function __construct() { //Подключение к amoCRM при создании объекта
        $this->amo = new AmoCrmV4Client(
            Config::get('SubDomain'), 
            Config::get('Client_ID'), 
            Config::get('Client_Secret'), 
            Config::get('CodeAPI'), 
            Config::get('Redirect_URI')
        );
    }

    public function Quest1(){   //Задание 1. Реализовать эндпоинт который будет обращаться в amoCRM к сделкам на этапе "Заявка" в воронке "Воронка", перебирать все найденные сделки и проверять, если у сделки бюджет > 5000, то он перетягивает ее на этап "Ожидание клиента"
        $leadsList = [];
        $this->result = $this->amo->GETRequestApi('leads', [
                'filter[statuses][0][pipeline_id]' => 10628626, //Воронка
                'filter[statuses][0][status_id]' => 83840446,   //Статус "Заявка"
            ]);

        if (!isset($this->result)){ //Если сделок нет, то возврат
            return;
        }

        foreach($this->result["_embedded"]["leads"] as $leads){ //Перебор данных задач
            if ($leads['price'] > 5000){    //Проверка цены
                $leadsList[] = [
                    'id' => $leads['id'],
                    'status_id' => 83789622 //Статус "Ожидание клиента"
                ];  
            }
        }
        $this->result = $this->amo->POSTRequestApi('leads', $leadsList, 'PATCH');   //Обновление данных задачи (изменение status_id)
    }

    public function Quest2(){   //Задание 2. Реализовать эндпоинт, который будет копировать сделки на этапе “Клиент подтвердил” при условии, что бюджет сделки = равен 4999.
        $this->result = $this->amo->GETRequestApi('leads', [
                'filter[statuses][0][pipeline_id]' => 10628626, //Воронка
                'filter[statuses][0][status_id]' => 83828294,   //Статус "Клиент подтвердил"
                
            ]);

        if (!isset($this->result)){ //Если сделок нет, то возврат
            return;
        }

        foreach($this->result["_embedded"]["leads"] as $leads){ //Перебор данных задач
             if ($leads['price'] == 4999){                      //Проверка цены
                $params = [['name' => $leads['name'], 
                            'created_by' => $leads['created_by'],
                            'price' => $leads['price'],
                            'responsible_user_id' => $leads['responsible_user_id'],
                            'status_id' => 83789622,                //Статус "Ожидание клиента"
                            'pipeline_id' => $leads['pipeline_id'],
                            'updated_by' => $leads['updated_by'],
                            'closed_at' => $leads['closed_at'],
                            'custom_fields_values' => $leads['custom_fields_values'],
                            '_embedded' => [
                                'tags' => $this->getTags($leads)    //Получение списка тегов из оригинала
                            ]
                            ]];
                if (isset($leads['loss_reason_id'])){   //Если указана причина отказа, то добавляет в запрос
                    $params['loss_reason_id'] = $leads['loss_reason_id'];
                }
                $resultNew = $this->amo->POSTRequestApi('leads', $params, 'POST'); //Создание новой задачи
                $resultId = $resultNew['_embedded']['leads'][0]['id'];    //Получение id созданной сделки

                $resultNew = $this->addNotes($leads, $resultId);          //Добавление примечаний в созданную сделку
                $resultNew = $this->addTasks($leads, $resultId);          //Добавление задач в созданную сделку
            }
         }
    }

    private function getTags($leads){   //Метод получения списка тегов у сделки
        $this->tagList = [];

        if (!empty($leads['_embedded']['tags'])) {
            foreach ($leads['_embedded']['tags'] as $tag) {
                $this->tagList[] = [
                    'id' => $tag['id']
                    ];
            }
            return $this->tagList;
        }

        return $this->tagList;
    }

    private function addTasks($leads, $newLead){    //Метод добавления задач в сделку
        $params = ['filter[entity_id]' => $leads['id'],
                    'filter[entity_type]' => 'leads'];
        $this->tasks = $this->amo->GETRequestApi("tasks", $params);

        if (!isset($this->tasks["_embedded"]["tasks"])) {   //Если нет задач, то возврат
            return;
        }

        foreach($this->tasks["_embedded"]["tasks"] as $task){   //Перебор задач и добавление в сделку
            $params = [['entity_id' => $newLead,
                    'text' => $task['text'],
                    'duration' => $task['duration'],
                    'complete_till' => $task['complete_till'],
                    'updated_by' => $task['updated_by'],
                    'responsible_user_id' => $task['responsible_user_id'],
                    'entity_type' => $task['entity_type'],
                    'is_completed' => $task['is_completed'],
                    'task_type_id' => $task['task_type_id'],
                ]];
            $this->amo->POSTRequestApi('tasks', $params, 'POST');   //Добавление задачи в новую сделку
        }
        return;
    }

    private function addNotes($leads, $newLead){    //Метод добавления примечаний в сделку
        $params = [];
        $this->notes = $this->amo->GETRequestApi("leads/{$leads['id']}/notes");

        if (!isset($this->notes["_embedded"]["notes"])) {   //Если нет примечаний, то возврат
            return;
        }

        foreach($this->notes["_embedded"]["notes"] as $note){   //Перебор примечаний и добавление в сделку
            $params = [['responsible_user_id' => $note['responsible_user_id'],
                    'note_type' => $note['note_type'],
                    'params' => $note['params'],
                    'created_by' => $note['created_by']
                ]];
            $this->amo->POSTRequestApi("leads/{$newLead}/notes", $params, 'POST');  //Добавление примечаний в новую сделку
        }
        return;
    }
}