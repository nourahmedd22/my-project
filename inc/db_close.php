<?php

if (isset($result) && $result instanceof mysqli_result) {
    mysqli_free_result($result);
}

mysqli_close($conn);
?>
