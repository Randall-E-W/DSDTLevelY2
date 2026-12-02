<?php
    require('toka_connection.php');

    $sql = "select * from memberships";

    echo "<table>";
    echo "<tr>";
    echo "<th>ID</th>";
    echo "<th>Plan Name</th>";
    echo "<th>Monthly Price</th>";
    echo "<th>Description</th>";
    echo "</tr>";

    $read = $conn->query($sql);

    while($rows = $read->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $rows['id'] . "</td>";
        echo "<td>" . $rows['planname'] . "</td>";
        echo "<td>£" . $rows['price'] . "</td>";
        echo "<td>" . $rows['details'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";
?>