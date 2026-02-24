<?
namespace App\Controllers;

use App\Clients\AmoCrmV4Client;
use App\Config\Config;

class Questions{
    public $res;
    private $noteList = [];
    private $notes;
    private $tasks;
    private $tagList = [];
    private $amo;

    public function __construct() {
        $this->amo = new AmoCrmV4Client(
            Config::get('SubDomain'), 
            Config::get('Client_ID'), 
            Config::get('Client_Secret'), 
            Config::get('CodeAPI'), 
            Config::get('Redirect_URI')
        );
    }

    public function Quest1(){
        $this->res = $this->amo->GETRequestApi('leads', [
                'filter[statuses][0][pipeline_id]' => 10628626, //Воронка
                'filter[statuses][0][status_id]' => 83789762,   //Статус Заявка (Неразобранное)
            ]);

        if (!isset($this->res)){
            return;
        }

        foreach($this->res["_embedded"]["leads"] as $leads){
            if ($leads['price'] > 5000){
                $params = [['id' => $leads['id'], 'status_id' => 83789622]];
                $this->res = $this->amo->POSTRequestApi('leads', $params, 'PATCH');
            }
            var_dump($leads['price']);
        }
    }

    public function Quest2(){
        $this->res = $this->amo->GETRequestApi('leads', [
                'filter[statuses][0][pipeline_id]' => 10628626, //Воронка
                'filter[statuses][0][status_id]' => 83828294,   //Статус Клиент подтвердил
                
            ]);

        if (!isset($this->res)){
            return;
        }

        foreach($this->res["_embedded"]["leads"] as $leads){
             if ($leads['price'] == 4999){
                $id = $leads['id'];

                $params = [['name' => $leads['name'], 
                            'created_by' => $leads['created_by'],
                            'price' => $leads['price'],
                            'responsible_user_id' => $leads['responsible_user_id'],
                            'status_id' => 83789622,
                            'pipeline_id' => 10628626,
                            'created_by' => $leads['created_by'],
                            'updated_by' => $leads['updated_by'],
                            'closed_at' => $leads['closed_at'],
                            'custom_fields_values' => $leads['custom_fields_values'],
                            '_embedded' => [
                                'tags' => $this->getTags($leads)
                            ]
                            ]];
                if (isset($leads['loss_reason_id'])){
                    $params['loss_reason_id'] = $leads['loss_reason_id'];
                }
                $result = $this->amo->POSTRequestApi('leads/complex', $params, 'POST');

                $newRes = $this->amo->GETRequestApi('leads', [
                    'filter[statuses][0][pipeline_id]' => 10628626, //Воронка
                    'filter[statuses][0][status_id]' => 83789622,   //Статус Ожидание клиента
                ]);
                foreach($newRes["_embedded"]["leads"] as $newLeads){
                    if ($newLeads['price'] == 4999){
                    $result = $this->addNotes($id, $newLeads); 
                    $result = $this->addTasks($id, $newLeads); 
                    var_dump($result);
                }
                
                }
                
            }
         }
    }

    private function getTags($leads){
        if (!empty($leads['_embedded']['tags'])) {
            foreach ($leads['_embedded']['tags'] as $tag) {
                $this->tagList[] = [
                    'id' => $tag['id']
                    ];
            }
            return $this->tagList;
        }

        return;
    }

    private function addTasks($leads, $newLeads){
        $params = ['filter[entity_id]' => $leads];
                $this->tasks = $this->amo->GETRequestApi("tasks", $params);
        foreach($this->tasks["_embedded"]["tasks"] as $task){
            $params = [['entity_id' => $newLeads['id'],
                    'text' => $task['text'],
                    'duration' => $task['duration'],
                    'complete_till' => $task['complete_till'],
                    'updated_by' => $task['updated_by'],
                    'responsible_user_id' => $task['responsible_user_id'],
                    'entity_type' => $task['entity_type'],
                    'is_completed' => $task['is_completed'],
                    'task_type_id' => $task['task_type_id'],
                ]];
            $this->amo->POSTRequestApi('tasks', $params, 'POST');
            var_dump($task);
        }
        return;
    }

    private function addNotes($leads, $newLeads){
        $params = [];
        $this->notes = $this->amo->GETRequestApi("leads/{$leads}/notes");
        foreach($this->notes["_embedded"]["notes"] as $note){
            $params = [['responsible_user_id' => $note['responsible_user_id'],
                    'note_type' => $note['note_type'],
                    'params' => $note['params'],
                    'created_by' => $note['created_by']
                ]];
            $this->amo->POSTRequestApi("leads/{$newLeads["id"]}/notes", $params, 'POST');
        }
        var_dump($this->noteList);
    }
}