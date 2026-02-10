<main>
    <section>
        <img src="<?= $data["poster_url"]; ?>" width="300" alt="Poster de <?= $data["title"]; ?>" style="border-radius: 16px" />
    </section>

    <hgroup>
        <h3><?= $title ?> - <?= $until_message ?></h3>
        <p>Fecha de estreno: <?= $release_date ?></p>
        <p>La siguiente es: <?= $following_production; ?></p>
    </hgroup>

</main>
