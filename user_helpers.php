<?php

function generate_unique_user_id() {
    // Generate a new user ID based on the format used in your logs
    $new_user_id = rand(1000, 9999) + 10000;
    return $new_user_id;
}

?>
