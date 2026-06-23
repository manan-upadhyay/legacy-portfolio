 <?php
    
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "portfolio";

$id=$_POST['id'];
$name=$_POST['name'];

$email=$_POST['email'];

//$id="Thu Jul 15, 2021 14:44";

$conn = mysqli_connect( $servername, $username, $password, $dbname );

if ( !$conn ) {
    die( "Connection failed: " . mysqli_connect_error() );
}

$sql = "DELETE FROM Feedback WHERE TIME = '$id' AND EMAIL = '$email' AND NAME = '$name'";

$result=$conn->query( $sql );

 if ( $conn->query( $sql ) === TRUE ) {
     echo 1;
    } else {
        echo 0;
    }

    mysqli_close( $conn ); 
?>