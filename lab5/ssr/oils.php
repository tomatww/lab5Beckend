<?php
session_start();
if(!$_SESSION['user']){
    header('Location: login.php');
}
require_once('../app/OilList.php');
$a = new OilList();
$a->readFromCSV('../data/oils.csv');
function escapeJsonString($value) {
    # list from www.json.org: (\b backspace, \f formfeed)    
    $escapers =     array("\\",     "/",  "\n",  "\r",  "\t", "\x08", "\x0c","\'");
    $replacements = array("\\\\", "\\/", "\\\"", "\\n", "\\r", "\\t",  "\\f",  "\\b","\\'");
    $result = str_replace($escapers, $replacements, $value);
    return $result;
  }
$item=null;
if($_SERVER['REQUEST_METHOD']=='POST'){
    if($_POST['id']==""){
        $a->add(['commonName'=>$_POST['commonName'], 
        'oilType'=>$_POST['oilType'],
        'purpose'=>$_POST['purpose'], 
        'properties'=>$_POST['properties']
    ]);
        $a->writeToCSV('../data/oils.csv');
    } else{
        $a->update(['id'=>$_POST['id'],
        'commonName'=>$_POST['commonName'], 
        'oilType'=>$_POST['oilType'],
        'purpose'=>$_POST['purpose'], 
        'properties'=>$_POST['properties']]);
        $a->writeToCSV('../data/oils.csv');
        header('Location: oils.php');
    }
    
} else{
    if(isset($_GET['action'])&&$_GET['action']=='delete'){
        $a->delete($_GET['id']);
        $a->writeToCSV('../data/oils.csv');
        header('Location: oils.php');
    } else if(isset($_GET['action'])&&$_GET['action']=='update'){
        $item=$a->getById($_GET['id']);
    }
    
}
?>
<html>
    <head>
        <meta charset="utf-8"/>
        <title>Олії</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">    
    </head>
    <body>
        <div class="container">
            <ul class="nav">
                <li><a class="btn btn-outline nav-btn" href="./types.php">Типи</a></li>
                <li><a class="btn btn-outline nav-btn" href="./purpose.php">Призначення</a></li>
                <li><a class="btn btn-outline nav-btn" href="./properties.php">Характеристики</a></li>
                <li><a class="btn btn-outline nav-btn" href="./oils.php">Олії</a></li>
                <li><a class="btn btn-outline nav-btn" href="./logout.php">Вийти</a></li>
            </ul>
            <h1>Олії</h1>
            <div class="row">
                <div class="col-md-8">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Назва</th>
                                <th>Тип</th>
                                <th>Призначення</th>
                                <th>Характеристики</th>
                                <th>Дії</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php echo $a->getAsTableBody();?>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-4">
                    <form method="POST">
                        <p>
                            <input type="text" name="commonName" value="<?php echo $item?$item['commonName']:'';?>" class="form-control" placeholder="Назва" required/>
                        </p>
                        <p>
                            <input type="text" name="oilType" value="<?php echo $item?$item['oilType']:'';?>" class="form-control" placeholder="Тип" required/>
                        </p>
                        <p>
                            <input type="text" name="purpose" value="<?php echo $item?$item['purpose']:'';?>" class="form-control" placeholder="Призначення" required/>
                        </p>
                        <p>
                            <input type="text" name="properties" value='<?php echo $item?escapeJsonString($item['properties']):'';?>' class="form-control" placeholder="Характеристики" required/>
                        </p>
                        <p>
                            <input type="hidden" name="id" value="<?php echo $item?$item['id']:'';?>"/>
                            <button class="btn btn-success" type="submit">Зберегти</button>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</html>