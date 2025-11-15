<?php
$pdfs = glob("pdfs/*.pdf");
?>
<ul>
<?php foreach($pdfs as $pdf): ?>
    <li><a href="<?= $pdf ?>" download><?= basename($pdf) ?></a></li>
<?php endforeach; ?>
</ul>
