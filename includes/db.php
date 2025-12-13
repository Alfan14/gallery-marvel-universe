<?php
class DB
{
    var $conn = null;
    public $insert_id = 0;

    public function __construct($host, $username, $passwd, $dbname)
    {
        $this->conn = mysqli_connect($host, $username, $passwd, $dbname);
    }

    public function query($sql)
    {
        $query = mysqli_query($this->conn, $sql) or die('<pre>Error mysqli_query: ' . mysqli_error($this->conn) . '<br />' . $sql . '</pre>');

        if (preg_match("/^(insert|replace)\s+/i", $sql)) {
            $this->insert_id = @$this->conn->insert_id;
        }

        return $query;
    }

    public function get_row($sql)
    {
        $query = $this->query($sql);
        return mysqli_fetch_object($query);
    }

    public function get_results($sql)
    {
        $query = $this->query($sql);
        $arr = array();
        while ($row = mysqli_fetch_object($query)) {
            $arr[] = $row;
        }
        return $arr;
    }

    public function get_var($sql)
    {
        $query = $this->query($sql);
        $row = mysqli_fetch_row($query);
        return $row[0];
    }

    public function query_prepared($sql, $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        if (!empty($params)) {
            $types = str_repeat("s", count($params)); 
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        return $stmt->get_result();
    }
    public function get_row_prepared($sql, $params = [])
    {
        $res = $this->query_prepared($sql, $params);
        return $res->fetch_object();
    }

    public function get_results_prepared($sql, $params = [])
    {
        $res = $this->query_prepared($sql, $params);
        $rows = [];
        while ($o = $res->fetch_object()) {
            $rows[] = $o;
        }
        return $rows;
    }

    public function get_var_prepared($sql, $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        if (!empty($params)) {

            $types = '';
            foreach ($params as $p) {
                if (is_int($p)) $types .= 'i';
                else if (is_float($p)) $types .= 'd';
                else $types .= 's';
            }

            $refs = [];
            foreach ($params as $k => $v) {
                $refs[$k] = &$params[$k];
            }

            array_unshift($refs, $types);
            call_user_func_array([$stmt, 'bind_param'], $refs);
        }

        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_row();

        $stmt->close();

        return $row ? $row[0] : null;
    }

}