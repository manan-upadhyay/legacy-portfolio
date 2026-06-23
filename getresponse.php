<div class="col-md-12" style="padding-right: 0px !important; padding-left: 0px !important;">
    <h1 class="restitle"><a id="responsehome" onclick="location.reload()"><i class="fas fa-angle-double-left" style="float:left; padding-left: 10px;"></i></a> Responses <i class="fas fa-envelope"></i></h1>

    <?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "portfolio";
    
    $flag=$_REQUEST['flag'];
    
    $style = "";
    
    if($flag==1)
    $style = "style='display:flex'";

    $conn = mysqli_connect( $servername, $username, $password, $dbname );

    if ( !$conn ) {
        die( "Connection failed: " . mysqli_connect_error() );
    }

    $sql = "SELECT NAME, EMAIL, MESSAGE, TIME FROM Feedback ORDER BY TIME";
    $result=$conn->query( $sql );

    if ( $result == TRUE ) {
        
    while ($row = $result -> fetch_row()) {
      
        echo "<div class='row resback'><div class='col-md-12'><div><div class='response'><h1 class='responsetitle'><i class='fa fa-user' aria-hidden='true'></i> " . $row[0]. " <span class='responseemail'> (". $row[1] .")</h1><hr class='responseline'><p class='responsetxt'>\"" . $row[2] . "\"</p><br /><div class='responsetimecontain'><span class='responsetime'>- " . $row[3] . "</span></div></div><br />";
        
        echo "<div><div class='responsebuttoncontain' " .$style. "><i class='fas fa-trash' onclick='deleteresponse(\"".$row[0]."\",\"".$row[1]."\",\"".$row[3]."\",this.parentNode.parentNode.parentNode.parentNode.parentNode)'></i></div></div></div></div></div>";
        
    
        }
    $result -> free_result();
    }
else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

mysqli_close( $conn );

?>
</div>
