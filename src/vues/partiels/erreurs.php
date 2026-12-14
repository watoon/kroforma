<?php /** VUE PARTIELLE : liste des erreurs d'un formulaire. */ ?>
<?php if (!empty($erreurs)): ?>
    <div class="message message-erreur" role="alert">
        <strong>Enregistrement impossible</strong>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
