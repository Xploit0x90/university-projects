<?php
$bestellungen = [
    [
        'name' => 'salami',
        'image' => 'images/salami.png',
        'alt' => 'salami',
        'title' => 'salami',
    ],
    [
        'name' => 'schinken',
        'image' => 'images/schinken.png',
        'alt' => 'schinken',
        'title' => 'schinken',
    ],
    [
        'name' => 'vagetaria',
        'image' => 'images/vagetaria.png',
        'alt' => 'vagetaria',
        'title' => 'vagetaria',
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<?php require_once "head.php"; ?>
<body>

    <?php require_once "navigation.php"; ?>
    
    <header>
        <h1>Baecker</h1>
    </header>

    <main>
        <section> 
            <h2>Bestellnummer : <span> # 100</span></h2>
            <?php foreach($bestellungen as $bestellung): ?>
                <div>
                    <form method="POST" action="https://echo.hofmann-thomas.de/">
                        <div>
                        <img src="<?= $bestellung['image'] ?>" 
                            alt="<?= $bestellung['alt'] ?>"
                            title="<?= $bestellung['title'] ?>">
                            <br>
                            <p>
                                <span><?= $bestellung['name'] ?></span>
                            </p>
                            

                        
                            <label>
                                <input type="radio" value="bestellt" name="status">bestellt
                            </label>

                            <label>
                                <input type="radio" value="im offen" name="status">im offen
                            </label>

                            <label>
                                <input type="radio" value="fertig" name="status">fertig
                            </label>
                        <button type="submit">send</button>
                        </div>
                    </form>
                    
                </div>
            <?php endforeach; ?>
        </section>
    </main>

    <?php require_once "footer.php"; ?>
</body>
</html>