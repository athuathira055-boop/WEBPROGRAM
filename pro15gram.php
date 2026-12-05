<?php
$players = array(
    "Lionel Messi" => 80000000,
    "Emiliano Martínez" => 60000000,
    "Cristian Romero" => 30000000,
    "Nicolás Otamendi" => 70000000,
    "Enzo Fernández" => 40000000,
    "Nico Paz" => 50000000
);
// Sort by salary in descending order
arsort($players);
?>
<html>
<body style="background:lightblue; font-family:Arial;">
<h2 align="center"><u>Argentina team players Salary</u></h2>
<table border="1" cellpadding="10" align="center" style="background:white;">
<tr>
<th>Sl No</th>
<th>Player Name</th>
<th>Salary (Rs.)</th>
</tr>
<?php
$i = 1;
foreach($players as $name => $salary)
{
?>
<tr>
<td><?php echo $i; ?></td>
<td><?php echo $name; ?></td>
<td><?php echo number_format($salary); ?></td>
</tr>
<?php
    $i++;
}
?>
</table>
</body>
</html>
