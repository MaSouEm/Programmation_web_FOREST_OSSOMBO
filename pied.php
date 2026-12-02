    </main>
</div>
<footer>Projet programmation Web - L3 Informatique </footer>
<?php 
//ajout script
    if(isset($scripts)){
        foreach ($scripts  as $script) {
            echo '<script scr="' .h($script) . '"></script>' . "\n"; 
        }
    }
?>
</body>
</html>