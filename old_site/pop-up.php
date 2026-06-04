<?php
// Obtener la URL actual
$url = $_SERVER['REQUEST_URI'];

// Definir los textos en español e inglés
$textos = array(
    "es" => array(
        "MARKETING DIGITAL PARA PYMES B2B",
        "Paquetes que se adaptan a tu presupuesto.<br>¡Cuéntanos tu caso!",
        "Conocer más",
        "No por ahora"
    ),
    "en" => array(
        "DIGITAL MARKETING FOR B2B BUSINESS",
        "Packages that adapt to your budget.<br>Tell us about your case!",
        "Know more",
        "Not for now"
    )
);

// Determinar el idioma según la URL
$idioma = strpos($url, '/en/') !== false ? 'en' : 'es';

// Mostrar los textos según el idioma
// foreach ($textos[$idioma] as $texto) {
//     echo "<div>$texto</div>";
// }
?>

  <div class="slickModal" data-plugin-options='{"popupType":"delayed","overlayBgColor":"rgba(0,0,0,0.9)","windowWidth":"420px","windowHeight":"510px", "windowLocation":"center","windowTransitionEffect":"slideLeft","reopenClass":"open-modal-offer"}'>
    <div class="window overlay-slide">
      <img src="https://touchpointmarketing.mx/assets/img/touchpoint-theme/serseo-touchpoint-marketing-pymes-b2b.png" alt="SERSEO by TouchPoint Marketing">

      <div class="title">
        <h2 class="h5 bebas-font"><?php echo $textos[$idioma][0] ?></h2>
        <p class="h6 inter-font"><?php echo $textos[$idioma][1] ?></p>

        <a href="https://digitalb2bpyme.com/" target="_blank"
          class="btn btn-primary " id="btn-ok"><?php echo $textos[$idioma][2] ?></a>

        <div class="btn closeModal "><?php echo $textos[$idioma][3] ?></div>
      </div>
    </div>
  </div>
  