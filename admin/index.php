<?php
// Decoy: Return 404 and redirect to homepage so nobody can discover the admin URL
http_response_code(404);
header("Location: ../index.php");
exit();
