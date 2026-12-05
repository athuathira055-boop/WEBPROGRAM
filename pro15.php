<?php
$players = array(
    "Virat Kohli" => 70000000,
    "Rohit Sharma" => 70000000,
    "Suryakumar Yadav" => 50000000,
    "Sanju Samson" => 40000000,
    "Shreyas Iyer" => 45000000,
    "Ruturaj Gaikwad" => 20000000,
    "Mohammed Siraj" => 28000000
);
// Sort by salary in descending order
arsort($players);
?>
<html>
<body style="background:lightblue; font-family:Arial;">
<h2 align="center"><u>Indian Cricket Players Salary</u></h2>
<table border="1" cellpadding="10" align="center"
style="background:white;">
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
