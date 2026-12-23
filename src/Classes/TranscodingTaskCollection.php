<?php
namespace Qencode\Classes;


class TranscodingTaskCollection {

    private $statusUrlsToTasksMap;
    private $api;

    public function __construct($api) {
        $this->api = $api;
        $this->statusUrlsToTasksMap = array();
    }

    /**
     * Adds transcoding task to collection
     * @param TranscodingTask $transcodingTask
     */
    public function add($transcodingTask) {
        $statusUrl = $transcodingTask->getStatusUrl();
        if (array_key_exists($statusUrl, $this->statusUrlsToTasksMap)) {
            $this->statusUrlsToTasksMap[$statusUrl][] = $transcodingTask;
        }
        else {
            $this->statusUrlsToTasksMap[$statusUrl] = [$transcodingTask];
        }
    }

    /**
     * Removes transcoding task from collection
     * @param TranscodingTask $transcodingTask
     */
    public function remove($transcodingTask) {
        //$token = $transcodingTask->getTaskToken();
        foreach ($this->statusUrlsToTasksMap as $statusUrl => $tasks) {
            $key = array_search($transcodingTask, $tasks, true);
            if ($key !== false) {
                unset($this->statusUrlsToTasksMap[$statusUrl][$key]);
                if (!$this->statusUrlsToTasksMap[$statusUrl]) {
                    // No tasks left on this status url: do not ask it for an empty list
                    unset($this->statusUrlsToTasksMap[$statusUrl]);
                }
                return;
            }
        }
    }

    /**
     * Gets current tasks status from qencode service
     * @return array status API method response
     */
    public function getStatuses() {
        $result = [];
        foreach ($this->statusUrlsToTasksMap as $statusUrl => $tasks) {
            $response = $this->getStatusForUrl($statusUrl, $tasks);
            // Keeps the statuses of all tasks when they are on different status urls
            $result = array_replace_recursive($result, $response);
        }
        return $result;
    }

    private function getStatusForUrl($url, $tasks) {
        $params = array();
        foreach ($tasks as $task) {
            $params[] = 'task_tokens%5B%5D='.urlencode($task->getTaskToken());
        }
        // http_build_query() would number the keys, the API expects a repeated task_tokens[]
        $params = implode('&', $params);

        //TODO: fallback to /v1/status
        $response = $this->api->post($url, $params);
        return $response;
    }


}