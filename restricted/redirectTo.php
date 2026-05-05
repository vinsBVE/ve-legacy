<?php
    // Redirection vers l'URL. Permet de cacher le referer.
    $url = $_GET['dest'];

 ?>

<script>
    document.location = '<?php echo $url;?>';
</script>
