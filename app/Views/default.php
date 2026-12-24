<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome to CodeIgniter 4!</title>
  <link rel="shortcut icon" type="image/png" href="https://codeigniter.com/favicon.ico">

  <!-- bootstrap sytle -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
  <!-- bootstrap icon -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
  <!-- swiper style -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>
  <!-- css style -->
  <link rel="stylesheet" href="<?= base_url("styles.css") ?>"/>
  <!-- moment js -->
  <script src="https://cdn.jsdelivr.net/npm/moment@2.31.0/moment.min.js"></script>
</head>
<body>
  
  <?= $this->include("navbar") ?>
  <?= $this->renderSection("content") ?>
  
  <?php if (session()->getFlashdata('success')): ?>
    <div class="toast theme-success show position-fixed bottom-0 m-3 z-toast" 
      role="alert" aria-live="assertive" aria-atomic="true">
      <div class="toast-header">
        <strong class="me-auto">Bootstrap</strong>
        <small>11 mins ago</small>
        <button 
          type="button" 
          class="btn-close" 
          data-bs-dismiss="toast" 
          aria-label="Close">
        </button>
      </div>
      <div class="toast-body">
        <?= esc(session()->getFlashdata("success"), "HTML") ?>
      </div>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('errors')): ?>
    <div class="toast theme-danger show position-fixed bottom-0 m-3 z-toast" 
      role="alert" aria-live="assertive" aria-atomic="true">
      <div class="toast-header">
        <strong class="me-auto">Bootstrap</strong>
        <small>11 mins ago</small>
        <button 
          type="button" 
          class="btn-close" 
          data-bs-dismiss="toast" 
          aria-label="Close">
        </button>
      </div>
      <div class="toast-body">
        <?= esc(session()->getFlashdata("errors"), "HTML") ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- bootstrap js -->
  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
  <!-- swiper js -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
  <script>
    var swiper = new Swiper(".mySwiper", {
      spaceBetween: 8,
      pagination: {
        el: ".swiper-pagination",
        clickable: true, // <-- This makes the bullets clickable
      }
    });
  </script>
</body>
</html>