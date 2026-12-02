<?php
    require('toka_connection.php');

    $sql = "select * from memberships";

    $read = $conn->query($sql);

    while($row = $read->fetch(PDO::FETCH_ASSOC)) {
        $plans[] = $row;
    }
?>