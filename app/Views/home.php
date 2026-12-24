<?= $this->extend("default") ?>

<?= $this->section("content") ?>
  <main
    class="container-fluid d-flex flex-column gap-4 px-0" 
    style="margin-top: 72px; max-width: 500px;"
  > 
    <?php foreach($cards as $card): ?>
      <?= $this->setData(["card" => $card])->include("card") ?>
    <?php endforeach ?>

    <?= $this->include("add_modal") ?>
  </main>
<?= $this->endSection() ?>