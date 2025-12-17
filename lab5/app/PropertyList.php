<?php
require_once('BaseList.php');
require_once('Property.php');

class PropertyList extends BaseList {
    
    public function add($params) {
        $this->lastId++;
        // Переконуємось, що передані параметри існують, інакше ставимо порожній рядок
        $name = isset($params['name']) ? $params['name'] : '';
        $units = isset($params['units']) ? $params['units'] : '';
        
        $elem = new Property($this->lastId, $name, $units);
        array_push($this->list, $elem);
    }

    public function update($params) {
        for ($i = 0; $i < count($this->list); $i++) {
            if ($this->list[$i]->getId() == $params['id']) {
                $this->list[$i]->update($params['name'], $params['units']);
                break;
            }
        }
    }

    public function getAsJSON() {
        $content = '{
    "properties": [';
        for ($i = 0; $i < count($this->list); $i++) {
            $content .= $this->list[$i]->getAsJSON() . ",";
        }
        // Видаляємо останню кому, якщо список не порожній
        if (count($this->list) > 0) {
            $content = substr($content, 0, -1);
        }
        $content .= '    ]
        }';
        return $content;
    }

    public function getAsXML() {
        $content = '<properties>
        ';
        for ($i = 0; $i < count($this->list); $i++) {
            $content .= $this->list[$i]->getAsXML();
        }
        $content .= '</properties>';
        return $content;
    }

    public function readFromCSV($filePath) {
        $fp = fopen($filePath, 'r');
        if ($fp === false) {
            die('Error: Cannot open the CSV file.');
        }
        
        while (($row = fgetcsv($fp, 10000, ",", "`", "\\")) !== false) {

            // 1. Перевіряємо, чи рядок не порожній (іноді зчитується як [null])
            if (array_filter($row) == []) {
                continue;
            }

            // 2. Перевіряємо, чи є у нас хоча б 2 колонки
            if (count($row) < 2) {
                // Якщо є тільки ім'я, додамо порожні 'units', щоб уникнути помилки
                // Або можна використати continue, щоб пропустити цей рядок
                $name = $row[0];
                $units = ''; 
            } else {
                $name = $row[0];
                $units = $row[1];
            }

            $this->add(['name' => $name, 'units' => $units]);
        }
        fclose($fp);
    }
}
?>