<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "portfolio";

$conn = mysqli_connect( $servername, $username, $password, $dbname );

if ( !$conn ) {
    die( "Connection failed: " . mysqli_connect_error() );
}

$sql = "SELECT * FROM Feedback WHERE 1";
$result = $conn->query( $sql );

if ( $result == TRUE ) {
    while ( $row = $result->fetch_assoc() ) {
        $name = $row['NAME'];
        $email = $row['EMAIL'];
        $message = $row['MESSAGE'];
        $phone = $row['PHONE'];
        $date = $row['TIME'];

        $file = "responses";
        $file_name = $file . '.json';

        if ( file_exists( "$file_name" ) ) {

            $current_data = file_get_contents( "$file_name" );
            $array_data = json_decode( $current_data, true );

            $new_data =  array(
                'Name' => $name,
                'Email' => $email,
                'Phone' => $phone,
                'Date' => $date,
                'Message' => $message,
            );

            $array_data[] = $new_data;

              $myJSON = json_encode($array_data);

            if ( file_put_contents( "$file_name", $myJSON) ) {

            } else {
                echo 'There is some error';
            }
        } else {
            $new_data =  array(
                'Name' => $name,
                'Email' => $email,
                'Phone' => $phone,
                'Date' => $date,
                'Message' => $message,
            );
            $array_data[] = $new_data;
            
            $myJSON = json_encode($array_data);

            if ( file_put_contents( "$file_name", $myJSON) ) {

            } else {
                echo 'There is some error';
            }
        }
    }

} else {
    echo "Errorr: " . $sql . "<br>" . $conn->error;
}

mysqli_close( $conn );

?>