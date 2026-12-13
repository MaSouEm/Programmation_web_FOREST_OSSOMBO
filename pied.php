    </main>
</div>
<footer>OHMYDRINK! - Projet L3 Informatique </footer>
<?php 
//ajout script
    if(isset($scripts)){
        foreach ($scripts  as $script) {
            echo '<script src="' .h($script) . '"></script>' . "\n"; 
        }
    }
?>
</body>
</html>