<?php
$bestellungen = [
    [
        'name' => 'schinken',
        'image' => 'images/schinken.png',
        'alt' => 'schinken',
        'title' => 'schinken',
        'price' => 8.57,
        'status' => 'fertig',
        'adresse' => "Darmstadt"
    ], 
    [
        'name' => 'vagetaria',
        'image' => 'images/vagetaria.png',
        'alt' => 'vagetaria',
        'title' => 'vagetaria',
        'price' => 8.57,
        'status' => 'im offen',
        'adresse' => "Berlin"
    ],
    [
        'name' => 'salami',
        'image' => 'images/salami.png',
        'alt' => 'salami',
        'title' => 'salami',
        'price' => 8.57,
        'status' => 'fertig',
        'adresse' => "Frankfurt"
    ],
    ];
?>

<!DOCTYPE html>
<html lang="en">
    <?php require_once "head.php"; ?> 
<body>
    <?php require_once "navigation.php"; ?> 
    <header></header>

    <main>
        <section>
            <header>
                <h2>Fahrer</h2>
            </header>
            <div>
                <?php foreach($bestellungen as $bestellung): ?>
                    <form method="POST" action="https://echo.hofmann-thomas.de">
                    <div>
                        <img 
                        src="<?= $bestellung['image'] ?>" 
                        alt="<?= $bestellung['alt'] ?>"
                        title="<?= $bestellung['title'] ?>">
                    
                    <p>
                        <span>
                            <?= $bestellung['adresse'] ?>
                        </span>
                    </p>
                        <div>
                            <label>
                                <input type="radio" name="status" value="fertig">fertig
                            </label>
                            <label>
                                <input type="radio" name="status" value="unterwegs">unterwegs
                            </label>
                            <label>
                                <input type="radio" name="status" value="geliefert">geliefert
                            </label>
                        </div>
                        <button type="submit">Send</button>
                    </div>
                    </form>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php require_once "footer.php"; ?> 

</body>
</html>