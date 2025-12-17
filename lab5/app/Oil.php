<?php
require_once('BaseEntity.php');

class Oil extends BaseEntity {
    private $commonName;
    private $oilType;
    private $purpose;
    private $properties;

    public function __construct($id, $commonName, $oilType, $purpose, $properties){
        $this->id = $id;
        $this->commonName = $commonName;
        $this->oilType = $oilType;
        $this->purpose = $purpose;
        $this->properties = $properties;
    }

    public function display(){
        echo $this->id.". ".$this->commonName."</br>";
        echo "Тип олії: <i>".$this->oilType."</i></br>";
        echo "Призначення: <b>".$this->purpose."</b></br>";
        echo "<b>Характеристики:</b></br>";
        $decodedProps = json_decode($this->properties, true);
        if (is_array($decodedProps)) {
            foreach ($decodedProps as $propertyName => $propertyValue) {
                // Перевірка: якщо значення - масив, перетворюємо на рядок
                if (is_array($propertyValue)) {
                    $propertyValue = implode(", ", $propertyValue);
                }
                echo $propertyName . ": " . $propertyValue . "</br>";
            }
        }
    }

    public function update($commonName, $oilType, $purpose, $properties){
        $this->commonName = $commonName;
        $this->oilType = $oilType;
        $this->purpose = $purpose;
        $this->properties = $properties;
    }

    public function __destruct(){
        $this->id=null;
        $this->commonName=null;
        $this->oilType=null;
        $this->purpose=null;
        $this->properties=null;
    }

    public function getAsJSON(){
        return '{
            "id": "'.$this->id.'",
            "commonName": "'.$this->commonName.'",
            "oilType": "'.$this->oilType.'",
            "purpose": "'.$this->purpose.'",
            "properties": '.$this->properties.'
        }';
    }

    public function getAsXML(){
        $propertiesStr='';
        $decodedProps = json_decode($this->properties, true);
        
        if (is_array($decodedProps)) {
            foreach ($decodedProps as $propertyName => $propertyValue) {
                // Обробка масиву для XML
                if (is_array($propertyValue)) {
                    $propertyValue = implode(", ", $propertyValue);
                }
                $propertiesStr.='<property>
                                    <name>'.$propertyName.'</name>
                                    <value>'.$propertyValue.'</value>
                            </property>';
            }
        }
        
        return '<oil>
                    <id>'.$this->id.'</id>
                    <commonName>'.$this->commonName.'</commonName>
                    <oilType>'.$this->oilType.'</oilType>
                    <purpose>'.$this->purpose.'</purpose>
                    <properties>'.$propertiesStr.'</properties>
                </oil>';
    }

    public function getAsAssociativeArray(){
        return [
                'id'=>$this->id,
                'commonName'=>$this->commonName,
                'oilType'=>$this->oilType,
                'purpose'=>$this->purpose,
                'properties'=>$this->properties
                ];
    }

    public function getAsTableRow(){
        $propertiesStr="";
        $decodedProps = json_decode($this->properties, true);

        if (is_array($decodedProps)) {
            foreach ($decodedProps as $propertyName => $propertyValue) {
                // --- ВИПРАВЛЕННЯ ПОМИЛКИ ТУТ ---
                // Якщо $propertyValue це масив, перетворюємо його на рядок через кому
                if (is_array($propertyValue)) {
                    $propertyValue = implode(", ", $propertyValue);
                }
                $propertiesStr .= $propertyName . ": " . $propertyValue . "</br>";
            }
        }

        return '<tr>
                    <td>'.$this->id.'</td>
                    <td>'.$this->commonName.'</td>
                    <td>'.$this->oilType.'</td>
                    <td>'.$this->purpose.'</td>
                    <td>'.$propertiesStr.'</td>
                    <td>
                        <a class="btn btn-warning" href="./oils.php?action=update&id='.$this->id.'">Редагувати</a>
                        <a class="btn btn-danger" href="./oils.php?action=delete&id='.$this->id.'">Видалити</a>
                    </td>
                </tr>';
    }

    public function getAsIndexedArray(){
        return [$this->commonName,$this->oilType,$this->purpose,$this->properties];
    }
}
?>