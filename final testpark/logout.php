<?php
session_start();
session_unset();
session_destroy();
?>

<script>
// Clear saved inputs when user logs out
sessionStorage.clear();
window.location.href = "login.php"; // redirect after clearing
</script>
