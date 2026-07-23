<?php
include("admindb.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Applications_Report.xls");

echo "SR.NO\tUser\tScheme\tStatus\tApply Date\n";

$result = mysqli_query($conn,"
SELECT applications.*, user.name AS user_name
FROM applications
INNER JOIN user
ON user.id = applications.user_id
ORDER BY applications.id DESC");

$sr = 1;

while($row = mysqli_fetch_assoc($result))
{
    echo $sr."\t";
    echo $row['user_name']."\t";
    echo $row['scheme_name']."\t";
    echo $row['status']."\t";
    echo $row['apply_date']."\n";

    $sr++;
}
?>