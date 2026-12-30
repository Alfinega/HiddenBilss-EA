<section class="cta">
  <div class="wrap">
<?php if (isset($trip)): ?>
    <h2>Interested in this itinerary?</h2>
    <p>Choose your dates and send a booking request. There is nothing to pay until we have checked permits and places to stay, and you agree to the price.</p>
<?php else: ?>
    <h2>Ready to travel?</h2>
    <p>Pick an itinerary and a start date, or just tell us what you need from this trip. There is nothing to pay until you agree to the price.</p>
<?php endif ?>
    <p class="acts"><a class="btn" href="/book/<?= isset($trip) ? "?trip=$trip" : '' ?>">Book now</a> <a class="btn alt" href="/plan/<?= isset($trip) ? "?trip=$trip" : '' ?>"><?= isset($trip) ? 'Ask a question' : 'Plan a trip' ?></a></p>
  </div>
</section>
