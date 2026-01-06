<?php
$title = "Bestellung - Pizza Service";
require 'partials/head.php';
?>

<body>
    <?php require 'partials/navigation.php'; ?>

    <header>
        <h1>Bestellung</h1>
    </header>

    <main>
        <section>
            <h2>Speisekarte</h2>
            <div>
                <?php foreach ($pizzas as $pizza): ?>
                    <div>
                        <img src="<?= $pizza['image'] ?>" alt="<?= $pizza['alt'] ?>" title="<?= $pizza['title'] ?>">
                        <p>
                            <span>Pizza <?= $pizza['name'] ?></span>
                            <br>
                            - <?= $pizza['price'] ?>€ -
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section>
            <h2>Warenkorb</h2>
            <form method="POST" action="https://echo.hofmann-thomas.de">
                <div>
                    <input type="text" name="Adresse" placeholder="Adresse eingeben" required>
                </div>
                <br>
                <div>
                    <select name="warenkorb" multiple size="3" required>
                        <option value="Salami">Salami</option>
                        <option value="Vagetaria">Vagetaria</option>
                        <option value="schinken">schinken</option>
                    </select>
                </div>
                
                <p>
                    <span>Gesamtpreis:</span>
                    <span>10 Euro</span>
                </p>
                
                <div>
                    <button type="reset">Alles loeschen</button>
                    <button type="submit">Bestellen</button>
                </div>
            </form>
        </section>
    </main>

    <?php require 'partials/footer.php'; ?>
</body>
</html>