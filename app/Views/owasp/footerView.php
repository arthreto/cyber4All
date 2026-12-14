<?php if (! ($navigationEnHaut ?? false)): ?>
    <?= view('owasp/navigationView', ['Top' => $Top, 'autresTops' => $autresTops ?? []]) ?>
<?php endif; ?>

</article>
</body>
</html>