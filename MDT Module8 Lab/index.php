<!--
Cedric Nathan E. Palo
CYB-201
01/22/26  
Templates used: https://codepen.io/jonathanedempsey/pen/YzxjGWy
-->

<?php include 'includes/header.php'; ?>

<?php
$domestic_flights = [
    [
      'flightNo' => 'PR 2831',
      'airline' => 'Philippine Airlines',
      'origin' => 'MNL',
      'destination' => 'CEB',
      'origTZ' => 'Asia/Manila',
      'destTZ' => 'Asia/Manila',
      'dep' => '2026-02-06 08:00',
      'duration' => 90,
      'type' => 'Domestic',
      'img' => 'https://gttp.images.tshiftcdn.com/358329/x/0/cebu-city.jpg'
    ],
    [
      'flightNo' => 'PR 5015',
      'airline' => 'Philippine Airlines',
      'origin' => 'MNL',
      'destination' => 'BCD',
      'origTZ' => 'Asia/Manila',
      'destTZ' => 'Asia/Manila',
      'dep' => '2026-02-06 9:00',
      'duration' => 80,
      'type' => 'Domestic',
      'img' => 'https://cdn.britannica.com/05/118505-004-8889BD84/Bacolod-Phil.jpg'
    ],
    [
      'flightNo' => '5J 2104',
      'airline' => 'Cebu Pacific',
      'origin' => 'MNL',
      'destination' => 'DVO',
      'origTZ' => 'Asia/Manila',
      'destTZ' => 'Asia/Manila',
      'dep' => '2026-02-06 10:00',
      'duration' => 120,
      'type' => 'Domestic',
      'img' => 'https://www.shutterstock.com/image-photo/davao-city-philipines-8-2024-600w-2460389169.jpg'
    ],
    [
      'flightNo' => 'Z2 2013',
      'airline' => 'AirAsia',
      'origin' => 'CRK',
      'destination' => 'MNL',
      'origTZ' => 'Asia/Manila',
      'destTZ' => 'Asia/Manila',
      'dep' => '2026-02-06 11:00',
      'duration' => 70,
      'type' => 'Domestic',
      'img' => 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/06/15/76/a3/manila-bay.jpg?w=1200&h=-1&s=1'
    ],
    [
      'flightNo' => '5J 5051',
      'airline' => 'Air Asia',
      'origin' => 'CRK',
      'destination' => 'BCD',
      'origTZ' => 'Asia/Manila',
      'destTZ' => 'Asia/Seoul',
      'dep' => '2026-02-06 12:00',
      'duration' => 120,
      'type' => 'Domestic',
      'img' => 'https://cdn.britannica.com/05/118505-004-8889BD84/Bacolod-Phil.jpg'
    ]
];

$international_flights = [
    [
      'flightNo' => 'PR 6102',
      'airline' => 'Philippine Airlines',
      'origin' => 'MNL',
      'destination' => 'NRT',
      'origTZ' => 'Asia/Manila',
      'destTZ' => 'Asia/Tokyo',
      'dep' => '2026-02-06 18:00',
      'duration' => 240,
      'type' => 'International',
      'img' => 'https://res.cloudinary.com/aenetworks/image/upload/c_fill,w_1200,h_630,g_auto/dpr_auto/f_auto/q_auto:eco/v1/gettyimages-1390815938'
    ],
    [
      'flightNo' => 'SL 7012',
      'airline' => 'Singapore Airlines',
      'origin' => 'MNL',
      'destination' => 'SIN',
      'origTZ' => 'Asia/Manila',
      'destTZ' => 'Asia/Singapore',
      'dep' => '2026-02-06 19:00',
      'duration' => 210,
      'type' => 'International',
      'img' => 'https://images.trvl-media.com/place/6047873/15d3ae30-ef33-406e-971f-9520c03f1089.jpg'
    ],
    [
      'flightNo' => 'CX 8023',
      'airline' => 'Cathay Pacific',
      'origin' => 'MNL',
      'destination' => 'HKG',
      'origTZ' => 'Asia/Manila',
      'destTZ' => 'Asia/Hong Kong',
      'dep' => '2026-02-06 20:00',
      'duration' => 150,
      'type' => 'International',
      'img' => 'https://res.klook.com/image/upload/fl_lossy.progressive,q_60/v1755071654/destination/rjgbib6j1mmzviy5gvi1.jpg'
    ],
    [
      'flightNo' => 'KE 2233',
      'airline' => 'Korean Air',
      'origin' => 'MNL',
      'destination' => 'ICN',
      'origTZ' => 'Asia/Manila',
      'destTZ' => 'Asia/Seoul',
      'dep' => '2026-02-06 21:00',
      'duration' => 270,
      'type' => 'International',
      'img' => 'https://i.natgeofe.com/n/0f550dab-11fc-460e-a39b-030b6e5cbf06/practicalguide.jpg'
    ],
    [
      'flightNo' => 'JL 9021',
      'airline' => 'Japan Airlines',
      'origin' => 'MNL',
      'destination' => 'JPN',
      'origTZ' => 'Asia/Manila',
      'destTZ' => 'Asia/Tokyo',
      'dep' => '2026-02-06 22:00',
      'duration' => 260,
      'type' => 'International',
      'img' => 'https://www.pelago.com/img/countries/japan/1201-0821_japan-book-things-to-do-pelago-xlarge.webp'
    ]
];
?>

