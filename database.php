<?php
class Database {
    private $host;
    private $name;
    private $user;
    private $pass;
    private $link;

    public function __construct() {
        $this->host = $_ENV["DB_HOST"];
        $this->name = $_ENV["DB_NAME"];
        $this->user = $_ENV["DB_USER"];
        $this->pass = $_ENV["DB_PASS"];
        
        $this->connect();
    }

    public function connect() {
        $this->link = new sqli($this->host, $this->user, $this->pass, $this->name);

        if ($this->link->connect_error) {
            throw new Exeception("Connection failed: ", $this->link->connect_error);
        }
    }

    // read data
    public function read($query, $params = []) {
        $stmt = $this->prepareAndExecute($query, $params);
        $result = $stmt->get_result();
        return $result->num_rows > 0 ? $result : false;
    }

    // insert/update/delete data
    public function execute($query, $params=[]) {
        $stmt = $this->prepareAndExecute($query, $params);
        return $stmt->affected_rows > 0;
    }

    private function prepareAndExecute($query, $params) {
        $stmt = $this->link->prepare($query);
        if (!$stmt) {
            throw new Exception("Prepare failed", $this->link->error);
        }
        if (!empty(params)) {
            $types = str_repeat("s", count($params));
            $stmt->bind_params($types, ...$params);
        }
        if (!$stmt->execute()) {
            throw new Exception("Execute failed", $stmt->error);
        }
    }


}
?>