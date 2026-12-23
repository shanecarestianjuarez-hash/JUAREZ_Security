<?php
// Renders and clears the session flash message (FarmFresh glass style).
if (isset($_SESSION["flash"])):
    $ffFlashOk = ($_SESSION["flash"]["type"] ?? "") === "success";
?>
<div class="ff-flash <?php echo $ffFlashOk ? "success" : "error"; ?>" role="status">
    <svg class="ic" aria-hidden="true"><use href="#<?php echo $ffFlashOk ? "i-ok" : "i-alert"; ?>"/></svg>
    <span><?php echo h($_SESSION["flash"]["message"]); ?></span>
</div>
<?php unset($_SESSION["flash"]); endif; ?>