<h2 style='text-align:center;'>Domestic Flights</h2>
<div class="main">
  <ul class="cards">

<?php foreach ($domestic_flights as $f): ?>

<?php
  $departure = new DateTime($f['dep'], new DateTimeZone($f['origTZ']));
  $arrival = clone $departure;
  $arrival->add(new DateInterval("PT{$f['duration']}M"));
  $diff = $departure->diff($arrival);
?>

    <li class="cards_item">
      <div class="card">
        <div class="card_image">
          <span class="note"><?php echo $f['type']; ?></span>
          <img src="<?php echo $f['img']; ?>" alt="flight img">
          <span class="card_price"><?php echo $f['origin']; ?> → <?php echo $f['destination']; ?></span>
        </div>

        <div class="card_content">
          <h2 class="card_title"><?php echo $f['flightNo']; ?></h2>

            <div class="card_text">
              <p><strong><?php echo $f['airline']; ?></strong></p>
              <p><?php echo $f['origin']; ?> → <?php echo $f['destination']; ?></p>

              <hr>

              <p>
                Departure:<br>
                <?php echo $departure->format("M d, Y h:i A"); ?><br>
                <small><?php echo $f['origTZ']; ?></small>
              </p>

              <p>
                Arrival:<br>
                <?php echo $arrival->format("M d, Y h:i A"); ?><br>
                <small><?php echo $f['destTZ']; ?></small>
              </p>

              <p>
              Duration:
                <?php echo $diff->h; ?>h <?php echo $diff->i; ?>m
              </p>
            </div>
        </div>
      </div>
    </li>

    <?php endforeach; ?>
  </ul>
</div>

<h2 style='text-align:center;'>International Flights</h2>
<div class="main">
  <ul class="cards">

<?php foreach ($international_flights as $f): ?>

<?php
  $departure = new DateTime($f['dep'], new DateTimeZone($f['origTZ']));
  $arrival = clone $departure;
  $arrival->add(new DateInterval("PT{$f['duration']}M"));
  $diff = $departure->diff($arrival);
?>

    <li class="cards_item">
      <div class="card">
        <div class="card_image">
          <span class="note"><?php echo $f['type']; ?></span>
          <img src="<?php echo $f['img']; ?>" alt="flight img">
          <span class="card_price"><?php echo $f['origin']; ?> → <?php echo $f['destination']; ?></span>
        </div>

        <div class="card_content">
          <h2 class="card_title"><?php echo $f['flightNo']; ?></h2>

            <div class="card_text">
              <p><strong><?php echo $f['airline']; ?></strong></p>
              <p><?php echo $f['origin']; ?> → <?php echo $f['destination']; ?></p>

              <hr>

              <p>
                Departure:<br>
                <?php echo $departure->format("M d, Y h:i A"); ?><br>
                <small><?php echo $f['origTZ']; ?></small>
              </p>

              <p>
                Arrival:<br>
                <?php echo $arrival->format("M d, Y h:i A"); ?><br>
                <small><?php echo $f['destTZ']; ?></small>
              </p>

              <p>
              Duration:
                <?php echo $diff->h; ?>h <?php echo $diff->i; ?>m
              </p>
            </div>
        </div>
      </div>
    </li>

    <?php endforeach; ?>
  </ul>
</div>
<?php include 'includes/footer.php'; ?>