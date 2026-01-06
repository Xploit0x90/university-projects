<?php
$bestellungen = [
    [
        'name' => 'schinken',
        'image' => 'images/schinken.png',
        'alt' => 'schinken',
        'title' => 'schinken',
        'price' => 8.57,
        'status' => 'fertig'
    ], 
    [
        'name' => 'vagetaria',
        'image' => 'images/vagetaria.png',
        'alt' => 'vagetaria',
        'title' => 'vagetaria',
        'price' => 8.57,
        'status' => 'im offen'
    ],
    [
        'name' => 'salami',
        'image' => 'images/salami.png',
        'alt' => 'salami',
        'title' => 'salami',
        'price' => 8.57,
        'status' => 'fertig'
    ],
    ];
?>

<!DOCTYPE html>
<html lang="en">
<?php require_once "head.php"; ?>
<body>
    <?php require_once "navigation.php"; ?>

    <main>
        <section>
            <header>
                <h2>Kunde</h2>
            </header>
            <h3>Bestellnummer: <span># 100</span></h3>
            <div>
                <?php foreach($bestellungen as $bestellung): ?>
                    <img 
                    src="<?= $bestellung['image'] ?>" 
                    alt="<?= $bestellung['alt'] ?>"
                    title="<?= $bestellung['title'] ?>">
                    <br>
                    <p>
                        <span><?= $bestellung['name'] ?></span> + <?= $bestellung['price'] ?>€
                        <br>
                        <span><?= $bestellung['status'] ?></span>
                    </p>
                <?php endforeach; ?>
                <h3>Gesamtpreis: 29.64€</h3>
            </div>
        </section>
    </main>

    <?php require_once "footer.php"; ?>
</body>
</html>