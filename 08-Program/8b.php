<?php
$servername="localhost";
$username="root";
$password="root@123";
$dbname="students";

$conn=new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error)
{
	die("Connection failed: ".$conn->connect_error);
}

//1. Read every record from the database into a PHP array
$result=$conn->query("SELECT * FROM students");
$students=[];
if($result && $result->num_rows>0)
{
	while($row=$result->fetch_assoc())
	{
		$students[]=$row;
	}
}
$conn->close();

//2. Selection sort: repeatedly pick the smallest remaining item and swap it forward
function selectionSort(array &$arr,string $key)
{
	$n=count($arr);
	for($i=0;$i<$n-1;$i++)
	{
		$minIndex=$i;
		for($j=$i+1;$j<$n;$j++)
		{
			if(strcasecmp($arr[$j][$key], $arr[$minIndex][$key])<0)
			{
				$minIndex=$j;
			}
		}
		$temp=$arr[$i];
		$arr[$i]=$arr[$minIndex];
		$arr[$minIndex]=$temp;
	}
}

selectionSort($students,'name');
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Sorted Student Records</title>
	<style>
		body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f0f2f5;
			color: #333; margin: 0; padding: 20px; }
		h2 { text-align: center; color: #4A90E2; margin-bottom: 20px; }
		table { width: 100%; border-collapse: collapse; background-color: #fff;
			border-radius: 10px; overflow: hidden;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); }
		th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
		th { background-color: #4A90E2; color: white; text-transform: uppercase; }
		td { font-size: 0.9em; color: #555; }
		tr:hover { background-color: #f1f1f1; }
	</style>
</head>
<body>
	<h2>Sorted Student Records by Name</h2>
	<table>
		<thead>
			<tr>
				<th>ID</th><th>NAME</th><th>USN</th><th>BRANCH</th><th>EMAIL</th><th>ADDRESS</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($students as $student): ?>
			<tr>
				<td><?php echo htmlspecialchars($student['id']); ?></td>
				<td><?php echo htmlspecialchars($student['name']); ?></td>
				<td><?php echo htmlspecialchars($student['usn']); ?></td>
				<td><?php echo htmlspecialchars($student['branch']); ?></td>
				<td><?php echo htmlspecialchars($student['email']); ?></td>
				<td><?php echo htmlspecialchars($student['address']); ?></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</body>
</html>